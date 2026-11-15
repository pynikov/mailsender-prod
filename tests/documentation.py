"""Проверка исходников, ссылок, подписи и отсутствия рабочих данных."""
from pathlib import Path
import json,hashlib,subprocess,sys,re
ROOT=Path(__file__).resolve().parents[1]
subprocess.run([sys.executable,str(ROOT/'tools/docs_inventory.py'),'--check'],check=True)
subprocess.run(['php',str(ROOT/'bin/check.php')],check=True)
paths=subprocess.check_output(['git','ls-files','-z','--cached','--others','--exclude-standard'],cwd=ROOT).decode('utf8').split('\0')
for name in filter(None,paths):
    path=Path(name)
    assert name not in ['config.php','config/installed.json','config/install.lock'],name
    assert not any(x in path.parts for x in ['var','data','storage','__pycache__']),name
    assert path.suffix not in ['.zip','.bak','.log','.sqlite','.key','.pfx'],name
    if path.suffix in ['.php','.json','.md','.txt','.pem']:
        text=(ROOT/name).read_text('utf8',errors='replace')
        assert not re.search(r'-----BEGIN (?:RSA |EC |OPENSSH )?PRIVATE KEY-----',text),name
manifest=json.loads((ROOT/'resources/attribution.json').read_text('utf8'))
for name,digest in manifest['files'].items():assert hashlib.sha256((ROOT/name).read_bytes()).hexdigest()==digest,name
assert all((ROOT/p).is_file() for p in ['install.php','INSTALL.html','includes/installer.php','includes/installer-view.php','assets/installer.css','assets/installer.js'])
print('Документация, подпись и состав исходников проверены; письма не отправлялись.')
