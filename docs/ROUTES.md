# Публичные маршруты

<table width="100%"><thead><tr><th width="330" align="left">Маршрут</th><th width="670" align="left">Назна&shy;че&shy;ние</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">/</td><td align="left" valign="top" width="67%">Главная, пере&shy;на&shy;прав&shy;ле&shy;ние в мастер либо вход владельца</td></tr>
<tr><td align="left" valign="top" width="33%">/?view=demo</td><td align="left" valign="top" width="67%">Обзор панели только для чтения</td></tr>
<tr><td align="left" valign="top" width="33%">/?action=status</td><td align="left" valign="top" width="67%">JSON состояния</td></tr>
<tr><td align="left" valign="top" width="33%">/?action=export&type=…</td><td align="left" valign="top" width="67%">Раз&shy;решён&shy;ный экспорт</td></tr>
<tr><td align="left" valign="top" width="33%">/install.php</td><td align="left" valign="top" width="67%">Пошаговая установка; после установки 410</td></tr>
<tr><td align="left" valign="top" width="33%">/download-release.php</td><td align="left" valign="top" width="67%">Уста&shy;но&shy;воч&shy;ный архив пуб&shy;лич&shy;ного сайта</td></tr>
<tr><td align="left" valign="top" width="33%">/unsubscribe.php</td><td align="left" valign="top" width="67%">Под&shy;твер&shy;жде&shy;ние отписки в соб&shy;ствен&shy;ной установке</td></tr>
<tr><td align="left" valign="top" width="33%">/help.html</td><td align="left" valign="top" width="67%">Руко&shy;вод&shy;ство поль&shy;зо&shy;ва&shy;теля</td></tr>
<tr><td align="left" valign="top" width="33%">/INSTALL.html</td><td align="left" valign="top" width="67%">Инструк&shy;ция установки</td></tr>
</tbody></table>

Каталоги includes, config, resources, var, tests, bin и deploy закрываются веб-сервером. В публичной демонстрации также запрещаются все методы, кроме GET и HEAD.
