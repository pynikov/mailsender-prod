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

<table width="100%"><thead><tr><th width="330" align="left">Харак&shy;те&shy;ри&shy;стика</th><th width="670" align="left">Описание</th></tr></thead><tbody><tr><td align="left" valign="top" width="33%">Назна&shy;че&shy;ние</td><td align="left" valign="top" width="67%">Одно рабочее про&shy;стран&shy;ство владельца для почтовой кампании</td></tr><tr><td align="left" valign="top" width="33%">Доступ</td><td align="left" valign="top" width="67%">Публичный обзор; соб&shy;ствен&shy;ная установка с email и паролем владельца</td></tr><tr><td align="left" valign="top" width="33%">Хранение</td><td align="left" valign="top" width="67%">Файлы JSON, TXT, TSV и индексы адресов; SQL не требуется</td></tr><tr><td align="left" valign="top" width="33%">Обработка</td><td align="left" valign="top" width="67%">Короткие бра&shy;у&shy;зер&shy;ные запросы; без фоновой службы и cron</td></tr><tr><td align="left" valign="top" width="33%">Поставка</td><td align="left" valign="top" width="67%">Уста&shy;но&shy;воч&shy;ный ZIP для хостинга и исходный комплект</td></tr><tr><td align="left" valign="top" width="33%">Лицензия</td><td align="left" valign="top" width="67%"><a href="LICENSE">WDSR Attribution License 1.0</a> · <a href="NOTICE">Правообладатель</a></td></tr></tbody></table>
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

<table width="100%"><thead><tr><th width="250" align="left">Компонент</th><th width="250" align="left">Ответ&shy;ствен&shy;ность</th><th width="500" align="left">Связь</th></tr></thead><tbody><tr><td align="left" valign="top" width="25%">Браузер</td><td align="left" valign="top" width="25%">Навигация, формы, цикл обработки</td><td align="left" valign="top" width="50%">HTTPS и JSON</td></tr><tr><td align="left" valign="top" width="25%">PHP</td><td align="left" valign="top" width="25%">Вход, CSRF, валидация, очередь</td><td align="left" valign="top" width="50%">Файлы и HTTP API</td></tr><tr><td align="left" valign="top" width="25%">SMTP.BZ</td><td align="left" valign="top" width="25%">Приём письма по API</td><td align="left" valign="top" width="50%">Только при раз&shy;решён&shy;ной реальной отправке</td></tr><tr><td align="left" valign="top" width="25%">Хранилище</td><td align="left" valign="top" width="25%">Кон&shy;фи&shy;гу&shy;ра&shy;ция, очереди, журналы</td><td align="left" valign="top" width="50%">Приватная папка вне web-root</td></tr></tbody></table>

</details>

<p><a href="docs/assets/server.svg"><picture><source media="(max-width: 640px)" srcset="docs/assets/server-mobile.svg"><img src="docs/assets/server.svg" width="1000" alt="Сервер и границы доступа"></picture></a></p>
<details><summary>🔐 Границы доступа</summary>

<table width="100%"><thead><tr><th width="330" align="left">Область</th><th width="670" align="left">Доступ</th></tr></thead><tbody><tr><td align="left" valign="top" width="33%">Главная и справка</td><td align="left" valign="top" width="67%">Публичное чтение</td></tr><tr><td align="left" valign="top" width="33%">Панель владельца</td><td align="left" valign="top" width="67%">После проверки email и пароля</td></tr><tr><td align="left" valign="top" width="33%">Публичная демон&shy;стра&shy;ция</td><td align="left" valign="top" width="67%">GET и HEAD; серверная бло&shy;ки&shy;ровка записи</td></tr><tr><td align="left" valign="top" width="33%">Приватные файлы</td><td align="left" valign="top" width="67%">Файловый доступ PHP; запрет HTTP</td></tr><tr><td align="left" valign="top" width="33%">Реальная отправка</td><td align="left" valign="top" width="67%">Только своя копия: ключ + серверное раз&shy;ре&shy;ше&shy;ние + выклю&shy;чен&shy;ная имитация</td></tr></tbody></table>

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

<table width="100%"><thead><tr><th width="330" align="left">Страница</th><th width="670" align="left">Содер&shy;жа&shy;ние</th></tr></thead><tbody><tr><td align="left" valign="top" width="33%">Главная</td><td align="left" valign="top" width="67%">Название, версия, назна&shy;че&shy;ние, вход адми&shy;ни&shy;стра&shy;тора и руко&shy;вод&shy;ство</td></tr><tr><td align="left" valign="top" width="33%">Обзор</td><td align="left" valign="top" width="67%">Шесть разделов одной панели; письмо и пока&shy;за&shy;тели доступны для чтения</td></tr><tr><td align="left" valign="top" width="33%">Руко&shy;вод&shy;ство</td><td align="left" valign="top" width="67%">Содер&shy;жа&shy;ние, поиск, инструк&shy;ции по функциям</td></tr><tr><td align="left" valign="top" width="33%">Установка</td><td align="left" valign="top" width="67%">Тре&shy;бо&shy;ва&shy;ния, шаги мастера и обслу&shy;жи&shy;ва&shy;ние</td></tr><tr><td align="left" valign="top" width="33%">Отписка</td><td align="left" valign="top" width="67%">Под&shy;пи&shy;сан&shy;ная ссылка и под&shy;твер&shy;жде&shy;ние в соб&shy;ствен&shy;ной установке</td></tr></tbody></table>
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

<table width="100%"><thead><tr><th width="250" align="left">Воз&shy;мож&shy;но&shy;сти</th><th width="250" align="left">Соб&shy;ствен&shy;ная установка</th><th width="500" align="left">Публичная демон&shy;стра&shy;ция</th></tr></thead><tbody><tr><td align="left" valign="top" width="25%">Пока&shy;за&shy;тели, огра&shy;ни&shy;че&shy;ния, запуск, пауза и одиночная порция</td><td align="left" valign="top" width="25%">Чтение и управ&shy;ле&shy;ние вла&shy;дель&shy;цем</td><td align="left" valign="top" width="50%">Только просмотр; изменение отключено</td></tr></tbody></table>

</details>

<details><summary>📂 Импорт</summary>

<table width="100%"><thead><tr><th width="250" align="left">Воз&shy;мож&shy;но&shy;сти</th><th width="250" align="left">Соб&shy;ствен&shy;ная установка</th><th width="500" align="left">Публичная демон&shy;стра&shy;ция</th></tr></thead><tbody><tr><td align="left" valign="top" width="25%">TXT/CSV, проверка адресов, огра&shy;ни&shy;че&shy;ние размера, удаление дублей</td><td align="left" valign="top" width="25%">Чтение и управ&shy;ле&shy;ние вла&shy;дель&shy;цем</td><td align="left" valign="top" width="50%">Только просмотр; изменение отключено</td></tr></tbody></table>

</details>

<details><summary>📂 Настройки</summary>

<table width="100%"><thead><tr><th width="250" align="left">Воз&shy;мож&shy;но&shy;сти</th><th width="250" align="left">Соб&shy;ствен&shy;ная установка</th><th width="500" align="left">Публичная демон&shy;стра&shy;ция</th></tr></thead><tbody><tr><td align="left" valign="top" width="25%">Пачка, интервалы, час/день, прогрев, рас&shy;пи&shy;са&shy;ние и повторные попытки</td><td align="left" valign="top" width="25%">Чтение и управ&shy;ле&shy;ние вла&shy;дель&shy;цем</td><td align="left" valign="top" width="50%">Только просмотр; изменение отключено</td></tr></tbody></table>

</details>

<details><summary>📂 Письмо</summary>

<table width="100%"><thead><tr><th width="250" align="left">Воз&shy;мож&shy;но&shy;сти</th><th width="250" align="left">Соб&shy;ствен&shy;ная установка</th><th width="500" align="left">Публичная демон&shy;стра&shy;ция</th></tr></thead><tbody><tr><td align="left" valign="top" width="25%">Отпра&shy;ви&shy;тель, тема, HTML и текст, пере&shy;мен&shy;ные, отписка, пред&shy;про&shy;смотр</td><td align="left" valign="top" width="25%">Чтение и управ&shy;ле&shy;ние вла&shy;дель&shy;цем</td><td align="left" valign="top" width="50%">Только просмотр; изменение отключено</td></tr></tbody></table>

</details>

<details><summary>📂 Журнал и экспорт</summary>

<table width="100%"><thead><tr><th width="250" align="left">Воз&shy;мож&shy;но&shy;сти</th><th width="250" align="left">Соб&shy;ствен&shy;ная установка</th><th width="500" align="left">Публичная демон&shy;стра&shy;ция</th></tr></thead><tbody><tr><td align="left" valign="top" width="25%">Очередь, отправки, ошибки, имитации, исклю&shy;че&shy;ния, отписки, события</td><td align="left" valign="top" width="25%">Чтение и управ&shy;ле&shy;ние вла&shy;дель&shy;цем</td><td align="left" valign="top" width="50%">Только просмотр; изменение отключено</td></tr></tbody></table>

</details>

<details><summary>📂 Инструменты</summary>

<table width="100%"><thead><tr><th width="250" align="left">Воз&shy;мож&shy;но&shy;сти</th><th width="250" align="left">Соб&shy;ствен&shy;ная установка</th><th width="500" align="left">Публичная демон&shy;стра&shy;ция</th></tr></thead><tbody><tr><td align="left" valign="top" width="25%">Рас&shy;пре&shy;де&shy;ле&shy;ние доменов, исклю&shy;че&shy;ния, курсор, паузы и неиз&shy;вест&shy;ный результат</td><td align="left" valign="top" width="25%">Чтение и управ&shy;ле&shy;ние вла&shy;дель&shy;цем</td><td align="left" valign="top" width="50%">Только просмотр; изменение отключено</td></tr></tbody></table>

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

<table width="100%"><thead><tr><th width="330" align="left">Шаг</th><th width="670" align="left">Результат</th></tr></thead><tbody><tr><td align="left" valign="top" width="33%">1. Начало</td><td align="left" valign="top" width="67%">Тре&shy;бо&shy;ва&shy;ния и состав установки</td></tr><tr><td align="left" valign="top" width="33%">2. Хостинг</td><td align="left" valign="top" width="67%">PHP, рас&shy;ши&shy;ре&shy;ния, HTTPS и права</td></tr><tr><td align="left" valign="top" width="33%">3. Параметры</td><td align="left" valign="top" width="67%">Текущий домен, компания, часовой пояс, приватное хранилище</td></tr><tr><td align="left" valign="top" width="33%">4. Владелец</td><td align="left" valign="top" width="67%">Email, имя и соб&shy;ствен&shy;ный пароль; хранится хеш</td></tr><tr><td align="left" valign="top" width="33%">5. Установка</td><td align="left" valign="top" width="67%">Пустая система или учебный набор; атомарное включение</td></tr><tr><td align="left" valign="top" width="33%">6. Готово</td><td align="left" valign="top" width="67%">Ссылка ко входу; повторная установка закрыта</td></tr></tbody></table>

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

<table width="100%"><thead><tr><th width="330" align="left">Модуль</th><th width="670" align="left">Назна&shy;че&shy;ние</th></tr></thead><tbody><tr><td align="left" valign="top" width="33%">index.php</td><td align="left" valign="top" width="67%">Диспетчер запросов, вход и действия</td></tr><tr><td align="left" valign="top" width="33%"><a href="includes/engine.php" title="includes/engine.php">engine</a></td><td align="left" valign="top" width="67%">Ядро: 60 функций обработки и проверок</td></tr><tr><td align="left" valign="top" width="33%"><a href="includes/configuration.php" title="includes/configuration.php">configuration</a></td><td align="left" valign="top" width="67%">Чтение кон&shy;фи&shy;гу&shy;ра&shy;ции и флаги защиты</td></tr><tr><td align="left" valign="top" width="33%"><a href="includes/public-demo.php" title="includes/public-demo.php">public demo</a></td><td align="left" valign="top" width="67%">Ста&shy;ти&shy;че&shy;ский обзор, раз&shy;решён&shy;ные выгрузки и бло&shy;ки&shy;ровка записи</td></tr><tr><td align="left" valign="top" width="33%"><a href="includes/installer.php" title="includes/installer.php">installer</a></td><td align="left" valign="top" width="67%">Пошаговая установка и проверка приватной папки</td></tr><tr><td align="left" valign="top" width="33%"><a href="includes/attribution.php" title="includes/attribution.php">attribution</a></td><td align="left" valign="top" width="67%">Локальная подпись и общий копирайт</td></tr><tr><td align="left" valign="top" width="33%"><a href="download-release.php" title="download-release.php">download release</a></td><td align="left" valign="top" width="67%">Ска&shy;чи&shy;ва&shy;ние про&shy;ве&shy;рен&shy;ного ZIP вне публичной папки</td></tr><tr><td align="left" valign="top" width="33%"><a href="includes/demo-data.php" title="includes/demo-data.php">demo data</a></td><td align="left" valign="top" width="67%">Новый пустой или учебный набор без пере&shy;за&shy;писи</td></tr><tr><td align="left" valign="top" width="33%"><a href="includes/entry.php" title="includes/entry.php">entry</a></td><td align="left" valign="top" width="67%">Главная и вход владельца</td></tr><tr><td align="left" valign="top" width="33%"><a href="includes/page.php" title="includes/page.php">page</a></td><td align="left" valign="top" width="67%">Пред&shy;став&shy;ле&shy;ние шести вкладок панели</td></tr><tr><td align="left" valign="top" width="33%"><a href="includes/installer-view.php" title="includes/installer-view.php">installer view</a></td><td align="left" valign="top" width="67%">Экраны мастера установки</td></tr><tr><td align="left" valign="top" width="33%">install.php</td><td align="left" valign="top" width="67%">Запуск и бло&shy;ки&shy;ровка мастера</td></tr><tr><td align="left" valign="top" width="33%"><a href="unsubscribe.php" title="unsubscribe.php">unsubscribe</a></td><td align="left" valign="top" width="67%">Отдельная точка под&shy;твер&shy;жде&shy;ния отписки</td></tr><tr><td align="left" valign="top" width="33%">bin/check.php</td><td align="left" valign="top" width="67%">CLI-проверка подписи поставки</td></tr><tr><td align="left" valign="top" width="33%">tests/run.py</td><td align="left" valign="top" width="67%">Регрессия во временной копии без реальных писем</td></tr></tbody></table>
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

<table width="100%"><thead><tr><th width="330" align="left">Тех&shy;но&shy;ло&shy;гия</th><th width="670" align="left">При&shy;ме&shy;не&shy;ние</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">PHP</td><td align="left" valign="top" width="67%">Формирует страницы и обра&shy;ба&shy;ты&shy;вает запросы на сервере.</td></tr>
<tr><td align="left" valign="top" width="33%">Python</td><td align="left" valign="top" width="67%">Выполняет служебные сценарии проекта.</td></tr>
<tr><td align="left" valign="top" width="33%">JavaScript</td><td align="left" valign="top" width="67%">Обра&shy;ба&shy;ты&shy;вает действия поль&shy;зо&shy;ва&shy;теля в браузере.</td></tr>
<tr><td align="left" valign="top" width="33%">HTML5</td><td align="left" valign="top" width="67%">Задаёт структуру страниц и форм.</td></tr>
<tr><td align="left" valign="top" width="33%">CSS3</td><td align="left" valign="top" width="67%">Оформляет интерфейс для ком&shy;пью&shy;тера и телефона.</td></tr>
<tr><td align="left" valign="top" width="33%">Linux</td><td align="left" valign="top" width="67%">Служит опе&shy;ра&shy;ци&shy;он&shy;ной средой веб-сервера.</td></tr>
<tr><td align="left" valign="top" width="33%">Nginx</td><td align="left" valign="top" width="67%">Принимает HTTP-запросы и обслу&shy;жи&shy;вает сайт.</td></tr>
<tr><td align="left" valign="top" width="33%">Apache</td><td align="left" valign="top" width="67%">Обслу&shy;жи&shy;вает веб-при&shy;ло&shy;же&shy;ние на сов&shy;ме&shy;сти&shy;мом хостинге.</td></tr>
<tr><td align="left" valign="top" width="33%">Node.js</td><td align="left" valign="top" width="67%">Проверяет JavaScript в инстру&shy;мен&shy;тах разработки.</td></tr>
<tr><td align="left" valign="top" width="33%">Git</td><td align="left" valign="top" width="67%">Хранит изменения исходного кода.</td></tr>
<tr><td align="left" valign="top" width="33%">GitHub</td><td align="left" valign="top" width="67%">Размещает репо&shy;зи&shy;то&shy;рий проекта.</td></tr>
<tr><td align="left" valign="top" width="33%">GitHub Actions</td><td align="left" valign="top" width="67%">Запускает проверки репозитория.</td></tr>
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

<table width="100%"><thead><tr><th width="330" align="left">Документ</th><th width="670" align="left">Назна&shy;че&shy;ние</th></tr></thead><tbody><tr><td align="left" valign="top" width="33%"><a href="docs/INDEX.md">Индекс документации</a></td><td align="left" valign="top" width="67%">Все руко&shy;вод&shy;ства и каталоги</td></tr><tr><td align="left" valign="top" width="33%"><a href="INSTALL.html"><strong>🛠️ Установка</strong></a></td><td align="left" valign="top" width="67%">Тре&shy;бо&shy;ва&shy;ния, мастер и вос&shy;ста&shy;нов&shy;ле&shy;ние</td></tr><tr><td align="left" valign="top" width="33%"><a href="help.html">Руководство</a></td><td align="left" valign="top" width="67%">Работа с разделами системы</td></tr><tr><td align="left" valign="top" width="33%"><a href="SECURITY.md">Безопасность</a></td><td align="left" valign="top" width="67%">Правила доступа и сообщения об уяз&shy;ви&shy;мо&shy;стях</td></tr><tr><td align="left" valign="top" width="33%"><a href="docs/SUPPLY.md">Состав выпуска</a></td><td align="left" valign="top" width="67%">Архивы, подпись и кон&shy;троль&shy;ные суммы</td></tr></tbody></table>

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
