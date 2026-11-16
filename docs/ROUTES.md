# Публичные маршруты

<table width="100%"><thead><tr><th width="330" align="left">Маршрут</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">/</td><td align="left" valign="top" width="67%">Главная, перенаправление в мастер либо вход владельца</td></tr>
<tr><td align="left" valign="top" width="33%">/?view=demo</td><td align="left" valign="top" width="67%">Обзор панели только для чтения</td></tr>
<tr><td align="left" valign="top" width="33%">/?action=status</td><td align="left" valign="top" width="67%">JSON состояния</td></tr>
<tr><td align="left" valign="top" width="33%">/?action=export&type=…</td><td align="left" valign="top" width="67%">Разрешённый экспорт</td></tr>
<tr><td align="left" valign="top" width="33%">/install.php</td><td align="left" valign="top" width="67%">Пошаговая установка; после установки 410</td></tr>
<tr><td align="left" valign="top" width="33%">/<wbr>download-<wbr>release.<wbr>php</td><td align="left" valign="top" width="67%">Установочный архив публичного сайта</td></tr>
<tr><td align="left" valign="top" width="33%">/<wbr>unsubscribe.<wbr>php</td><td align="left" valign="top" width="67%">Подтверждение отписки в собственной установке</td></tr>
<tr><td align="left" valign="top" width="33%">/help.html</td><td align="left" valign="top" width="67%">Руководство пользователя</td></tr>
<tr><td align="left" valign="top" width="33%">/<wbr>INSTALL.<wbr>html</td><td align="left" valign="top" width="67%">Инструкция установки</td></tr>
</tbody></table>

Каталоги includes, config, resources, var, tests, bin и deploy закрываются веб-сервером. В публичной демонстрации также запрещаются все методы, кроме GET и HEAD.
