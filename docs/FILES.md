# Структура исходников MailSender

[Индекс](INDEX.md) · [Обзор](../README.md)

181 файлов, 19 каталогов; корень отдельно. Прямые и рекурсивные количества определены по Git и неигнорируемым кандидатам. Рабочие конфигурации, получатели, журналы и архивы поставки не учитываются.

<table width="100%"><thead><tr><th align="left" width="550">Каталог</th><th align="left" width="150">Файлов прямо</th><th align="left" width="150">Подкаталогов прямо</th><th align="left" width="150">Файлов рекурсивно</th></tr></thead><tbody>
<tr><td align="left" valign="top">.</td><td align="right" valign="top">18</td><td align="right" valign="top">12</td><td align="right" valign="top">181</td></tr>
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
<tr><td align="left" valign="top">tools</td><td align="right" valign="top">4</td><td align="right" valign="top">0</td><td align="right" valign="top">4</td></tr>
</tbody></table>

## Полный каталог файлов

<table width="100%"><thead><tr><th align="left" width="330">Путь</th><th align="left" width="670">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">.editorconfig</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: .editorconfig</td></tr>
<tr><td align="left" valign="top" width="33%">.gitattributes</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: .gitattributes</td></tr>
<tr><td align="left" valign="top" width="33%">.github/workflows/documentation.yml</td><td align="left" valign="top" width="67%">Настройка CI: documentation</td></tr>
<tr><td align="left" valign="top" width="33%">.github/workflows/publication.yml</td><td align="left" valign="top" width="67%">Настройка CI: publication</td></tr>
<tr><td align="left" valign="top" width="33%">.gitignore</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: .gitignore</td></tr>
<tr><td align="left" valign="top" width="33%">.htaccess</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: .htaccess</td></tr>
<tr><td align="left" valign="top" width="33%">.user.ini</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: .user.ini</td></tr>
<tr><td align="left" valign="top" width="33%">CHANGELOG.md</td><td align="left" valign="top" width="67%">Подтверждённая история продукта и отдельные редакции документации</td></tr>
<tr><td align="left" valign="top" width="33%">HOSTING-README.md</td><td align="left" valign="top" width="67%">Постоянное руководство: HOSTING-README</td></tr>
<tr><td align="left" valign="top" width="33%">INSTALL.html</td><td align="left" valign="top" width="67%">Ресурс/метаданные INSTALL.html · .</td></tr>
<tr><td align="left" valign="top" width="33%">LICENSE</td><td align="left" valign="top" width="67%">Условия использования собственного кода</td></tr>
<tr><td align="left" valign="top" width="33%">NOTICE</td><td align="left" valign="top" width="67%">Правообладатель, реквизиты WDSR и сведения о разработчике</td></tr>
<tr><td align="left" valign="top" width="33%">README.md</td><td align="left" valign="top" width="67%">Обзор продукта, навигация, ключевые функции и получение поставки</td></tr>
<tr><td align="left" valign="top" width="33%">SECURITY.md</td><td align="left" valign="top" width="67%">Постоянное руководство: SECURITY</td></tr>
<tr><td align="left" valign="top" width="33%">assets/app.js</td><td align="left" valign="top" width="67%">Переключение разделов, управление очередью и AJAX-вызовы MailSender</td></tr>
<tr><td align="left" valign="top" width="33%">assets/attribution.css</td><td align="left" valign="top" width="67%">Оформление защищённого блока правообладателя</td></tr>
<tr><td align="left" valign="top" width="33%">assets/entry.css</td><td align="left" valign="top" width="67%">Оформление страницы входа и публичного обзора</td></tr>
<tr><td align="left" valign="top" width="33%">assets/help.css</td><td align="left" valign="top" width="67%">Оформление автономного пользовательского руководства</td></tr>
<tr><td align="left" valign="top" width="33%">assets/help.js</td><td align="left" valign="top" width="67%">Навигация и поиск в пользовательском руководстве</td></tr>
<tr><td align="left" valign="top" width="33%">assets/installer.css</td><td align="left" valign="top" width="67%">Оформление шагов мастера новой установки</td></tr>
<tr><td align="left" valign="top" width="33%">assets/installer.js</td><td align="left" valign="top" width="67%">Клиентское взаимодействие с формами установщика</td></tr>
<tr><td align="left" valign="top" width="33%">assets/mailsender-logo.svg</td><td align="left" valign="top" width="67%">Графический ресурс mailsender-logo · assets</td></tr>
<tr><td align="left" valign="top" width="33%">assets/public.css</td><td align="left" valign="top" width="67%">Общее оформление публичного входа MailSender</td></tr>
<tr><td align="left" valign="top" width="33%">assets/refinement.css</td><td align="left" valign="top" width="67%">Адаптивная компоновка панели MailSender и состояний форм</td></tr>
<tr><td align="left" valign="top" width="33%">bin/.htaccess</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: bin/.htaccess</td></tr>
<tr><td align="left" valign="top" width="33%">bin/check.php</td><td align="left" valign="top" width="67%">CLI-проверка расширений PHP и подписи атрибуции без рабочих настроек</td></tr>
<tr><td align="left" valign="top" width="33%">config/.htaccess</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: config/.htaccess</td></tr>
<tr><td align="left" valign="top" width="33%">config/README.md</td><td align="left" valign="top" width="67%">Обзор продукта, навигация, ключевые функции и получение поставки</td></tr>
<tr><td align="left" valign="top" width="33%">deploy/.htaccess</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: deploy/.htaccess</td></tr>
<tr><td align="left" valign="top" width="33%">deploy/nginx.conf.example</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: deploy/nginx.conf.example</td></tr>
<tr><td align="left" valign="top" width="33%">docs/API.md</td><td align="left" valign="top" width="67%">Постоянное руководство: API</td></tr>
<tr><td align="left" valign="top" width="33%">docs/DATA.md</td><td align="left" valign="top" width="67%">Файловая модель очереди, состояния, исключений и журналов</td></tr>
<tr><td align="left" valign="top" width="33%">docs/FAQ.md</td><td align="left" valign="top" width="67%">Постоянное руководство: FAQ</td></tr>
<tr><td align="left" valign="top" width="33%">docs/FILES.md</td><td align="left" valign="top" width="67%">Полный каталог исходников и назначение файлов</td></tr>
<tr><td align="left" valign="top" width="33%">docs/FUNCTIONS.md</td><td align="left" valign="top" width="67%">Постоянное руководство: FUNCTIONS</td></tr>
<tr><td align="left" valign="top" width="33%">docs/IMPORT.md</td><td align="left" valign="top" width="67%">Постоянное руководство: IMPORT</td></tr>
<tr><td align="left" valign="top" width="33%">docs/INDEX.md</td><td align="left" valign="top" width="67%">Индекс постоянной документации</td></tr>
<tr><td align="left" valign="top" width="33%">docs/INSTALL.md</td><td align="left" valign="top" width="67%">Первичная установка и безопасное создание владельца</td></tr>
<tr><td align="left" valign="top" width="33%">docs/LOGS.md</td><td align="left" valign="top" width="67%">Постоянное руководство: LOGS</td></tr>
<tr><td align="left" valign="top" width="33%">docs/OPERATE.md</td><td align="left" valign="top" width="67%">Постоянное руководство: OPERATE</td></tr>
<tr><td align="left" valign="top" width="33%">docs/OVERVIEW.md</td><td align="left" valign="top" width="67%">Постоянное руководство: OVERVIEW</td></tr>
<tr><td align="left" valign="top" width="33%">docs/RELEASE-MANIFEST.json</td><td align="left" valign="top" width="67%">Реестр, схема или справочное наполнение: RELEASE-MANIFEST</td></tr>
<tr><td align="left" valign="top" width="33%">docs/ROUTES.md</td><td align="left" valign="top" width="67%">Публичные и служебные маршруты с назначением обработчиков</td></tr>
<tr><td align="left" valign="top" width="33%">docs/SCREENS.json</td><td align="left" valign="top" width="67%">Реестр, схема или справочное наполнение: SCREENS</td></tr>
<tr><td align="left" valign="top" width="33%">docs/SCREENS.md</td><td align="left" valign="top" width="67%">Каталог экранов, ролей, состояний и покрытия снимками</td></tr>
<tr><td align="left" valign="top" width="33%">docs/SECURITY.md</td><td align="left" valign="top" width="67%">Постоянное руководство: SECURITY</td></tr>
<tr><td align="left" valign="top" width="33%">docs/SEND.md</td><td align="left" valign="top" width="67%">Постоянное руководство: SEND</td></tr>
<tr><td align="left" valign="top" width="33%">docs/SETTINGS.md</td><td align="left" valign="top" width="67%">Постоянное руководство: SETTINGS</td></tr>
<tr><td align="left" valign="top" width="33%">docs/START.md</td><td align="left" valign="top" width="67%">Постоянное руководство: START</td></tr>
<tr><td align="left" valign="top" width="33%">docs/SUPPLY.md</td><td align="left" valign="top" width="67%">Постоянное руководство: SUPPLY</td></tr>
<tr><td align="left" valign="top" width="33%">docs/TECHNOLOGIES.md</td><td align="left" valign="top" width="67%">Постоянное руководство: TECHNOLOGIES</td></tr>
<tr><td align="left" valign="top" width="33%">docs/TEMPLATE.md</td><td align="left" valign="top" width="67%">Постоянное руководство: TEMPLATE</td></tr>
<tr><td align="left" valign="top" width="33%">docs/TESTING.md</td><td align="left" valign="top" width="67%">Среды, команды и границы воспроизводимых проверок</td></tr>
<tr><td align="left" valign="top" width="33%">docs/TOOLS.md</td><td align="left" valign="top" width="67%">Служебные инструменты, повторный запуск и восстановление</td></tr>
<tr><td align="left" valign="top" width="33%">docs/UI_MAP.json</td><td align="left" valign="top" width="67%">Реестр, схема или справочное наполнение: UI_MAP</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/data-mobile.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: data-mobile</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/data.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: data</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/01-mobile.svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 📌 Обзор</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/01.svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 📌 Обзор</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/02-mobile.svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 🔑 Демо</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/02.svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 🔑 Демо</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/03-mobile.svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 🛠️ Установка</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/03.svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 🛠️ Установка</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/04-mobile.svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 💻 Экраны</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/04.svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 💻 Экраны</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/05-mobile.svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 🧭 Архитектура</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/05.svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 🧭 Архитектура</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/06-mobile.svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 📂 Структура</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/06.svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 📂 Структура</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/07-mobile.svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 🌐 Публичная часть</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/07.svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 🌐 Публичная часть</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/08-mobile.svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 👥 Кабинеты</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/08.svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 👥 Кабинеты</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/09-mobile.svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 🔐 Управление</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/09.svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 🔐 Управление</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/10-mobile.svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 🔧 Компоненты</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/10.svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 🔧 Компоненты</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/11-mobile.svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 🧰 Технологии</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/11.svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 🧰 Технологии</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/12-mobile.svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 💾 Данные</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/12.svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 💾 Данные</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/13-mobile.svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 🕘 История</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/13.svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 🕘 История</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/14-mobile.svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 📚 Документация</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/menu/14.svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 📚 Документация</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/platform-mobile.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: platform-mobile</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/platform.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: platform</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/server-mobile.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: server-mobile</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/server.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: server</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/structure-mobile.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: structure-mobile</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/structure.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: structure</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/technologies-mobile.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: technologies-mobile</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/technologies.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: technologies</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/technology-logos/LICENSE</td><td align="left" valign="top" width="67%">Условия использования собственного кода</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/technology-logos/SOURCE.json</td><td align="left" valign="top" width="67%">Реестр, схема или справочное наполнение: SOURCE</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/technology-logos/apache.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: apache</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/technology-logos/css3.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: css3</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/technology-logos/git.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: git</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/technology-logos/github.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: github</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/technology-logos/githubactions.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: githubactions</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/technology-logos/html5.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: html5</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/technology-logos/javascript.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: javascript</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/technology-logos/linux.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: linux</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/technology-logos/nginx.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: nginx</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/technology-logos/nodejs.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: nodejs</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/technology-logos/php.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: php</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/technology-logos/python.svg</td><td align="left" valign="top" width="67%">Схема продукта/структуры/данных: python</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/wdsr/LICENSE-CC0.txt</td><td align="left" valign="top" width="67%">Фирменная кнопка или источник WDSR: LICENSE-CC0</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/wdsr/SOURCES.json</td><td align="left" valign="top" width="67%">Источники и лицензии графических ресурсов</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/wdsr/dzen.svg</td><td align="left" valign="top" width="67%">Фирменная кнопка или источник WDSR: dzen</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/wdsr/max.svg</td><td align="left" valign="top" width="67%">Фирменная кнопка или источник WDSR: max</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/wdsr/rutube.svg</td><td align="left" valign="top" width="67%">Фирменная кнопка или источник WDSR: rutube</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/wdsr/telegram.svg</td><td align="left" valign="top" width="67%">Фирменная кнопка или источник WDSR: telegram</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/wdsr/vk.svg</td><td align="left" valign="top" width="67%">Фирменная кнопка или источник WDSR: vk</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/wdsr/x.svg</td><td align="left" valign="top" width="67%">Фирменная кнопка или источник WDSR: x</td></tr>
<tr><td align="left" valign="top" width="33%">docs/assets/wdsr/youtube.svg</td><td align="left" valign="top" width="67%">Фирменная кнопка или источник WDSR: youtube</td></tr>
<tr><td align="left" valign="top" width="33%">download-release.php</td><td align="left" valign="top" width="67%">Выдача разрешённого архива опубликованного выпуска</td></tr>
<tr><td align="left" valign="top" width="33%">help.html</td><td align="left" valign="top" width="67%">Ресурс/метаданные help.html · .</td></tr>
<tr><td align="left" valign="top" width="33%">includes/.htaccess</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: includes/.htaccess</td></tr>
<tr><td align="left" valign="top" width="33%">includes/attribution.php</td><td align="left" valign="top" width="67%">Проверка подписи защищённых файлов и вывод атрибуции WDSR</td></tr>
<tr><td align="left" valign="top" width="33%">includes/configuration.php</td><td align="left" valign="top" width="67%">Загрузка приватной конфигурации и выбор режима чтения</td></tr>
<tr><td align="left" valign="top" width="33%">includes/demo-data.php</td><td align="left" valign="top" width="67%">Воспроизводимое учебное наполнение собственной установки</td></tr>
<tr><td align="left" valign="top" width="33%">includes/engine.php</td><td align="left" valign="top" width="67%">Файловое хранилище, импорт, очередь, лимиты и HTTP API провайдера</td></tr>
<tr><td align="left" valign="top" width="33%">includes/entry.php</td><td align="left" valign="top" width="67%">Страница входа владельца и входа в публичный обзор</td></tr>
<tr><td align="left" valign="top" width="33%">includes/installer-view.php</td><td align="left" valign="top" width="67%">HTML-формы последовательных шагов мастера MailSender</td></tr>
<tr><td align="left" valign="top" width="33%">includes/installer.php</td><td align="left" valign="top" width="67%">Проверка окружения, приватной папки и создание владельца</td></tr>
<tr><td align="left" valign="top" width="33%">includes/page.php</td><td align="left" valign="top" width="67%">Панель отправки, импорта, настроек, письма, журнала и инструментов</td></tr>
<tr><td align="left" valign="top" width="33%">includes/public-demo.php</td><td align="left" valign="top" width="67%">Публичный просмотр учебных данных с серверным запретом изменений</td></tr>
<tr><td align="left" valign="top" width="33%">index.php</td><td align="left" valign="top" width="67%">HTTP-точка входа: сессия владельца, CSRF, API панели и экспорт</td></tr>
<tr><td align="left" valign="top" width="33%">install.php</td><td align="left" valign="top" width="67%">Публичная точка входа в мастер только новой установки</td></tr>
<tr><td align="left" valign="top" width="33%">resources/.htaccess</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: resources/.htaccess</td></tr>
<tr><td align="left" valign="top" width="33%">resources/attribution-public.pem</td><td align="left" valign="top" width="67%">Ресурс/метаданные attribution-public.pem · resources</td></tr>
<tr><td align="left" valign="top" width="33%">resources/attribution.json</td><td align="left" valign="top" width="67%">Реестр, схема или справочное наполнение: attribution</td></tr>
<tr><td align="left" valign="top" width="33%">resources/attribution.sig</td><td align="left" valign="top" width="67%">Ресурс/метаданные attribution.sig · resources</td></tr>
<tr><td align="left" valign="top" width="33%">robots.txt</td><td align="left" valign="top" width="67%">Ресурс/метаданные robots.txt · .</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/entry-desktop.jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: entry-desktop</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/entry-mobile.jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: entry-mobile</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/import-desktop.jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: import-desktop</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/install-owner.jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: install-owner</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/install-requirements.jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: install-requirements</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/install-settings.jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: install-settings</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/install-welcome.jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: install-welcome</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/logs-desktop.jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: logs-desktop</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/confirm-cursor.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: confirm-cursor</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/confirm-domain.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: confirm-domain</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/confirm-redistribute.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: confirm-redistribute</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/empty-queue.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: empty-queue</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/import-1440.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: import-1440</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/import-390.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: import-390</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/login-desktop.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: login-desktop</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/login-error.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: login-error</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/logs-1440.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: logs-1440</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/logs-390.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: logs-390</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/preview-desktop.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: preview-desktop</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/preview-mobile.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: preview-mobile</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/send-1440.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: send-1440</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/send-390.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: send-390</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/settings-1440.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: settings-1440</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/settings-390.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: settings-390</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/template-1440.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: template-1440</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/template-390.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: template-390</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/tools-1440.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: tools-1440</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/owner/tools-390.png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: tools-390</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/preview-mobile.jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: preview-mobile</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/send-desktop.jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: send-desktop</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/settings-desktop.jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: settings-desktop</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/template-desktop.jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: template-desktop</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/tools-desktop.jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: tools-desktop</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/2.2.0/tools-mobile.jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: tools-mobile</td></tr>
<tr><td align="left" valign="top" width="33%">templates/email.html</td><td align="left" valign="top" width="67%">Ресурс/метаданные email.html · templates</td></tr>
<tr><td align="left" valign="top" width="33%">templates/email.txt</td><td align="left" valign="top" width="67%">Ресурс/метаданные email.txt · templates</td></tr>
<tr><td align="left" valign="top" width="33%">tests/.htaccess</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: tests/.htaccess</td></tr>
<tr><td align="left" valign="top" width="33%">tests/README.md</td><td align="left" valign="top" width="67%">Обзор продукта, навигация, ключевые функции и получение поставки</td></tr>
<tr><td align="left" valign="top" width="33%">tests/documentation.py</td><td align="left" valign="top" width="67%">Проверка документации, версий, графики и реестров</td></tr>
<tr><td align="left" valign="top" width="33%">tests/installer.py</td><td align="left" valign="top" width="67%">HTTP-проверка чистой/учебной установки, API, импорта и копии</td></tr>
<tr><td align="left" valign="top" width="33%">tests/run.py</td><td align="left" valign="top" width="67%">Последовательный запуск документационных и Linux HTTP-проверок</td></tr>
<tr><td align="left" valign="top" width="33%">tools/check_publication.py</td><td align="left" valign="top" width="67%">Поиск секретов в истории Git и публикуемых файлах</td></tr>
<tr><td align="left" valign="top" width="33%">tools/docs_inventory.py</td><td align="left" valign="top" width="67%">Воспроизводимые схемы структуры, каталог и SHA-256 исходников</td></tr>
<tr><td align="left" valign="top" width="33%">tools/package.py</td><td align="left" valign="top" width="67%">Раздельная упаковка hosting и полного комплекта исходников</td></tr>
<tr><td align="left" valign="top" width="33%">tools/reference_tables.py</td><td align="left" valign="top" width="67%">Ресурс/метаданные reference_tables.py · tools</td></tr>
<tr><td align="left" valign="top" width="33%">unsubscribe.php</td><td align="left" valign="top" width="67%">Переход к проверяемому подтверждению отписки</td></tr>
</tbody></table>
