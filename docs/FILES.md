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
<tr><td align="left" valign="top" width="33%">.<wbr>editorconfig</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: .<wbr>editorconfig</td></tr>
<tr><td align="left" valign="top" width="33%">.<wbr>gitattributes</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: .<wbr>gitattributes</td></tr>
<tr><td align="left" valign="top" width="33%">.<wbr>github/<wbr>workflows/<wbr>documentation.<wbr>yml</td><td align="left" valign="top" width="67%">Настройка CI: documentation</td></tr>
<tr><td align="left" valign="top" width="33%">.<wbr>github/<wbr>workflows/<wbr>publication.<wbr>yml</td><td align="left" valign="top" width="67%">Настройка CI: publication</td></tr>
<tr><td align="left" valign="top" width="33%">.gitignore</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: .gitignore</td></tr>
<tr><td align="left" valign="top" width="33%">.htaccess</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: .htaccess</td></tr>
<tr><td align="left" valign="top" width="33%">.user.ini</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: .user.ini</td></tr>
<tr><td align="left" valign="top" width="33%">CHANGELOG.md</td><td align="left" valign="top" width="67%">Подтверждённая история продукта и отдельные редакции документации</td></tr>
<tr><td align="left" valign="top" width="33%">HOSTING-<wbr>README.<wbr>md</td><td align="left" valign="top" width="67%">Постоянное руководство: HOSTING-<wbr>README</td></tr>
<tr><td align="left" valign="top" width="33%">INSTALL.html</td><td align="left" valign="top" width="67%">Ресурс/<wbr>метаданные INSTALL.html · .</td></tr>
<tr><td align="left" valign="top" width="33%">LICENSE</td><td align="left" valign="top" width="67%">Условия использования собственного кода</td></tr>
<tr><td align="left" valign="top" width="33%">NOTICE</td><td align="left" valign="top" width="67%">Правообладатель, реквизиты WDSR и сведения о разработчике</td></tr>
<tr><td align="left" valign="top" width="33%">README.md</td><td align="left" valign="top" width="67%">Обзор продукта, навигация, ключевые функции и получение поставки</td></tr>
<tr><td align="left" valign="top" width="33%">SECURITY.md</td><td align="left" valign="top" width="67%">Постоянное руководство: SECURITY</td></tr>
<tr><td align="left" valign="top" width="33%">assets/<wbr>app.<wbr>js</td><td align="left" valign="top" width="67%">Переключение разделов, управление очередью и AJAX-вызовы MailSender</td></tr>
<tr><td align="left" valign="top" width="33%">assets/<wbr>attribution.<wbr>css</td><td align="left" valign="top" width="67%">Оформление защищённого блока правообладателя</td></tr>
<tr><td align="left" valign="top" width="33%">assets/<wbr>entry.<wbr>css</td><td align="left" valign="top" width="67%">Оформление страницы входа и публичного обзора</td></tr>
<tr><td align="left" valign="top" width="33%">assets/<wbr>help.<wbr>css</td><td align="left" valign="top" width="67%">Оформление автономного пользовательского руководства</td></tr>
<tr><td align="left" valign="top" width="33%">assets/<wbr>help.<wbr>js</td><td align="left" valign="top" width="67%">Навигация и поиск в пользовательском руководстве</td></tr>
<tr><td align="left" valign="top" width="33%">assets/<wbr>installer.<wbr>css</td><td align="left" valign="top" width="67%">Оформление шагов мастера новой установки</td></tr>
<tr><td align="left" valign="top" width="33%">assets/<wbr>installer.<wbr>js</td><td align="left" valign="top" width="67%">Клиентское взаимодействие с формами установщика</td></tr>
<tr><td align="left" valign="top" width="33%">assets/<wbr>mailsender-<wbr>logo.<wbr>svg</td><td align="left" valign="top" width="67%">Графический ресурс mailsender-<wbr>logo · assets</td></tr>
<tr><td align="left" valign="top" width="33%">assets/<wbr>public.<wbr>css</td><td align="left" valign="top" width="67%">Общее оформление публичного входа MailSender</td></tr>
<tr><td align="left" valign="top" width="33%">assets/<wbr>refinement.<wbr>css</td><td align="left" valign="top" width="67%">Адаптивная компоновка панели MailSender и состояний форм</td></tr>
<tr><td align="left" valign="top" width="33%">bin/.<wbr>htaccess</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: bin/.<wbr>htaccess</td></tr>
<tr><td align="left" valign="top" width="33%">bin/<wbr>check.<wbr>php</td><td align="left" valign="top" width="67%">CLI-проверка расширений PHP и подписи атрибуции без рабочих настроек</td></tr>
<tr><td align="left" valign="top" width="33%">config/.<wbr>htaccess</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: config/.<wbr>htaccess</td></tr>
<tr><td align="left" valign="top" width="33%">config/<wbr>README.<wbr>md</td><td align="left" valign="top" width="67%">Обзор продукта, навигация, ключевые функции и получение поставки</td></tr>
<tr><td align="left" valign="top" width="33%">deploy/.<wbr>htaccess</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: deploy/.<wbr>htaccess</td></tr>
<tr><td align="left" valign="top" width="33%">deploy/<wbr>nginx.<wbr>conf.<wbr>example</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: deploy/<wbr>nginx.<wbr>conf.<wbr>example</td></tr>
<tr><td align="left" valign="top" width="33%">docs/API.md</td><td align="left" valign="top" width="67%">Постоянное руководство: API</td></tr>
<tr><td align="left" valign="top" width="33%">docs/DATA.md</td><td align="left" valign="top" width="67%">Файловая модель очереди, состояния, исключений и журналов</td></tr>
<tr><td align="left" valign="top" width="33%">docs/FAQ.md</td><td align="left" valign="top" width="67%">Постоянное руководство: FAQ</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>FILES.<wbr>md</td><td align="left" valign="top" width="67%">Полный каталог исходников и назначение файлов</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>FUNCTIONS.<wbr>md</td><td align="left" valign="top" width="67%">Постоянное руководство: FUNCTIONS</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>IMPORT.<wbr>md</td><td align="left" valign="top" width="67%">Постоянное руководство: IMPORT</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>INDEX.<wbr>md</td><td align="left" valign="top" width="67%">Индекс постоянной документации</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>INSTALL.<wbr>md</td><td align="left" valign="top" width="67%">Первичная установка и безопасное создание владельца</td></tr>
<tr><td align="left" valign="top" width="33%">docs/LOGS.md</td><td align="left" valign="top" width="67%">Постоянное руководство: LOGS</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>OPERATE.<wbr>md</td><td align="left" valign="top" width="67%">Постоянное руководство: OPERATE</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>OVERVIEW.<wbr>md</td><td align="left" valign="top" width="67%">Постоянное руководство: OVERVIEW</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>RELEASE-<wbr>MANIFEST.<wbr>json</td><td align="left" valign="top" width="67%">Реестр, схема или справочное наполнение: RELEASE-<wbr>MANIFEST</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>ROUTES.<wbr>md</td><td align="left" valign="top" width="67%">Публичные и служебные маршруты с назначением обработчиков</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>SCREENS.<wbr>json</td><td align="left" valign="top" width="67%">Реестр, схема или справочное наполнение: SCREENS</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>SCREENS.<wbr>md</td><td align="left" valign="top" width="67%">Каталог экранов, ролей, состояний и покрытия снимками</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>SECURITY.<wbr>md</td><td align="left" valign="top" width="67%">Постоянное руководство: SECURITY</td></tr>
<tr><td align="left" valign="top" width="33%">docs/SEND.md</td><td align="left" valign="top" width="67%">Постоянное руководство: SEND</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>SETTINGS.<wbr>md</td><td align="left" valign="top" width="67%">Постоянное руководство: SETTINGS</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>START.<wbr>md</td><td align="left" valign="top" width="67%">Постоянное руководство: START</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>SUPPLY.<wbr>md</td><td align="left" valign="top" width="67%">Постоянное руководство: SUPPLY</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>TECHNOLOGIES.<wbr>md</td><td align="left" valign="top" width="67%">Постоянное руководство: TECHNOLOGIES</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>TEMPLATE.<wbr>md</td><td align="left" valign="top" width="67%">Постоянное руководство: TEMPLATE</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>TESTING.<wbr>md</td><td align="left" valign="top" width="67%">Среды, команды и границы воспроизводимых проверок</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>TOOLS.<wbr>md</td><td align="left" valign="top" width="67%">Служебные инструменты, повторный запуск и восстановление</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>UI_<wbr>MAP.<wbr>json</td><td align="left" valign="top" width="67%">Реестр, схема или справочное наполнение: UI_MAP</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>data-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: data-mobile</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>data.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: data</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>01-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 📌 Обзор</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>01.<wbr>svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 📌 Обзор</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>02-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 🔑 Демо</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>02.<wbr>svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 🔑 Демо</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>03-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 🛠️ Установка</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>03.<wbr>svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 🛠️ Установка</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>04-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 💻 Экраны</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>04.<wbr>svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 💻 Экраны</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>05-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 🧭 Архитектура</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>05.<wbr>svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 🧭 Архитектура</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>06-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 📂 Структура</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>06.<wbr>svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 📂 Структура</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>07-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 🌐 Публичная часть</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>07.<wbr>svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 🌐 Публичная часть</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>08-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 👥 Кабинеты</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>08.<wbr>svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 👥 Кабинеты</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>09-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 🔐 Управление</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>09.<wbr>svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 🔐 Управление</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>10-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 🔧 Компоненты</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>10.<wbr>svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 🔧 Компоненты</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>11-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 🧰 Технологии</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>11.<wbr>svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 🧰 Технологии</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>12-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 💾 Данные</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>12.<wbr>svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 💾 Данные</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>13-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 🕘 История</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>13.<wbr>svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 🕘 История</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>14-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Мобильная графическая кнопка: 📚 Документация</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>menu/<wbr>14.<wbr>svg</td><td align="left" valign="top" width="67%">Графическая кнопка: 📚 Документация</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>platform-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: platform-<wbr>mobile</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>platform.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: platform</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>server-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: server-<wbr>mobile</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>server.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: server</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>structure-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: structure-<wbr>mobile</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>structure.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: structure</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>technologies-<wbr>mobile.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: technologies-<wbr>mobile</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>technologies.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: technologies</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>technology-<wbr>logos/<wbr>LICENSE</td><td align="left" valign="top" width="67%">Условия использования собственного кода</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>technology-<wbr>logos/<wbr>SOURCE.<wbr>json</td><td align="left" valign="top" width="67%">Реестр, схема или справочное наполнение: SOURCE</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>technology-<wbr>logos/<wbr>apache.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: apache</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>technology-<wbr>logos/<wbr>css3.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: css3</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>technology-<wbr>logos/<wbr>git.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: git</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>technology-<wbr>logos/<wbr>github.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: github</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>technology-<wbr>logos/<wbr>githubactions.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: githubactions</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>technology-<wbr>logos/<wbr>html5.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: html5</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>technology-<wbr>logos/<wbr>javascript.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: javascript</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>technology-<wbr>logos/<wbr>linux.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: linux</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>technology-<wbr>logos/<wbr>nginx.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: nginx</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>technology-<wbr>logos/<wbr>nodejs.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: nodejs</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>technology-<wbr>logos/<wbr>php.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: php</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>technology-<wbr>logos/<wbr>python.<wbr>svg</td><td align="left" valign="top" width="67%">Схема продукта/<wbr>структуры/<wbr>данных: python</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>wdsr/<wbr>LICENSE-<wbr>CC0.<wbr>txt</td><td align="left" valign="top" width="67%">Фирменная кнопка или источник WDSR: LICENSE-CC0</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>wdsr/<wbr>SOURCES.<wbr>json</td><td align="left" valign="top" width="67%">Источники и лицензии графических ресурсов</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>wdsr/<wbr>dzen.<wbr>svg</td><td align="left" valign="top" width="67%">Фирменная кнопка или источник WDSR: dzen</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>wdsr/<wbr>max.<wbr>svg</td><td align="left" valign="top" width="67%">Фирменная кнопка или источник WDSR: max</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>wdsr/<wbr>rutube.<wbr>svg</td><td align="left" valign="top" width="67%">Фирменная кнопка или источник WDSR: rutube</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>wdsr/<wbr>telegram.<wbr>svg</td><td align="left" valign="top" width="67%">Фирменная кнопка или источник WDSR: telegram</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>wdsr/<wbr>vk.<wbr>svg</td><td align="left" valign="top" width="67%">Фирменная кнопка или источник WDSR: vk</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>wdsr/<wbr>x.<wbr>svg</td><td align="left" valign="top" width="67%">Фирменная кнопка или источник WDSR: x</td></tr>
<tr><td align="left" valign="top" width="33%">docs/<wbr>assets/<wbr>wdsr/<wbr>youtube.<wbr>svg</td><td align="left" valign="top" width="67%">Фирменная кнопка или источник WDSR: youtube</td></tr>
<tr><td align="left" valign="top" width="33%">download-<wbr>release.<wbr>php</td><td align="left" valign="top" width="67%">Выдача разрешённого архива опубликованного выпуска</td></tr>
<tr><td align="left" valign="top" width="33%">help.html</td><td align="left" valign="top" width="67%">Ресурс/<wbr>метаданные help.html · .</td></tr>
<tr><td align="left" valign="top" width="33%">includes/.<wbr>htaccess</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: includes/.<wbr>htaccess</td></tr>
<tr><td align="left" valign="top" width="33%">includes/<wbr>attribution.<wbr>php</td><td align="left" valign="top" width="67%">Проверка подписи защищённых файлов и вывод атрибуции WDSR</td></tr>
<tr><td align="left" valign="top" width="33%">includes/<wbr>configuration.<wbr>php</td><td align="left" valign="top" width="67%">Загрузка приватной конфигурации и выбор режима чтения</td></tr>
<tr><td align="left" valign="top" width="33%">includes/<wbr>demo-<wbr>data.<wbr>php</td><td align="left" valign="top" width="67%">Воспроизводимое учебное наполнение собственной установки</td></tr>
<tr><td align="left" valign="top" width="33%">includes/<wbr>engine.<wbr>php</td><td align="left" valign="top" width="67%">Файловое хранилище, импорт, очередь, лимиты и HTTP API провайдера</td></tr>
<tr><td align="left" valign="top" width="33%">includes/<wbr>entry.<wbr>php</td><td align="left" valign="top" width="67%">Страница входа владельца и входа в публичный обзор</td></tr>
<tr><td align="left" valign="top" width="33%">includes/<wbr>installer-<wbr>view.<wbr>php</td><td align="left" valign="top" width="67%">HTML-формы последовательных шагов мастера MailSender</td></tr>
<tr><td align="left" valign="top" width="33%">includes/<wbr>installer.<wbr>php</td><td align="left" valign="top" width="67%">Проверка окружения, приватной папки и создание владельца</td></tr>
<tr><td align="left" valign="top" width="33%">includes/<wbr>page.<wbr>php</td><td align="left" valign="top" width="67%">Панель отправки, импорта, настроек, письма, журнала и инструментов</td></tr>
<tr><td align="left" valign="top" width="33%">includes/<wbr>public-<wbr>demo.<wbr>php</td><td align="left" valign="top" width="67%">Публичный просмотр учебных данных с серверным запретом изменений</td></tr>
<tr><td align="left" valign="top" width="33%">index.php</td><td align="left" valign="top" width="67%">HTTP-точка входа: сессия владельца, CSRF, API панели и экспорт</td></tr>
<tr><td align="left" valign="top" width="33%">install.php</td><td align="left" valign="top" width="67%">Публичная точка входа в мастер только новой установки</td></tr>
<tr><td align="left" valign="top" width="33%">resources/.<wbr>htaccess</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: resources/.<wbr>htaccess</td></tr>
<tr><td align="left" valign="top" width="33%">resources/<wbr>attribution-<wbr>public.<wbr>pem</td><td align="left" valign="top" width="67%">Ресурс/<wbr>метаданные attribution-<wbr>public.<wbr>pem · resources</td></tr>
<tr><td align="left" valign="top" width="33%">resources/<wbr>attribution.<wbr>json</td><td align="left" valign="top" width="67%">Реестр, схема или справочное наполнение: attribution</td></tr>
<tr><td align="left" valign="top" width="33%">resources/<wbr>attribution.<wbr>sig</td><td align="left" valign="top" width="67%">Ресурс/<wbr>метаданные attribution.<wbr>sig · resources</td></tr>
<tr><td align="left" valign="top" width="33%">robots.txt</td><td align="left" valign="top" width="67%">Ресурс/<wbr>метаданные robots.txt · .</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>entry-<wbr>desktop.<wbr>jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: entry-<wbr>desktop</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>entry-<wbr>mobile.<wbr>jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: entry-mobile</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>import-<wbr>desktop.<wbr>jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: import-<wbr>desktop</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>install-<wbr>owner.<wbr>jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: install-<wbr>owner</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>install-<wbr>requirements.<wbr>jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: install-<wbr>requirements</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>install-<wbr>settings.<wbr>jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: install-<wbr>settings</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>install-<wbr>welcome.<wbr>jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: install-<wbr>welcome</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>logs-<wbr>desktop.<wbr>jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: logs-desktop</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>confirm-<wbr>cursor.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: confirm-<wbr>cursor</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>confirm-<wbr>domain.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: confirm-<wbr>domain</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>confirm-<wbr>redistribute.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: confirm-<wbr>redistribute</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>empty-<wbr>queue.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: empty-queue</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>import-<wbr>1440.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: import-1440</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>import-<wbr>390.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: import-390</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>login-<wbr>desktop.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: login-<wbr>desktop</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>login-<wbr>error.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: login-error</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>logs-<wbr>1440.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: logs-1440</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>logs-<wbr>390.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: logs-390</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>preview-<wbr>desktop.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: preview-<wbr>desktop</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>preview-<wbr>mobile.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: preview-<wbr>mobile</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>send-<wbr>1440.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: send-1440</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>send-<wbr>390.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: send-390</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>settings-<wbr>1440.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: settings-<wbr>1440</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>settings-<wbr>390.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: settings-390</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>template-<wbr>1440.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: template-<wbr>1440</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>template-<wbr>390.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: template-390</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>tools-<wbr>1440.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: tools-1440</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>owner/<wbr>tools-<wbr>390.<wbr>png</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: tools-390</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>preview-<wbr>mobile.<wbr>jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: preview-<wbr>mobile</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>send-<wbr>desktop.<wbr>jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: send-desktop</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>settings-<wbr>desktop.<wbr>jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: settings-<wbr>desktop</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>template-<wbr>desktop.<wbr>jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: template-<wbr>desktop</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>tools-<wbr>desktop.<wbr>jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: tools-<wbr>desktop</td></tr>
<tr><td align="left" valign="top" width="33%">screenshots/<wbr>2.<wbr>2.<wbr>0/<wbr>tools-<wbr>mobile.<wbr>jpg</td><td align="left" valign="top" width="67%">Снимок интерфейса или реестр состояний: tools-mobile</td></tr>
<tr><td align="left" valign="top" width="33%">templates/<wbr>email.<wbr>html</td><td align="left" valign="top" width="67%">Ресурс/<wbr>метаданные email.html · templates</td></tr>
<tr><td align="left" valign="top" width="33%">templates/<wbr>email.<wbr>txt</td><td align="left" valign="top" width="67%">Ресурс/<wbr>метаданные email.txt · templates</td></tr>
<tr><td align="left" valign="top" width="33%">tests/.<wbr>htaccess</td><td align="left" valign="top" width="67%">Правила доступа, окружения или инструментов: tests/.<wbr>htaccess</td></tr>
<tr><td align="left" valign="top" width="33%">tests/<wbr>README.<wbr>md</td><td align="left" valign="top" width="67%">Обзор продукта, навигация, ключевые функции и получение поставки</td></tr>
<tr><td align="left" valign="top" width="33%">tests/<wbr>documentation.<wbr>py</td><td align="left" valign="top" width="67%">Проверка документации, версий, графики и реестров</td></tr>
<tr><td align="left" valign="top" width="33%">tests/<wbr>installer.<wbr>py</td><td align="left" valign="top" width="67%">HTTP-<wbr>проверка чистой/<wbr>учебной установки, API, импорта и копии</td></tr>
<tr><td align="left" valign="top" width="33%">tests/run.py</td><td align="left" valign="top" width="67%">Последовательный запуск документационных и Linux HTTP-<wbr>проверок</td></tr>
<tr><td align="left" valign="top" width="33%">tools/<wbr>check_<wbr>publication.<wbr>py</td><td align="left" valign="top" width="67%">Поиск секретов в истории Git и публикуемых файлах</td></tr>
<tr><td align="left" valign="top" width="33%">tools/<wbr>docs_<wbr>inventory.<wbr>py</td><td align="left" valign="top" width="67%">Воспроизводимые схемы структуры, каталог и SHA-256 исходников</td></tr>
<tr><td align="left" valign="top" width="33%">tools/<wbr>package.<wbr>py</td><td align="left" valign="top" width="67%">Раздельная упаковка hosting и полного комплекта исходников</td></tr>
<tr><td align="left" valign="top" width="33%">tools/<wbr>reference_<wbr>tables.<wbr>py</td><td align="left" valign="top" width="67%">Ресурс/<wbr>метаданные reference_<wbr>tables.<wbr>py · tools</td></tr>
<tr><td align="left" valign="top" width="33%">unsubscribe.<wbr>php</td><td align="left" valign="top" width="67%">Переход к проверяемому подтверждению отписки</td></tr>
</tbody></table>
