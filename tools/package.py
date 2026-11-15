"""Воспроизводимая поставка без конфигурации и рабочих получателей."""
from pathlib import Path
import subprocess,zipfile,hashlib,json,sys
ROOT=Path(__file__).resolve().parents[1]
out=Path(sys.argv[1]).resolve()
assert out!=ROOT and ROOT not in out.parents,'Архивы должны находиться вне исходников'
out.mkdir(parents=True,exist_ok=True)
paths=subprocess.check_output(['git','ls-files','-z'],cwd=ROOT).decode('utf8').split('\0')
source={p:(ROOT/p).read_bytes() for p in paths if p}
for name in source:
    assert name not in ['config.php','config/installed.json','config/install.lock'],name
    assert not name.startswith(('var/','data/','storage/')),name
hosting={p:b for p,b in source.items() if p.startswith(('assets/','includes/','resources/','templates/','deploy/','config/')) or p in ['index.php','install.php','unsubscribe.php','download-release.php','INSTALL.html','help.html','LICENSE','NOTICE','.htaccess','.user.ini','robots.txt','HOSTING-README.md']}
hosting['README.md']=source['HOSTING-README.md']
for name in ['install.php','includes/installer.php','resources/attribution.json','config/.htaccess']:assert name in hosting,name
artifacts=[]
for kind,files in [('hosting',hosting),('source',source)]:
    target=out/f'MailSender-2.2.0-{kind}.zip'
    with zipfile.ZipFile(target,'w') as zip:
        for name,body in sorted(files.items()):
            item=zipfile.ZipInfo(name,date_time=(2026,11,15,0,0,0));item.compress_type=zipfile.ZIP_DEFLATED;item.external_attr=0o100644<<16;zip.writestr(item,body)
    with zipfile.ZipFile(target) as zip:assert zip.testzip() is None
    artifacts.append({'name':target.name,'files':len(files),'sha256':hashlib.sha256(target.read_bytes()).hexdigest()})
(out/'SHA256SUMS.txt').write_text(''.join(a['sha256']+'  '+a['name']+'\n' for a in artifacts),'utf8',newline='\n')
print(json.dumps(artifacts,ensure_ascii=False))
