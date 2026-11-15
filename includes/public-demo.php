<?php
declare(strict_types=1);

function mailer_export(string $type): never {
    $map=['sent'=>'sent.tsv','failed'=>'failed.tsv','suppression'=>'suppression.txt','unsubscribed'=>'unsubscribed.txt','logs'=>'events.log','queue'=>'queue.txt','simulated'=>'simulated.tsv'];
    if(!isset($map[$type]))json_response(['ok'=>false,'error'=>'Неизвестная выгрузка.'],422);
    $path=pathf($map[$type]);$fh=fopen($path,'rb');
    if(!$fh)json_response(['ok'=>false,'error'=>'Выгрузка недоступна.'],503);
    header('Content-Type: text/plain; charset=utf-8');
    header('Content-Disposition: attachment; filename="'.$map[$type].'"');
    if(($_SERVER['REQUEST_METHOD']??'GET')==='HEAD'){fclose($fh);exit;}
    while(($line=fgets($fh))!==false){
        $fields=explode("\t",rtrim($line,"\r\n"));
        foreach($fields as &$value)if(preg_match('/^[=+\-@]/',$value))$value="'".$value;
        unset($value);echo implode("\t",$fields)."\n";
    }
    fclose($fh);exit;
}

function mailer_public_demo(): never {
    $method=$_SERVER['REQUEST_METHOD']??'GET';
    if(!in_array($method,['GET','HEAD'],true))json_response(['ok'=>false,'error'=>'Публичная демонстрация доступна только для чтения.'],403);
    if(isset($_GET['key'])){header('Location: /',true,303);exit;}
    $action=$_GET['action']??'';
    if(!is_string($action))json_response(['ok'=>false,'error'=>'Некорректное действие.'],400);
    if($action==='status'){
        $payload=status_payload();
        unset($payload['diagnostics']['data_dir'],$payload['diagnostics']['php']);
        $payload['read_only']=true;
        json_response($payload);
    }
    if($action==='export'){
        $type=$_GET['type']??'';
        if(!is_string($type))json_response(['ok'=>false,'error'=>'Некорректная выгрузка.'],422);
        mailer_export($type);
    }
    if($action!=='')json_response(['ok'=>false,'error'=>'Изменения и отправка отключены в публичной демонстрации.'],403);
    $view=$_GET['view']??'';
    if(!is_string($view))json_response(['ok'=>false,'error'=>'Некорректный раздел.'],400);
    if($method==='HEAD'){header('X-Robots-Tag: '.($view==='demo'?'noindex, nofollow, noarchive':'index, follow'));exit;}
    if($view==='demo'){
        header('X-Robots-Tag: noindex, nofollow, noarchive');
        $_SESSION=['csrf'=>'public-read-only'];
        require __DIR__.'/page.php';
    }elseif($view===''){
        require_once __DIR__.'/entry.php';mailer_render_entry(true);
    }else{
        mailer_failure_page('Страница не найдена.',404);
    }
    exit;
}
