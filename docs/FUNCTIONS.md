# Каталог функций ядра

<table width="100%"><thead><tr><th width="330" align="left">Функция</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>cfg</code></td><td align="left" valign="top" width="67%">Чтение параметра приватной конфигурации</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data_dir</code></td><td align="left" valign="top" width="67%">Путь текущего приватного хранилища</td></tr>
<tr><td align="left" valign="top" width="33%"><code>pathf</code></td><td align="left" valign="top" width="67%">Абсолютный путь файла данных</td></tr>
<tr><td align="left" valign="top" width="33%"><code>h</code></td><td align="left" valign="top" width="67%">Экранирование HTML</td></tr>
<tr><td align="left" valign="top" width="33%"><code>now</code></td><td align="left" valign="top" width="67%">Локальная временная метка</td></tr>
<tr><td align="left" valign="top" width="33%"><code>now_ts</code></td><td align="left" valign="top" width="67%">Время Unix</td></tr>
<tr><td align="left" valign="top" width="33%"><code>short_text</code></td><td align="left" valign="top" width="67%">Ограничение длины диагностического текста</td></tr>
<tr><td align="left" valign="top" width="33%"><code>ensure_dirs</code></td><td align="left" valign="top" width="67%">Подготовка файлов собственной установки; в обзоре только проверка</td></tr>
<tr><td align="left" valign="top" width="33%"><code>read_json</code></td><td align="left" valign="top" width="67%">Чтение и проверка JSON</td></tr>
<tr><td align="left" valign="top" width="33%"><code>write_json</code></td><td align="left" valign="top" width="67%">Атомарная запись JSON с временным файлом</td></tr>
<tr><td align="left" valign="top" width="33%"><code>append_line</code></td><td align="left" valign="top" width="67%">Добавление строки под блокировкой</td></tr>
<tr><td align="left" valign="top" width="33%"><code>log_event</code></td><td align="left" valign="top" width="67%">Запись события с контекстом</td></tr>
<tr><td align="left" valign="top" width="33%"><code>default_<wbr>settings</code></td><td align="left" valign="top" width="67%">Полный набор параметров по умолчанию</td></tr>
<tr><td align="left" valign="top" width="33%"><code>get_settings</code></td><td align="left" valign="top" width="67%">Объединение сохранённых и стандартных настроек</td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_<wbr>settings</code></td><td align="left" valign="top" width="67%">Валидация полей и запись нужного раздела</td></tr>
<tr><td align="left" valign="top" width="33%"><code>default_<wbr>state</code></td><td align="left" valign="top" width="67%">Начальное состояние очереди и счётчиков</td></tr>
<tr><td align="left" valign="top" width="33%"><code>get_state</code></td><td align="left" valign="top" width="67%">Чтение состояния и периодов; сохранённый снимок в обзоре</td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_state</code></td><td align="left" valign="top" width="67%">Запись состояния обработки</td></tr>
<tr><td align="left" valign="top" width="33%"><code>get_<wbr>domain_<wbr>state</code></td><td align="left" valign="top" width="67%">Чтение доменных ограничений выбранного режима</td></tr>
<tr><td align="left" valign="top" width="33%"><code>save_<wbr>domain_<wbr>state</code></td><td align="left" valign="top" width="67%">Запись доменных пауз</td></tr>
<tr><td align="left" valign="top" width="33%"><code>current_<wbr>base_<wbr>url</code></td><td align="left" valign="top" width="67%">Базовый URL для ссылок приложения</td></tr>
<tr><td align="left" valign="top" width="33%"><code>panel_key</code></td><td align="left" valign="top" width="67%">Служебный ключ собственной установки</td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_<wbr>authorized</code></td><td align="left" valign="top" width="67%">Проверка сессии и отпечатка доступа</td></tr>
<tr><td align="left" valign="top" width="33%"><code>require_<wbr>auth_<wbr>json</code></td><td align="left" valign="top" width="67%">Отказ JSON при отсутствии авторизации</td></tr>
<tr><td align="left" valign="top" width="33%"><code>json_<wbr>response</code></td><td align="left" valign="top" width="67%">Ответ JSON с кодом HTTP</td></tr>
<tr><td align="left" valign="top" width="33%"><code>normalize_<wbr>email</code></td><td align="left" valign="top" width="67%">Нормализация адреса получателя</td></tr>
<tr><td align="left" valign="top" width="33%"><code>valid_email</code></td><td align="left" valign="top" width="67%">Проверка формата и длины адреса</td></tr>
<tr><td align="left" valign="top" width="33%"><code>email_domain</code></td><td align="left" valign="top" width="67%">Выделение почтового домена</td></tr>
<tr><td align="left" valign="top" width="33%"><code>email_hash</code></td><td align="left" valign="top" width="67%">Индексный MD5 адреса; не пароль</td></tr>
<tr><td align="left" valign="top" width="33%"><code>hash_path</code></td><td align="left" valign="top" width="67%">Путь префиксного индекса адресов</td></tr>
<tr><td align="left" valign="top" width="33%"><code>hash_<wbr>exists_<wbr>kind</code></td><td align="left" valign="top" width="67%">Проверка наличия адреса в индексе</td></tr>
<tr><td align="left" valign="top" width="33%"><code>hash_<wbr>add_<wbr>kind</code></td><td align="left" valign="top" width="67%">Добавление адреса в индекс без дублей</td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_<wbr>suppressed</code></td><td align="left" valign="top" width="67%">Проверка исключений и уже отправленных адресов</td></tr>
<tr><td align="left" valign="top" width="33%"><code>add_<wbr>suppression</code></td><td align="left" valign="top" width="67%">Добавление исключения с причиной</td></tr>
<tr><td align="left" valign="top" width="33%"><code>make_<wbr>unsubscribe_<wbr>url</code></td><td align="left" valign="top" width="67%">Генерация подписанной ссылки отписки</td></tr>
<tr><td align="left" valign="top" width="33%"><code>verify_<wbr>unsubscribe_<wbr>sig</code></td><td align="left" valign="top" width="67%">Проверка подписи ссылки отписки</td></tr>
<tr><td align="left" valign="top" width="33%"><code>line_count</code></td><td align="left" valign="top" width="67%">Подсчёт строк файла</td></tr>
<tr><td align="left" valign="top" width="33%"><code>file_<wbr>size_<wbr>human</code></td><td align="left" valign="top" width="67%">Читаемый размер файла</td></tr>
<tr><td align="left" valign="top" width="33%"><code>effective_<wbr>daily_<wbr>limit</code></td><td align="left" valign="top" width="67%">Расчёт лимита с учётом прогрева</td></tr>
<tr><td align="left" valign="top" width="33%"><code>allowed_<wbr>time_<wbr>window</code></td><td align="left" valign="top" width="67%">Расчёт разрешённого времени обработки</td></tr>
<tr><td align="left" valign="top" width="33%"><code>can_send_now</code></td><td align="left" valign="top" width="67%">Проверка дневных, часовых, глобальных и доменных ограничений</td></tr>
<tr><td align="left" valign="top" width="33%"><code>parse_<wbr>queue_<wbr>line</code></td><td align="left" valign="top" width="67%">Разбор строки адреса и попыток</td></tr>
<tr><td align="left" valign="top" width="33%"><code>append_queue</code></td><td align="left" valign="top" width="67%">Добавление адреса в очередь</td></tr>
<tr><td align="left" valign="top" width="33%"><code>next_<wbr>queue_<wbr>item</code></td><td align="left" valign="top" width="67%">Чтение следующего адреса по курсору</td></tr>
<tr><td align="left" valign="top" width="33%"><code>import_file</code></td><td align="left" valign="top" width="67%">Проверка TXT/CSV, исключение дублей и импорт</td></tr>
<tr><td align="left" valign="top" width="33%"><code>redistribute_<wbr>queue</code></td><td align="left" valign="top" width="67%">Перестроение остатка очереди между доменами</td></tr>
<tr><td align="left" valign="top" width="33%"><code>personalize</code></td><td align="left" valign="top" width="67%">Подстановка переменных письма с экранированием HTML</td></tr>
<tr><td align="left" valign="top" width="33%"><code>smtpbz_send</code></td><td align="left" valign="top" width="67%">Защищённый HTTP-<wbr>транспорт или имитация</td></tr>
<tr><td align="left" valign="top" width="33%"><code>classify_<wbr>response</code></td><td align="left" valign="top" width="67%">Классификация ответа провайдера и ошибок</td></tr>
<tr><td align="left" valign="top" width="33%"><code>send_step</code></td><td align="left" valign="top" width="67%">Обработка ограниченной пачки без потери курсора</td></tr>
<tr><td align="left" valign="top" width="33%"><code>diagnostics</code></td><td align="left" valign="top" width="67%">Проверка среды и доступности данных</td></tr>
<tr><td align="left" valign="top" width="33%"><code>status_<wbr>payload</code></td><td align="left" valign="top" width="67%">Формирование состояния интерфейса</td></tr>
<tr><td align="left" valign="top" width="33%"><code>message_<wbr>payload</code></td><td align="left" valign="top" width="67%">Сборка HTML, текста и заголовков письма</td></tr>
<tr><td align="left" valign="top" width="33%"><code>operation_<wbr>lock</code></td><td align="left" valign="top" width="67%">Неблокирующий эксклюзивный захват операции</td></tr>
<tr><td align="left" valign="top" width="33%"><code>release_<wbr>operation</code></td><td align="left" valign="top" width="67%">Освобождение захваченной операции</td></tr>
<tr><td align="left" valign="top" width="33%"><code>prepare_<wbr>simulation</code></td><td align="left" valign="top" width="67%">Создание независимого снимка очереди</td></tr>
<tr><td align="left" valign="top" width="33%"><code>persist_step</code></td><td align="left" valign="top" width="67%">Согласованное сохранение курсора и доменных состояний</td></tr>
<tr><td align="left" valign="top" width="33%"><code>validate_<wbr>start</code></td><td align="left" valign="top" width="67%">Проверка разрешения отправки и незавершённого запроса</td></tr>
<tr><td align="left" valign="top" width="33%"><code>refresh_<wbr>periods</code></td><td align="left" valign="top" width="67%">Смена дневных и часовых периодов счётчиков</td></tr>
<tr><td align="left" valign="top" width="33%"><code>resolve_<wbr>delivery</code></td><td align="left" valign="top" width="67%">Подтверждение оператором неизвестного результата без автоматического дубля</td></tr>
</tbody></table>

Источник: [includes/engine.php](../includes/engine.php). Мастер установки реализован классом MailSenderInstaller; вход, атрибуция, конфигурация, учебный набор и публичный диспетчер находятся в отдельных PHP-модулях includes.
