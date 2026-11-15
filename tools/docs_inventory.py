"""Реестр исходников и документационные суммы без изменения подписи атрибуции."""
from pathlib import Path,PurePosixPath
import subprocess,json,hashlib,html,sys
ROOT=Path(__file__).resolve().parents[1]
names=['docs/FILES.md','docs/RELEASE-MANIFEST.json']
for name in names:
    if not (ROOT/name).exists():
        if '--check' in sys.argv:raise SystemExit('Отсутствует '+name)
        (ROOT/name).write_text('',encoding='utf8')
raw=subprocess.check_output(['git','ls-files','-z','--cached','--others','--exclude-standard'],cwd=ROOT)
files=sorted({s.decode('utf8') for s in raw.split(b'\0') if s and (ROOT/s.decode('utf8')).is_file()})
dirs=sorted({str(parent) for f in files for parent in PurePosixPath(f).parents if str(parent)!='.'})
rows=[]
for directory in ['.']+dirs:
    prefix='' if directory=='.' else directory+'/'
    rows.append([directory,sum(str(PurePosixPath(f).parent)==directory for f in files),sum(str(PurePosixPath(d).parent)==directory for d in dirs),sum(f.startswith(prefix) for f in files)])
def table(headers,rows,widths):
    return '<table width="100%"><thead><tr>'+''.join(f'<th align="left" width="{w}">{h}</th>' for h,w in zip(headers,widths))+'</tr></thead><tbody>\n'+'\n'.join('<tr>'+''.join('<td>'+html.escape(str(c))+'</td>' for c in row)+'</tr>' for row in rows)+'\n</tbody></table>\n'
text='# Структура исходников MailSender\n\n[Индекс](INDEX.md) · [Обзор](../README.md)\n\n'
text+=f'{len(files)} файлов, {len(dirs)} каталогов; корень отдельно. Прямые и рекурсивные количества определены по Git и неигнорируемым кандидатам. Рабочие конфигурации, получатели, журналы и архивы поставки не учитываются.\n\n'
text+=table(['Каталог','Файлов прямо','Подкаталогов прямо','Файлов рекурсивно'],rows,[550,150,150,150])
text+='\n## Полный каталог файлов\n\n'
purposes={'.php':'Исполняемый PHP-компонент','.py':'Инструмент сборки или проверки','.md':'Постоянная документация','.svg':'Локальная графика','.jpg':'Оригинальный снимок интерфейса','.css':'Стили интерфейса','.js':'Клиентская логика','.json':'Машинный реестр','.html':'Самостоятельная HTML-страница'}
text+=table(['Путь','Назначение'],[[f,purposes.get(PurePosixPath(f).suffix,'Настройка проекта, лицензия или ресурс')] for f in files],[650,350])
payload={'product':'MailSender','version':'2.2.0','scope':'исходники Git; не подпись атрибуции и не хеш готового архива','file_count':len(files),'directory_count':len(dirs),'files':{f:hashlib.sha256((ROOT/f).read_bytes()).hexdigest() for f in files if f not in names},'generated_documents':{'docs/FILES.md':hashlib.sha256(text.encode('utf8')).hexdigest()}}
outputs={'docs/FILES.md':text,'docs/RELEASE-MANIFEST.json':json.dumps(payload,ensure_ascii=False,indent=2)+'\n'}
# Схемы строятся по тому же набору путей, что полный каталог.
for mobile in [False,True]:
    width=360 if mobile else 1000;step=48 if mobile else 37
    top=sorted({str(PurePosixPath(f).parts[0]) for f in files if '/' in f})
    height=150+step*len(top)
    svg=f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {width} {height}"><rect width="{width}" height="{height}" rx="16" fill="#F4F8FC"/><g font-family="Arial" fill="#073365"><text x="22" y="40" font-size="24" font-weight="bold">Структура MailSender</text><text x="22" y="78" font-size="20">{len(files)} файлов · {len(dirs)} каталогов</text>'
    for i,d in enumerate(top):
        n=sum(f.startswith(d+'/') for f in files);svg+=f'<text x="22" y="{120+i*step}" font-size="20">{html.escape(d)}/ · {n}</text>'
    svg+='</g></svg>\n'
    name='docs/assets/structure-mobile.svg' if mobile else 'docs/assets/structure.svg';outputs[name]=svg
    payload['files'][name]=hashlib.sha256(svg.encode('utf8')).hexdigest()
outputs['docs/RELEASE-MANIFEST.json']=json.dumps(payload,ensure_ascii=False,indent=2)+'\n'
for name,value in outputs.items():
    path=ROOT/name
    if '--check' in sys.argv:
        if path.read_text('utf8')!=value:raise SystemExit('Устарел '+name)
    else:path.write_text(value,'utf8',newline='\n')
print(json.dumps({'files':len(files),'directories':len(dirs)},ensure_ascii=False))
