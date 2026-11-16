# Публичные маршруты

<table width="100%"><thead><tr><th width="330" align="left">Маршрут</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top">/</td><td align="left" valign="top">Главная, перенаправление в мастер либо вход владельца</td></tr>
<tr><td align="left" valign="top">/?view=demo</td><td align="left" valign="top">Обзор панели только для чтения</td></tr>
<tr><td align="left" valign="top">/?action=status</td><td align="left" valign="top">JSON состояния</td></tr>
<tr><td align="left" valign="top">/?action=export&type=…</td><td align="left" valign="top">Разрешённый экспорт</td></tr>
<tr><td align="left" valign="top">/install.php</td><td align="left" valign="top">Пошаговая установка; после установки 410</td></tr>
<tr><td align="left" valign="top">/download-release.php</td><td align="left" valign="top">Установочный архив публичного сайта</td></tr>
<tr><td align="left" valign="top">/unsubscribe.php</td><td align="left" valign="top">Подтверждение отписки в собственной установке</td></tr>
<tr><td align="left" valign="top">/help.html</td><td align="left" valign="top">Руководство пользователя</td></tr>
<tr><td align="left" valign="top">/INSTALL.html</td><td align="left" valign="top">Инструкция установки</td></tr>
</tbody></table>

Каталоги includes, config, resources, var, tests, bin и deploy закрываются веб-сервером. В публичной демонстрации также запрещаются все методы, кроме GET и HEAD.
