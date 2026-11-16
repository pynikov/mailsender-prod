# Структура исходников MailSender

[Индекс](INDEX.md) · [Обзор](../README.md)

180 файлов, 19 каталогов; корень отдельно. Прямые и рекурсивные количества определены по Git и неигнорируемым кандидатам. Рабочие конфигурации, получатели, журналы и архивы поставки не учитываются.

<table width="100%"><thead><tr><th align="left" width="550">Каталог</th><th align="left" width="150">Файлов прямо</th><th align="left" width="150">Подкаталогов прямо</th><th align="left" width="150">Файлов рекурсивно</th></tr></thead><tbody>
<tr><td>.</td><td>18</td><td>12</td><td>180</td></tr>
<tr><td>.github</td><td>0</td><td>1</td><td>2</td></tr>
<tr><td>.github/workflows</td><td>2</td><td>0</td><td>2</td></tr>
<tr><td>assets</td><td>10</td><td>0</td><td>10</td></tr>
<tr><td>bin</td><td>2</td><td>0</td><td>2</td></tr>
<tr><td>config</td><td>2</td><td>0</td><td>2</td></tr>
<tr><td>deploy</td><td>2</td><td>0</td><td>2</td></tr>
<tr><td>docs</td><td>25</td><td>1</td><td>86</td></tr>
<tr><td>docs/assets</td><td>10</td><td>3</td><td>61</td></tr>
<tr><td>docs/assets/menu</td><td>28</td><td>0</td><td>28</td></tr>
<tr><td>docs/assets/technology-logos</td><td>14</td><td>0</td><td>14</td></tr>
<tr><td>docs/assets/wdsr</td><td>9</td><td>0</td><td>9</td></tr>
<tr><td>includes</td><td>10</td><td>0</td><td>10</td></tr>
<tr><td>resources</td><td>4</td><td>0</td><td>4</td></tr>
<tr><td>screenshots</td><td>0</td><td>1</td><td>34</td></tr>
<tr><td>screenshots/2.2.0</td><td>14</td><td>1</td><td>34</td></tr>
<tr><td>screenshots/2.2.0/owner</td><td>20</td><td>0</td><td>20</td></tr>
<tr><td>templates</td><td>2</td><td>0</td><td>2</td></tr>
<tr><td>tests</td><td>5</td><td>0</td><td>5</td></tr>
<tr><td>tools</td><td>3</td><td>0</td><td>3</td></tr>
</tbody></table>

## Полный каталог файлов

<table width="100%"><thead><tr><th align="left" width="330">Путь</th><th align="left" width="670">Назначение</th></tr></thead><tbody>
<tr><td>.editorconfig</td><td>Правила доступа, окружения или инструментов: .editorconfig</td></tr>
<tr><td>.gitattributes</td><td>Правила доступа, окружения или инструментов: .gitattributes</td></tr>
<tr><td>.github/workflows/documentation.yml</td><td>Настройка CI: documentation</td></tr>
<tr><td>.github/workflows/publication.yml</td><td>Настройка CI: publication</td></tr>
<tr><td>.gitignore</td><td>Правила доступа, окружения или инструментов: .gitignore</td></tr>
<tr><td>.htaccess</td><td>Правила доступа, окружения или инструментов: .htaccess</td></tr>
<tr><td>.user.ini</td><td>Правила доступа, окружения или инструментов: .user.ini</td></tr>
<tr><td>CHANGELOG.md</td><td>Подтверждённая история продукта и отдельные редакции документации</td></tr>
<tr><td>HOSTING-README.md</td><td>Постоянное руководство: HOSTING-README</td></tr>
<tr><td>INSTALL.html</td><td>Ресурс/метаданные INSTALL.html · .</td></tr>
<tr><td>LICENSE</td><td>Условия использования собственного кода</td></tr>
<tr><td>NOTICE</td><td>Правообладатель, реквизиты WDSR и сведения о разработчике</td></tr>
<tr><td>README.md</td><td>Обзор продукта, навигация, ключевые функции и получение поставки</td></tr>
<tr><td>SECURITY.md</td><td>Постоянное руководство: SECURITY</td></tr>
<tr><td>assets/app.js</td><td>Переключение разделов, управление очередью и AJAX-вызовы MailSender</td></tr>
<tr><td>assets/attribution.css</td><td>Оформление защищённого блока правообладателя</td></tr>
<tr><td>assets/entry.css</td><td>Оформление страницы входа и публичного обзора</td></tr>
<tr><td>assets/help.css</td><td>Оформление автономного пользовательского руководства</td></tr>
<tr><td>assets/help.js</td><td>Навигация и поиск в пользовательском руководстве</td></tr>
<tr><td>assets/installer.css</td><td>Оформление шагов мастера новой установки</td></tr>
<tr><td>assets/installer.js</td><td>Клиентское взаимодействие с формами установщика</td></tr>
<tr><td>assets/mailsender-logo.svg</td><td>Графический ресурс mailsender-logo · assets</td></tr>
<tr><td>assets/public.css</td><td>Общее оформление публичного входа MailSender</td></tr>
<tr><td>assets/refinement.css</td><td>Адаптивная компоновка панели MailSender и состояний форм</td></tr>
<tr><td>bin/.htaccess</td><td>Правила доступа, окружения или инструментов: bin/.htaccess</td></tr>
<tr><td>bin/check.php</td><td>CLI-проверка расширений PHP и подписи атрибуции без рабочих настроек</td></tr>
<tr><td>config/.htaccess</td><td>Правила доступа, окружения или инструментов: config/.htaccess</td></tr>
<tr><td>config/README.md</td><td>Обзор продукта, навигация, ключевые функции и получение поставки</td></tr>
<tr><td>deploy/.htaccess</td><td>Правила доступа, окружения или инструментов: deploy/.htaccess</td></tr>
<tr><td>deploy/nginx.conf.example</td><td>Правила доступа, окружения или инструментов: deploy/nginx.conf.example</td></tr>
<tr><td>docs/API.md</td><td>Постоянное руководство: API</td></tr>
<tr><td>docs/DATA.md</td><td>Файловая модель очереди, состояния, исключений и журналов</td></tr>
<tr><td>docs/FAQ.md</td><td>Постоянное руководство: FAQ</td></tr>
<tr><td>docs/FILES.md</td><td>Полный каталог исходников и назначение файлов</td></tr>
<tr><td>docs/FUNCTIONS.md</td><td>Постоянное руководство: FUNCTIONS</td></tr>
<tr><td>docs/IMPORT.md</td><td>Постоянное руководство: IMPORT</td></tr>
<tr><td>docs/INDEX.md</td><td>Индекс постоянной документации</td></tr>
<tr><td>docs/INSTALL.md</td><td>Первичная установка и безопасное создание владельца</td></tr>
<tr><td>docs/LOGS.md</td><td>Постоянное руководство: LOGS</td></tr>
<tr><td>docs/OPERATE.md</td><td>Постоянное руководство: OPERATE</td></tr>
<tr><td>docs/OVERVIEW.md</td><td>Постоянное руководство: OVERVIEW</td></tr>
<tr><td>docs/RELEASE-MANIFEST.json</td><td>Реестр, схема или справочное наполнение: RELEASE-MANIFEST</td></tr>
<tr><td>docs/ROUTES.md</td><td>Публичные и служебные маршруты с назначением обработчиков</td></tr>
<tr><td>docs/SCREENS.json</td><td>Реестр, схема или справочное наполнение: SCREENS</td></tr>
<tr><td>docs/SCREENS.md</td><td>Каталог экранов, ролей, состояний и покрытия снимками</td></tr>
<tr><td>docs/SECURITY.md</td><td>Постоянное руководство: SECURITY</td></tr>
<tr><td>docs/SEND.md</td><td>Постоянное руководство: SEND</td></tr>
<tr><td>docs/SETTINGS.md</td><td>Постоянное руководство: SETTINGS</td></tr>
<tr><td>docs/START.md</td><td>Постоянное руководство: START</td></tr>
<tr><td>docs/SUPPLY.md</td><td>Постоянное руководство: SUPPLY</td></tr>
<tr><td>docs/TECHNOLOGIES.md</td><td>Постоянное руководство: TECHNOLOGIES</td></tr>
<tr><td>docs/TEMPLATE.md</td><td>Постоянное руководство: TEMPLATE</td></tr>
<tr><td>docs/TESTING.md</td><td>Среды, команды и границы воспроизводимых проверок</td></tr>
<tr><td>docs/TOOLS.md</td><td>Служебные инструменты, повторный запуск и восстановление</td></tr>
<tr><td>docs/UI_MAP.json</td><td>Реестр, схема или справочное наполнение: UI_MAP</td></tr>
<tr><td>docs/assets/data-mobile.svg</td><td>Схема продукта/структуры/данных: data-mobile</td></tr>
<tr><td>docs/assets/data.svg</td><td>Схема продукта/структуры/данных: data</td></tr>
<tr><td>docs/assets/menu/01-mobile.svg</td><td>Мобильная графическая кнопка: 📌 Описание приложения</td></tr>
<tr><td>docs/assets/menu/01.svg</td><td>Графическая кнопка: 📌 Описание приложения</td></tr>
<tr><td>docs/assets/menu/02-mobile.svg</td><td>Мобильная графическая кнопка: 🔑 Демонстрация и доступ</td></tr>
<tr><td>docs/assets/menu/02.svg</td><td>Графическая кнопка: 🔑 Демонстрация и доступ</td></tr>
<tr><td>docs/assets/menu/03-mobile.svg</td><td>Мобильная графическая кнопка: 🛠️ Установка и обновление</td></tr>
<tr><td>docs/assets/menu/03.svg</td><td>Графическая кнопка: 🛠️ Установка и обновление</td></tr>
<tr><td>docs/assets/menu/04-mobile.svg</td><td>Мобильная графическая кнопка: 💻 Основные экраны</td></tr>
<tr><td>docs/assets/menu/04.svg</td><td>Графическая кнопка: 💻 Основные экраны</td></tr>
<tr><td>docs/assets/menu/05-mobile.svg</td><td>Мобильная графическая кнопка: 🧭 Архитектура</td></tr>
<tr><td>docs/assets/menu/05.svg</td><td>Графическая кнопка: 🧭 Архитектура</td></tr>
<tr><td>docs/assets/menu/06-mobile.svg</td><td>Мобильная графическая кнопка: 📂 Структура проекта</td></tr>
<tr><td>docs/assets/menu/06.svg</td><td>Графическая кнопка: 📂 Структура проекта</td></tr>
<tr><td>docs/assets/menu/07-mobile.svg</td><td>Мобильная графическая кнопка: 🌐 Публичная часть</td></tr>
<tr><td>docs/assets/menu/07.svg</td><td>Графическая кнопка: 🌐 Публичная часть</td></tr>
<tr><td>docs/assets/menu/08-mobile.svg</td><td>Мобильная графическая кнопка: 👥 Рабочее пространство владельца</td></tr>
<tr><td>docs/assets/menu/08.svg</td><td>Графическая кнопка: 👥 Рабочее пространство владельца</td></tr>
<tr><td>docs/assets/menu/09-mobile.svg</td><td>Мобильная графическая кнопка: 🔐 Администрирование</td></tr>
<tr><td>docs/assets/menu/09.svg</td><td>Графическая кнопка: 🔐 Администрирование</td></tr>
<tr><td>docs/assets/menu/10-mobile.svg</td><td>Мобильная графическая кнопка: 🔧 Серверная часть</td></tr>
<tr><td>docs/assets/menu/10.svg</td><td>Графическая кнопка: 🔧 Серверная часть</td></tr>
<tr><td>docs/assets/menu/11-mobile.svg</td><td>Мобильная графическая кнопка: 🧰 Технологии</td></tr>
<tr><td>docs/assets/menu/11.svg</td><td>Графическая кнопка: 🧰 Технологии</td></tr>
<tr><td>docs/assets/menu/12-mobile.svg</td><td>Мобильная графическая кнопка: 💾 Данные и связи</td></tr>
<tr><td>docs/assets/menu/12.svg</td><td>Графическая кнопка: 💾 Данные и связи</td></tr>
<tr><td>docs/assets/menu/13-mobile.svg</td><td>Мобильная графическая кнопка: 🕘 История изменений</td></tr>
<tr><td>docs/assets/menu/13.svg</td><td>Графическая кнопка: 🕘 История изменений</td></tr>
<tr><td>docs/assets/menu/14-mobile.svg</td><td>Мобильная графическая кнопка: 📚 Документация</td></tr>
<tr><td>docs/assets/menu/14.svg</td><td>Графическая кнопка: 📚 Документация</td></tr>
<tr><td>docs/assets/platform-mobile.svg</td><td>Схема продукта/структуры/данных: platform-mobile</td></tr>
<tr><td>docs/assets/platform.svg</td><td>Схема продукта/структуры/данных: platform</td></tr>
<tr><td>docs/assets/server-mobile.svg</td><td>Схема продукта/структуры/данных: server-mobile</td></tr>
<tr><td>docs/assets/server.svg</td><td>Схема продукта/структуры/данных: server</td></tr>
<tr><td>docs/assets/structure-mobile.svg</td><td>Схема продукта/структуры/данных: structure-mobile</td></tr>
<tr><td>docs/assets/structure.svg</td><td>Схема продукта/структуры/данных: structure</td></tr>
<tr><td>docs/assets/technologies-mobile.svg</td><td>Схема продукта/структуры/данных: technologies-mobile</td></tr>
<tr><td>docs/assets/technologies.svg</td><td>Схема продукта/структуры/данных: technologies</td></tr>
<tr><td>docs/assets/technology-logos/LICENSE</td><td>Условия использования собственного кода</td></tr>
<tr><td>docs/assets/technology-logos/SOURCE.json</td><td>Реестр, схема или справочное наполнение: SOURCE</td></tr>
<tr><td>docs/assets/technology-logos/apache.svg</td><td>Схема продукта/структуры/данных: apache</td></tr>
<tr><td>docs/assets/technology-logos/css3.svg</td><td>Схема продукта/структуры/данных: css3</td></tr>
<tr><td>docs/assets/technology-logos/git.svg</td><td>Схема продукта/структуры/данных: git</td></tr>
<tr><td>docs/assets/technology-logos/github.svg</td><td>Схема продукта/структуры/данных: github</td></tr>
<tr><td>docs/assets/technology-logos/githubactions.svg</td><td>Схема продукта/структуры/данных: githubactions</td></tr>
<tr><td>docs/assets/technology-logos/html5.svg</td><td>Схема продукта/структуры/данных: html5</td></tr>
<tr><td>docs/assets/technology-logos/javascript.svg</td><td>Схема продукта/структуры/данных: javascript</td></tr>
<tr><td>docs/assets/technology-logos/linux.svg</td><td>Схема продукта/структуры/данных: linux</td></tr>
<tr><td>docs/assets/technology-logos/nginx.svg</td><td>Схема продукта/структуры/данных: nginx</td></tr>
<tr><td>docs/assets/technology-logos/nodejs.svg</td><td>Схема продукта/структуры/данных: nodejs</td></tr>
<tr><td>docs/assets/technology-logos/php.svg</td><td>Схема продукта/структуры/данных: php</td></tr>
<tr><td>docs/assets/technology-logos/python.svg</td><td>Схема продукта/структуры/данных: python</td></tr>
<tr><td>docs/assets/wdsr/LICENSE-CC0.txt</td><td>Фирменная кнопка или источник WDSR: LICENSE-CC0</td></tr>
<tr><td>docs/assets/wdsr/SOURCES.json</td><td>Источники и лицензии графических ресурсов</td></tr>
<tr><td>docs/assets/wdsr/dzen.svg</td><td>Фирменная кнопка или источник WDSR: dzen</td></tr>
<tr><td>docs/assets/wdsr/max.svg</td><td>Фирменная кнопка или источник WDSR: max</td></tr>
<tr><td>docs/assets/wdsr/rutube.svg</td><td>Фирменная кнопка или источник WDSR: rutube</td></tr>
<tr><td>docs/assets/wdsr/telegram.svg</td><td>Фирменная кнопка или источник WDSR: telegram</td></tr>
<tr><td>docs/assets/wdsr/vk.svg</td><td>Фирменная кнопка или источник WDSR: vk</td></tr>
<tr><td>docs/assets/wdsr/x.svg</td><td>Фирменная кнопка или источник WDSR: x</td></tr>
<tr><td>docs/assets/wdsr/youtube.svg</td><td>Фирменная кнопка или источник WDSR: youtube</td></tr>
<tr><td>download-release.php</td><td>Выдача разрешённого архива опубликованного выпуска</td></tr>
<tr><td>help.html</td><td>Ресурс/метаданные help.html · .</td></tr>
<tr><td>includes/.htaccess</td><td>Правила доступа, окружения или инструментов: includes/.htaccess</td></tr>
<tr><td>includes/attribution.php</td><td>Проверка подписи защищённых файлов и вывод атрибуции WDSR</td></tr>
<tr><td>includes/configuration.php</td><td>Загрузка приватной конфигурации и выбор режима чтения</td></tr>
<tr><td>includes/demo-data.php</td><td>Воспроизводимое учебное наполнение собственной установки</td></tr>
<tr><td>includes/engine.php</td><td>Файловое хранилище, импорт, очередь, лимиты и HTTP API провайдера</td></tr>
<tr><td>includes/entry.php</td><td>Страница входа владельца и входа в публичный обзор</td></tr>
<tr><td>includes/installer-view.php</td><td>HTML-формы последовательных шагов мастера MailSender</td></tr>
<tr><td>includes/installer.php</td><td>Проверка окружения, приватной папки и создание владельца</td></tr>
<tr><td>includes/page.php</td><td>Панель отправки, импорта, настроек, письма, журнала и инструментов</td></tr>
<tr><td>includes/public-demo.php</td><td>Публичный просмотр учебных данных с серверным запретом изменений</td></tr>
<tr><td>index.php</td><td>HTTP-точка входа: сессия владельца, CSRF, API панели и экспорт</td></tr>
<tr><td>install.php</td><td>Публичная точка входа в мастер только новой установки</td></tr>
<tr><td>resources/.htaccess</td><td>Правила доступа, окружения или инструментов: resources/.htaccess</td></tr>
<tr><td>resources/attribution-public.pem</td><td>Ресурс/метаданные attribution-public.pem · resources</td></tr>
<tr><td>resources/attribution.json</td><td>Реестр, схема или справочное наполнение: attribution</td></tr>
<tr><td>resources/attribution.sig</td><td>Ресурс/метаданные attribution.sig · resources</td></tr>
<tr><td>robots.txt</td><td>Ресурс/метаданные robots.txt · .</td></tr>
<tr><td>screenshots/2.2.0/entry-desktop.jpg</td><td>Снимок интерфейса или реестр состояний: entry-desktop</td></tr>
<tr><td>screenshots/2.2.0/entry-mobile.jpg</td><td>Снимок интерфейса или реестр состояний: entry-mobile</td></tr>
<tr><td>screenshots/2.2.0/import-desktop.jpg</td><td>Снимок интерфейса или реестр состояний: import-desktop</td></tr>
<tr><td>screenshots/2.2.0/install-owner.jpg</td><td>Снимок интерфейса или реестр состояний: install-owner</td></tr>
<tr><td>screenshots/2.2.0/install-requirements.jpg</td><td>Снимок интерфейса или реестр состояний: install-requirements</td></tr>
<tr><td>screenshots/2.2.0/install-settings.jpg</td><td>Снимок интерфейса или реестр состояний: install-settings</td></tr>
<tr><td>screenshots/2.2.0/install-welcome.jpg</td><td>Снимок интерфейса или реестр состояний: install-welcome</td></tr>
<tr><td>screenshots/2.2.0/logs-desktop.jpg</td><td>Снимок интерфейса или реестр состояний: logs-desktop</td></tr>
<tr><td>screenshots/2.2.0/owner/confirm-cursor.png</td><td>Снимок интерфейса или реестр состояний: confirm-cursor</td></tr>
<tr><td>screenshots/2.2.0/owner/confirm-domain.png</td><td>Снимок интерфейса или реестр состояний: confirm-domain</td></tr>
<tr><td>screenshots/2.2.0/owner/confirm-redistribute.png</td><td>Снимок интерфейса или реестр состояний: confirm-redistribute</td></tr>
<tr><td>screenshots/2.2.0/owner/empty-queue.png</td><td>Снимок интерфейса или реестр состояний: empty-queue</td></tr>
<tr><td>screenshots/2.2.0/owner/import-1440.png</td><td>Снимок интерфейса или реестр состояний: import-1440</td></tr>
<tr><td>screenshots/2.2.0/owner/import-390.png</td><td>Снимок интерфейса или реестр состояний: import-390</td></tr>
<tr><td>screenshots/2.2.0/owner/login-desktop.png</td><td>Снимок интерфейса или реестр состояний: login-desktop</td></tr>
<tr><td>screenshots/2.2.0/owner/login-error.png</td><td>Снимок интерфейса или реестр состояний: login-error</td></tr>
<tr><td>screenshots/2.2.0/owner/logs-1440.png</td><td>Снимок интерфейса или реестр состояний: logs-1440</td></tr>
<tr><td>screenshots/2.2.0/owner/logs-390.png</td><td>Снимок интерфейса или реестр состояний: logs-390</td></tr>
<tr><td>screenshots/2.2.0/owner/preview-desktop.png</td><td>Снимок интерфейса или реестр состояний: preview-desktop</td></tr>
<tr><td>screenshots/2.2.0/owner/preview-mobile.png</td><td>Снимок интерфейса или реестр состояний: preview-mobile</td></tr>
<tr><td>screenshots/2.2.0/owner/send-1440.png</td><td>Снимок интерфейса или реестр состояний: send-1440</td></tr>
<tr><td>screenshots/2.2.0/owner/send-390.png</td><td>Снимок интерфейса или реестр состояний: send-390</td></tr>
<tr><td>screenshots/2.2.0/owner/settings-1440.png</td><td>Снимок интерфейса или реестр состояний: settings-1440</td></tr>
<tr><td>screenshots/2.2.0/owner/settings-390.png</td><td>Снимок интерфейса или реестр состояний: settings-390</td></tr>
<tr><td>screenshots/2.2.0/owner/template-1440.png</td><td>Снимок интерфейса или реестр состояний: template-1440</td></tr>
<tr><td>screenshots/2.2.0/owner/template-390.png</td><td>Снимок интерфейса или реестр состояний: template-390</td></tr>
<tr><td>screenshots/2.2.0/owner/tools-1440.png</td><td>Снимок интерфейса или реестр состояний: tools-1440</td></tr>
<tr><td>screenshots/2.2.0/owner/tools-390.png</td><td>Снимок интерфейса или реестр состояний: tools-390</td></tr>
<tr><td>screenshots/2.2.0/preview-mobile.jpg</td><td>Снимок интерфейса или реестр состояний: preview-mobile</td></tr>
<tr><td>screenshots/2.2.0/send-desktop.jpg</td><td>Снимок интерфейса или реестр состояний: send-desktop</td></tr>
<tr><td>screenshots/2.2.0/settings-desktop.jpg</td><td>Снимок интерфейса или реестр состояний: settings-desktop</td></tr>
<tr><td>screenshots/2.2.0/template-desktop.jpg</td><td>Снимок интерфейса или реестр состояний: template-desktop</td></tr>
<tr><td>screenshots/2.2.0/tools-desktop.jpg</td><td>Снимок интерфейса или реестр состояний: tools-desktop</td></tr>
<tr><td>screenshots/2.2.0/tools-mobile.jpg</td><td>Снимок интерфейса или реестр состояний: tools-mobile</td></tr>
<tr><td>templates/email.html</td><td>Ресурс/метаданные email.html · templates</td></tr>
<tr><td>templates/email.txt</td><td>Ресурс/метаданные email.txt · templates</td></tr>
<tr><td>tests/.htaccess</td><td>Правила доступа, окружения или инструментов: tests/.htaccess</td></tr>
<tr><td>tests/README.md</td><td>Обзор продукта, навигация, ключевые функции и получение поставки</td></tr>
<tr><td>tests/documentation.py</td><td>Проверка документации, версий, графики и реестров</td></tr>
<tr><td>tests/installer.py</td><td>HTTP-проверка чистой/учебной установки, API, импорта и копии</td></tr>
<tr><td>tests/run.py</td><td>Последовательный запуск документационных и Linux HTTP-проверок</td></tr>
<tr><td>tools/check_publication.py</td><td>Поиск секретов в истории Git и публикуемых файлах</td></tr>
<tr><td>tools/docs_inventory.py</td><td>Воспроизводимые схемы структуры, каталог и SHA-256 исходников</td></tr>
<tr><td>tools/package.py</td><td>Раздельная упаковка hosting и полного комплекта исходников</td></tr>
<tr><td>unsubscribe.php</td><td>Переход к проверяемому подтверждению отписки</td></tr>
</tbody></table>
