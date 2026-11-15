# Каталог функций ядра

<table width="100%"><thead><tr><th align="left" width="330">Функция</th><th align="left" width="670">Назначение</th></tr></thead><tbody>
<tr><td><code>cfg</code></td><td>Чтение параметра приватной конфигурации</td></tr>
<tr><td><code>data_dir</code></td><td>Путь текущего приватного хранилища</td></tr>
<tr><td><code>pathf</code></td><td>Абсолютный путь файла данных</td></tr>
<tr><td><code>h</code></td><td>Экранирование HTML</td></tr>
<tr><td><code>now</code></td><td>Локальная временная метка</td></tr>
<tr><td><code>now_ts</code></td><td>Время Unix</td></tr>
<tr><td><code>short_text</code></td><td>Ограничение длины диагностического текста</td></tr>
<tr><td><code>ensure_dirs</code></td><td>Подготовка файлов собственной установки; в обзоре только проверка</td></tr>
<tr><td><code>read_json</code></td><td>Чтение и проверка JSON</td></tr>
<tr><td><code>write_json</code></td><td>Атомарная запись JSON с временным файлом</td></tr>
<tr><td><code>append_line</code></td><td>Добавление строки под блокировкой</td></tr>
<tr><td><code>log_event</code></td><td>Запись события с контекстом</td></tr>
<tr><td><code>default_settings</code></td><td>Полный набор параметров по умолчанию</td></tr>
<tr><td><code>get_settings</code></td><td>Объединение сохранённых и стандартных настроек</td></tr>
<tr><td><code>save_settings</code></td><td>Валидация полей и запись нужного раздела</td></tr>
<tr><td><code>default_state</code></td><td>Начальное состояние очереди и счётчиков</td></tr>
<tr><td><code>get_state</code></td><td>Чтение состояния и периодов; сохранённый снимок в обзоре</td></tr>
<tr><td><code>save_state</code></td><td>Запись состояния обработки</td></tr>
<tr><td><code>get_domain_state</code></td><td>Чтение доменных ограничений выбранного режима</td></tr>
<tr><td><code>save_domain_state</code></td><td>Запись доменных пауз</td></tr>
<tr><td><code>current_base_url</code></td><td>Базовый URL для ссылок приложения</td></tr>
<tr><td><code>panel_key</code></td><td>Служебный ключ собственной установки</td></tr>
<tr><td><code>is_authorized</code></td><td>Проверка сессии и отпечатка доступа</td></tr>
<tr><td><code>require_auth_json</code></td><td>Отказ JSON при отсутствии авторизации</td></tr>
<tr><td><code>json_response</code></td><td>Ответ JSON с кодом HTTP</td></tr>
<tr><td><code>normalize_email</code></td><td>Нормализация адреса получателя</td></tr>
<tr><td><code>valid_email</code></td><td>Проверка формата и длины адреса</td></tr>
<tr><td><code>email_domain</code></td><td>Выделение почтового домена</td></tr>
<tr><td><code>email_hash</code></td><td>Индексный MD5 адреса; не пароль</td></tr>
<tr><td><code>hash_path</code></td><td>Путь префиксного индекса адресов</td></tr>
<tr><td><code>hash_exists_kind</code></td><td>Проверка наличия адреса в индексе</td></tr>
<tr><td><code>hash_add_kind</code></td><td>Добавление адреса в индекс без дублей</td></tr>
<tr><td><code>is_suppressed</code></td><td>Проверка исключений и уже отправленных адресов</td></tr>
<tr><td><code>add_suppression</code></td><td>Добавление исключения с причиной</td></tr>
<tr><td><code>make_unsubscribe_url</code></td><td>Генерация подписанной ссылки отписки</td></tr>
<tr><td><code>verify_unsubscribe_sig</code></td><td>Проверка подписи ссылки отписки</td></tr>
<tr><td><code>line_count</code></td><td>Подсчёт строк файла</td></tr>
<tr><td><code>file_size_human</code></td><td>Читаемый размер файла</td></tr>
<tr><td><code>effective_daily_limit</code></td><td>Расчёт лимита с учётом прогрева</td></tr>
<tr><td><code>allowed_time_window</code></td><td>Расчёт разрешённого времени обработки</td></tr>
<tr><td><code>can_send_now</code></td><td>Проверка дневных, часовых, глобальных и доменных ограничений</td></tr>
<tr><td><code>parse_queue_line</code></td><td>Разбор строки адреса и попыток</td></tr>
<tr><td><code>append_queue</code></td><td>Добавление адреса в очередь</td></tr>
<tr><td><code>next_queue_item</code></td><td>Чтение следующего адреса по курсору</td></tr>
<tr><td><code>import_file</code></td><td>Проверка TXT/CSV, исключение дублей и импорт</td></tr>
<tr><td><code>redistribute_queue</code></td><td>Перестроение остатка очереди между доменами</td></tr>
<tr><td><code>personalize</code></td><td>Подстановка переменных письма с экранированием HTML</td></tr>
<tr><td><code>smtpbz_send</code></td><td>Защищённый HTTP-транспорт или имитация</td></tr>
<tr><td><code>classify_response</code></td><td>Классификация ответа провайдера и ошибок</td></tr>
<tr><td><code>send_step</code></td><td>Обработка ограниченной пачки без потери курсора</td></tr>
<tr><td><code>diagnostics</code></td><td>Проверка среды и доступности данных</td></tr>
<tr><td><code>status_payload</code></td><td>Формирование состояния интерфейса</td></tr>
<tr><td><code>message_payload</code></td><td>Сборка HTML, текста и заголовков письма</td></tr>
<tr><td><code>operation_lock</code></td><td>Неблокирующий эксклюзивный захват операции</td></tr>
<tr><td><code>release_operation</code></td><td>Освобождение захваченной операции</td></tr>
<tr><td><code>prepare_simulation</code></td><td>Создание независимого снимка очереди</td></tr>
<tr><td><code>persist_step</code></td><td>Согласованное сохранение курсора и доменных состояний</td></tr>
<tr><td><code>validate_start</code></td><td>Проверка разрешения отправки и незавершённого запроса</td></tr>
<tr><td><code>refresh_periods</code></td><td>Смена дневных и часовых периодов счётчиков</td></tr>
<tr><td><code>resolve_delivery</code></td><td>Подтверждение оператором неизвестного результата без автоматического дубля</td></tr>
</tbody></table>

Источник: [includes/engine.php](../includes/engine.php). Мастер установки реализован классом MailSenderInstaller; вход, атрибуция, конфигурация, учебный набор и публичный диспетчер находятся в отдельных PHP-модулях includes.
