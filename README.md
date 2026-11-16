<p align="center"><img src="assets/mailsender-logo.svg" width="112" alt="Логотип MailSender"></p>
<h1 align="center">MailSender</h1>

<p align="center">Владелец рассылки импортирует получателей, настраивает кампанию и следит за очередью писем.</p>
<p align="center">Веб-приложение · Версия 2.2.0</p>
<p align="center"><a href="https://github.com/pynikov/mailsender-prod/releases/tag/v2.2.0"><strong>📦 Скачать</strong></a> · <a href="https://mailsender.wdsr.ru/"><strong>🔑 Демонстрация</strong></a> · <a href="docs/INSTALL.md"><strong>🛠️ Установка</strong></a> · <a href="docs/INDEX.md"><strong>📚 Документация</strong></a></p>

<a id="sections"></a>

### Разделы

<table align="center" width="100%">
<tr>
<td align="center" width="25%"><a href="#overview"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/01-mobile.svg"><img src="docs/assets/menu/01.svg" width="160" alt="📌 Обзор"></picture></a></td>
<td align="center" width="25%"><a href="#demo"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/02-mobile.svg"><img src="docs/assets/menu/02.svg" width="160" alt="🔑 Демо"></picture></a></td>
<td align="center" width="25%"><a href="#install"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/03-mobile.svg"><img src="docs/assets/menu/03.svg" width="160" alt="🛠️ Установка"></picture></a></td>
<td align="center" width="25%"><a href="#screens"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/04-mobile.svg"><img src="docs/assets/menu/04.svg" width="160" alt="💻 Экраны"></picture></a></td>
</tr>
<tr>
<td align="center" width="25%"><a href="#architecture"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/05-mobile.svg"><img src="docs/assets/menu/05.svg" width="160" alt="🧭 Архитектура"></picture></a></td>
<td align="center" width="25%"><a href="#structure"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/06-mobile.svg"><img src="docs/assets/menu/06.svg" width="160" alt="📂 Структура"></picture></a></td>
<td align="center" width="25%"><a href="#public"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/07-mobile.svg"><img src="docs/assets/menu/07.svg" width="160" alt="🌐 Публичная часть"></picture></a></td>
<td align="center" width="25%"><a href="#accounts"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/08-mobile.svg"><img src="docs/assets/menu/08.svg" width="160" alt="👥 Кабинеты"></picture></a></td>
</tr>
<tr>
<td align="center" width="25%"><a href="#admin"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/09-mobile.svg"><img src="docs/assets/menu/09.svg" width="160" alt="🔐 Управление"></picture></a></td>
<td align="center" width="25%"><a href="#components"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/10-mobile.svg"><img src="docs/assets/menu/10.svg" width="160" alt="🔧 Компоненты"></picture></a></td>
<td align="center" width="25%"><a href="#stack"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/11-mobile.svg"><img src="docs/assets/menu/11.svg" width="160" alt="🧰 Технологии"></picture></a></td>
<td align="center" width="25%"><a href="#data"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/12-mobile.svg"><img src="docs/assets/menu/12.svg" width="160" alt="💾 Данные"></picture></a></td>
</tr>
<tr>
<td align="center" width="25%"><a href="#history"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/13-mobile.svg"><img src="docs/assets/menu/13.svg" width="160" alt="🕘 История"></picture></a></td>
<td align="center" width="25%"><a href="#docs"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/14-mobile.svg"><img src="docs/assets/menu/14.svg" width="160" alt="📚 Документация"></picture></a></td>
</tr>
</table>

---

<a id="overview"></a>
<a id="description"></a>
<a id="-описание-приложения"></a>

## 📌 Обзор

MailSender помогает подготовить рассылку, проверить получателей и письмо, ограничить обработку и разобраться с результатами. Отправка осуществляется через HTTP API SMTP.BZ из собственной настроенной установки.

Публичная демонстрация содержит вымышленные адреса, очередь на 300 получателей и 195 результатов имитации. Она доступна только для чтения: сервер запрещает отправку, импорт и изменение данных.

<table width="100%"><thead><tr><th width="330" align="left">Характеристика</th><th width="670" align="left">Описание</th></tr></thead><tbody><tr><td align="left" valign="top">Назначение</td><td align="left" valign="top">Одно рабочее пространство владельца для почтовой кампании</td></tr><tr><td align="left" valign="top">Доступ</td><td align="left" valign="top">Публичный обзор; собственная установка с email и паролем владельца</td></tr><tr><td align="left" valign="top">Хранение</td><td align="left" valign="top">Файлы JSON, TXT, TSV и индексы адресов; SQL не требуется</td></tr><tr><td align="left" valign="top">Обработка</td><td align="left" valign="top">Короткие браузерные запросы; без фоновой службы и cron</td></tr><tr><td align="left" valign="top">Поставка</td><td align="left" valign="top">Установочный ZIP для хостинга и исходный комплект</td></tr><tr><td align="left" valign="top">Лицензия</td><td align="left" valign="top"><a href="LICENSE">WDSR Attribution License 1.0</a> · <a href="NOTICE">Правообладатель</a></td></tr></tbody></table>
<details><summary>📋 Типовой порядок работы</summary>

Подготовить отправителя и письмо → добавить согласованных получателей → проверить имитацию и предпросмотр → настроить ключ провайдера в приватной конфигурации → запустить обработку → сверить результаты и исключения.
</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="demo"></a>
<a id="-демонстрация-и-доступы"></a>

## 🔑 Демонстрация

[Публичный обзор](https://mailsender.wdsr.ru/) доступен только для чтения с вымышленными получателями. Импорт, изменение очереди и реальная отправка в нём запрещены. В собственной установке владелец создаёт личные email и пароль; общих рабочих паролей нет.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="install"></a>
<a id="installation"></a>
<a id="-установка-и-обновление"></a>

## 🛠️ Установка

Инструкция описывает первый запуск и обновление системы рассылок.

1. [Скачайте hosting ZIP](https://github.com/pynikov/mailsender-prod/releases/tag/v2.2.0) и распакуйте его в корень отдельного HTTPS-сайта, включая скрытые файлы.
2. Выберите PHP 8.3+ с расширениями из [инструкции](docs/INSTALL.md). SQL-база, Composer и SSH пользователю готового архива не требуются.
3. Откройте `/install.php`: мастер проверит хостинг, адрес и приватную папку, затем предложит создать владельца и выбрать чистую систему или учебный пример.
4. Сохраните собственный пароль и войдите. По умолчанию ключ провайдера пуст, отправка отключена; рабочую конфигурацию и получателей нельзя публиковать в Git.

Перед обновлением остановите обработку и сохраните согласованную копию приложения и приватной папки. Сохраняйте конфигурацию своей установки и подписанные файлы атрибуции. [Автономная помощь](INSTALL.html) · [Инструкция из архива](HOSTING-README.md) · [Состав поставки](docs/SUPPLY.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="screens"></a>
<a id="-основные-экраны"></a>

## 💻 Основные экраны

На снимках показан основной сценарий работы системы рассылок.

<details><summary>🖥️ Главная страница</summary>

**Роль:** Посетитель. **Состояние:** Описание и вход в публичный обзор. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/entry-desktop.jpg"><img src="screenshots/2.2.0/entry-desktop.jpg" width="900" alt="Главная страница — MailSender 2.2.0"></a>
</details>

<details><summary>🖥️ Импорт</summary>

**Роль:** Посетитель обзора. **Состояние:** Форма загрузки заблокирована. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/import-desktop.jpg"><img src="screenshots/2.2.0/import-desktop.jpg" width="900" alt="Импорт — MailSender 2.2.0"></a>
</details>

<details><summary>🖥️ Предпросмотр письма</summary>

**Роль:** Посетитель обзора. **Состояние:** Изолированный просмотр без отправки. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/preview-mobile.jpg"><img src="screenshots/2.2.0/preview-mobile.jpg" width="900" alt="Предпросмотр письма — MailSender 2.2.0"></a>
</details>

<details><summary>🖥️ Отправка</summary>

**Роль:** Посетитель обзора. **Состояние:** Кампания на паузе; 195 имитаций. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/send-desktop.jpg"><img src="screenshots/2.2.0/send-desktop.jpg" width="900" alt="Отправка — MailSender 2.2.0"></a>
</details>

<details><summary>🖥️ Журнал и экспорт</summary>

**Роль:** Посетитель обзора. **Состояние:** Семь типов выгрузки. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/logs-desktop.jpg"><img src="screenshots/2.2.0/logs-desktop.jpg" width="900" alt="Журнал и экспорт — MailSender 2.2.0"></a>
</details>

[Все экраны кампании, панели владельца и установщика](docs/SCREENS.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="architecture"></a>
<a id="-архитектура-комплекса"></a>

## 🧭 Архитектура

Схема показывает, как запрос пользователя проходит между компонентами системы рассылок.

<p><a href="docs/assets/platform.svg"><picture><source media="(max-width: 640px)" srcset="docs/assets/platform-mobile.svg"><img src="docs/assets/platform.svg" width="1000" alt="Архитектура MailSender"></picture></a></p>
<details><summary>🧱 Компоненты платформы</summary>

<table width="100%"><thead><tr><th width="250" align="left">Компонент</th><th width="250" align="left">Ответственность</th><th width="500" align="left">Связь</th></tr></thead><tbody><tr><td align="left" valign="top">Браузер</td><td align="left" valign="top">Навигация, формы, цикл обработки</td><td align="left" valign="top">HTTPS и JSON</td></tr><tr><td align="left" valign="top">PHP</td><td align="left" valign="top">Вход, CSRF, валидация, очередь</td><td align="left" valign="top">Файлы и HTTP API</td></tr><tr><td align="left" valign="top">SMTP.BZ</td><td align="left" valign="top">Приём письма по API</td><td align="left" valign="top">Только при разрешённой реальной отправке</td></tr><tr><td align="left" valign="top">Хранилище</td><td align="left" valign="top">Конфигурация, очереди, журналы</td><td align="left" valign="top">Приватная папка вне web-root</td></tr></tbody></table>

</details>

<p><a href="docs/assets/server.svg"><picture><source media="(max-width: 640px)" srcset="docs/assets/server-mobile.svg"><img src="docs/assets/server.svg" width="1000" alt="Сервер и границы доступа"></picture></a></p>
<details><summary>🔐 Границы доступа</summary>

<table width="100%"><thead><tr><th width="330" align="left">Область</th><th width="670" align="left">Доступ</th></tr></thead><tbody><tr><td align="left" valign="top">Главная и справка</td><td align="left" valign="top">Публичное чтение</td></tr><tr><td align="left" valign="top">Панель владельца</td><td align="left" valign="top">После проверки email и пароля</td></tr><tr><td align="left" valign="top">Публичная демонстрация</td><td align="left" valign="top">GET и HEAD; серверная блокировка записи</td></tr><tr><td align="left" valign="top">Приватные файлы</td><td align="left" valign="top">Файловый доступ PHP; запрет HTTP</td></tr><tr><td align="left" valign="top">Реальная отправка</td><td align="left" valign="top">Только своя копия: ключ + серверное разрешение + выключенная имитация</td></tr></tbody></table>

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="structure"></a>
<a id="-структура-проекта"></a>

## 📂 Структура проекта

Каталоги и точки входа помогают найти исходники системы рассылок.

<p align="center"><a href="docs/assets/structure.svg"><picture><source media="(max-width: 600px)" srcset="docs/assets/structure-mobile.svg"><img src="docs/assets/structure.svg" width="1000" alt="Структура исходников MailSender"></picture></a></p>

[Все файлы, каталоги и прямые количества](docs/FILES.md) · [Манифест исходников](docs/RELEASE-MANIFEST.json). Конфигурация своей установки, рабочие получатели и журналы хранятся отдельно от исходников.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="public"></a>
<a id="-публичная-часть"></a>

## 🌐 Публичная часть

Здесь перечислены страницы, доступные посетителю системы рассылок.

<table width="100%"><thead><tr><th width="330" align="left">Страница</th><th width="670" align="left">Содержание</th></tr></thead><tbody><tr><td align="left" valign="top">Главная</td><td align="left" valign="top">Название, версия, назначение, вход администратора и руководство</td></tr><tr><td align="left" valign="top">Обзор</td><td align="left" valign="top">Шесть разделов одной панели; письмо и показатели доступны для чтения</td></tr><tr><td align="left" valign="top">Руководство</td><td align="left" valign="top">Содержание, поиск, инструкции по функциям</td></tr><tr><td align="left" valign="top">Установка</td><td align="left" valign="top">Требования, шаги мастера и обслуживание</td></tr><tr><td align="left" valign="top">Отписка</td><td align="left" valign="top">Подписанная ссылка и подтверждение в собственной установке</td></tr></tbody></table>
<details><summary>🔗 Карта маршрутов</summary>

[Полный каталог HTTP-маршрутов](docs/ROUTES.md). Перемещение между вкладками не создаёт независимых кабинетов и не меняет роль пользователя.
</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="accounts"></a>
<a id="workspace"></a>
<a id="workspaces"></a>
<a id="-рабочее-пространство"></a>

## 👥 Кабинеты пользователей

Из рабочего пространства пользователь переходит к своим операциям системы рассылок.

<details><summary>📂 Отправка</summary>

<table width="100%"><thead><tr><th width="250" align="left">Возможности</th><th width="250" align="left">Собственная установка</th><th width="500" align="left">Публичная демонстрация</th></tr></thead><tbody><tr><td align="left" valign="top">Показатели, ограничения, запуск, пауза и одиночная порция</td><td align="left" valign="top">Чтение и управление владельцем</td><td align="left" valign="top">Только просмотр; изменение отключено</td></tr></tbody></table>

</details>

<details><summary>📂 Импорт</summary>

<table width="100%"><thead><tr><th width="250" align="left">Возможности</th><th width="250" align="left">Собственная установка</th><th width="500" align="left">Публичная демонстрация</th></tr></thead><tbody><tr><td align="left" valign="top">TXT/CSV, проверка адресов, ограничение размера, удаление дублей</td><td align="left" valign="top">Чтение и управление владельцем</td><td align="left" valign="top">Только просмотр; изменение отключено</td></tr></tbody></table>

</details>

<details><summary>📂 Настройки</summary>

<table width="100%"><thead><tr><th width="250" align="left">Возможности</th><th width="250" align="left">Собственная установка</th><th width="500" align="left">Публичная демонстрация</th></tr></thead><tbody><tr><td align="left" valign="top">Пачка, интервалы, час/день, прогрев, расписание и повторные попытки</td><td align="left" valign="top">Чтение и управление владельцем</td><td align="left" valign="top">Только просмотр; изменение отключено</td></tr></tbody></table>

</details>

<details><summary>📂 Письмо</summary>

<table width="100%"><thead><tr><th width="250" align="left">Возможности</th><th width="250" align="left">Собственная установка</th><th width="500" align="left">Публичная демонстрация</th></tr></thead><tbody><tr><td align="left" valign="top">Отправитель, тема, HTML и текст, переменные, отписка, предпросмотр</td><td align="left" valign="top">Чтение и управление владельцем</td><td align="left" valign="top">Только просмотр; изменение отключено</td></tr></tbody></table>

</details>

<details><summary>📂 Журнал и экспорт</summary>

<table width="100%"><thead><tr><th width="250" align="left">Возможности</th><th width="250" align="left">Собственная установка</th><th width="500" align="left">Публичная демонстрация</th></tr></thead><tbody><tr><td align="left" valign="top">Очередь, отправки, ошибки, имитации, исключения, отписки, события</td><td align="left" valign="top">Чтение и управление владельцем</td><td align="left" valign="top">Только просмотр; изменение отключено</td></tr></tbody></table>

</details>

<details><summary>📂 Инструменты</summary>

<table width="100%"><thead><tr><th width="250" align="left">Возможности</th><th width="250" align="left">Собственная установка</th><th width="500" align="left">Публичная демонстрация</th></tr></thead><tbody><tr><td align="left" valign="top">Распределение доменов, исключения, курсор, паузы и неизвестный результат</td><td align="left" valign="top">Чтение и управление владельцем</td><td align="left" valign="top">Только просмотр; изменение отключено</td></tr></tbody></table>

</details>

[Руководство пользователя](help.html) · [Параметры и состояние](docs/SETTINGS.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="admin"></a>
<a id="administration"></a>
<a id="-установка-и-администрирование"></a>

## 🔐 Администрирование

Администратор управляет настройками и доступом системы рассылок.

<details><summary>📦 Мастер установки</summary>

<table width="100%"><thead><tr><th width="330" align="left">Шаг</th><th width="670" align="left">Результат</th></tr></thead><tbody><tr><td align="left" valign="top">1. Начало</td><td align="left" valign="top">Требования и состав установки</td></tr><tr><td align="left" valign="top">2. Хостинг</td><td align="left" valign="top">PHP, расширения, HTTPS и права</td></tr><tr><td align="left" valign="top">3. Параметры</td><td align="left" valign="top">Текущий домен, компания, часовой пояс, приватное хранилище</td></tr><tr><td align="left" valign="top">4. Владелец</td><td align="left" valign="top">Email, имя и собственный пароль; хранится хеш</td></tr><tr><td align="left" valign="top">5. Установка</td><td align="left" valign="top">Пустая система или учебный набор; атомарное включение</td></tr><tr><td align="left" valign="top">6. Готово</td><td align="left" valign="top">Ссылка ко входу; повторная установка закрыта</td></tr></tbody></table>

</details>

<details><summary>🛠️ Обслуживание</summary>

[Установка](docs/INSTALL.md) · [Резервные копии и обновление](docs/OPERATE.md) · [Безопасность](docs/SECURITY.md). Роли отдельного системного администратора внутри приложения нет: эксплуатацией сервера управляет владелец хостинга.
</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="components"></a>
<a id="backend"></a>
<a id="-серверная-часть"></a>

## 🔧 Компоненты

Серверные компоненты выполняют основные операции системы рассылок.

<table width="100%"><thead><tr><th width="330" align="left">Модуль</th><th width="670" align="left">Назначение</th></tr></thead><tbody><tr><td align="left" valign="top">index.php</td><td align="left" valign="top">Диспетчер запросов, вход и действия</td></tr><tr><td align="left" valign="top">includes/engine.php</td><td align="left" valign="top">Ядро: 60 функций обработки и проверок</td></tr><tr><td align="left" valign="top">includes/configuration.php</td><td align="left" valign="top">Чтение конфигурации и флаги защиты</td></tr><tr><td align="left" valign="top">includes/public-demo.php</td><td align="left" valign="top">Статический обзор, разрешённые выгрузки и блокировка записи</td></tr><tr><td align="left" valign="top">includes/installer.php</td><td align="left" valign="top">Пошаговая установка и проверка приватной папки</td></tr><tr><td align="left" valign="top">includes/attribution.php</td><td align="left" valign="top">Локальная подпись и общий копирайт</td></tr><tr><td align="left" valign="top">download-release.php</td><td align="left" valign="top">Скачивание проверенного ZIP вне публичной папки</td></tr><tr><td align="left" valign="top">includes/demo-data.php</td><td align="left" valign="top">Новый пустой или учебный набор без перезаписи</td></tr><tr><td align="left" valign="top">includes/entry.php</td><td align="left" valign="top">Главная и вход владельца</td></tr><tr><td align="left" valign="top">includes/page.php</td><td align="left" valign="top">Представление шести вкладок панели</td></tr><tr><td align="left" valign="top">includes/installer-view.php</td><td align="left" valign="top">Экраны мастера установки</td></tr><tr><td align="left" valign="top">install.php</td><td align="left" valign="top">Запуск и блокировка мастера</td></tr><tr><td align="left" valign="top">unsubscribe.php</td><td align="left" valign="top">Отдельная точка подтверждения отписки</td></tr><tr><td align="left" valign="top">bin/check.php</td><td align="left" valign="top">CLI-проверка подписи поставки</td></tr><tr><td align="left" valign="top">tests/run.py</td><td align="left" valign="top">Регрессия во временной копии без реальных писем</td></tr></tbody></table>
<details><summary>📡 Действия и API</summary>

[Все обработчики, методы и права](docs/API.md).
</details>

<details><summary>🧰 Функции, параметры и конфигурация</summary>

[Каталог функций](docs/FUNCTIONS.md) · [Ключи настроек и состояния](docs/SETTINGS.md) · [Маршруты](docs/ROUTES.md). Секретные значения в комплект не включены.
</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="stack"></a>
<a id="technology"></a>
<a id="technologies"></a>
<a id="-технологии-разработки"></a>

## 🧰 Технологии

PHP ведёт очередь кампании и обращается к API почтового провайдера, JavaScript обновляет панель владельца.

<p align="center"><picture>
  <source media="(max-width:600px)" srcset="docs/assets/technologies-mobile.svg">
  <img src="docs/assets/technologies.svg" width="1028" alt="Технологии проекта">
</picture></p>


<details>
<summary>Технология / Применение</summary>

<table width="100%"><thead><tr><th width="330" align="left">Технология</th><th width="670" align="left">Применение</th></tr></thead><tbody>
<tr><td align="left" valign="top">PHP</td><td align="left" valign="top">Формирует страницы и обрабатывает запросы на сервере.</td></tr>
<tr><td align="left" valign="top">Python</td><td align="left" valign="top">Выполняет служебные сценарии проекта.</td></tr>
<tr><td align="left" valign="top">JavaScript</td><td align="left" valign="top">Обрабатывает действия пользователя в браузере.</td></tr>
<tr><td align="left" valign="top">HTML5</td><td align="left" valign="top">Задаёт структуру страниц и форм.</td></tr>
<tr><td align="left" valign="top">CSS3</td><td align="left" valign="top">Оформляет интерфейс для компьютера и телефона.</td></tr>
<tr><td align="left" valign="top">Linux</td><td align="left" valign="top">Служит операционной средой веб-сервера.</td></tr>
<tr><td align="left" valign="top">Nginx</td><td align="left" valign="top">Принимает HTTP-запросы и обслуживает сайт.</td></tr>
<tr><td align="left" valign="top">Apache</td><td align="left" valign="top">Обслуживает веб-приложение на совместимом хостинге.</td></tr>
<tr><td align="left" valign="top">Node.js</td><td align="left" valign="top">Проверяет JavaScript в инструментах разработки.</td></tr>
<tr><td align="left" valign="top">Git</td><td align="left" valign="top">Хранит изменения исходного кода.</td></tr>
<tr><td align="left" valign="top">GitHub</td><td align="left" valign="top">Размещает репозиторий проекта.</td></tr>
<tr><td align="left" valign="top">GitHub Actions</td><td align="left" valign="top">Запускает проверки репозитория.</td></tr>
</tbody></table>

[Версии, зависимости и условия использования](docs/TECHNOLOGIES.md).

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="data"></a>
<a id="database"></a>
<a id="-модель-данных"></a>

## 💾 Данные и хранение

Схема показывает, где хранятся данные системы рассылок.

<p><a href="docs/assets/data.svg"><picture><source media="(max-width: 640px)" srcset="docs/assets/data-mobile.svg"><img src="docs/assets/data.svg" width="1000" alt="Логическая файловая модель"></picture></a></p>
SQL-база и SQL-дамп не нужны. Схема показывает логические связи файлов, адресов и курсоров. Таблиц СУБД, физических внешних ключей и SQL-миграций в проекте нет.

<details><summary>🗄️ Полный каталог файлов данных</summary>

[Очереди, журналы, индексы и приватная конфигурация](docs/DATA.md). [Все поля настроек и состояния](docs/SETTINGS.md).
</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="history"></a>
<a id="-история-изменений"></a>

## 🕘 История изменений

История выпусков помогает проследить изменения системы рассылок.

<details><summary>📦 2.2.0 · 15.11.2026</summary>

Мастер установки, публичная демонстрация только для чтения, единая главная страница, руководство и установочный комплект.
</details>

<details><summary>📦 2.1.0 · 15.11.2026</summary>

Обновление панели, форм, показателей, предпросмотра и адаптивной компоновки.
</details>

<details><summary>📦 2.0.0 · 14.11.2026</summary>

Разделение имитации и реальной очереди, усиление проверки запросов и обработки ошибок.
</details>

[Полная история изменений](CHANGELOG.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="docs"></a>
<a id="-документация"></a>

## 📚 Документация

В руководствах собраны инструкции для пользователей и сопровождающих системы рассылок.

<table width="100%"><thead><tr><th width="330" align="left">Документ</th><th width="670" align="left">Назначение</th></tr></thead><tbody><tr><td align="left" valign="top"><a href="docs/INDEX.md">Индекс документации</a></td><td align="left" valign="top">Все руководства и каталоги</td></tr><tr><td align="left" valign="top"><a href="INSTALL.html"><strong>🛠️ Установка</strong></a></td><td align="left" valign="top">Требования, мастер и восстановление</td></tr><tr><td align="left" valign="top"><a href="help.html">Руководство</a></td><td align="left" valign="top">Работа с разделами системы</td></tr><tr><td align="left" valign="top"><a href="SECURITY.md">Безопасность</a></td><td align="left" valign="top">Правила доступа и сообщения об уязвимостях</td></tr><tr><td align="left" valign="top"><a href="docs/SUPPLY.md">Состав выпуска</a></td><td align="left" valign="top">Архивы, подпись и контрольные суммы</td></tr></tbody></table>

<p align="right"><a href="#sections">↑ К разделам</a></p>

<!-- wdsr-attribution:start -->


<hr>

<p align="center">
  <strong><a href="https://wdsr.ru/">Создание сайтов WDSR.RU</a></strong><br>
  © 2026 Общество с ограниченной ответственностью «Веб Девелопмент Систем Рус»<br>
  <strong>ИНН</strong> 5043091883 &nbsp;·&nbsp; <strong>КПП</strong> 504301001 &nbsp;·&nbsp; <strong>ОГРН</strong> 1255000092995
</p>

<p align="center">
  Разработчик<br>
  <strong>Пыников Дмитрий Дмитриевич</strong> &nbsp;·&nbsp; <a href="https://t.me/pynikovdd">@pynikovdd</a>
</p>

<p align="center">
  <a href="https://vk.com/pynikovdd"><img src="docs/assets/wdsr/vk.svg" width="112" height="32" alt="ВКонтакте — @pynikovdd"></a>
  <a href="https://dzen.ru/pynikovdd"><img src="docs/assets/wdsr/dzen.svg" width="112" height="32" alt="Дзен — @pynikovdd"></a>
  <a href="https://t.me/pynikovdd"><img src="docs/assets/wdsr/telegram.svg" width="112" height="32" alt="Telegram — @pynikovdd"></a>
  <a href="https://max.ru/pynikovdd"><img src="docs/assets/wdsr/max.svg" width="112" height="32" alt="MAX — @pynikovdd"></a>
  <a href="https://x.com/pynikovdd"><img src="docs/assets/wdsr/x.svg" width="112" height="32" alt="X — @pynikovdd"></a>
  <a href="https://www.youtube.com/@pynikovdd"><img src="docs/assets/wdsr/youtube.svg" width="112" height="32" alt="YouTube — @pynikovdd"></a>
  <a href="https://rutube.ru/u/pynikovdd/"><img src="docs/assets/wdsr/rutube.svg" width="112" height="32" alt="RUTUBE — @pynikovdd"></a>
</p>

<p align="center"><a href="NOTICE">Сведения о правообладателе</a></p>


<!-- wdsr-attribution:end -->
