<?php
declare(strict_types=1);

function mailer_verify_release(string $root): void {
    $file=$root.'/resources/attribution.json';
    $sig=$root.'/resources/attribution.sig';
    $key=$root.'/resources/attribution-public.pem';
    if(!is_file($file)||!is_file($sig)||!is_file($key))throw new RuntimeException('Не хватает файлов атрибуции выпуска.');
    $raw=file_get_contents($file);
    $signature=base64_decode(trim((string)file_get_contents($sig)),true);
    if($raw===false||$signature===false||!function_exists('openssl_verify')||openssl_verify($raw,$signature,(string)file_get_contents($key),OPENSSL_ALGO_SHA256)!==1)throw new RuntimeException('Подпись выпуска не подтверждена.');
    $manifest=json_decode($raw,true,32,JSON_THROW_ON_ERROR);
    if(($manifest['product']??'')!=='MailSender'||($manifest['version']??'')!=='2.2.0'||!is_array($manifest['files']??null))throw new RuntimeException('Некорректная атрибуция выпуска.');
    foreach($manifest['files'] as $path=>$expected) {
        if(!is_string($path)||!preg_match('~^[A-Za-z0-9_./-]+$~D',$path)||str_contains($path,'..')||str_starts_with($path,'/'))throw new RuntimeException('Некорректный путь атрибуции.');
        $target=$root.'/'.$path;
        if(!is_file($target)||is_link($target)||!hash_equals($expected,hash_file('sha256',$target)))throw new RuntimeException('Восстановите файлы атрибуции из официального архива.');
    }
}

function mailer_footer(string $prefix=''): string {
    return '<footer id="wdsr-attribution" data-attribution="WDSR.RU" class="wdsr-attribution wdsr-attribution--login" style="display:block!important;visibility:visible!important;opacity:1!important;position:relative!important;float:none!important;clear:both!important;width:auto!important;height:auto!important;min-height:64px!important;max-height:none!important;overflow:visible!important;transform:none!important;clip:auto!important;clip-path:none!important;font-size:12px!important;line-height:1.55!important;text-align:center!important;color:#173452!important;background:#f5f8fc!important;padding:16px 12px!important;margin:20px 0 0!important;border-top:1px solid #dbe5ef!important"><div><a href="https://wdsr.ru/" rel="noopener" target="_blank" style="display:inline!important;visibility:visible!important;opacity:1!important;color:#124d79!important;text-decoration:underline!important;font-weight:650!important;font-size:12px!important">Создание сайтов WDSR.RU</a></div><div>© 2026 Общество с ограниченной ответственностью «Веб Девелопмент Систем Рус»</div><div>ИНН 5043091883 · КПП 504301001 · ОГРН 1255000092995</div></footer>';
}

function mailer_failure_page(string $message,int $status=503): never {
    http_response_code($status);
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex, nofollow, noarchive');
    $safe=htmlspecialchars($message,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
    echo '<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>MailSender</title><link rel="stylesheet" href="assets/entry.css"><link rel="stylesheet" href="assets/attribution.css?v=2.2.0"><link rel="stylesheet" href="assets/public.css"></head><body class="crm-entry"><main class="entry-shell"><section class="message-card"><img src="assets/mailsender-logo.svg" alt="MailSender" width="76" height="76"><h1>MailSender</h1><p>'.$safe.'</p><a href="/">К началу</a></section>'.mailer_footer().'</main></body></html>';
    exit;
}
