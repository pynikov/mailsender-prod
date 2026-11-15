# Публичные маршруты

<table width="100%"><thead><tr><th align="left" width="330">Маршрут</th><th align="left" width="670">Назначение</th></tr></thead><tbody>
<tr><td>/</td><td>Главная, перенаправление в мастер либо вход владельца</td></tr>
<tr><td>/?view=demo</td><td>Обзор панели только для чтения</td></tr>
<tr><td>/?action=status</td><td>JSON состояния</td></tr>
<tr><td>/?action=export&type=…</td><td>Разрешённый экспорт</td></tr>
<tr><td>/install.php</td><td>Пошаговая установка; после установки 410</td></tr>
<tr><td>/download-release.php</td><td>Установочный архив публичного сайта</td></tr>
<tr><td>/unsubscribe.php</td><td>Подтверждение отписки в собственной установке</td></tr>
<tr><td>/help.html</td><td>Руководство пользователя</td></tr>
<tr><td>/INSTALL.html</td><td>Инструкция установки</td></tr>
</tbody></table>

Каталоги includes, config, resources, var, tests, bin и deploy закрываются веб-сервером. В публичной демонстрации также запрещаются все методы, кроме GET и HEAD.
