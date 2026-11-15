<?php
declare(strict_types=1);
// Проверка состава не читает рабочую конфигурацию и не отправляет письма.
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require_once dirname(__DIR__).'/includes/configuration.php';
require_once dirname(__DIR__).'/includes/attribution.php';
try {
    mailer_verify_release(dirname(__DIR__));
    $checks=['php'=>PHP_VERSION_ID>=80300];
    foreach(['curl','openssl','json','session','filter','hash'] as $extension)$checks[$extension]=extension_loaded($extension);
    echo json_encode(['version'=>MAILSENDER_RELEASE,'attribution'=>true,'requirements'=>$checks],JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT).PHP_EOL;
    exit(in_array(false,$checks,true)?1:0);
}catch(Throwable $error){fwrite(STDERR,'Проверка не пройдена: '.$error->getMessage().PHP_EOL);exit(1);}
