# Файловая модель данных

SQL-база не используется. Таблиц SQL, внешних ключей и миграций SQL нет. Связи на схеме логические: адрес и поколение очереди, а не ограничения СУБД. MD5 применяется только для индекса адресов, пароль владельца хранится как bcrypt.

<table width="100%"><thead><tr><th width="330" align="left">Файл или семейство</th><th width="670" align="left">Содержание</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>data/<wbr>settings.<wbr>json</code></td><td align="left" valign="top" width="67%">Параметры кампании, шаблоны, режим, лимиты и задержки</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/<wbr>state.<wbr>json</code></td><td align="left" valign="top" width="67%">Курсоры, поколения очереди, счётчики, пауза, последнее сообщение</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/<wbr>queue.<wbr>txt</code></td><td align="left" valign="top" width="67%">Email и число попыток, разделённые вертикальной чертой; курсор — байтовое смещение</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/<wbr>simulation_<wbr>queue.<wbr>txt</code></td><td align="left" valign="top" width="67%">Независимый снимок очереди для имитации</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/<wbr>sent.<wbr>tsv</code></td><td align="left" valign="top" width="67%">Дата, адрес и сведения об успешной передаче провайдеру</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/<wbr>failed.<wbr>tsv</code></td><td align="left" valign="top" width="67%">Дата, адрес и сведения об ошибке</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/<wbr>simulated.<wbr>tsv</code></td><td align="left" valign="top" width="67%">Дата, адрес, домен и результат имитации</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/<wbr>suppression.<wbr>txt</code></td><td align="left" valign="top" width="67%">Дата, адрес и причина исключения</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/<wbr>unsubscribed.<wbr>txt</code></td><td align="left" valign="top" width="67%">Дата и адрес подтверждённой отписки</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/<wbr>events.<wbr>log</code></td><td align="left" valign="top" width="67%">События обработки с временной меткой и контекстом</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/<wbr>domain_<wbr>state.<wbr>json</code></td><td align="left" valign="top" width="67%">Паузы и состояния почтовых доменов реальной обработки</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/<wbr>simulation_<wbr>domains.<wbr>json</code></td><td align="left" valign="top" width="67%">Независимые доменные паузы имитации</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/<wbr>hash_<wbr>queue/*.txt</code></td><td align="left" valign="top" width="67%">MD5 нормализованных адресов по префиксу: ускорение поиска дублей</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/<wbr>hash_<wbr>sent/*.txt</code></td><td align="left" valign="top" width="67%">Индекс уже обработанных адресов</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/<wbr>hash_<wbr>suppression/*.txt</code></td><td align="left" valign="top" width="67%">Индекс исключённых адресов</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/.<wbr>operation.<wbr>lock</code></td><td align="left" valign="top" width="67%">Сериализация операций flock</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/.<wbr>pause-<wbr>request</code></td><td align="left" valign="top" width="67%">Запрос остановки после текущего действия</td></tr>
<tr><td align="left" valign="top" width="33%"><code>data/.<wbr>login-<wbr>attempts.<wbr>json</code></td><td align="left" valign="top" width="67%">Ограничение попыток входа по хешу IP</td></tr>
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
