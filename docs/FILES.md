# Структура исходников MailSender

[Индекс](INDEX.md) · [Обзор](../README.md)

133 файлов, 17 каталогов; корень отдельно. Прямые и рекурсивные количества определены по Git и неигнорируемым кандидатам. Рабочие конфигурации, получатели, журналы и архивы поставки не учитываются.

<table width="100%"><thead><tr><th align="left" width="550">Каталог</th><th align="left" width="150">Файлов прямо</th><th align="left" width="150">Подкаталогов прямо</th><th align="left" width="150">Файлов рекурсивно</th></tr></thead><tbody>
<tr><td>.</td><td>19</td><td>12</td><td>133</td></tr>
<tr><td>.github</td><td>0</td><td>1</td><td>3</td></tr>
<tr><td>.github/workflows</td><td>3</td><td>0</td><td>3</td></tr>
<tr><td>assets</td><td>10</td><td>0</td><td>10</td></tr>
<tr><td>bin</td><td>2</td><td>0</td><td>2</td></tr>
<tr><td>config</td><td>2</td><td>0</td><td>2</td></tr>
<tr><td>deploy</td><td>2</td><td>0</td><td>2</td></tr>
<tr><td>docs</td><td>23</td><td>1</td><td>56</td></tr>
<tr><td>docs/assets</td><td>10</td><td>2</td><td>33</td></tr>
<tr><td>docs/assets/technology-logos</td><td>14</td><td>0</td><td>14</td></tr>
<tr><td>docs/assets/wdsr</td><td>9</td><td>0</td><td>9</td></tr>
<tr><td>includes</td><td>10</td><td>0</td><td>10</td></tr>
<tr><td>resources</td><td>4</td><td>0</td><td>4</td></tr>
<tr><td>screenshots</td><td>0</td><td>1</td><td>14</td></tr>
<tr><td>screenshots/2.2.0</td><td>14</td><td>0</td><td>14</td></tr>
<tr><td>templates</td><td>2</td><td>0</td><td>2</td></tr>
<tr><td>tests</td><td>5</td><td>0</td><td>5</td></tr>
<tr><td>tools</td><td>4</td><td>0</td><td>4</td></tr>
</tbody></table>

## Полный каталог файлов

<table width="100%"><thead><tr><th align="left" width="650">Путь</th><th align="left" width="350">Назначение</th></tr></thead><tbody>
<tr><td>.editorconfig</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>.gitattributes</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>.github/workflows/documentation.yml</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>.github/workflows/publication.yml</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>.github/workflows/repository-style.yml</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>.gitignore</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>.htaccess</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>.user.ini</td><td>Настройка проекта, лицензия или ресурс</td></tr>

<tr><td>CHANGELOG.md</td><td>Постоянная документация</td></tr>
<tr><td>HOSTING-README.md</td><td>Постоянная документация</td></tr>
<tr><td>INSTALL.html</td><td>Самостоятельная HTML-страница</td></tr>
<tr><td>LICENSE</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>NOTICE</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>README.md</td><td>Постоянная документация</td></tr>
<tr><td>SECURITY.md</td><td>Постоянная документация</td></tr>
<tr><td>assets/app.js</td><td>Клиентская логика</td></tr>
<tr><td>assets/attribution.css</td><td>Стили интерфейса</td></tr>
<tr><td>assets/entry.css</td><td>Стили интерфейса</td></tr>
<tr><td>assets/help.css</td><td>Стили интерфейса</td></tr>
<tr><td>assets/help.js</td><td>Клиентская логика</td></tr>
<tr><td>assets/installer.css</td><td>Стили интерфейса</td></tr>
<tr><td>assets/installer.js</td><td>Клиентская логика</td></tr>
<tr><td>assets/mailsender-logo.svg</td><td>Локальная графика</td></tr>
<tr><td>assets/public.css</td><td>Стили интерфейса</td></tr>
<tr><td>assets/refinement.css</td><td>Стили интерфейса</td></tr>
<tr><td>bin/.htaccess</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>bin/check.php</td><td>Исполняемый PHP-компонент</td></tr>
<tr><td>config/.htaccess</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>config/README.md</td><td>Постоянная документация</td></tr>
<tr><td>deploy/.htaccess</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>deploy/nginx.conf.example</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>docs/API.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/DATA.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/FAQ.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/FILES.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/FUNCTIONS.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/IMPORT.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/INDEX.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/INSTALL.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/LOGS.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/OPERATE.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/OVERVIEW.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/RELEASE-MANIFEST.json</td><td>Машинный реестр</td></tr>
<tr><td>docs/ROUTES.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/SCREENS.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/SECURITY.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/SEND.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/SETTINGS.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/START.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/SUPPLY.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/TECHNOLOGIES.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/TEMPLATE.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/TESTING.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/TOOLS.md</td><td>Постоянная документация</td></tr>
<tr><td>docs/assets/data-mobile.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/data.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/platform-mobile.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/platform.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/server-mobile.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/server.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/structure-mobile.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/structure.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/technologies-mobile.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/technologies.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/technology-logos/LICENSE</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>docs/assets/technology-logos/SOURCE.json</td><td>Машинный реестр</td></tr>
<tr><td>docs/assets/technology-logos/apache.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/technology-logos/css3.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/technology-logos/git.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/technology-logos/github.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/technology-logos/githubactions.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/technology-logos/html5.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/technology-logos/javascript.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/technology-logos/linux.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/technology-logos/nginx.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/technology-logos/nodejs.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/technology-logos/php.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/technology-logos/python.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/wdsr/LICENSE-CC0.txt</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>docs/assets/wdsr/SOURCES.json</td><td>Машинный реестр</td></tr>
<tr><td>docs/assets/wdsr/dzen.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/wdsr/max.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/wdsr/rutube.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/wdsr/telegram.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/wdsr/vk.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/wdsr/x.svg</td><td>Локальная графика</td></tr>
<tr><td>docs/assets/wdsr/youtube.svg</td><td>Локальная графика</td></tr>
<tr><td>download-release.php</td><td>Исполняемый PHP-компонент</td></tr>
<tr><td>help.html</td><td>Самостоятельная HTML-страница</td></tr>
<tr><td>includes/.htaccess</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>includes/attribution.php</td><td>Исполняемый PHP-компонент</td></tr>
<tr><td>includes/configuration.php</td><td>Исполняемый PHP-компонент</td></tr>
<tr><td>includes/demo-data.php</td><td>Исполняемый PHP-компонент</td></tr>
<tr><td>includes/engine.php</td><td>Исполняемый PHP-компонент</td></tr>
<tr><td>includes/entry.php</td><td>Исполняемый PHP-компонент</td></tr>
<tr><td>includes/installer-view.php</td><td>Исполняемый PHP-компонент</td></tr>
<tr><td>includes/installer.php</td><td>Исполняемый PHP-компонент</td></tr>
<tr><td>includes/page.php</td><td>Исполняемый PHP-компонент</td></tr>
<tr><td>includes/public-demo.php</td><td>Исполняемый PHP-компонент</td></tr>
<tr><td>index.php</td><td>Исполняемый PHP-компонент</td></tr>
<tr><td>install.php</td><td>Исполняемый PHP-компонент</td></tr>
<tr><td>resources/.htaccess</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>resources/attribution-public.pem</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>resources/attribution.json</td><td>Машинный реестр</td></tr>
<tr><td>resources/attribution.sig</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>robots.txt</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>screenshots/2.2.0/entry-desktop.jpg</td><td>Оригинальный снимок интерфейса</td></tr>
<tr><td>screenshots/2.2.0/entry-mobile.jpg</td><td>Оригинальный снимок интерфейса</td></tr>
<tr><td>screenshots/2.2.0/import-desktop.jpg</td><td>Оригинальный снимок интерфейса</td></tr>
<tr><td>screenshots/2.2.0/install-owner.jpg</td><td>Оригинальный снимок интерфейса</td></tr>
<tr><td>screenshots/2.2.0/install-requirements.jpg</td><td>Оригинальный снимок интерфейса</td></tr>
<tr><td>screenshots/2.2.0/install-settings.jpg</td><td>Оригинальный снимок интерфейса</td></tr>
<tr><td>screenshots/2.2.0/install-welcome.jpg</td><td>Оригинальный снимок интерфейса</td></tr>
<tr><td>screenshots/2.2.0/logs-desktop.jpg</td><td>Оригинальный снимок интерфейса</td></tr>
<tr><td>screenshots/2.2.0/preview-mobile.jpg</td><td>Оригинальный снимок интерфейса</td></tr>
<tr><td>screenshots/2.2.0/send-desktop.jpg</td><td>Оригинальный снимок интерфейса</td></tr>
<tr><td>screenshots/2.2.0/settings-desktop.jpg</td><td>Оригинальный снимок интерфейса</td></tr>
<tr><td>screenshots/2.2.0/template-desktop.jpg</td><td>Оригинальный снимок интерфейса</td></tr>
<tr><td>screenshots/2.2.0/tools-desktop.jpg</td><td>Оригинальный снимок интерфейса</td></tr>
<tr><td>screenshots/2.2.0/tools-mobile.jpg</td><td>Оригинальный снимок интерфейса</td></tr>
<tr><td>templates/email.html</td><td>Самостоятельная HTML-страница</td></tr>
<tr><td>templates/email.txt</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>tests/.htaccess</td><td>Настройка проекта, лицензия или ресурс</td></tr>
<tr><td>tests/README.md</td><td>Постоянная документация</td></tr>
<tr><td>tests/documentation.py</td><td>Инструмент сборки или проверки</td></tr>
<tr><td>tests/installer.py</td><td>Инструмент сборки или проверки</td></tr>
<tr><td>tests/run.py</td><td>Инструмент сборки или проверки</td></tr>
<tr><td>tools/check_publication.py</td><td>Инструмент сборки или проверки</td></tr>

<tr><td>tools/docs_inventory.py</td><td>Инструмент сборки или проверки</td></tr>
<tr><td>tools/package.py</td><td>Инструмент сборки или проверки</td></tr>
<tr><td>unsubscribe.php</td><td>Исполняемый PHP-компонент</td></tr>
</tbody></table>
