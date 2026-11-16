# Обработчики HTTP

<table width="100%"><thead><tr><th align="left" width="190">Действие</th><th align="left" width="170">Назначение</th><th align="left" width="250">Владелец</th><th align="left" width="390">Публичный обзор</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>unsubscribe</code></td><td align="left" valign="top">Подтверждение отписки по подписанной ссылке</td><td align="left" valign="top">GET форма; POST подтверждение</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>logout</code></td><td align="left" valign="top">Завершение сессии владельца</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>pause</code></td><td align="left" valign="top">Остановка после текущего запроса</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>status</code></td><td align="left" valign="top">Состояние, показатели, диагностика</td><td align="left" valign="top">GET</td><td align="left" valign="top">GET</td></tr>
<tr><td align="left" valign="top"><code>save_settings</code></td><td align="left" valign="top">Валидация и сохранение параметров</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>import</code></td><td align="left" valign="top">Загрузка и проверка списка</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>start</code></td><td align="left" valign="top">Запуск цикла обработки</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>send_step</code></td><td align="left" valign="top">Одна ограниченная пачка</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>test_send</code></td><td align="left" valign="top">Проверочное письмо в собственной установке</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>add_suppression</code></td><td align="left" valign="top">Добавление адреса в исключения</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>reset_cursor</code></td><td align="left" valign="top">Сброс курсора очереди</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>clear_domain_pauses</code></td><td align="left" valign="top">Снятие доменных пауз</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>redistribute</code></td><td align="left" valign="top">Распределение очереди по доменам</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>resolve_delivery</code></td><td align="left" valign="top">Разбор неизвестного результата</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>export</code></td><td align="left" valign="top">Скачивание выбранного журнала или списка</td><td align="left" valign="top">GET</td><td align="left" valign="top">GET</td></tr>
</tbody></table>

Запросы идут в index.php; параметр action выбирает действие. Ответы изменяющих действий и статуса — JSON с ok и результатом либо error. Экспорт возвращает файл. Без входа действия собственной установки отвечают 401; неверный CSRF — 403; неправильный метод — 405; некорректные поля — 422. Публичная демонстрация принимает только GET и HEAD, не создаёт сессию владельца и не принимает изменение подписки.
