<?php
declare(strict_types=1);
require_once __DIR__.'/includes/configuration.php';
require_once __DIR__.'/includes/attribution.php';
try{$config=mailer_load_config(__DIR__);mailer_verify_release(__DIR__);}catch(Throwable $error){mailer_failure_page('Архив выпуска временно недоступен.');}
if(($config['PUBLIC_DEMO']??false)!==true)mailer_failure_page('Страница не найдена.',404);
if(!in_array($_SERVER['REQUEST_METHOD']??'GET',['GET','HEAD'],true)){header('Allow: GET, HEAD');mailer_failure_page('Метод не поддерживается.',405);}
$release=$config['RELEASE_ZIP']??'';
$expected=$config['RELEASE_SHA256']??'';
$info=is_string($release)&&$release!==''?@lstat($release):false;
$path=$info?realpath($release):false;$web=realpath(__DIR__);
if(!$info||!$path||is_link($release)||($info['mode']&0170000)!==0100000||$info['nlink']!==1||$info['size']<1||$info['size']>67108864||str_starts_with($path.DIRECTORY_SEPARATOR,$web.DIRECTORY_SEPARATOR)||!preg_match('/^MailSender-[0-9]+\.[0-9]+\.[0-9]+-hosting\.zip$/D',basename($path))||!is_string($expected)||!preg_match('/^[a-f0-9]{64}$/D',$expected))mailer_failure_page('Архив выпуска временно недоступен.');
$handle=fopen($path,'rb');if(!$handle)mailer_failure_page('Архив выпуска временно недоступен.');
$opened=fstat($handle);
if(!$opened||$opened['dev']!==$info['dev']||$opened['ino']!==$info['ino']){fclose($handle);mailer_failure_page('Архив выпуска временно недоступен.');}
$hash=hash_init('sha256');hash_update_stream($hash,$handle);$after=fstat($handle);
if(!hash_equals($expected,hash_final($hash))||!$after||$after['size']!==$info['size']||$after['mtime']!==$info['mtime']){fclose($handle);mailer_failure_page('Архив выпуска временно недоступен.');}
rewind($handle);header('Content-Type: application/zip');header('Content-Disposition: attachment; filename="'.basename($path).'"');header('Content-Length: '.(string)$info['size']);header('X-Content-Type-Options: nosniff');header('Cache-Control: no-store');header('X-Accel-Buffering: no');header('X-Release-SHA256: '.$expected);
if(($_SERVER['REQUEST_METHOD']??'GET')!=='HEAD')fpassthru($handle);
fclose($handle);

