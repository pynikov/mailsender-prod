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

<table width="100%"><thead><tr><th width="330">Характеристика</th><th width="670">Описание</th></tr></thead><tbody><tr><td>Назначение</td><td>Одно рабочее пространство владельца для почтовой кампании</td></tr><tr><td>Доступ</td><td>Публичный обзор; собственная установка с email и паролем владельца</td></tr><tr><td>Хранение</td><td>Файлы JSON, TXT, TSV и индексы адресов; SQL не требуется</td></tr><tr><td>Обработка</td><td>Короткие браузерные запросы; без фоновой службы и cron</td></tr><tr><td>Поставка</td><td>Установочный ZIP для хостинга и исходный комплект</td></tr><tr><td>Лицензия</td><td><a href="LICENSE">WDSR Attribution License 1.0</a> · <a href="NOTICE">Правообладатель</a></td></tr></tbody></table>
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

<details><summary>🖥️ Главная страница</summary>

**Роль:** Посетитель. **Состояние:** Описание и вход в публичный обзор. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/entry-desktop.jpg"><img src="screenshots/2.2.0/entry-desktop.jpg" width="900" alt="Главная страница — MailSender 2.2.0"></a>
</details>

<details><summary>🖥️ Отправка</summary>

**Роль:** Посетитель обзора. **Состояние:** Кампания на паузе; 195 имитаций. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/send-desktop.jpg"><img src="screenshots/2.2.0/send-desktop.jpg" width="900" alt="Отправка — MailSender 2.2.0"></a>
</details>

<details><summary>🖥️ Импорт</summary>

**Роль:** Посетитель обзора. **Состояние:** Форма загрузки заблокирована. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/import-desktop.jpg"><img src="screenshots/2.2.0/import-desktop.jpg" width="900" alt="Импорт — MailSender 2.2.0"></a>
</details>

<details><summary>🖥️ Настройки</summary>

**Роль:** Посетитель обзора. **Состояние:** Лимиты и прогрев доступны для чтения. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/settings-desktop.jpg"><img src="screenshots/2.2.0/settings-desktop.jpg" width="900" alt="Настройки — MailSender 2.2.0"></a>
</details>

<details><summary>🖥️ Письмо</summary>

**Роль:** Посетитель обзора. **Состояние:** Отправитель и содержание учебного письма. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/template-desktop.jpg"><img src="screenshots/2.2.0/template-desktop.jpg" width="900" alt="Письмо — MailSender 2.2.0"></a>
</details>

<details><summary>🖥️ Журнал и экспорт</summary>

**Роль:** Посетитель обзора. **Состояние:** Семь типов выгрузки. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/logs-desktop.jpg"><img src="screenshots/2.2.0/logs-desktop.jpg" width="900" alt="Журнал и экспорт — MailSender 2.2.0"></a>
</details>

<details><summary>🖥️ Инструменты</summary>

**Роль:** Посетитель обзора. **Состояние:** Изменяющие операции отключены. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/tools-desktop.jpg"><img src="screenshots/2.2.0/tools-desktop.jpg" width="900" alt="Инструменты — MailSender 2.2.0"></a>
</details>

<details><summary>🖥️ Инструменты на телефоне</summary>

**Роль:** Посетитель обзора. **Состояние:** Мобильная компоновка 390 px. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/tools-mobile.jpg"><img src="screenshots/2.2.0/tools-mobile.jpg" width="900" alt="Инструменты на телефоне — MailSender 2.2.0"></a>
</details>

<details><summary>🖥️ Предпросмотр письма</summary>

**Роль:** Посетитель обзора. **Состояние:** Изолированный просмотр без отправки. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/preview-mobile.jpg"><img src="screenshots/2.2.0/preview-mobile.jpg" width="900" alt="Предпросмотр письма — MailSender 2.2.0"></a>
</details>

<details><summary>🖥️ Главная на телефоне</summary>

**Роль:** Посетитель. **Состояние:** Описание и вход в обзор при ширине 390 px. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/entry-mobile.jpg"><img src="screenshots/2.2.0/entry-mobile.jpg" width="900" alt="Главная на телефоне — MailSender 2.2.0"></a>
</details>

<details><summary>🖥️ Начало установки</summary>

**Роль:** Установщик. **Состояние:** Отдельный стенд; рабочие данные не используются. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/install-welcome.jpg"><img src="screenshots/2.2.0/install-welcome.jpg" width="900" alt="Начало установки — MailSender 2.2.0"></a>
</details>

<details><summary>🖥️ Проверка хостинга</summary>

**Роль:** Установщик. **Состояние:** Отдельный стенд; рабочие данные не используются. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/install-requirements.jpg"><img src="screenshots/2.2.0/install-requirements.jpg" width="900" alt="Проверка хостинга — MailSender 2.2.0"></a>
</details>

<details><summary>🖥️ Параметры установки</summary>

**Роль:** Установщик. **Состояние:** Отдельный стенд; рабочие данные не используются. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/install-settings.jpg"><img src="screenshots/2.2.0/install-settings.jpg" width="900" alt="Параметры установки — MailSender 2.2.0"></a>
</details>

<details><summary>🖥️ Создание владельца</summary>

**Роль:** Установщик. **Состояние:** Отдельный стенд; рабочие данные не используются. Версия 2.2.0, 15.11.2026. Снимок окна браузера; длинные формы продолжаются ниже видимой области.

<a href="screenshots/2.2.0/install-owner.jpg"><img src="screenshots/2.2.0/install-owner.jpg" width="900" alt="Создание владельца — MailSender 2.2.0"></a>
</details>

[Полная карта экранов и состояний](docs/SCREENS.md).



---


### Панель владельца собственной установки

Учебная установка версии 2.2.0: шесть рабочих разделов владельца с доступными действиями. Внешняя отправка отключена.

<details><summary><strong>👤 Отправка — владелец</strong></summary>

<p align="center"><a href="screenshots/2.2.0/owner/send-1440.png"><img src="screenshots/2.2.0/owner/send-1440.png" width="900" alt="MailSender 2.2.0 — Отправка владельца на отдельной учебной установке"></a></p>

</details>

<details><summary><strong>👤 Импорт — владелец</strong></summary>

<p align="center"><a href="screenshots/2.2.0/owner/import-1440.png"><img src="screenshots/2.2.0/owner/import-1440.png" width="900" alt="MailSender 2.2.0 — Импорт владельца на отдельной учебной установке"></a></p>

</details>

<details><summary><strong>👤 Настройки — владелец</strong></summary>

<p align="center"><a href="screenshots/2.2.0/owner/settings-1440.png"><img src="screenshots/2.2.0/owner/settings-1440.png" width="900" alt="MailSender 2.2.0 — Настройки владельца на отдельной учебной установке"></a></p>

</details>

<details><summary><strong>👤 Письмо — владелец</strong></summary>

<p align="center"><a href="screenshots/2.2.0/owner/template-1440.png"><img src="screenshots/2.2.0/owner/template-1440.png" width="900" alt="MailSender 2.2.0 — Письмо владельца на отдельной учебной установке"></a></p>

</details>

<details><summary><strong>👤 Журнал и экспорт — владелец</strong></summary>

<p align="center"><a href="screenshots/2.2.0/owner/logs-1440.png"><img src="screenshots/2.2.0/owner/logs-1440.png" width="900" alt="MailSender 2.2.0 — Журнал и экспорт владельца на отдельной учебной установке"></a></p>

</details>

<details><summary><strong>👤 Инструменты — владелец</strong></summary>

<p align="center"><a href="screenshots/2.2.0/owner/tools-1440.png"><img src="screenshots/2.2.0/owner/tools-1440.png" width="900" alt="MailSender 2.2.0 — Инструменты владельца на отдельной учебной установке"></a></p>

</details>

[Все изображения, формы входа, подтверждения и мобильные экраны](docs/SCREENS.md) · [Карта интерфейса](docs/UI_MAP.json).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="architecture"></a>
<a id="-архитектура-комплекса"></a>

## 🧭 Архитектура

<p><a href="docs/assets/platform.svg"><picture><source media="(max-width: 640px)" srcset="docs/assets/platform-mobile.svg"><img src="docs/assets/platform.svg" width="1000" alt="Архитектура MailSender"></picture></a></p>
<details><summary>🧱 Компоненты платформы</summary>

<table width="100%"><thead><tr><th width="250">Компонент</th><th width="450">Ответственность</th><th width="300">Связь</th></tr></thead><tbody><tr><td>Браузер</td><td>Навигация, формы, цикл обработки</td><td>HTTPS и JSON</td></tr><tr><td>PHP</td><td>Вход, CSRF, валидация, очередь</td><td>Файлы и HTTP API</td></tr><tr><td>SMTP.BZ</td><td>Приём письма по API</td><td>Только при разрешённой реальной отправке</td></tr><tr><td>Хранилище</td><td>Конфигурация, очереди, журналы</td><td>Приватная папка вне web-root</td></tr></tbody></table>

</details>

<p><a href="docs/assets/server.svg"><picture><source media="(max-width: 640px)" srcset="docs/assets/server-mobile.svg"><img src="docs/assets/server.svg" width="1000" alt="Сервер и границы доступа"></picture></a></p>
<details><summary>🔐 Границы доступа</summary>

<table width="100%"><thead><tr><th width="330">Область</th><th width="670">Доступ</th></tr></thead><tbody><tr><td>Главная и справка</td><td>Публичное чтение</td></tr><tr><td>Панель владельца</td><td>После проверки email и пароля</td></tr><tr><td>Публичная демонстрация</td><td>GET и HEAD; серверная блокировка записи</td></tr><tr><td>Приватные файлы</td><td>Файловый доступ PHP; запрет HTTP</td></tr><tr><td>Реальная отправка</td><td>Только своя копия: ключ + серверное разрешение + выключенная имитация</td></tr></tbody></table>

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="structure"></a>
<a id="-структура-проекта"></a>

## 📂 Структура проекта

<p align="center"><a href="docs/assets/structure.svg"><picture><source media="(max-width: 600px)" srcset="docs/assets/structure-mobile.svg"><img src="docs/assets/structure.svg" width="1000" alt="Структура исходников MailSender"></picture></a></p>

[Все файлы, каталоги и прямые количества](docs/FILES.md) · [Манифест исходников](docs/RELEASE-MANIFEST.json). Конфигурация своей установки, рабочие получатели и журналы хранятся отдельно от исходников.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="public"></a>
<a id="-публичная-часть"></a>

## 🌐 Публичная часть

<table width="100%"><thead><tr><th width="330">Страница</th><th width="670">Содержание</th></tr></thead><tbody><tr><td>Главная</td><td>Название, версия, назначение, вход администратора и руководство</td></tr><tr><td>Обзор</td><td>Шесть разделов одной панели; письмо и показатели доступны для чтения</td></tr><tr><td>Руководство</td><td>Содержание, поиск, инструкции по функциям</td></tr><tr><td>Установка</td><td>Требования, шаги мастера и обслуживание</td></tr><tr><td>Отписка</td><td>Подписанная ссылка и подтверждение в собственной установке</td></tr></tbody></table>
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

<details><summary>📂 Отправка</summary>

<table width="100%"><thead><tr><th width="250">Возможности</th><th width="450">Собственная установка</th><th width="300">Публичная демонстрация</th></tr></thead><tbody><tr><td>Показатели, ограничения, запуск, пауза и одиночная порция</td><td>Чтение и управление владельцем</td><td>Только просмотр; изменение отключено</td></tr></tbody></table>

</details>

<details><summary>📂 Импорт</summary>

<table width="100%"><thead><tr><th width="250">Возможности</th><th width="450">Собственная установка</th><th width="300">Публичная демонстрация</th></tr></thead><tbody><tr><td>TXT/CSV, проверка адресов, ограничение размера, удаление дублей</td><td>Чтение и управление владельцем</td><td>Только просмотр; изменение отключено</td></tr></tbody></table>

</details>

<details><summary>📂 Настройки</summary>

<table width="100%"><thead><tr><th width="250">Возможности</th><th width="450">Собственная установка</th><th width="300">Публичная демонстрация</th></tr></thead><tbody><tr><td>Пачка, интервалы, час/день, прогрев, расписание и повторные попытки</td><td>Чтение и управление владельцем</td><td>Только просмотр; изменение отключено</td></tr></tbody></table>

</details>

<details><summary>📂 Письмо</summary>

<table width="100%"><thead><tr><th width="250">Возможности</th><th width="450">Собственная установка</th><th width="300">Публичная демонстрация</th></tr></thead><tbody><tr><td>Отправитель, тема, HTML и текст, переменные, отписка, предпросмотр</td><td>Чтение и управление владельцем</td><td>Только просмотр; изменение отключено</td></tr></tbody></table>

</details>

<details><summary>📂 Журнал и экспорт</summary>

<table width="100%"><thead><tr><th width="250">Возможности</th><th width="450">Собственная установка</th><th width="300">Публичная демонстрация</th></tr></thead><tbody><tr><td>Очередь, отправки, ошибки, имитации, исключения, отписки, события</td><td>Чтение и управление владельцем</td><td>Только просмотр; изменение отключено</td></tr></tbody></table>

</details>

<details><summary>📂 Инструменты</summary>

<table width="100%"><thead><tr><th width="250">Возможности</th><th width="450">Собственная установка</th><th width="300">Публичная демонстрация</th></tr></thead><tbody><tr><td>Распределение доменов, исключения, курсор, паузы и неизвестный результат</td><td>Чтение и управление владельцем</td><td>Только просмотр; изменение отключено</td></tr></tbody></table>

</details>

[Руководство пользователя](help.html) · [Параметры и состояние](docs/SETTINGS.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="admin"></a>
<a id="administration"></a>
<a id="-установка-и-администрирование"></a>

## 🔐 Администрирование

<details><summary>📦 Мастер установки</summary>

<table width="100%"><thead><tr><th width="330">Шаг</th><th width="670">Результат</th></tr></thead><tbody><tr><td>1. Начало</td><td>Требования и состав установки</td></tr><tr><td>2. Хостинг</td><td>PHP, расширения, HTTPS и права</td></tr><tr><td>3. Параметры</td><td>Текущий домен, компания, часовой пояс, приватное хранилище</td></tr><tr><td>4. Владелец</td><td>Email, имя и собственный пароль; хранится хеш</td></tr><tr><td>5. Установка</td><td>Пустая система или учебный набор; атомарное включение</td></tr><tr><td>6. Готово</td><td>Ссылка ко входу; повторная установка закрыта</td></tr></tbody></table>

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

<table width="100%"><thead><tr><th width="330">Модуль</th><th width="670">Назначение</th></tr></thead><tbody><tr><td>index.php</td><td>Диспетчер запросов, вход и действия</td></tr><tr><td>includes/engine.php</td><td>Ядро: 60 функций обработки и проверок</td></tr><tr><td>includes/configuration.php</td><td>Чтение конфигурации и флаги защиты</td></tr><tr><td>includes/public-demo.php</td><td>Статический обзор, разрешённые выгрузки и блокировка записи</td></tr><tr><td>includes/installer.php</td><td>Пошаговая установка и проверка приватной папки</td></tr><tr><td>includes/attribution.php</td><td>Локальная подпись и общий копирайт</td></tr><tr><td>download-release.php</td><td>Скачивание проверенного ZIP вне публичной папки</td></tr><tr><td>includes/demo-data.php</td><td>Новый пустой или учебный набор без перезаписи</td></tr><tr><td>includes/entry.php</td><td>Главная и вход владельца</td></tr><tr><td>includes/page.php</td><td>Представление шести вкладок панели</td></tr><tr><td>includes/installer-view.php</td><td>Экраны мастера установки</td></tr><tr><td>install.php</td><td>Запуск и блокировка мастера</td></tr><tr><td>unsubscribe.php</td><td>Отдельная точка подтверждения отписки</td></tr><tr><td>bin/check.php</td><td>CLI-проверка подписи поставки</td></tr><tr><td>tests/run.py</td><td>Регрессия во временной копии без реальных писем</td></tr></tbody></table>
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

<p><a href="docs/assets/technologies.svg"><picture><source media="(max-width: 640px)" srcset="docs/assets/technologies-mobile.svg"><img src="docs/assets/technologies.svg" width="1000" alt="Технологии MailSender"></picture></a></p>
<details><summary>🧩 Технологии приложения и инструменты</summary>

<table width="100%"><thead><tr><th width="250">Технология</th><th width="450">Версия или контракт</th><th width="300">Использование</th></tr></thead><tbody><tr><td><img src="docs/assets/technology-logos/php.svg" width="28" height="28" alt="PHP"> PHP</td><td>8.3+</td><td>Сервер и установщик</td></tr><tr><td><img src="docs/assets/technology-logos/javascript.svg" width="28" height="28" alt="JavaScript"> JavaScript</td><td>ES2020+</td><td>Запросы, навигация, предпросмотр</td></tr><tr><td><img src="docs/assets/technology-logos/html5.svg" width="28" height="28" alt="HTML5"> HTML5</td><td>Living Standard</td><td>Формы и семантика</td></tr><tr><td><img src="docs/assets/technology-logos/css3.svg" width="28" height="28" alt="CSS"> CSS</td><td>Grid, Flexbox, media queries</td><td>Компоновка и адаптация</td></tr><tr><td><img src="docs/assets/technology-logos/nginx.svg" width="28" height="28" alt="Nginx"> Nginx</td><td>HTTPS + PHP-FPM</td><td>Один из вариантов хостинга</td></tr><tr><td><img src="docs/assets/technology-logos/apache.svg" width="28" height="28" alt="Apache HTTP Server"> Apache HTTP Server</td><td>2.4</td><td>Альтернативный сервер; .htaccess</td></tr><tr><td><img src="docs/assets/technology-logos/linux.svg" width="28" height="28" alt="Linux"> Linux</td><td>Права файлов POSIX</td><td>Среда установщика</td></tr><tr><td><img src="docs/assets/technology-logos/python.svg" width="28" height="28" alt="Python"> Python</td><td>3.12+ для служебных проверок</td><td>Не требуется установленному приложению</td></tr><tr><td><img src="docs/assets/technology-logos/nodejs.svg" width="28" height="28" alt="Node.js"> Node.js</td><td>Проверка синтаксиса JS</td><td>Не требуется установленному приложению</td></tr><tr><td><img src="docs/assets/technology-logos/git.svg" width="28" height="28" alt="Git"> Git</td><td>Система контроля версий</td><td>Подготовка исходников</td></tr><tr><td><img src="docs/assets/technology-logos/github.svg" width="28" height="28" alt="GitHub"> GitHub</td><td>Хранение исходников</td><td>Площадка проекта</td></tr><tr><td><img src="docs/assets/technology-logos/githubactions.svg" width="28" height="28" alt="GitHub Actions"> GitHub Actions</td><td>Среда CI</td><td>Не является зависимостью приложения</td></tr></tbody></table>

</details>

<details><summary>📄 Зависимости и лицензии</summary>

PHP и его расширения используются из среды хостинга. Сторонних PHP-пакетов и npm-пакетов в приложении нет. Иконки Devicon — MIT; реестр источников включён в комплект. Все ресурсы интерфейса локальные. [Подробный каталог](docs/TECHNOLOGIES.md).
</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="data"></a>
<a id="database"></a>
<a id="-модель-данных"></a>

## 💾 Данные и хранение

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

<table width="100%"><thead><tr><th width="330">Документ</th><th width="670">Назначение</th></tr></thead><tbody><tr><td><a href="docs/INDEX.md">Индекс документации</a></td><td>Все руководства и каталоги</td></tr><tr><td><a href="INSTALL.html"><strong>🛠️ Установка</strong></a></td><td>Требования, мастер и восстановление</td></tr><tr><td><a href="help.html">Руководство</a></td><td>Работа с разделами системы</td></tr><tr><td><a href="SECURITY.md">Безопасность</a></td><td>Правила доступа и сообщения об уязвимостях</td></tr><tr><td><a href="docs/SUPPLY.md">Состав выпуска</a></td><td>Архивы, подпись и контрольные суммы</td></tr></tbody></table>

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
