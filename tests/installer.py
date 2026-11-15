"""Изолированный HTTP-тест чистой установки без ключа провайдера и отправки писем."""
from pathlib import Path
from urllib.request import build_opener,HTTPCookieProcessor
from urllib.parse import urlencode
from urllib.error import HTTPError,URLError
from http.cookiejar import CookieJar
import subprocess,tempfile,shutil,socket,time,re,json,secrets,os,sys,hashlib
from urllib.request import Request
ROOT=Path(__file__).resolve().parents[1]
if os.name=='nt':raise SystemExit('Проверка Linux-хостинга запускается в Linux или GitHub Actions.')
with tempfile.TemporaryDirectory(prefix='mailsender-install-') as tmp:
    base=Path(tmp);web=base/'public'
    shutil.copytree(ROOT,web,ignore=shutil.ignore_patterns('.git','__pycache__','artifacts','config.php','installed.json','install.lock'))
    with socket.socket() as sock:sock.bind(('127.0.0.1',0));port=sock.getsockname()[1]
    url=f'http://127.0.0.1:{port}/';opener=build_opener(HTTPCookieProcessor(CookieJar()))
    with (base/'php.log').open('w') as log:
        server=subprocess.Popen(['php','-S',f'127.0.0.1:{port}','-t',str(web)],stdout=log,stderr=log)
        try:
            for attempt in range(60):
                try:body=opener.open(url+'install.php',timeout=2).read().decode('utf8');break
                except (URLError,ConnectionError):time.sleep(.1)
            else:raise AssertionError('Локальный PHP-сервер не запустился')
            checks=[]
            def form():
                return {name:re.search(fr'name="{name}" value="([^"]+)"',body).group(1) for name in ['step','csrf']}
            def post(values,expect=200):
                data={**form(),**values}
                try:
                    response=opener.open(url+'install.php',urlencode(data).encode(),timeout=15)
                    status=response.status;result=response.read().decode('utf8')
                except HTTPError as error:status=error.code;result=error.read().decode('utf8')
                assert status==expect,('Статус установщика',status,expect)
                return result
            assert form()['step']=='welcome';checks.append('первый запуск')
            denied=post({'csrf':'неверный-токен','action':'next'},403)
            assert 'Обновите страницу' in denied;checks.append('защита CSRF')
            body=opener.open(url+'install.php').read().decode('utf8')
            body=post({'action':'next'});assert form()['step']=='requirements'
            body=post({'action':'next'});assert form()['step']=='settings';checks.append('требования окружения')
            storage=base/'private'
            body=post({'action':'next','public_url':url,'storage_mode':'external','storage_dir':str(storage),'timezone':'Europe/Moscow','company_name':'Учебная проверка'})
            assert form()['step']=='owner';checks.append('приватная папка вне сайта')
            password=secrets.token_urlsafe(24)
            body=post({'action':'next','owner_name':'Проверяющий','owner_email':'owner@example.test','owner_password':password,'owner_confirm':password})
            assert form()['step']=='review';assert password not in body;checks.append('собственный администратор')
            training='1' if '--training' in sys.argv else '0'
            body=post({'action':'install','training':training});assert 'MailSender готова к работе' in body;checks.append('учебная установка' if training=='1' else 'чистая установка')
            meta=json.loads((web/'config/installed.json').read_text('utf8'));config=Path(meta['config_file']).read_text('utf8')
            assert re.search(r"'ALLOW_LIVE_SEND'\s*=>\s*false",config)
            assert re.search(r"'SMTPBZ_API_KEY'\s*=>\s*''",config)
            assert re.search(r"'PUBLIC_DEMO'\s*=>\s*false",config)
            assert password not in config;checks.append('отправка выключена и пароль не хранится открыто')
            queue=(storage/'data/queue.txt').read_text('utf8').splitlines()
            assert len(queue)==(300 if training=='1' else 0)
            if training=='1':assert all('.example|' in value for value in queue)
            checks.append('учебные адреса вымышлены' if training=='1' else 'очередь пустая')
            other=build_opener(HTTPCookieProcessor(CookieJar()))
            try:other.open(url+'install.php',timeout=5);raise AssertionError('Повторная установка доступна')
            except HTTPError as error:assert error.code==410
            checks.append('повторная установка закрыта')
            def request(path='',values=None,expect=200,raw=None,headers=None):
                data=raw if raw is not None else urlencode(values).encode() if values is not None else None
                try:response=opener.open(Request(url+path,data=data,headers=headers or {}),timeout=15)
                except HTTPError as error:response=error
                result=response.read().decode('utf8')
                assert response.code==expect,(path,response.code,expect,result[:300])
                return result
            request('?action=status',expect=401);request('?action=export&type=queue',expect=401)
            checks.append('API и экспорт закрыты без входа')
            body=request();login_csrf=re.search(r'name="login_csrf" value="([^"]+)"',body).group(1)
            request(values={'email':'owner@example.test','password':password,'login_csrf':'bad'},expect=403)
            body=request(values={'email':'owner@example.test','password':'bad','login_csrf':login_csrf})
            assert 'Проверьте данные входа' in body
            body=request(values={'email':'owner@example.test','password':password,'login_csrf':login_csrf})
            csrf=json.loads(re.search(r'const CSRF=("[^"]+")',body).group(1));checks.append('вход и проверка пароля/CSRF')
            status=json.loads(request('?action=status'));assert status['ok']
            request(values={'action':'pause','csrf':'bad'},expect=403)
            request('?action=pause',expect=405);request(values={'action':'status'},expect=405)
            checks.append('методы API и CSRF изменяющих запросов')
            boundary='fixture-'+secrets.token_hex(12)
            parts=[]
            for name,value in [('action','import'),('csrf',csrf)]:
                parts.append(f'--{boundary}\r\nContent-Disposition: form-data; name="{name}"\r\n\r\n{value}\r\n')
            parts.append(f'--{boundary}\r\nContent-Disposition: form-data; name="emails"; filename="fixture.csv"\r\nContent-Type: text/csv\r\n\r\nemail\ncheck-fixture@example.test\ncheck-fixture@example.test\ninvalid-address\n\r\n--{boundary}--\r\n')
            result=json.loads(request(raw=''.join(parts).encode(),headers={'Content-Type':'multipart/form-data; boundary='+boundary}))
            assert result['added']==1 and result['duplicates']==1 and result['invalid']==1
            checks.append('HTTP-импорт, дубли и некорректные адреса')
            exported=request('?action=export&type=queue');assert exported.count('check-fixture@example.test')==1
            result=json.loads(request(values={'action':'add_suppression','email':'check-fixture@example.test','csrf':csrf}));assert result['ok']
            assert 'check-fixture@example.test' in request('?action=export&type=suppression')
            checks.append('экспорт и стоп-лист сохраняют результат')
            backup=base/'backup';shutil.copytree(storage,backup)
            expected=hashlib.sha256((storage/'data/queue.txt').read_bytes()).hexdigest()
            (storage/'data/queue.txt').write_text('altered@example.test\n')
            shutil.copyfile(backup/'data/queue.txt',storage/'data/queue.txt')
            assert hashlib.sha256((storage/'data/queue.txt').read_bytes()).hexdigest()==expected
            assert 'check-fixture@example.test' in request('?action=export&type=queue')
            checks.append('восстановление файловой копии и чтение через приложение')
            result=json.loads(request(values={'action':'logout','csrf':csrf}));assert result['ok']
            request('?action=status',expect=401);checks.append('выход закрывает API')
            print(json.dumps({'passed':len(checks),'checks':checks,'live_send':False},ensure_ascii=False))
        finally:server.terminate();server.wait(timeout=10)
