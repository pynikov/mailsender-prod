"""Реестр исходников и документационные суммы без изменения подписи атрибуции."""
from reference_tables import reference_widths
from pathlib import Path,PurePosixPath
import subprocess,json,hashlib,html,sys
ROOT=Path(__file__).resolve().parents[1]

PURPOSES={
    "check_publication.py": "Поиск секретов в истории Git и публикуемых файлах",
    "functional.py": "Изолированная HTTP-проверка установки, входа, прав и восстановления",
    "http_support.py": "Временный PHP-сервер, HTTP-клиент и доступ только к тестовой БД",
    "start_ci_database.sh": "Одноразовая MySQL CI со случайным маскированным паролем",
    "documentation.py": "Проверка документации, версий, графики и реестров",
    "package.py": "Раздельная упаковка hosting и полного комплекта исходников",
    "app.js": "Переключение разделов, управление очередью и AJAX-вызовы MailSender",
    "attribution.css": "Оформление защищённого блока правообладателя",
    "entry.css": "Оформление страницы входа и публичного обзора",
    "help.css": "Оформление автономного пользовательского руководства",
    "help.js": "Навигация и поиск в пользовательском руководстве",
    "installer.css": "Оформление шагов мастера новой установки",
    "installer.js": "Клиентское взаимодействие с формами установщика",
    "public.css": "Общее оформление публичного входа MailSender",
    "refinement.css": "Адаптивная компоновка панели MailSender и состояний форм",
    "README.md": "Обзор продукта, навигация, ключевые функции и получение поставки",
    "NOTICE": "Правообладатель, реквизиты WDSR и сведения о разработчике",
    "LICENSE": "Условия использования собственного кода",
    "INDEX.md": "Индекс постоянной документации",
    "TESTING.md": "Среды, команды и границы воспроизводимых проверок",
    "INSTALL.md": "Первичная установка и безопасное создание владельца",
    "OPERATIONS.md": "Рабочие данные, обновление, резервирование и восстановление",
    "ROUTES.md": "Публичные и служебные маршруты с назначением обработчиков",
    "SCREENS.md": "Каталог экранов, ролей, состояний и покрытия снимками",
    "TOOLS.md": "Служебные инструменты, повторный запуск и восстановление",
    "DEPENDENCIES.md": "Версии, назначение и лицензии зависимостей",
    "DATA.md": "Файловая модель очереди, состояния, исключений и журналов",
    "DATABASE.md": "Таблицы, столбцы, ключи и границы модели данных",
    "FILES.md": "Полный каталог исходников и назначение файлов",
    "STRUCTURE.md": "Каталоги, прямые количества и полный состав Git",
    "CHANGELOG.md": "Подтверждённая история продукта и отдельные редакции документации",
    "SOURCES.json": "Источники и лицензии графических ресурсов",
    "index.php": "HTTP-точка входа: сессия владельца, CSRF, API панели и экспорт",
    "install.php": "Публичная точка входа в мастер только новой установки",
    "unsubscribe.php": "Переход к проверяемому подтверждению отписки",
    "download-release.php": "Выдача разрешённого архива опубликованного выпуска",
    "check.php": "CLI-проверка расширений PHP и подписи атрибуции без рабочих настроек",
    "attribution.php": "Проверка подписи защищённых файлов и вывод атрибуции WDSR",
    "configuration.php": "Загрузка приватной конфигурации и выбор режима чтения",
    "demo-data.php": "Воспроизводимое учебное наполнение собственной установки",
    "engine.php": "Файловое хранилище, импорт, очередь, лимиты и HTTP API провайдера",
    "entry.php": "Страница входа владельца и входа в публичный обзор",
    "installer-view.php": "HTML-формы последовательных шагов мастера MailSender",
    "installer.php": "Проверка окружения, приватной папки и создание владельца",
    "page.php": "Панель отправки, импорта, настроек, письма, журнала и инструментов",
    "public-demo.php": "Публичный просмотр учебных данных с серверным запретом изменений",
    "docs_inventory.py": "Воспроизводимые схемы структуры, каталог и SHA-256 исходников",
    "installer.py": "HTTP-проверка чистой/учебной установки, API, импорта и копии",
    "run.py": "Последовательный запуск документационных и Linux HTTP-проверок"
}

def describe(path):
    if '/menu/' in str(path).replace('\\','/') and str(path).endswith('.svg'):
        import xml.etree.ElementTree as ET
        _menu_title = ET.fromstring((ROOT/str(path)).read_bytes()).find('{http://www.w3.org/2000/svg}title')
        return ('Мобильная графическая кнопка: ' if str(path).endswith('-mobile.svg') else 'Графическая кнопка: ') + (_menu_title.text or '')
    p=PurePosixPath(path)
    if path in PURPOSES:return PURPOSES[path]
    if p.name in PURPOSES:return PURPOSES[p.name]
    if path.startswith('assets/vendor/'):return 'Локальная сторонняя зависимость: '+str(p.parent).removeprefix('assets/vendor/')+' · '+p.name
    if path.startswith('docs/assets/wdsr/'):return 'Фирменная кнопка или источник WDSR: '+p.stem
    if 'screenshots/' in path:return 'Снимок интерфейса или реестр состояний: '+p.stem
    if path.startswith(('docs/diagrams/','docs/assets/')) and p.suffix=='.svg':return 'Схема продукта/структуры/данных: '+p.stem
    if p.suffix=='.php':raise ValueError('Уточните назначение PHP-файла: '+path)
    if p.suffix=='.md':return 'Постоянное руководство: '+p.stem
    if p.suffix in ['.yml','.yaml']:return 'Настройка CI: '+p.stem
    if p.suffix in ['.json','.sql']:return 'Реестр, схема или справочное наполнение: '+p.stem
    if p.suffix in ['.css','.js']:return 'Оформление или взаимодействие раздела '+p.stem+' · '+str(p.parent)
    if p.suffix in ['.svg','.png','.jpg','.jpeg','.webp','.ico']:return 'Графический ресурс '+p.stem+' · '+str(p.parent)
    if p.suffix in ['.woff','.woff2','.ttf']:return 'Локальный шрифт '+p.stem+' · '+p.suffix[1:]
    if 'LICENSE' in p.name:return 'Лицензионные условия компонента '+str(p.parent)
    if p.name.startswith('.') or path.startswith('deploy/'):return 'Правила доступа, окружения или инструментов: '+path
    return 'Ресурс/метаданные '+p.name+' · '+str(p.parent)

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
    return '<table width="100%"><thead><tr>'+''.join(f'<th align="left" width="{w}">{h}</th>' for h,w in zip(headers,widths))+'</tr></thead><tbody>\n'+'\n'.join('<tr>'+''.join(('<td align="right" valign="top">' if str(c).isdecimal() else '<td align="left" valign="top">')+html.escape(str(c))+'</td>' for c in row)+'</tr>' for row in rows)+'\n</tbody></table>\n'
text='# Структура исходников MailSender\n\n[Индекс](INDEX.md) · [Обзор](../README.md)\n\n'
text+=f'{len(files)} файлов, {len(dirs)} каталогов; корень отдельно. Прямые и рекурсивные количества определены по Git и неигнорируемым кандидатам. Рабочие конфигурации, получатели, журналы и архивы поставки не учитываются.\n\n'
text+=table(['Каталог','Файлов прямо','Подкаталогов прямо','Файлов рекурсивно'],rows,[550,150,150,150])
text+='\n## Полный каталог файлов\n\n'
purposes={'.php':'Исполняемый PHP-компонент','.py':'Инструмент сборки или проверки','.md':'Постоянная документация','.svg':'Локальная графика','.jpg':'Оригинальный снимок интерфейса','.css':'Стили интерфейса','.js':'Клиентская логика','.json':'Машинный реестр','.html':'Самостоятельная HTML-страница'}
text += '<table width="100%"><thead><tr><th width="330" align="left">Путь</th><th width="670" align="left">Назначение</th></tr></thead><tbody>\n'
for name in files:
    label = html.escape(name)
    text += f'<tr><td align="left" valign="top"><a href="../{html.escape(name, quote=True)}">{label}</a></td><td align="left" valign="top">{html.escape(describe(name))}</td></tr>\n'
text += '</tbody></table>\n' 
text=reference_widths(text)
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
