# Файловая модель данных

SQL-база не используется. Таблиц SQL, внешних ключей и миграций SQL нет. Связи на схеме логические: адрес и поколение очереди, а не ограничения СУБД. MD5 применяется только для индекса адресов, пароль владельца хранится как bcrypt.

<table width="100%"><thead><tr><th width="330" align="left">Файл или семейство</th><th width="670" align="left">Содер&shy;жа&shy;ние</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>data/settings.json</code></td><td align="left" valign="top" width="67%">Параметры кампании, шаблоны, режим, лимиты и задержки</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/state.json</code></td><td align="left" valign="top" width="67%">Курсоры, поколения очереди, счётчики, пауза, последнее сообщение</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/queue.txt</code></td><td align="left" valign="top" width="67%">Email и число попыток, раз&shy;делён&shy;ные вер&shy;ти&shy;каль&shy;ной чертой; курсор — байтовое смещение</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/simulation_queue.txt</code></td><td align="left" valign="top" width="67%">Неза&shy;ви&shy;си&shy;мый снимок очереди для имитации</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/sent.tsv</code></td><td align="left" valign="top" width="67%">Дата, адрес и сведения об успешной передаче про&shy;вай&shy;деру</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/failed.tsv</code></td><td align="left" valign="top" width="67%">Дата, адрес и сведения об ошибке</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/simulated.tsv</code></td><td align="left" valign="top" width="67%">Дата, адрес, домен и результат имитации</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/suppression.txt</code></td><td align="left" valign="top" width="67%">Дата, адрес и причина исклю&shy;че&shy;ния</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/unsubscribed.txt</code></td><td align="left" valign="top" width="67%">Дата и адрес под&shy;твер&shy;ждён&shy;ной отписки</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/events.log</code></td><td align="left" valign="top" width="67%">События обработки с временной меткой и кон&shy;тек&shy;стом</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/domain_state.json</code></td><td align="left" valign="top" width="67%">Паузы и состояния почтовых доменов реальной обработки</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/simulation_domains.json</code></td><td align="left" valign="top" width="67%">Неза&shy;ви&shy;си&shy;мые доменные паузы имитации</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/hash_queue/*.txt</code></td><td align="left" valign="top" width="67%">MD5 нор&shy;ма&shy;ли&shy;зо&shy;ван&shy;ных адресов по префиксу: ускорение поиска дублей</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/hash_sent/*.txt</code></td><td align="left" valign="top" width="67%">Индекс уже обра&shy;бо&shy;тан&shy;ных адресов</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/hash_suppression/*.txt</code></td><td align="left" valign="top" width="67%">Индекс исклю&shy;чён&shy;ных адресов</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/.operation.lock</code></td><td align="left" valign="top" width="67%">Сери&shy;а&shy;ли&shy;за&shy;ция операций flock</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/.pause-request</code></td><td align="left" valign="top" width="67%">Запрос остановки после текущего действия</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/.login-attempts.json</code></td><td align="left" valign="top" width="67%">Огра&shy;ни&shy;че&shy;ние попыток входа по хешу IP</td></tr>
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
