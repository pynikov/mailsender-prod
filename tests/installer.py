"""Изолированный HTTP-тест чистой установки без ключа провайдера и отправки писем."""
from pathlib import Path
from urllib.request import build_opener,HTTPCookieProcessor
from urllib.parse import urlencode
from urllib.error import HTTPError,URLError
from http.cookiejar import CookieJar
import subprocess,tempfile,shutil,socket,time,re,json,secrets,os,sys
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
            print(json.dumps({'passed':len(checks),'checks':checks,'live_send':False},ensure_ascii=False))
        finally:server.terminate();server.wait(timeout=10)
