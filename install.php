<?php
ini_set('display_errors','0');
ini_set('log_errors','1');
header('Cache-Control: no-store, private');
header('Content-Type: text/html; charset=utf-8');
header('X-Robots-Tag: noindex, nofollow, noarchive');
header('X-Content-Type-Options: nosniff');header('X-Frame-Options: DENY');header('Referrer-Policy: no-referrer');
header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; frame-ancestors 'none'; form-action 'self'; base-uri 'none'");
if(PHP_VERSION_ID<80300){
    http_response_code(503);
    echo '<!doctype html><html lang="ru"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Установка MailSender</title><h1>Выберите PHP 8.3 или новее</h1><p>Измените версию PHP в панели хостинга и обновите страницу. Данные ещё не создавались.</p><footer><a href="https://wdsr.ru/">Создание сайтов WDSR.RU</a><p>© 2026 Общество с ограниченной ответственностью «Веб Девелопмент Систем Рус»</p><p>ИНН 5043091883 · КПП 504301001 · ОГРН 1255000092995</p></footer></html>';
    exit;
}
require_once __DIR__.'/includes/configuration.php';
require_once __DIR__.'/includes/attribution.php';
try {
    mailer_verify_release(__DIR__);
    if(mailer_is_configured(__DIR__)){
        $existing=mailer_load_config(__DIR__);
        if(($existing['PUBLIC_DEMO']??false)===true)(function(){http_response_code(410);require_once __DIR__.'/includes/installer-view.php';mailer_render_installer(['step'=>'locked','values'=>[],'csrf'=>'','checks'=>[],'error'=>'']);exit;})();
    }
    require_once __DIR__.'/includes/installer.php';
    require_once __DIR__.'/includes/installer-view.php';
    $installer=new MailSenderInstaller(__DIR__);$model=$installer->handle();
    if(empty($model['redirect']))mailer_render_installer($model);
}catch(Throwable $error){
    error_log('MailSender installer could not start');
    mailer_failure_page('Не удалось открыть установщик. Проверьте PHP, расширения и целостность файлов выпуска.');
}
