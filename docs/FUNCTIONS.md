# Каталог функций ядра

<table width="100%"><thead><tr><th width="330" align="left">Функция</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>cfg</code></td><td align="left" valign="top">Чтение параметра приватной конфигурации</td></tr>
<tr><td align="left" valign="top"><code>data_dir</code></td><td align="left" valign="top">Путь текущего приватного хранилища</td></tr>
<tr><td align="left" valign="top"><code>pathf</code></td><td align="left" valign="top">Абсолютный путь файла данных</td></tr>
<tr><td align="left" valign="top"><code>h</code></td><td align="left" valign="top">Экранирование HTML</td></tr>
<tr><td align="left" valign="top"><code>now</code></td><td align="left" valign="top">Локальная временная метка</td></tr>
<tr><td align="left" valign="top"><code>now_ts</code></td><td align="left" valign="top">Время Unix</td></tr>
<tr><td align="left" valign="top"><code>short_text</code></td><td align="left" valign="top">Ограничение длины диагностического текста</td></tr>
<tr><td align="left" valign="top"><code>ensure_dirs</code></td><td align="left" valign="top">Подготовка файлов собственной установки; в обзоре только проверка</td></tr>
<tr><td align="left" valign="top"><code>read_json</code></td><td align="left" valign="top">Чтение и проверка JSON</td></tr>
<tr><td align="left" valign="top"><code>write_json</code></td><td align="left" valign="top">Атомарная запись JSON с временным файлом</td></tr>
<tr><td align="left" valign="top"><code>append_line</code></td><td align="left" valign="top">Добавление строки под блокировкой</td></tr>
<tr><td align="left" valign="top"><code>log_event</code></td><td align="left" valign="top">Запись события с контекстом</td></tr>
<tr><td align="left" valign="top"><code>default_settings</code></td><td align="left" valign="top">Полный набор параметров по умолчанию</td></tr>
<tr><td align="left" valign="top"><code>get_settings</code></td><td align="left" valign="top">Объединение сохранённых и стандартных настроек</td></tr>
<tr><td align="left" valign="top"><code>save_settings</code></td><td align="left" valign="top">Валидация полей и запись нужного раздела</td></tr>
<tr><td align="left" valign="top"><code>default_state</code></td><td align="left" valign="top">Начальное состояние очереди и счётчиков</td></tr>
<tr><td align="left" valign="top"><code>get_state</code></td><td align="left" valign="top">Чтение состояния и периодов; сохранённый снимок в обзоре</td></tr>
<tr><td align="left" valign="top"><code>save_state</code></td><td align="left" valign="top">Запись состояния обработки</td></tr>
<tr><td align="left" valign="top"><code>get_domain_state</code></td><td align="left" valign="top">Чтение доменных ограничений выбранного режима</td></tr>
<tr><td align="left" valign="top"><code>save_domain_state</code></td><td align="left" valign="top">Запись доменных пауз</td></tr>
<tr><td align="left" valign="top"><code>current_base_url</code></td><td align="left" valign="top">Базовый URL для ссылок приложения</td></tr>
<tr><td align="left" valign="top"><code>panel_key</code></td><td align="left" valign="top">Служебный ключ собственной установки</td></tr>
<tr><td align="left" valign="top"><code>is_authorized</code></td><td align="left" valign="top">Проверка сессии и отпечатка доступа</td></tr>
<tr><td align="left" valign="top"><code>require_auth_json</code></td><td align="left" valign="top">Отказ JSON при отсутствии авторизации</td></tr>
<tr><td align="left" valign="top"><code>json_response</code></td><td align="left" valign="top">Ответ JSON с кодом HTTP</td></tr>
<tr><td align="left" valign="top"><code>normalize_email</code></td><td align="left" valign="top">Нормализация адреса получателя</td></tr>
<tr><td align="left" valign="top"><code>valid_email</code></td><td align="left" valign="top">Проверка формата и длины адреса</td></tr>
<tr><td align="left" valign="top"><code>email_domain</code></td><td align="left" valign="top">Выделение почтового домена</td></tr>
<tr><td align="left" valign="top"><code>email_hash</code></td><td align="left" valign="top">Индексный MD5 адреса; не пароль</td></tr>
<tr><td align="left" valign="top"><code>hash_path</code></td><td align="left" valign="top">Путь префиксного индекса адресов</td></tr>
<tr><td align="left" valign="top"><code>hash_exists_kind</code></td><td align="left" valign="top">Проверка наличия адреса в индексе</td></tr>
<tr><td align="left" valign="top"><code>hash_add_kind</code></td><td align="left" valign="top">Добавление адреса в индекс без дублей</td></tr>
<tr><td align="left" valign="top"><code>is_suppressed</code></td><td align="left" valign="top">Проверка исключений и уже отправленных адресов</td></tr>
<tr><td align="left" valign="top"><code>add_suppression</code></td><td align="left" valign="top">Добавление исключения с причиной</td></tr>
<tr><td align="left" valign="top"><code>make_unsubscribe_url</code></td><td align="left" valign="top">Генерация подписанной ссылки отписки</td></tr>
<tr><td align="left" valign="top"><code>verify_unsubscribe_sig</code></td><td align="left" valign="top">Проверка подписи ссылки отписки</td></tr>
<tr><td align="left" valign="top"><code>line_count</code></td><td align="left" valign="top">Подсчёт строк файла</td></tr>
<tr><td align="left" valign="top"><code>file_size_human</code></td><td align="left" valign="top">Читаемый размер файла</td></tr>
<tr><td align="left" valign="top"><code>effective_daily_limit</code></td><td align="left" valign="top">Расчёт лимита с учётом прогрева</td></tr>
<tr><td align="left" valign="top"><code>allowed_time_window</code></td><td align="left" valign="top">Расчёт разрешённого времени обработки</td></tr>
<tr><td align="left" valign="top"><code>can_send_now</code></td><td align="left" valign="top">Проверка дневных, часовых, глобальных и доменных ограничений</td></tr>
<tr><td align="left" valign="top"><code>parse_queue_line</code></td><td align="left" valign="top">Разбор строки адреса и попыток</td></tr>
<tr><td align="left" valign="top"><code>append_queue</code></td><td align="left" valign="top">Добавление адреса в очередь</td></tr>
<tr><td align="left" valign="top"><code>next_queue_item</code></td><td align="left" valign="top">Чтение следующего адреса по курсору</td></tr>
<tr><td align="left" valign="top"><code>import_file</code></td><td align="left" valign="top">Проверка TXT/CSV, исключение дублей и импорт</td></tr>
<tr><td align="left" valign="top"><code>redistribute_queue</code></td><td align="left" valign="top">Перестроение остатка очереди между доменами</td></tr>
<tr><td align="left" valign="top"><code>personalize</code></td><td align="left" valign="top">Подстановка переменных письма с экранированием HTML</td></tr>
<tr><td align="left" valign="top"><code>smtpbz_send</code></td><td align="left" valign="top">Защищённый HTTP-транспорт или имитация</td></tr>
<tr><td align="left" valign="top"><code>classify_response</code></td><td align="left" valign="top">Классификация ответа провайдера и ошибок</td></tr>
<tr><td align="left" valign="top"><code>send_step</code></td><td align="left" valign="top">Обработка ограниченной пачки без потери курсора</td></tr>
<tr><td align="left" valign="top"><code>diagnostics</code></td><td align="left" valign="top">Проверка среды и доступности данных</td></tr>
<tr><td align="left" valign="top"><code>status_payload</code></td><td align="left" valign="top">Формирование состояния интерфейса</td></tr>
<tr><td align="left" valign="top"><code>message_payload</code></td><td align="left" valign="top">Сборка HTML, текста и заголовков письма</td></tr>
<tr><td align="left" valign="top"><code>operation_lock</code></td><td align="left" valign="top">Неблокирующий эксклюзивный захват операции</td></tr>
<tr><td align="left" valign="top"><code>release_operation</code></td><td align="left" valign="top">Освобождение захваченной операции</td></tr>
<tr><td align="left" valign="top"><code>prepare_simulation</code></td><td align="left" valign="top">Создание независимого снимка очереди</td></tr>
<tr><td align="left" valign="top"><code>persist_step</code></td><td align="left" valign="top">Согласованное сохранение курсора и доменных состояний</td></tr>
<tr><td align="left" valign="top"><code>validate_start</code></td><td align="left" valign="top">Проверка разрешения отправки и незавершённого запроса</td></tr>
<tr><td align="left" valign="top"><code>refresh_periods</code></td><td align="left" valign="top">Смена дневных и часовых периодов счётчиков</td></tr>
<tr><td align="left" valign="top"><code>resolve_delivery</code></td><td align="left" valign="top">Подтверждение оператором неизвестного результата без автоматического дубля</td></tr>
</tbody></table>

Источник: [includes/engine.php](../includes/engine.php). Мастер установки реализован классом MailSenderInstaller; вход, атрибуция, конфигурация, учебный набор и публичный диспетчер находятся в отдельных PHP-модулях includes.
