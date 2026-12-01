<?php
declare(strict_types=1);

function mailer_render_entry(bool $demo,string $error=''): void {
    $title='MailSender — управление рассылкой и очередью писем';
    $description='MailSender — управление рассылкой через SMTP.BZ: получатели, шаблоны писем, лимиты, расписание и журналы. Откройте демонстрацию интерфейса или установите собственную копию.';
    $canonical=rtrim((string)cfg('PUBLIC_URL','https://mailsender.wdsr.ru/'),'/').'/';
    $robots=$demo?'index, follow':'noindex, nofollow, noarchive';
    header('X-Robots-Tag: '.$robots);
    header('Content-Type: text/html; charset=utf-8');
    $e=static fn($v)=>htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
    ?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="color-scheme" content="light">
<title><?=$e($title)?></title><meta name="description" content="<?=$e($description)?>"><meta name="keywords" content="MailSender, управление рассылкой, SMTP.BZ, шаблоны писем, очередь получателей"><meta name="robots" content="<?=$robots?>">
<link rel="canonical" href="<?=$e($canonical)?>"><meta property="og:type" content="website"><meta property="og:site_name" content="MailSender"><meta property="og:title" content="<?=$e($title)?>"><meta property="og:description" content="<?=$e($description)?>"><meta property="og:url" content="<?=$e($canonical)?>"><meta name="twitter:card" content="summary"><link rel="icon" type="image/svg+xml" href="assets/mailsender-logo.svg">
<link rel="stylesheet" href="assets/entry.css?v=2.2.0"><link rel="stylesheet" href="assets/reference-attribution.css?v=2.2.0"></head>
<body class="crm-entry"><main class="entry-shell"><div class="entry-card"><section class="entry-intro"><div class="entry-brand"><div class="entry-logo"><img src="assets/mailsender-logo.svg" width="76" height="76" alt="Логотип MailSender"></div><div><p class="entry-kicker">Рассылки и почтовые кампании</p><span class="entry-version">Версия 2.2.0</span></div></div><h1>MailSender</h1><p class="entry-tagline">Вся работа по рассылке — рядом.</p><p class="entry-description">Получатели, письма и результаты — от подготовки кампании до завершения обработки.</p><ol class="entry-features"><li class="entry-feature"><span class="entry-feature-icon" aria-hidden="true">1</span><div><strong>Получатели и кампании</strong><p>Импорт адресов, проверка дублей и исключения из рассылки.</p></div></li><li class="entry-feature"><span class="entry-feature-icon" aria-hidden="true">2</span><div><strong>Письма и расписание</strong><p>Содержание писем, лимиты и время обработки в одном рабочем процессе.</p></div></li><li class="entry-feature"><span class="entry-feature-icon" aria-hidden="true">3</span><div><strong>Контроль результатов</strong><p>Журнал, результаты имитации и контроль обработки очереди.</p></div></li></ol></section>
<section class="entry-panel"><h2><?=$demo?'Выберите кабинет':'Вход в систему'?></h2><p class="entry-lead"><?=$demo?'Посмотрите систему изнутри: откройте рабочее место своей роли.':'Войдите в рабочее пространство своей организации.'?></p>
<?php if($error!==''): ?><div class="entry-error" role="alert"><?=$e($error)?></div><?php endif; ?>
<?php if($demo): ?><div class="entry-notice"><strong>Публичная демоверсия — только просмотр</strong>Все адреса и результаты вымышлены. Отправка, сохранение, удаление и загрузка файлов отключены.</div><div class="entry-role-grid"><form method="get" action="/"><input type="hidden" name="view" value="demo"><button class="entry-role-button" type="submit"><strong>Администратор</strong><span>Настройки, рассылка и все разделы</span></button></form></div><details class="entry-manual"><summary>Войти с паролем</summary><?php endif; ?>
<form class="entry-form" method="post" action="/"><input type="hidden" name="login_csrf" value="<?=$e($_SESSION['csrf']??'public-read-only')?>">
<?php if($demo||(string)cfg('OWNER_PASSWORD_HASH','')!==''): ?><div class="entry-field"><label for="login">Логин</label><input id="login" type="email" name="email" autocomplete="username" maxlength="254" required></div><div class="entry-field"><label for="password">Пароль</label><input id="password" type="password" name="password" autocomplete="current-password" required></div><?php else: ?><div class="entry-field"><label for="login">Ключ доступа</label><input id="login" type="password" name="key" autocomplete="current-password" required></div><?php endif; ?><button class="entry-submit" type="submit">Войти в систему</button></form>
<?php if($demo): ?></details><?php endif; ?><p class="entry-help">Доступ к рабочей установке предоставляет администратор вашей организации.</p><a class="entry-guide" href="help.html">Руководство по MailSender</a></section><div class="entry-attribution"><link rel="stylesheet" href="assets/attribution.css?v=2.2.0"><?=mailer_footer()?></div></div></main><script src="/assets/project-notice.js" defer></script></body></html>
<?php
}
