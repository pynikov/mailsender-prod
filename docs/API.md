# Обработчики HTTP

<table width="100%"><thead><tr><th align="left" width="190">Действие</th><th align="left" width="170">Назначение</th><th align="left" width="250">Владелец</th><th align="left" width="390">Публичный обзор</th></tr></thead><tbody>
<tr><td><code>unsubscribe</code></td><td>Подтверждение отписки по подписанной ссылке</td><td>GET форма; POST подтверждение</td><td>403</td></tr>
<tr><td><code>logout</code></td><td>Завершение сессии владельца</td><td>POST + CSRF</td><td>403</td></tr>
<tr><td><code>pause</code></td><td>Остановка после текущего запроса</td><td>POST + CSRF</td><td>403</td></tr>
<tr><td><code>status</code></td><td>Состояние, показатели, диагностика</td><td>GET</td><td>GET</td></tr>
<tr><td><code>save_settings</code></td><td>Валидация и сохранение параметров</td><td>POST + CSRF</td><td>403</td></tr>
<tr><td><code>import</code></td><td>Загрузка и проверка списка</td><td>POST + CSRF</td><td>403</td></tr>
<tr><td><code>start</code></td><td>Запуск цикла обработки</td><td>POST + CSRF</td><td>403</td></tr>
<tr><td><code>send_step</code></td><td>Одна ограниченная пачка</td><td>POST + CSRF</td><td>403</td></tr>
<tr><td><code>test_send</code></td><td>Проверочное письмо в собственной установке</td><td>POST + CSRF</td><td>403</td></tr>
<tr><td><code>add_suppression</code></td><td>Добавление адреса в исключения</td><td>POST + CSRF</td><td>403</td></tr>
<tr><td><code>reset_cursor</code></td><td>Сброс курсора очереди</td><td>POST + CSRF</td><td>403</td></tr>
<tr><td><code>clear_domain_pauses</code></td><td>Снятие доменных пауз</td><td>POST + CSRF</td><td>403</td></tr>
<tr><td><code>redistribute</code></td><td>Распределение очереди по доменам</td><td>POST + CSRF</td><td>403</td></tr>
<tr><td><code>resolve_delivery</code></td><td>Разбор неизвестного результата</td><td>POST + CSRF</td><td>403</td></tr>
<tr><td><code>export</code></td><td>Скачивание выбранного журнала или списка</td><td>GET</td><td>GET</td></tr>
</tbody></table>

Запросы идут в index.php; параметр action выбирает действие. Ответы изменяющих действий и статуса — JSON с ok и результатом либо error. Экспорт возвращает файл. Без входа действия собственной установки отвечают 401; неверный CSRF — 403; неправильный метод — 405; некорректные поля — 422. Публичная демонстрация принимает только GET и HEAD, не создаёт сессию владельца и не принимает изменение подписки.
