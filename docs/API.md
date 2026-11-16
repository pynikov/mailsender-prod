# Обработчики HTTP

<table width="100%"><thead><tr><th align="left" width="190">Действие</th><th align="left" width="170">Назна&shy;че&shy;ние</th><th align="left" width="250">Владелец</th><th align="left" width="390">Публичный обзор</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>unsubscribe</code></td><td align="left" valign="top">Под&shy;твер&shy;жде&shy;ние отписки по под&shy;пи&shy;сан&shy;ной ссылке</td><td align="left" valign="top">GET форма; POST под&shy;твер&shy;жде&shy;ние</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>logout</code></td><td align="left" valign="top">Завер&shy;ше&shy;ние сессии владельца</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>pause</code></td><td align="left" valign="top">Остановка после текущего запроса</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>status</code></td><td align="left" valign="top">Состояние, пока&shy;за&shy;тели, диа&shy;гно&shy;стика</td><td align="left" valign="top">GET</td><td align="left" valign="top">GET</td></tr>
<tr><td align="left" valign="top"><code>save_settings</code></td><td align="left" valign="top">Валидация и сохра&shy;не&shy;ние пара&shy;мет&shy;ров</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>import</code></td><td align="left" valign="top">Загрузка и проверка списка</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>start</code></td><td align="left" valign="top">Запуск цикла обработки</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>send_step</code></td><td align="left" valign="top">Одна огра&shy;ни&shy;чен&shy;ная пачка</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>test_send</code></td><td align="left" valign="top">Про&shy;ве&shy;роч&shy;ное письмо в соб&shy;ствен&shy;ной установке</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>add_suppression</code></td><td align="left" valign="top">Добав&shy;ле&shy;ние адреса в исклю&shy;че&shy;ния</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>reset_cursor</code></td><td align="left" valign="top">Сброс курсора очереди</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>clear_domain_pauses</code></td><td align="left" valign="top">Снятие доменных пауз</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>redistribute</code></td><td align="left" valign="top">Рас&shy;пре&shy;де&shy;ле&shy;ние очереди по доменам</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>resolve_delivery</code></td><td align="left" valign="top">Разбор неиз&shy;вест&shy;ного резуль&shy;тата</td><td align="left" valign="top">POST + CSRF</td><td align="right" valign="top">403</td></tr>
<tr><td align="left" valign="top"><code>export</code></td><td align="left" valign="top">Ска&shy;чи&shy;ва&shy;ние выбран&shy;ного журнала или списка</td><td align="left" valign="top">GET</td><td align="left" valign="top">GET</td></tr>
</tbody></table>

Запросы идут в index.php; параметр action выбирает действие. Ответы изменяющих действий и статуса — JSON с ok и результатом либо error. Экспорт возвращает файл. Без входа действия собственной установки отвечают 401; неверный CSRF — 403; неправильный метод — 405; некорректные поля — 422. Публичная демонстрация принимает только GET и HEAD, не создаёт сессию владельца и не принимает изменение подписки.
