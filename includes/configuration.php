<?php
declare(strict_types=1);

const MAILSENDER_RELEASE = '2.2.0';

function mailer_is_configured(string $root): bool {
    return file_exists($root.'/config.php')||is_link($root.'/config.php')||file_exists($root.'/config/installed.json')||is_link($root.'/config/installed.json');
}

function mailer_load_config(string $root): array {
    $legacy=$root.'/config.php';
    if(is_file($legacy) && !is_link($legacy)) {
        $value=require $legacy;
    } else {
        $pointer=$root.'/config/installed.json';
        if(!is_file($pointer)||is_link($pointer))throw new RuntimeException('Установка не завершена.');
        $meta=json_decode((string)file_get_contents($pointer),true,32,JSON_THROW_ON_ERROR);
        $path=$meta['config_file']??null;
        if(!is_string($path)||!is_file($path)||is_link($path)||realpath($path)!==$path)throw new RuntimeException('Приватная конфигурация недоступна.');
        $mode=fileperms($path)&0777;
        if(PHP_OS_FAMILY!=='Windows'&&($mode&0007)!==0)throw new RuntimeException('Ограничьте права приватной конфигурации.');
        $web=realpath($root);
        if(str_starts_with($path,$web.DIRECTORY_SEPARATOR)&&!str_starts_with($path,$web.'/var/private/'))throw new RuntimeException('Недопустимое размещение конфигурации.');
        $value=require $path;
    }
    if(!is_array($value))throw new RuntimeException('Некорректная конфигурация.');
    return $value;
}

function mailer_read_only(): bool {
    global $config;
    return ($config['PUBLIC_DEMO']??false)===true || ($config['READ_ONLY']??false)===true;
}

function mailer_assert_writable(): void {
    if(mailer_read_only())throw new LogicException('Публичная демонстрация доступна только для чтения.');
}

function mailer_escape(string $value): string {
    return htmlspecialchars($value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
}
