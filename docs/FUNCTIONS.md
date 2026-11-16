# Каталог функций ядра

<table width="100%"><thead><tr><th width="330" align="left">Функция</th><th width="670" align="left">Назна&shy;че&shy;ние</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>cfg</code></td><td align="left" valign="top" width="67%">Чтение параметра приватной кон&shy;фи&shy;гу&shy;ра&shy;ции</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data_dir</code></td><td align="left" valign="top" width="67%">Путь текущего при&shy;ват&shy;ного хранилища</td></tr>
<tr><td align="left" valign="top" width="33%"><code>pathf</code></td><td align="left" valign="top" width="67%">Абсо&shy;лют&shy;ный путь файла данных</td></tr>
<tr><td align="left" valign="top" width="33%"><code>h</code></td><td align="left" valign="top" width="67%">Экра&shy;ни&shy;ро&shy;ва&shy;ние HTML</td></tr>
<tr><td align="left" valign="top" width="33%"><code>now</code></td><td align="left" valign="top" width="67%">Локальная временная метка</td></tr>
<tr><td align="left" valign="top" width="33%"><code>now_ts</code></td><td align="left" valign="top" width="67%">Время Unix</td></tr>
<tr><td align="left" valign="top" width="33%"><code>short_text</code></td><td align="left" valign="top" width="67%">Огра&shy;ни&shy;че&shy;ние длины диа&shy;гно&shy;сти&shy;че&shy;ского текста</td></tr>
<tr><td align="left" valign="top" width="33%"><code>ensure_dirs</code></td><td align="left" valign="top" width="67%">Под&shy;го&shy;товка файлов соб&shy;ствен&shy;ной установки; в обзоре только проверка</td></tr>
<tr><td align="left" valign="top" width="33%"><code>read_json</code></td><td align="left" valign="top" width="67%">Чтение и проверка JSON</td></tr>
<tr><td align="left" valign="top" width="33%"><code>write_json</code></td><td align="left" valign="top" width="67%">Атомарная запись JSON с временным файлом</td></tr>
<tr><td align="left" valign="top" width="33%"><code>append_line</code></td><td align="left" valign="top" width="67%">Добав&shy;ле&shy;ние строки под бло&shy;ки&shy;ров&shy;кой</td></tr>
<tr><td align="left" valign="top" width="33%"><code>log_event</code></td><td align="left" valign="top" width="67%">Запись события с кон&shy;тек&shy;стом</td></tr>
<tr><td align="left" valign="top" width="33%"><code>default_settings</code></td><td align="left" valign="top" width="67%">Полный набор пара&shy;мет&shy;ров по умолчанию</td></tr>
<tr><td align="left" valign="top" width="33%"><code>get_settings</code></td><td align="left" valign="top" width="67%">Объ&shy;еди&shy;не&shy;ние сохранён&shy;ных и стан&shy;дарт&shy;ных настроек</td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_settings</code></td><td align="left" valign="top" width="67%">Валидация полей и запись нужного раздела</td></tr>
<tr><td align="left" valign="top" width="33%"><code>default_state</code></td><td align="left" valign="top" width="67%">Начальное состояние очереди и счётчиков</td></tr>
<tr><td align="left" valign="top" width="33%"><code>get_state</code></td><td align="left" valign="top" width="67%">Чтение состояния и периодов; сохранён&shy;ный снимок в обзоре</td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_state</code></td><td align="left" valign="top" width="67%">Запись состояния обработки</td></tr>
<tr><td align="left" valign="top" width="33%"><code>get_domain_state</code></td><td align="left" valign="top" width="67%">Чтение доменных огра&shy;ни&shy;че&shy;ний выбран&shy;ного режима</td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_domain_state</code></td><td align="left" valign="top" width="67%">Запись доменных пауз</td></tr>
<tr><td align="left" valign="top" width="33%"><code>current_base_url</code></td><td align="left" valign="top" width="67%">Базовый URL для ссылок при&shy;ло&shy;же&shy;ния</td></tr>
<tr><td align="left" valign="top" width="33%"><code>panel_key</code></td><td align="left" valign="top" width="67%">Служебный ключ соб&shy;ствен&shy;ной установки</td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_authorized</code></td><td align="left" valign="top" width="67%">Проверка сессии и отпечатка доступа</td></tr>
<tr><td align="left" valign="top" width="33%"><code>require_auth_json</code></td><td align="left" valign="top" width="67%">Отказ JSON при отсут&shy;ствии авто&shy;ри&shy;за&shy;ции</td></tr>
<tr><td align="left" valign="top" width="33%"><code>json_response</code></td><td align="left" valign="top" width="67%">Ответ JSON с кодом HTTP</td></tr>
<tr><td align="left" valign="top" width="33%"><code>normalize_email</code></td><td align="left" valign="top" width="67%">Нор&shy;ма&shy;ли&shy;за&shy;ция адреса полу&shy;ча&shy;теля</td></tr>
<tr><td align="left" valign="top" width="33%"><code>valid_email</code></td><td align="left" valign="top" width="67%">Проверка формата и длины адреса</td></tr>
<tr><td align="left" valign="top" width="33%"><code>email_domain</code></td><td align="left" valign="top" width="67%">Выделение почтового домена</td></tr>
<tr><td align="left" valign="top" width="33%"><code>email_hash</code></td><td align="left" valign="top" width="67%">Индексный MD5 адреса; не пароль</td></tr>
<tr><td align="left" valign="top" width="33%"><code>hash_path</code></td><td align="left" valign="top" width="67%">Путь пре&shy;фикс&shy;ного индекса адресов</td></tr>
<tr><td align="left" valign="top" width="33%"><code>hash_exists_kind</code></td><td align="left" valign="top" width="67%">Проверка наличия адреса в индексе</td></tr>
<tr><td align="left" valign="top" width="33%"><code>hash_add_kind</code></td><td align="left" valign="top" width="67%">Добав&shy;ле&shy;ние адреса в индекс без дублей</td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_suppressed</code></td><td align="left" valign="top" width="67%">Проверка исклю&shy;че&shy;ний и уже отправ&shy;лен&shy;ных адресов</td></tr>
<tr><td align="left" valign="top" width="33%"><code>add_suppression</code></td><td align="left" valign="top" width="67%">Добав&shy;ле&shy;ние исклю&shy;че&shy;ния с причиной</td></tr>
<tr><td align="left" valign="top" width="33%"><code>make_unsubscribe_url</code></td><td align="left" valign="top" width="67%">Генерация под&shy;пи&shy;сан&shy;ной ссылки отписки</td></tr>
<tr><td align="left" valign="top" width="33%"><code>verify_unsubscribe_sig</code></td><td align="left" valign="top" width="67%">Проверка подписи ссылки отписки</td></tr>
<tr><td align="left" valign="top" width="33%"><code>line_count</code></td><td align="left" valign="top" width="67%">Подсчёт строк файла</td></tr>
<tr><td align="left" valign="top" width="33%"><code>file_size_human</code></td><td align="left" valign="top" width="67%">Читаемый размер файла</td></tr>
<tr><td align="left" valign="top" width="33%"><code>effective_daily_limit</code></td><td align="left" valign="top" width="67%">Расчёт лимита с учётом прогрева</td></tr>
<tr><td align="left" valign="top" width="33%"><code>allowed_time_window</code></td><td align="left" valign="top" width="67%">Расчёт раз&shy;решён&shy;ного времени обработки</td></tr>
<tr><td align="left" valign="top" width="33%"><code>can_send_now</code></td><td align="left" valign="top" width="67%">Проверка дневных, часовых, гло&shy;баль&shy;ных и доменных огра&shy;ни&shy;че&shy;ний</td></tr>
<tr><td align="left" valign="top" width="33%"><code>parse_queue_line</code></td><td align="left" valign="top" width="67%">Разбор строки адреса и попыток</td></tr>
<tr><td align="left" valign="top" width="33%"><code>append_queue</code></td><td align="left" valign="top" width="67%">Добав&shy;ле&shy;ние адреса в очередь</td></tr>
<tr><td align="left" valign="top" width="33%"><code>next_queue_item</code></td><td align="left" valign="top" width="67%">Чтение сле&shy;ду&shy;ю&shy;щего адреса по курсору</td></tr>
<tr><td align="left" valign="top" width="33%"><code>import_file</code></td><td align="left" valign="top" width="67%">Проверка TXT/CSV, исклю&shy;че&shy;ние дублей и импорт</td></tr>
<tr><td align="left" valign="top" width="33%"><code>redistribute_queue</code></td><td align="left" valign="top" width="67%">Пере&shy;стро&shy;е&shy;ние остатка очереди между доменами</td></tr>
<tr><td align="left" valign="top" width="33%"><code>personalize</code></td><td align="left" valign="top" width="67%">Под&shy;ста&shy;новка пере&shy;мен&shy;ных письма с экра&shy;ни&shy;ро&shy;ва&shy;нием HTML</td></tr>
<tr><td align="left" valign="top" width="33%"><code>smtpbz_send</code></td><td align="left" valign="top" width="67%">Защищён&shy;ный HTTP-транспорт или имитация</td></tr>
<tr><td align="left" valign="top" width="33%"><code>classify_response</code></td><td align="left" valign="top" width="67%">Клас&shy;си&shy;фи&shy;ка&shy;ция ответа про&shy;вай&shy;дера и ошибок</td></tr>
<tr><td align="left" valign="top" width="33%"><code>send_step</code></td><td align="left" valign="top" width="67%">Обработка огра&shy;ни&shy;чен&shy;ной пачки без потери курсора</td></tr>
<tr><td align="left" valign="top" width="33%"><code>diagnostics</code></td><td align="left" valign="top" width="67%">Проверка среды и доступ&shy;но&shy;сти данных</td></tr>
<tr><td align="left" valign="top" width="33%"><code>status_payload</code></td><td align="left" valign="top" width="67%">Фор&shy;ми&shy;ро&shy;ва&shy;ние состояния интер&shy;фейса</td></tr>
<tr><td align="left" valign="top" width="33%"><code>message_payload</code></td><td align="left" valign="top" width="67%">Сборка HTML, текста и заго&shy;лов&shy;ков письма</td></tr>
<tr><td align="left" valign="top" width="33%"><code>operation_lock</code></td><td align="left" valign="top" width="67%">Небло&shy;ки&shy;ру&shy;ю&shy;щий экс&shy;клю&shy;зив&shy;ный захват операции</td></tr>
<tr><td align="left" valign="top" width="33%"><code>release_operation</code></td><td align="left" valign="top" width="67%">Осво&shy;бо&shy;жде&shy;ние захва&shy;чен&shy;ной операции</td></tr>
<tr><td align="left" valign="top" width="33%"><code>prepare_simulation</code></td><td align="left" valign="top" width="67%">Создание неза&shy;ви&shy;си&shy;мого снимка очереди</td></tr>
<tr><td align="left" valign="top" width="33%"><code>persist_step</code></td><td align="left" valign="top" width="67%">Согла&shy;со&shy;ван&shy;ное сохра&shy;не&shy;ние курсора и доменных состояний</td></tr>
<tr><td align="left" valign="top" width="33%"><code>validate_start</code></td><td align="left" valign="top" width="67%">Проверка раз&shy;ре&shy;ше&shy;ния отправки и неза&shy;вер&shy;шён&shy;ного запроса</td></tr>
<tr><td align="left" valign="top" width="33%"><code>refresh_periods</code></td><td align="left" valign="top" width="67%">Смена дневных и часовых периодов счётчиков</td></tr>
<tr><td align="left" valign="top" width="33%"><code>resolve_delivery</code></td><td align="left" valign="top" width="67%">Под&shy;твер&shy;жде&shy;ние опе&shy;ра&shy;то&shy;ром неиз&shy;вест&shy;ного резуль&shy;тата без авто&shy;ма&shy;ти&shy;че&shy;ского дубля</td></tr>
</tbody></table>

Источник: [includes/engine.php](../includes/engine.php). Мастер установки реализован классом MailSenderInstaller; вход, атрибуция, конфигурация, учебный набор и публичный диспетчер находятся в отдельных PHP-модулях includes.
