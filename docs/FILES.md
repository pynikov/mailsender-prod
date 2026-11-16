# Структура исходников MailSender

[Индекс](INDEX.md) · [Обзор](../README.md)

180 файлов, 19 каталогов; корень отдельно. Прямые и рекурсивные количества определены по Git и неигнорируемым кандидатам. Рабочие конфигурации, получатели, журналы и архивы поставки не учитываются.

<table width="100%"><thead><tr><th align="left" width="550">Каталог</th><th align="left" width="150">Файлов прямо</th><th align="left" width="150">Подкаталогов прямо</th><th align="left" width="150">Файлов рекурсивно</th></tr></thead><tbody>
<tr><td align="left" valign="top">.</td><td align="right" valign="top">18</td><td align="right" valign="top">12</td><td align="right" valign="top">180</td></tr>
<tr><td align="left" valign="top">.github</td><td align="right" valign="top">0</td><td align="right" valign="top">1</td><td align="right" valign="top">2</td></tr>
<tr><td align="left" valign="top">.github/workflows</td><td align="right" valign="top">2</td><td align="right" valign="top">0</td><td align="right" valign="top">2</td></tr>
<tr><td align="left" valign="top">assets</td><td align="right" valign="top">10</td><td align="right" valign="top">0</td><td align="right" valign="top">10</td></tr>
<tr><td align="left" valign="top">bin</td><td align="right" valign="top">2</td><td align="right" valign="top">0</td><td align="right" valign="top">2</td></tr>
<tr><td align="left" valign="top">config</td><td align="right" valign="top">2</td><td align="right" valign="top">0</td><td align="right" valign="top">2</td></tr>
<tr><td align="left" valign="top">deploy</td><td align="right" valign="top">2</td><td align="right" valign="top">0</td><td align="right" valign="top">2</td></tr>
<tr><td align="left" valign="top">docs</td><td align="right" valign="top">25</td><td align="right" valign="top">1</td><td align="right" valign="top">86</td></tr>
<tr><td align="left" valign="top">docs/assets</td><td align="right" valign="top">10</td><td align="right" valign="top">3</td><td align="right" valign="top">61</td></tr>
<tr><td align="left" valign="top">docs/assets/menu</td><td align="right" valign="top">28</td><td align="right" valign="top">0</td><td align="right" valign="top">28</td></tr>
<tr><td align="left" valign="top">docs/assets/technology-logos</td><td align="right" valign="top">14</td><td align="right" valign="top">0</td><td align="right" valign="top">14</td></tr>
<tr><td align="left" valign="top">docs/assets/wdsr</td><td align="right" valign="top">9</td><td align="right" valign="top">0</td><td align="right" valign="top">9</td></tr>
<tr><td align="left" valign="top">includes</td><td align="right" valign="top">10</td><td align="right" valign="top">0</td><td align="right" valign="top">10</td></tr>
<tr><td align="left" valign="top">resources</td><td align="right" valign="top">4</td><td align="right" valign="top">0</td><td align="right" valign="top">4</td></tr>
<tr><td align="left" valign="top">screenshots</td><td align="right" valign="top">0</td><td align="right" valign="top">1</td><td align="right" valign="top">34</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0</td><td align="right" valign="top">14</td><td align="right" valign="top">1</td><td align="right" valign="top">34</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner</td><td align="right" valign="top">20</td><td align="right" valign="top">0</td><td align="right" valign="top">20</td></tr>
<tr><td align="left" valign="top">templates</td><td align="right" valign="top">2</td><td align="right" valign="top">0</td><td align="right" valign="top">2</td></tr>
<tr><td align="left" valign="top">tests</td><td align="right" valign="top">5</td><td align="right" valign="top">0</td><td align="right" valign="top">5</td></tr>
<tr><td align="left" valign="top">tools</td><td align="right" valign="top">3</td><td align="right" valign="top">0</td><td align="right" valign="top">3</td></tr>
</tbody></table>

## Полный каталог файлов

<table width="100%"><thead><tr><th align="left" width="330">Путь</th><th align="left" width="670">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top">.editorconfig</td><td align="left" valign="top">Правила доступа, окружения или инструментов: .editorconfig</td></tr>
<tr><td align="left" valign="top">.gitattributes</td><td align="left" valign="top">Правила доступа, окружения или инструментов: .gitattributes</td></tr>
<tr><td align="left" valign="top">.github/workflows/documentation.yml</td><td align="left" valign="top">Настройка CI: documentation</td></tr>
<tr><td align="left" valign="top">.github/workflows/publication.yml</td><td align="left" valign="top">Настройка CI: publication</td></tr>
<tr><td align="left" valign="top">.gitignore</td><td align="left" valign="top">Правила доступа, окружения или инструментов: .gitignore</td></tr>
<tr><td align="left" valign="top">.htaccess</td><td align="left" valign="top">Правила доступа, окружения или инструментов: .htaccess</td></tr>
<tr><td align="left" valign="top">.user.ini</td><td align="left" valign="top">Правила доступа, окружения или инструментов: .user.ini</td></tr>
<tr><td align="left" valign="top">CHANGELOG.md</td><td align="left" valign="top">Подтверждённая история продукта и отдельные редакции документации</td></tr>
<tr><td align="left" valign="top">HOSTING-README.md</td><td align="left" valign="top">Постоянное руководство: HOSTING-README</td></tr>
<tr><td align="left" valign="top">INSTALL.html</td><td align="left" valign="top">Ресурс/метаданные INSTALL.html · .</td></tr>
<tr><td align="left" valign="top">LICENSE</td><td align="left" valign="top">Условия использования собственного кода</td></tr>
<tr><td align="left" valign="top">NOTICE</td><td align="left" valign="top">Правообладатель, реквизиты WDSR и сведения о разработчике</td></tr>
<tr><td align="left" valign="top">README.md</td><td align="left" valign="top">Обзор продукта, навигация, ключевые функции и получение поставки</td></tr>
<tr><td align="left" valign="top">SECURITY.md</td><td align="left" valign="top">Постоянное руководство: SECURITY</td></tr>
<tr><td align="left" valign="top">assets/app.js</td><td align="left" valign="top">Переключение разделов, управление очередью и AJAX-вызовы MailSender</td></tr>
<tr><td align="left" valign="top">assets/attribution.css</td><td align="left" valign="top">Оформление защищённого блока правообладателя</td></tr>
<tr><td align="left" valign="top">assets/entry.css</td><td align="left" valign="top">Оформление страницы входа и публичного обзора</td></tr>
<tr><td align="left" valign="top">assets/help.css</td><td align="left" valign="top">Оформление автономного пользовательского руководства</td></tr>
<tr><td align="left" valign="top">assets/help.js</td><td align="left" valign="top">Навигация и поиск в пользовательском руководстве</td></tr>
<tr><td align="left" valign="top">assets/installer.css</td><td align="left" valign="top">Оформление шагов мастера новой установки</td></tr>
<tr><td align="left" valign="top">assets/installer.js</td><td align="left" valign="top">Клиентское взаимодействие с формами установщика</td></tr>
<tr><td align="left" valign="top">assets/mailsender-logo.svg</td><td align="left" valign="top">Графический ресурс mailsender-logo · assets</td></tr>
<tr><td align="left" valign="top">assets/public.css</td><td align="left" valign="top">Общее оформление публичного входа MailSender</td></tr>
<tr><td align="left" valign="top">assets/refinement.css</td><td align="left" valign="top">Адаптивная компоновка панели MailSender и состояний форм</td></tr>
<tr><td align="left" valign="top">bin/.htaccess</td><td align="left" valign="top">Правила доступа, окружения или инструментов: bin/.htaccess</td></tr>
<tr><td align="left" valign="top">bin/check.php</td><td align="left" valign="top">CLI-проверка расширений PHP и подписи атрибуции без рабочих настроек</td></tr>
<tr><td align="left" valign="top">config/.htaccess</td><td align="left" valign="top">Правила доступа, окружения или инструментов: config/.htaccess</td></tr>
<tr><td align="left" valign="top">config/README.md</td><td align="left" valign="top">Обзор продукта, навигация, ключевые функции и получение поставки</td></tr>
<tr><td align="left" valign="top">deploy/.htaccess</td><td align="left" valign="top">Правила доступа, окружения или инструментов: deploy/.htaccess</td></tr>
<tr><td align="left" valign="top">deploy/nginx.conf.example</td><td align="left" valign="top">Правила доступа, окружения или инструментов: deploy/nginx.conf.example</td></tr>
<tr><td align="left" valign="top">docs/API.md</td><td align="left" valign="top">Постоянное руководство: API</td></tr>
<tr><td align="left" valign="top">docs/DATA.md</td><td align="left" valign="top">Файловая модель очереди, состояния, исключений и журналов</td></tr>
<tr><td align="left" valign="top">docs/FAQ.md</td><td align="left" valign="top">Постоянное руководство: FAQ</td></tr>
<tr><td align="left" valign="top">docs/FILES.md</td><td align="left" valign="top">Полный каталог исходников и назначение файлов</td></tr>
<tr><td align="left" valign="top">docs/FUNCTIONS.md</td><td align="left" valign="top">Постоянное руководство: FUNCTIONS</td></tr>
<tr><td align="left" valign="top">docs/IMPORT.md</td><td align="left" valign="top">Постоянное руководство: IMPORT</td></tr>
<tr><td align="left" valign="top">docs/INDEX.md</td><td align="left" valign="top">Индекс постоянной документации</td></tr>
<tr><td align="left" valign="top">docs/INSTALL.md</td><td align="left" valign="top">Первичная установка и безопасное создание владельца</td></tr>
<tr><td align="left" valign="top">docs/LOGS.md</td><td align="left" valign="top">Постоянное руководство: LOGS</td></tr>
<tr><td align="left" valign="top">docs/OPERATE.md</td><td align="left" valign="top">Постоянное руководство: OPERATE</td></tr>
<tr><td align="left" valign="top">docs/OVERVIEW.md</td><td align="left" valign="top">Постоянное руководство: OVERVIEW</td></tr>
<tr><td align="left" valign="top">docs/RELEASE-MANIFEST.json</td><td align="left" valign="top">Реестр, схема или справочное наполнение: RELEASE-MANIFEST</td></tr>
<tr><td align="left" valign="top">docs/ROUTES.md</td><td align="left" valign="top">Публичные и служебные маршруты с назначением обработчиков</td></tr>
<tr><td align="left" valign="top">docs/SCREENS.json</td><td align="left" valign="top">Реестр, схема или справочное наполнение: SCREENS</td></tr>
<tr><td align="left" valign="top">docs/SCREENS.md</td><td align="left" valign="top">Каталог экранов, ролей, состояний и покрытия снимками</td></tr>
<tr><td align="left" valign="top">docs/SECURITY.md</td><td align="left" valign="top">Постоянное руководство: SECURITY</td></tr>
<tr><td align="left" valign="top">docs/SEND.md</td><td align="left" valign="top">Постоянное руководство: SEND</td></tr>
<tr><td align="left" valign="top">docs/SETTINGS.md</td><td align="left" valign="top">Постоянное руководство: SETTINGS</td></tr>
<tr><td align="left" valign="top">docs/START.md</td><td align="left" valign="top">Постоянное руководство: START</td></tr>
<tr><td align="left" valign="top">docs/SUPPLY.md</td><td align="left" valign="top">Постоянное руководство: SUPPLY</td></tr>
<tr><td align="left" valign="top">docs/TECHNOLOGIES.md</td><td align="left" valign="top">Постоянное руководство: TECHNOLOGIES</td></tr>
<tr><td align="left" valign="top">docs/TEMPLATE.md</td><td align="left" valign="top">Постоянное руководство: TEMPLATE</td></tr>
<tr><td align="left" valign="top">docs/TESTING.md</td><td align="left" valign="top">Среды, команды и границы воспроизводимых проверок</td></tr>
<tr><td align="left" valign="top">docs/TOOLS.md</td><td align="left" valign="top">Служебные инструменты, повторный запуск и восстановление</td></tr>
<tr><td align="left" valign="top">docs/UI_MAP.json</td><td align="left" valign="top">Реестр, схема или справочное наполнение: UI_MAP</td></tr>
<tr><td align="left" valign="top">docs/assets/data-mobile.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: data-mobile</td></tr>
<tr><td align="left" valign="top">docs/assets/data.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: data</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/01-mobile.svg</td><td align="left" valign="top">Мобильная графическая кнопка: 📌 Обзор</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/01.svg</td><td align="left" valign="top">Графическая кнопка: 📌 Обзор</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/02-mobile.svg</td><td align="left" valign="top">Мобильная графическая кнопка: 🔑 Демо</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/02.svg</td><td align="left" valign="top">Графическая кнопка: 🔑 Демо</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/03-mobile.svg</td><td align="left" valign="top">Мобильная графическая кнопка: 🛠️ Установка</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/03.svg</td><td align="left" valign="top">Графическая кнопка: 🛠️ Установка</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/04-mobile.svg</td><td align="left" valign="top">Мобильная графическая кнопка: 💻 Экраны</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/04.svg</td><td align="left" valign="top">Графическая кнопка: 💻 Экраны</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/05-mobile.svg</td><td align="left" valign="top">Мобильная графическая кнопка: 🧭 Архитектура</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/05.svg</td><td align="left" valign="top">Графическая кнопка: 🧭 Архитектура</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/06-mobile.svg</td><td align="left" valign="top">Мобильная графическая кнопка: 📂 Структура</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/06.svg</td><td align="left" valign="top">Графическая кнопка: 📂 Структура</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/07-mobile.svg</td><td align="left" valign="top">Мобильная графическая кнопка: 🌐 Публичная часть</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/07.svg</td><td align="left" valign="top">Графическая кнопка: 🌐 Публичная часть</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/08-mobile.svg</td><td align="left" valign="top">Мобильная графическая кнопка: 👥 Кабинеты</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/08.svg</td><td align="left" valign="top">Графическая кнопка: 👥 Кабинеты</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/09-mobile.svg</td><td align="left" valign="top">Мобильная графическая кнопка: 🔐 Управление</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/09.svg</td><td align="left" valign="top">Графическая кнопка: 🔐 Управление</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/10-mobile.svg</td><td align="left" valign="top">Мобильная графическая кнопка: 🔧 Компоненты</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/10.svg</td><td align="left" valign="top">Графическая кнопка: 🔧 Компоненты</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/11-mobile.svg</td><td align="left" valign="top">Мобильная графическая кнопка: 🧰 Технологии</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/11.svg</td><td align="left" valign="top">Графическая кнопка: 🧰 Технологии</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/12-mobile.svg</td><td align="left" valign="top">Мобильная графическая кнопка: 💾 Данные</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/12.svg</td><td align="left" valign="top">Графическая кнопка: 💾 Данные</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/13-mobile.svg</td><td align="left" valign="top">Мобильная графическая кнопка: 🕘 История</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/13.svg</td><td align="left" valign="top">Графическая кнопка: 🕘 История</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/14-mobile.svg</td><td align="left" valign="top">Мобильная графическая кнопка: 📚 Документация</td></tr>
<tr><td align="left" valign="top">docs/assets/menu/14.svg</td><td align="left" valign="top">Графическая кнопка: 📚 Документация</td></tr>
<tr><td align="left" valign="top">docs/assets/platform-mobile.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: platform-mobile</td></tr>
<tr><td align="left" valign="top">docs/assets/platform.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: platform</td></tr>
<tr><td align="left" valign="top">docs/assets/server-mobile.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: server-mobile</td></tr>
<tr><td align="left" valign="top">docs/assets/server.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: server</td></tr>
<tr><td align="left" valign="top">docs/assets/structure-mobile.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: structure-mobile</td></tr>
<tr><td align="left" valign="top">docs/assets/structure.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: structure</td></tr>
<tr><td align="left" valign="top">docs/assets/technologies-mobile.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: technologies-mobile</td></tr>
<tr><td align="left" valign="top">docs/assets/technologies.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: technologies</td></tr>
<tr><td align="left" valign="top">docs/assets/technology-logos/LICENSE</td><td align="left" valign="top">Условия использования собственного кода</td></tr>
<tr><td align="left" valign="top">docs/assets/technology-logos/SOURCE.json</td><td align="left" valign="top">Реестр, схема или справочное наполнение: SOURCE</td></tr>
<tr><td align="left" valign="top">docs/assets/technology-logos/apache.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: apache</td></tr>
<tr><td align="left" valign="top">docs/assets/technology-logos/css3.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: css3</td></tr>
<tr><td align="left" valign="top">docs/assets/technology-logos/git.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: git</td></tr>
<tr><td align="left" valign="top">docs/assets/technology-logos/github.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: github</td></tr>
<tr><td align="left" valign="top">docs/assets/technology-logos/githubactions.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: githubactions</td></tr>
<tr><td align="left" valign="top">docs/assets/technology-logos/html5.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: html5</td></tr>
<tr><td align="left" valign="top">docs/assets/technology-logos/javascript.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: javascript</td></tr>
<tr><td align="left" valign="top">docs/assets/technology-logos/linux.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: linux</td></tr>
<tr><td align="left" valign="top">docs/assets/technology-logos/nginx.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: nginx</td></tr>
<tr><td align="left" valign="top">docs/assets/technology-logos/nodejs.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: nodejs</td></tr>
<tr><td align="left" valign="top">docs/assets/technology-logos/php.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: php</td></tr>
<tr><td align="left" valign="top">docs/assets/technology-logos/python.svg</td><td align="left" valign="top">Схема продукта/структуры/данных: python</td></tr>
<tr><td align="left" valign="top">docs/assets/wdsr/LICENSE-CC0.txt</td><td align="left" valign="top">Фирменная кнопка или источник WDSR: LICENSE-CC0</td></tr>
<tr><td align="left" valign="top">docs/assets/wdsr/SOURCES.json</td><td align="left" valign="top">Источники и лицензии графических ресурсов</td></tr>
<tr><td align="left" valign="top">docs/assets/wdsr/dzen.svg</td><td align="left" valign="top">Фирменная кнопка или источник WDSR: dzen</td></tr>
<tr><td align="left" valign="top">docs/assets/wdsr/max.svg</td><td align="left" valign="top">Фирменная кнопка или источник WDSR: max</td></tr>
<tr><td align="left" valign="top">docs/assets/wdsr/rutube.svg</td><td align="left" valign="top">Фирменная кнопка или источник WDSR: rutube</td></tr>
<tr><td align="left" valign="top">docs/assets/wdsr/telegram.svg</td><td align="left" valign="top">Фирменная кнопка или источник WDSR: telegram</td></tr>
<tr><td align="left" valign="top">docs/assets/wdsr/vk.svg</td><td align="left" valign="top">Фирменная кнопка или источник WDSR: vk</td></tr>
<tr><td align="left" valign="top">docs/assets/wdsr/x.svg</td><td align="left" valign="top">Фирменная кнопка или источник WDSR: x</td></tr>
<tr><td align="left" valign="top">docs/assets/wdsr/youtube.svg</td><td align="left" valign="top">Фирменная кнопка или источник WDSR: youtube</td></tr>
<tr><td align="left" valign="top">download-release.php</td><td align="left" valign="top">Выдача разрешённого архива опубликованного выпуска</td></tr>
<tr><td align="left" valign="top">help.html</td><td align="left" valign="top">Ресурс/метаданные help.html · .</td></tr>
<tr><td align="left" valign="top">includes/.htaccess</td><td align="left" valign="top">Правила доступа, окружения или инструментов: includes/.htaccess</td></tr>
<tr><td align="left" valign="top">includes/attribution.php</td><td align="left" valign="top">Проверка подписи защищённых файлов и вывод атрибуции WDSR</td></tr>
<tr><td align="left" valign="top">includes/configuration.php</td><td align="left" valign="top">Загрузка приватной конфигурации и выбор режима чтения</td></tr>
<tr><td align="left" valign="top">includes/demo-data.php</td><td align="left" valign="top">Воспроизводимое учебное наполнение собственной установки</td></tr>
<tr><td align="left" valign="top">includes/engine.php</td><td align="left" valign="top">Файловое хранилище, импорт, очередь, лимиты и HTTP API провайдера</td></tr>
<tr><td align="left" valign="top">includes/entry.php</td><td align="left" valign="top">Страница входа владельца и входа в публичный обзор</td></tr>
<tr><td align="left" valign="top">includes/installer-view.php</td><td align="left" valign="top">HTML-формы последовательных шагов мастера MailSender</td></tr>
<tr><td align="left" valign="top">includes/installer.php</td><td align="left" valign="top">Проверка окружения, приватной папки и создание владельца</td></tr>
<tr><td align="left" valign="top">includes/page.php</td><td align="left" valign="top">Панель отправки, импорта, настроек, письма, журнала и инструментов</td></tr>
<tr><td align="left" valign="top">includes/public-demo.php</td><td align="left" valign="top">Публичный просмотр учебных данных с серверным запретом изменений</td></tr>
<tr><td align="left" valign="top">index.php</td><td align="left" valign="top">HTTP-точка входа: сессия владельца, CSRF, API панели и экспорт</td></tr>
<tr><td align="left" valign="top">install.php</td><td align="left" valign="top">Публичная точка входа в мастер только новой установки</td></tr>
<tr><td align="left" valign="top">resources/.htaccess</td><td align="left" valign="top">Правила доступа, окружения или инструментов: resources/.htaccess</td></tr>
<tr><td align="left" valign="top">resources/attribution-public.pem</td><td align="left" valign="top">Ресурс/метаданные attribution-public.pem · resources</td></tr>
<tr><td align="left" valign="top">resources/attribution.json</td><td align="left" valign="top">Реестр, схема или справочное наполнение: attribution</td></tr>
<tr><td align="left" valign="top">resources/attribution.sig</td><td align="left" valign="top">Ресурс/метаданные attribution.sig · resources</td></tr>
<tr><td align="left" valign="top">robots.txt</td><td align="left" valign="top">Ресурс/метаданные robots.txt · .</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/entry-desktop.jpg</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: entry-desktop</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/entry-mobile.jpg</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: entry-mobile</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/import-desktop.jpg</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: import-desktop</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/install-owner.jpg</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: install-owner</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/install-requirements.jpg</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: install-requirements</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/install-settings.jpg</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: install-settings</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/install-welcome.jpg</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: install-welcome</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/logs-desktop.jpg</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: logs-desktop</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/confirm-cursor.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: confirm-cursor</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/confirm-domain.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: confirm-domain</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/confirm-redistribute.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: confirm-redistribute</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/empty-queue.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: empty-queue</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/import-1440.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: import-1440</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/import-390.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: import-390</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/login-desktop.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: login-desktop</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/login-error.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: login-error</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/logs-1440.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: logs-1440</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/logs-390.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: logs-390</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/preview-desktop.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: preview-desktop</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/preview-mobile.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: preview-mobile</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/send-1440.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: send-1440</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/send-390.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: send-390</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/settings-1440.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: settings-1440</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/settings-390.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: settings-390</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/template-1440.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: template-1440</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/template-390.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: template-390</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/tools-1440.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: tools-1440</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/owner/tools-390.png</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: tools-390</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/preview-mobile.jpg</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: preview-mobile</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/send-desktop.jpg</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: send-desktop</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/settings-desktop.jpg</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: settings-desktop</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/template-desktop.jpg</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: template-desktop</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/tools-desktop.jpg</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: tools-desktop</td></tr>
<tr><td align="left" valign="top">screenshots/2.2.0/tools-mobile.jpg</td><td align="left" valign="top">Снимок интерфейса или реестр состояний: tools-mobile</td></tr>
<tr><td align="left" valign="top">templates/email.html</td><td align="left" valign="top">Ресурс/метаданные email.html · templates</td></tr>
<tr><td align="left" valign="top">templates/email.txt</td><td align="left" valign="top">Ресурс/метаданные email.txt · templates</td></tr>
<tr><td align="left" valign="top">tests/.htaccess</td><td align="left" valign="top">Правила доступа, окружения или инструментов: tests/.htaccess</td></tr>
<tr><td align="left" valign="top">tests/README.md</td><td align="left" valign="top">Обзор продукта, навигация, ключевые функции и получение поставки</td></tr>
<tr><td align="left" valign="top">tests/documentation.py</td><td align="left" valign="top">Проверка документации, версий, графики и реестров</td></tr>
<tr><td align="left" valign="top">tests/installer.py</td><td align="left" valign="top">HTTP-проверка чистой/учебной установки, API, импорта и копии</td></tr>
<tr><td align="left" valign="top">tests/run.py</td><td align="left" valign="top">Последовательный запуск документационных и Linux HTTP-проверок</td></tr>
<tr><td align="left" valign="top">tools/check_publication.py</td><td align="left" valign="top">Поиск секретов в истории Git и публикуемых файлах</td></tr>
<tr><td align="left" valign="top">tools/docs_inventory.py</td><td align="left" valign="top">Воспроизводимые схемы структуры, каталог и SHA-256 исходников</td></tr>
<tr><td align="left" valign="top">tools/package.py</td><td align="left" valign="top">Раздельная упаковка hosting и полного комплекта исходников</td></tr>
<tr><td align="left" valign="top">unsubscribe.php</td><td align="left" valign="top">Переход к проверяемому подтверждению отписки</td></tr>
</tbody></table>
