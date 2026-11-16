# Файловая модель данных

SQL-база не используется. Таблиц SQL, внешних ключей и миграций SQL нет. Связи на схеме логические: адрес и поколение очереди, а не ограничения СУБД. MD5 применяется только для индекса адресов, пароль владельца хранится как bcrypt.

<table width="100%"><thead><tr><th width="330" align="left">Файл или семейство</th><th width="670" align="left">Содержание</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>data/settings.json</code></td><td align="left" valign="top">Параметры кампании, шаблоны, режим, лимиты и задержки</td></tr>
<tr><td align="left" valign="top"><code>data/state.json</code></td><td align="left" valign="top">Курсоры, поколения очереди, счётчики, пауза, последнее сообщение</td></tr>
<tr><td align="left" valign="top"><code>data/queue.txt</code></td><td align="left" valign="top">Email и число попыток, разделённые вертикальной чертой; курсор — байтовое смещение</td></tr>
<tr><td align="left" valign="top"><code>data/simulation_queue.txt</code></td><td align="left" valign="top">Независимый снимок очереди для имитации</td></tr>
<tr><td align="left" valign="top"><code>data/sent.tsv</code></td><td align="left" valign="top">Дата, адрес и сведения об успешной передаче провайдеру</td></tr>
<tr><td align="left" valign="top"><code>data/failed.tsv</code></td><td align="left" valign="top">Дата, адрес и сведения об ошибке</td></tr>
<tr><td align="left" valign="top"><code>data/simulated.tsv</code></td><td align="left" valign="top">Дата, адрес, домен и результат имитации</td></tr>
<tr><td align="left" valign="top"><code>data/suppression.txt</code></td><td align="left" valign="top">Дата, адрес и причина исключения</td></tr>
<tr><td align="left" valign="top"><code>data/unsubscribed.txt</code></td><td align="left" valign="top">Дата и адрес подтверждённой отписки</td></tr>
<tr><td align="left" valign="top"><code>data/events.log</code></td><td align="left" valign="top">События обработки с временной меткой и контекстом</td></tr>
<tr><td align="left" valign="top"><code>data/domain_state.json</code></td><td align="left" valign="top">Паузы и состояния почтовых доменов реальной обработки</td></tr>
<tr><td align="left" valign="top"><code>data/simulation_domains.json</code></td><td align="left" valign="top">Независимые доменные паузы имитации</td></tr>
<tr><td align="left" valign="top"><code>data/hash_queue/*.txt</code></td><td align="left" valign="top">MD5 нормализованных адресов по префиксу: ускорение поиска дублей</td></tr>
<tr><td align="left" valign="top"><code>data/hash_sent/*.txt</code></td><td align="left" valign="top">Индекс уже обработанных адресов</td></tr>
<tr><td align="left" valign="top"><code>data/hash_suppression/*.txt</code></td><td align="left" valign="top">Индекс исключённых адресов</td></tr>
<tr><td align="left" valign="top"><code>data/.operation.lock</code></td><td align="left" valign="top">Сериализация операций flock</td></tr>
<tr><td align="left" valign="top"><code>data/.pause-request</code></td><td align="left" valign="top">Запрос остановки после текущего действия</td></tr>
<tr><td align="left" valign="top"><code>data/.login-attempts.json</code></td><td align="left" valign="top">Ограничение попыток входа по хешу IP</td></tr>
</tbody></table>

Секреты находятся в приватном config.php. Файл config/installed.json в каталоге сайта содержит только идентификатор установки и абсолютный путь приватного конфига. Не публикуйте его вместе с локальными путями.

Полный перечень ключей JSON, настройки и состояние обработки: [SETTINGS.md](SETTINGS.md). Структура файлов результата: временная метка, адрес, домен и дополнительные поля результата; в failed.tsv также класс ошибки, код HTTP, причина и номер попытки. events.log содержит время, тип, сообщение и необязательный JSON-контекст. Дата — локальная YYYY-MM-DD HH:MM:SS, смещения — байты, счётчики и интервалы — целые числа.

Полный перечень ключей JSON, настройки и состояние обработки: [SETTINGS.md](SETTINGS.md). Структура файлов результата: временная метка, адрес, домен и дополнительные поля результата; в failed.tsv также класс ошибки, код HTTP, причина и номер попытки. events.log содержит время, тип, сообщение и необязательный JSON-контекст. Дата — локальная YYYY-MM-DD HH:MM:SS, смещения — байты, счётчики и интервалы — целые числа.

Полный перечень ключей JSON, настройки и состояние обработки: [SETTINGS.md](SETTINGS.md). Структура файлов результата: временная метка, адрес, домен и дополнительные поля результата; в failed.tsv также класс ошибки, код HTTP, причина и номер попытки. events.log содержит время, тип, сообщение и необязательный JSON-контекст. Дата — локальная YYYY-MM-DD HH:MM:SS, смещения — байты, счётчики и интервалы — целые числа.

Полный перечень ключей JSON, настройки и состояние обработки: [SETTINGS.md](SETTINGS.md). Структура файлов результата: временная метка, адрес, домен и дополнительные поля результата; в failed.tsv также класс ошибки, код HTTP, причина и номер попытки. events.log содержит время, тип, сообщение и необязательный JSON-контекст. Дата — локальная YYYY-MM-DD HH:MM:SS, смещения — байты, счётчики и интервалы — целые числа.

Полный перечень ключей JSON, настройки и состояние обработки: [SETTINGS.md](SETTINGS.md). Структура файлов результата: временная метка, адрес, домен и дополнительные поля результата; в failed.tsv также класс ошибки, код HTTP, причина и номер попытки. events.log содержит время, тип, сообщение и необязательный JSON-контекст. Дата — локальная YYYY-MM-DD HH:MM:SS, смещения — байты, счётчики и интервалы — целые числа.

Полный перечень ключей JSON, настройки и состояние обработки: [SETTINGS.md](SETTINGS.md). Структура файлов результата: временная метка, адрес, домен и дополнительные поля результата; в failed.tsv также класс ошибки, код HTTP, причина и номер попытки. events.log содержит время, тип, сообщение и необязательный JSON-контекст. Дата — локальная YYYY-MM-DD HH:MM:SS, смещения — байты, счётчики и интервалы — целые числа.

Полный перечень ключей JSON, настройки и состояние обработки: [SETTINGS.md](SETTINGS.md). Структура файлов результата: временная метка, адрес, домен и дополнительные поля результата; в failed.tsv также класс ошибки, код HTTP, причина и номер попытки. events.log содержит время, тип, сообщение и необязательный JSON-контекст. Дата — локальная YYYY-MM-DD HH:MM:SS, смещения — байты, счётчики и интервалы — целые числа.

Полный перечень ключей JSON, настройки и состояние обработки: [SETTINGS.md](SETTINGS.md). Структура файлов результата: временная метка, адрес, домен и дополнительные поля результата; в failed.tsv также класс ошибки, код HTTP, причина и номер попытки. events.log содержит время, тип, сообщение и необязательный JSON-контекст. Дата — локальная YYYY-MM-DD HH:MM:SS, смещения — байты, счётчики и интервалы — целые числа.

Полный перечень ключей JSON, настройки и состояние обработки: [SETTINGS.md](SETTINGS.md). Структура файлов результата: временная метка, адрес, домен и дополнительные поля результата; в failed.tsv также класс ошибки, код HTTP, причина и номер попытки. events.log содержит время, тип, сообщение и необязательный JSON-контекст. Дата — локальная YYYY-MM-DD HH:MM:SS, смещения — байты, счётчики и интервалы — целые числа.
