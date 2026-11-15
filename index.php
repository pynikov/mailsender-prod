<?php
declare(strict_types=1);
require_once __DIR__.'/includes/configuration.php';
require_once __DIR__.'/includes/attribution.php';
try{mailer_verify_release(__DIR__);}catch(Throwable $error){mailer_failure_page('Проверьте целостность файлов выпуска.');}
ob_start(static function(string $body): string {
    $type='text/html';foreach(headers_list() as $header)if(stripos($header,'Content-Type:')===0)$type=$header;
    if(stripos($type,'text/html')===false||!str_contains($body,'<html')||str_contains($body,'id="wdsr-attribution"'))return $body;
    $footer=mailer_footer();$link='<link rel="stylesheet" href="assets/public.css?v=2.2.0"><link rel="stylesheet" href="assets/attribution.css?v=2.2.0">';
    $body=str_contains($body,'</head>')?str_replace('</head>',$link.'</head>',$body):str_replace('<html lang="ru">','<html lang="ru">'.$link,$body);
    return str_contains($body,'</body>')?str_replace('</body>',$footer.'</body>',$body):str_replace('</html>',$footer.'</html>',$body);
});
if(!mailer_is_configured(__DIR__)){header('Location: install.php',true,303);exit;}
try{require __DIR__.'/includes/engine.php';}catch(Throwable $error){error_log('MailSender configuration failed');mailer_failure_page('Не удалось открыть конфигурацию. Проверьте установку и права приватных файлов.');}

header('X-Robots-Tag: noindex, nofollow, noarchive');header('Cache-Control: no-store, private');header('Referrer-Policy: no-referrer');header('X-Content-Type-Options: nosniff');header('X-Frame-Options: DENY');
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; base-uri 'none'; form-action 'self'; frame-ancestors 'none'");
if(cfg('PUBLIC_DEMO',false)===true){require_once __DIR__.'/includes/public-demo.php';mailer_public_demo();}
if(is_string(cfg('SESSION_DIR'))&&is_dir(cfg('SESSION_DIR')))session_save_path(cfg('SESSION_DIR'));
ini_set('session.use_strict_mode','1');ini_set('session.use_only_cookies','1');session_name('MAILSENDER_SESSION');session_set_cookie_params(['httponly'=>true,'secure'=>(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off')||parse_url((string)cfg('PUBLIC_URL',''),PHP_URL_SCHEME)==='https','samesite'=>'Strict','path'=>'/']);session_start();
ensure_dirs();
$_SESSION['csrf']??=bin2hex(random_bytes(32));
$action=$_POST['action']??$_GET['action']??'';
if(!is_string($action)){json_response(['ok'=>false,'error'=>'Некорректное действие'],400);}
$lock=null;
function login_window(bool $clear=false): void {
    $fh=fopen(pathf('.login-attempts.json'),'c+');if(!$fh||!flock($fh,LOCK_EX))throw new RuntimeException('Недоступна защита входа.');
    try{
        $entries=json_decode(stream_get_contents($fh),true)?:[];$now=time();
        foreach($entries as $id=>$item)if($now-(int)$item['start']>=60)unset($entries[$id]);
        $id=hash('sha256',(string)($_SERVER['REMOTE_ADDR']??'local'));$entry=$entries[$id]??['start'=>$now,'count'=>0];
        if(!$clear&&$entry['count']>=10){header('Retry-After: '.max(1,60-($now-$entry['start'])));http_response_code(429);echo '<!doctype html><html lang="ru"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="assets/refinement.css"><title>Вход — MailSender</title><main class="login-shell"><h1>Подождите минуту</h1><p>Слишком много попыток входа. Попробуйте ещё раз после короткой паузы.</p><a href="/">Вернуться ко входу</a></main></html>';exit;}
        if($clear)unset($entries[$id]);else{$entry['count']++;$entries[$id]=$entry;}
        if(count($entries)>1024)$entries=array_slice($entries,-1024,null,true);
        rewind($fh);ftruncate($fh,0);$data=json_encode($entries,JSON_THROW_ON_ERROR);if(fwrite($fh,$data)!==strlen($data))throw new RuntimeException('Не удалось сохранить защиту входа.');fflush($fh);
    }finally{flock($fh,LOCK_UN);fclose($fh);}
}
try{
    if($action==='unsubscribe'){
        if(mailer_read_only())mailer_failure_page('В демонстрации изменения подписки отключены.',403);
        $email=is_string($_GET['email']??null)?normalize_email($_GET['email']):'';$sig=is_string($_GET['sig']??null)?$_GET['sig']:'';
        if(!valid_email($email)||!verify_unsubscribe_sig($email,$sig)){http_response_code(400);echo '<!doctype html><html lang="ru"><meta name="viewport" content="width=device-width,initial-scale=1"><meta charset="utf-8"><link rel="stylesheet" href="assets/refinement.css"><title>Отписка</title><main class="login-shell"><h1>Ссылка недействительна</h1><p>Откройте полную ссылку отписки из письма.</p></main></html>';exit;}
        if($_SERVER['REQUEST_METHOD']==='POST'){
            if(!is_string($_POST['csrf']??null)||!hash_equals($_SESSION['csrf'],$_POST['csrf']))throw new InvalidArgumentException('Обновите страницу отписки.');
            session_write_close();$lock=mailer_read_only()?null:operation_lock();$was=hash_exists_kind('suppression',$email);add_suppression($email,'unsubscribe');if(!$was)append_line(pathf('unsubscribed.txt'),implode("\t",[now(),$email]));release_operation($lock);$lock=null;
            echo '<!doctype html><html lang="ru"><meta name="viewport" content="width=device-width,initial-scale=1"><meta charset="utf-8"><link rel="stylesheet" href="assets/refinement.css"><title>Вы отписаны</title><main class="login-shell"><h1>Вы отписаны</h1><p>Адрес исключён из рассылки.</p></main></html>';exit;
        }
        echo '<!doctype html><html lang="ru"><meta name="viewport" content="width=device-width,initial-scale=1"><meta charset="utf-8"><link rel="stylesheet" href="assets/refinement.css"><title>Отписаться</title><main class="login-shell"><h1>Отписаться от рассылки?</h1><p>Подтвердите исключение адреса '.h($email).'.</p><form method="post"><input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'"><button class="btn primary">Отписаться</button></form></main></html>';exit;
    }
    $key=$_POST['key']??$_GET['key']??null;
    if($key!==null&&!is_authorized())login_window();
    if(cfg('ALLOW_PANEL_KEY_LOGIN',(string)cfg('OWNER_PASSWORD_HASH','')==='')===true&&is_string($key)&&$key!==''&&panel_key()!==''&&hash_equals(panel_key(),$key)){
        login_window(true);session_regenerate_id(true);$_SESSION['authenticated_at']=time();$_SESSION['key_fingerprint']=hash('sha256',panel_key());$_SESSION['csrf']=bin2hex(random_bytes(32));
        if($action===''){header('Location: /',true,303);exit;}
    }
    if(!is_authorized()&&$_SERVER['REQUEST_METHOD']==='POST'&&isset($_POST['email'],$_POST['password'])&&$action===''){
        if(!is_string($_POST['login_csrf']??null)||!hash_equals($_SESSION['csrf'],$_POST['login_csrf']))mailer_failure_page('Обновите страницу входа.',403);
        login_window();$email=is_string($_POST['email'])?strtolower(trim($_POST['email'])):'';$password=is_string($_POST['password'])?$_POST['password']:'';
        $hash=(string)cfg('OWNER_PASSWORD_HASH','');$valid=$hash!==''&&strlen($password)<=72&&password_verify($password,$hash);
        unset($_POST['password']);
        if($valid&&hash_equals(strtolower((string)cfg('OWNER_EMAIL','')),$email)){
            login_window(true);session_regenerate_id(true);$_SESSION['authenticated_at']=time();$_SESSION['key_fingerprint']=hash('sha256',panel_key());$_SESSION['csrf']=bin2hex(random_bytes(32));header('Location: /',true,303);exit;
        }
    }
    if(!is_authorized()){
        if($action!=='')json_response(['ok'=>false,'error'=>'Войдите в панель'],401);

        require_once __DIR__.'/includes/entry.php';mailer_render_entry(false,$_SERVER['REQUEST_METHOD']==='POST'?'Проверьте данные входа.':'');exit;
    }
    if($action==='logout'){
        if($_SERVER['REQUEST_METHOD']!=='POST'||!is_string($_POST['csrf']??null)||!hash_equals($_SESSION['csrf'],$_POST['csrf']))json_response(['ok'=>false,'error'=>'Недопустимый запрос'],403);
        $_SESSION=[];session_destroy();json_response(['ok'=>true]);
    }
    if($action!==''&&mailer_read_only()&&!in_array($action,['status','export'],true))json_response(['ok'=>false,'error'=>'Режим только для чтения.'],403);
    if($action!==''){
        $csrf=$_SESSION['csrf'];session_write_close();
        if(!in_array($action,['status','export'],true)){
            if($_SERVER['REQUEST_METHOD']!=='POST')json_response(['ok'=>false,'error'=>'Используйте POST'],405);
            if(!is_string($_POST['csrf']??null)||!hash_equals($csrf,$_POST['csrf']))json_response(['ok'=>false,'error'=>'Защитный токен устарел. Обновите страницу.'],403);
        }elseif($_SERVER['REQUEST_METHOD']!=='GET')json_response(['ok'=>false,'error'=>'Используйте GET'],405);
        if($action==='pause'){if(file_put_contents(pathf('.pause-request'),'1',LOCK_EX)!==1)throw new RuntimeException('Не удалось запросить остановку.');json_response(['ok'=>true,'message'=>'Обработка остановится после текущего запроса']);}
        $lock=mailer_read_only()?null:operation_lock();
        if($action==='status')$response=status_payload();
        elseif($action==='save_settings')$response=['ok'=>true,'settings'=>save_settings($_POST)];
        elseif($action==='import'){
            $f=$_FILES['emails']??null;
            if(!is_array($f)||!is_string($f['name']??null)||!is_string($f['tmp_name']??null)||($f['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK||!is_uploaded_file($f['tmp_name']))throw new InvalidArgumentException('Файл не загружен или превышен лимит сервера.');
            if(!in_array(strtolower(pathinfo($f['name'],PATHINFO_EXTENSION)),['txt','csv'],true))throw new InvalidArgumentException('Выберите файл TXT или CSV.');
            $response=import_file($f['tmp_name']);
        }elseif($action==='start'){
            $st=get_state();$settings=get_settings();validate_start($settings,$st);if(!empty($settings['dry_run']))prepare_simulation($st);if(is_file(pathf('.pause-request'))&&!unlink(pathf('.pause-request')))throw new RuntimeException('Не удалось снять паузу.');$st['paused']=false;$st['pause_reason']='';$st['last_message']='Обработка запущена';save_state($st);$response=['ok'=>true];
        }elseif($action==='pause'){$st=get_state();$st['paused']=true;$st['pause_reason']='Остановлено пользователем';save_state($st);$response=['ok'=>true];}
        elseif($action==='send_step')$response=send_step();
        elseif($action==='test_send'){
            $email=is_string($_POST['test_email']??null)?normalize_email($_POST['test_email']):'';if(!valid_email($email))throw new InvalidArgumentException('Введите корректный email.');
            $settings=get_settings();if(!empty($settings['dry_run'])){message_payload($email,$settings);$response=['ok'=>true,'simulation'=>true,'message'=>'Адрес и письмо подготовлены. Отправка не выполнялась.'];}
            else throw new InvalidArgumentException('Одиночная реальная отправка выполняется через очередь с лимитами и журналом.');
        }elseif($action==='add_suppression'){
            $email=is_string($_POST['email']??null)?normalize_email($_POST['email']):'';if(!valid_email($email))throw new InvalidArgumentException('Введите корректный email.');add_suppression($email,'manual');$response=['ok'=>true];
        }elseif($action==='reset_cursor'){
            $st=get_state();if(!$st['paused']||!empty($st['inflight']))throw new InvalidArgumentException('Сначала остановите отправку и разрешите незавершённую операцию.');$st['queue_offset']=0;$st['simulation_generation']=-1;$st['last_message']='Обработка очереди начнётся сначала';save_state($st);$response=['ok'=>true];
        }elseif($action==='clear_domain_pauses'){
            $st=get_state();if(!$st['paused'])throw new InvalidArgumentException('Сначала остановите отправку.');save_domain_state([]);save_domain_state([],true);$response=['ok'=>true];
        }elseif($action==='redistribute')$response=redistribute_queue();
        elseif($action==='resolve_delivery'){if(!is_string($_POST['decision']??null))throw new InvalidArgumentException('Некорректное решение.');resolve_delivery($_POST['decision']);$response=['ok'=>true];}
        elseif($action==='export'){
            $map=['sent'=>'sent.tsv','failed'=>'failed.tsv','suppression'=>'suppression.txt','unsubscribed'=>'unsubscribed.txt','logs'=>'events.log','queue'=>'queue.txt','simulated'=>'simulated.tsv'];$type=$_GET['type']??'';
            if(!is_string($type)||!isset($map[$type]))throw new InvalidArgumentException('Неизвестный экспорт.');
            header('Content-Type: text/plain; charset=utf-8');header('Content-Disposition: attachment; filename="'.$map[$type].'"');
            $fh=fopen(pathf($map[$type]),'rb');while(($line=fgets($fh))!==false){$cols=explode("\t",rtrim($line,"\r\n"));foreach($cols as &$value)if(preg_match('/^[=+\-@]/',$value))$value="'".$value;unset($value);echo implode("\t",$cols)."\n";}fclose($fh);release_operation($lock);exit;
        }else json_response(['ok'=>false,'error'=>'Неизвестное действие'],404);
        release_operation($lock);$lock=null;json_response($response);
    }
    $lock=mailer_read_only()?null:operation_lock();require __DIR__.'/includes/page.php';release_operation($lock);$lock=null;
}catch(InvalidArgumentException $e){if($lock)release_operation($lock);json_response(['ok'=>false,'error'=>$e->getMessage()],422);}
catch(LogicException $e){if($lock)release_operation($lock);header('Retry-After: 3');json_response(['ok'=>false,'error'=>$e->getMessage()],409);}
catch(Throwable $e){if($lock)release_operation($lock);error_log('MailSender: '.$e->getMessage());json_response(['ok'=>false,'error'=>'Операция не завершена. Проверьте хранилище и журнал сервера.'],500);}
