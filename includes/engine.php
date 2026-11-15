<?php
/**
 * MailSender
 * Простая файловая система рассылки без PDO / SQLite / MySQL / cron.
 * Работает через браузер AJAX-пачками.
 */

require_once __DIR__.'/configuration.php';
$config=mailer_load_config(dirname(__DIR__));
if (!empty($config['DEBUG'])) {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}
date_default_timezone_set($config['TIMEZONE'] ?? 'Europe/Moscow');
@set_time_limit(25);
@ini_set('memory_limit', '256M');

const VERSION = '2.2.0';

function cfg(string $key, $default = null) {
    global $config;
    return $config[$key] ?? $default;
}
function data_dir(): string { return rtrim(cfg('DATA_DIR', __DIR__ . '/data'), '/\\'); }
function pathf(string $name): string { return data_dir() . '/' . $name; }
function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function now(): string { return date('Y-m-d H:i:s'); }
function now_ts(): int { return time(); }
function short_text(string $s, int $len = 500): string {
    $s = preg_replace('/\s+/', ' ', trim($s));
    if (function_exists('mb_substr')) return mb_substr($s, 0, $len, 'UTF-8');
    return substr($s, 0, $len);
}
function ensure_dirs(): void {
    if(mailer_read_only()){if(!is_dir(data_dir()))throw new RuntimeException('Данные обзора недоступны.');return;}
    foreach ([data_dir(),pathf('hash_queue'),pathf('hash_sent'),pathf('hash_suppression'),pathf('exports')] as $dir) {
        if (!is_dir($dir) && !mkdir($dir,0700,true) && !is_dir($dir)) throw new RuntimeException('Не удалось создать хранилище.');
    }
    foreach (['queue.txt','sent.tsv','failed.tsv','suppression.txt','unsubscribed.txt','events.log','simulated.tsv'] as $file) {
        if (!file_exists(pathf($file)) && file_put_contents(pathf($file),'',LOCK_EX)===false) throw new RuntimeException('Не удалось создать файл хранилища.');
    }
}

function read_json(string $file,array $default=[]): array {
    if (!is_file($file)) return $default;
    $raw=file_get_contents($file);
    if ($raw===false) throw new RuntimeException('Не удалось прочитать состояние.');
    if (trim($raw)==='') throw new RuntimeException('Повреждён пустой файл состояния: '.basename($file));
    try {$data=json_decode($raw,true,512,JSON_THROW_ON_ERROR);} catch (JsonException $e) {throw new RuntimeException('Повреждён файл состояния: '.basename($file));}
    if (!is_array($data)) throw new RuntimeException('Некорректная структура состояния.');
    return $data;
}

function write_json(string $file,array $data): bool {
    mailer_assert_writable();
    $raw=json_encode($data,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR);
    $tmp=tempnam(dirname($file),'.atomic-');
    if ($tmp===false) throw new RuntimeException('Нет места для сохранения состояния.');
    try {
        chmod($tmp,0600);$fh=fopen($tmp,'wb');
        if (!$fh) throw new RuntimeException('Не удалось открыть временный файл.');
        try {if (fwrite($fh,$raw)!==strlen($raw)||!fflush($fh)) throw new RuntimeException('Не удалось сохранить состояние.');if(function_exists('fsync'))fsync($fh);} finally {fclose($fh);}
        if (!rename($tmp,$file)) throw new RuntimeException('Не удалось заменить файл состояния.');
    } finally {if(is_file($tmp))unlink($tmp);}
    clearstatcache(true,$file);return true;
}

function append_line(string $file,string $line): bool {
    mailer_assert_writable();
    $raw=rtrim($line,"\r\n")."\n";
    if(file_put_contents($file,$raw,FILE_APPEND|LOCK_EX)!==strlen($raw))throw new RuntimeException('Не удалось дописать журнал или очередь.');
    clearstatcache(true,$file);return true;
}

function log_event(string $type, string $message, array $context = []): void {
    $row = [now(), $type, $message];
    if ($context) $row[] = json_encode($context, JSON_UNESCAPED_UNICODE);
    append_line(pathf('events.log'), implode("\t", $row));
}

function default_settings(): array {
    $base = current_base_url();
    $html = @file_get_contents(dirname(__DIR__) . '/templates/email.html') ?: '<html><body><p>Здравствуйте!</p><p>{{unsubscribe_url}}</p></body></html>';
    $text = @file_get_contents(dirname(__DIR__) . '/templates/email.txt') ?: "Здравствуйте!\n\nОтписаться: {{unsubscribe_url}}";
    return [
        'campaign_name' => 'Основная рассылка',
        'from_email' => 'info@example.com',
        'from_name' => 'Компания',
        'reply_to' => 'info@example.com',
        'subject' => 'Информационное письмо',
        'html' => $html,
        'text' => $text,
        'base_url' => $base,
        'batch_size' => 10,
        'ajax_interval_ms' => 1200,
        'max_per_hour' => 50,
        'max_per_day' => 200,
        'min_global_delay_sec' => 2,
        'per_domain_delay_sec' => 300,
        'allowed_hours_enabled' => false,
        'allowed_hour_from' => 9,
        'allowed_hour_to' => 20,
        'warmup_enabled' => true,
        'warmup_start_date' => date('Y-m-d'),
        'warmup_days' => 30,
        'warmup_start_daily' => 30,
        'warmup_target_daily' => 3000,
        'max_attempts' => 3,
        'soft_backoff_minutes' => 60,
        'greylist_backoff_minutes' => 180,
        'rate_backoff_minutes' => 360,
        'auth_backoff_minutes' => 1440,
        'max_consecutive_errors' => 10,
        'defer_domain_limit_per_step' => 100,
        'add_unsubscribe_to_body' => true,
        'headers_x_tag' => 'mailsender_campaign',
        'dry_run' => true,
        'stop_after_send' => false,
    ];
}
function get_settings(): array {
    return array_merge(default_settings(), read_json(pathf('settings.json'), []));
}
function save_settings(array $input): array {
    mailer_assert_writable();
    $guard=get_state();if(!$guard['paused']||!empty($guard['inflight']))throw new InvalidArgumentException('Остановите отправку и разрешите незавершённую операцию перед изменением настроек.');
    $s=get_settings();if(!is_string($input['section']??null))throw new InvalidArgumentException('Некорректный раздел настроек.');$section=$input['section'];
    if(!in_array($section,['settings','template'],true))throw new InvalidArgumentException('Не указан раздел настроек.');
    $texts=$section==='template'?['campaign_name','from_email','from_name','reply_to','subject','html','text','base_url','headers_x_tag']:['warmup_start_date'];
    foreach($texts as $f)if(array_key_exists($f,$input)){
        if(!is_scalar($input[$f]))throw new InvalidArgumentException('Некорректное значение поля.');
        $value=trim((string)$input[$f]);$max=in_array($f,['html','text'],true)?200000:($f==='base_url'?2048:300);
        if(strlen($value)>$max)throw new InvalidArgumentException('Превышена допустимая длина: '.$f);
        if(!in_array($f,['html','text'],true)&&preg_match('/[\r\n\x00-\x1F]/',$value))throw new InvalidArgumentException('Недопустимые управляющие символы.');
        $s[$f]=$value;
    }
    $ranges=['batch_size'=>[1,100],'ajax_interval_ms'=>[500,60000],'max_per_hour'=>[0,1000000],'max_per_day'=>[0,10000000],'min_global_delay_sec'=>[0,86400],'per_domain_delay_sec'=>[0,86400],'allowed_hour_from'=>[0,23],'allowed_hour_to'=>[0,23],'warmup_days'=>[1,3650],'warmup_start_daily'=>[1,1000000],'warmup_target_daily'=>[1,10000000],'max_attempts'=>[1,10],'soft_backoff_minutes'=>[1,10080],'greylist_backoff_minutes'=>[1,10080],'rate_backoff_minutes'=>[1,10080],'auth_backoff_minutes'=>[1,10080],'max_consecutive_errors'=>[0,1000],'defer_domain_limit_per_step'=>[0,10000]];
    if($section==='settings')foreach($ranges as $f=>[$min,$max])if(array_key_exists($f,$input)){
        if(!is_scalar($input[$f])||filter_var($input[$f],FILTER_VALIDATE_INT)===false||(int)$input[$f]<$min||(int)$input[$f]>$max)throw new InvalidArgumentException('Значение вне допустимого диапазона: '.$f);
        $s[$f]=(int)$input[$f];
    }
    $bools=$section==='template'?['add_unsubscribe_to_body']:['allowed_hours_enabled','warmup_enabled','dry_run','stop_after_send'];
    foreach($bools as $f){if(isset($input[$f])&&!in_array($input[$f],['1','0',1,0,'on','off',true,false],true))throw new InvalidArgumentException('Некорректный переключатель.');$s[$f]=isset($input[$f])&&in_array($input[$f],['1',1,'on',true],true);}
    if($section==='template'){
        if(!valid_email($s['from_email'])||($s['reply_to']!==''&&!valid_email($s['reply_to'])))throw new InvalidArgumentException('Проверьте адрес отправителя и адрес для ответа.');
        if($s['subject']===''||$s['html']==='')throw new InvalidArgumentException('Укажите тему и HTML-версию письма.');
        $url=parse_url($s['base_url']);
        if(!$url||($url['scheme']??'')!=='https'||empty($url['host'])||isset($url['user'])||isset($url['pass'])||isset($url['query'])||isset($url['fragment']))throw new InvalidArgumentException('Адрес отписки должен быть HTTPS без ключа, параметров и фрагмента.');
        if(!empty($s['headers_x_tag'])&&!preg_match('/^[\pL\pN_. -]{1,100}$/u',$s['headers_x_tag']))throw new InvalidArgumentException('Некорректная метка кампании.');
    }else{
        $d=DateTimeImmutable::createFromFormat('!Y-m-d',$s['warmup_start_date']);
        if(!$d||$d->format('Y-m-d')!==$s['warmup_start_date'])throw new InvalidArgumentException('Некорректная дата прогрева.');
        if($s['warmup_target_daily']<$s['warmup_start_daily'])throw new InvalidArgumentException('Целевой лимит должен быть не меньше стартового.');
        if(!get_state()['paused'])throw new InvalidArgumentException('Остановите отправку перед изменением режима и лимитов.');
    }
    write_json(pathf('settings.json'),$s);log_event('settings','Настройки сохранены',['section'=>$section]);return $s;
}

function default_state(): array {
    return [
        'queue_offset' => 0,
        'simulation_offset'=>0,'simulation_generation'=>-1,'queue_generation'=>0,
        'simulated_total'=>0,'simulated_today'=>0,'simulated_hour'=>0,'last_simulated_ts'=>0,'inflight'=>null,
        'paused' => true,
        'pause_reason' => 'Остановлено пользователем',
        'global_pause_until' => 0,
        'current_day' => date('Y-m-d'),
        'sent_today' => 0,
        'hour_bucket' => date('Y-m-d-H'),
        'sent_this_hour' => 0,
        'last_send_ts' => 0,
        'consecutive_errors' => 0,
        'total_imported' => 0,
        'total_queued' => 0,
        'total_duplicates' => 0,
        'total_invalid' => 0,
        'total_sent' => 0,
        'total_failed' => 0,
        'total_suppressed' => 0,
        'last_message' => '',
        'last_error' => '',
        'updated_at' => now(),
    ];
}
function get_state(): array {
    $st = array_merge(default_state(), read_json(pathf('state.json'), []));
    if(mailer_read_only())return $st;
    if (($st['current_day'] ?? '') !== date('Y-m-d')) {
        $st['current_day'] = date('Y-m-d');
        $st['sent_today'] = 0;$st['simulated_today']=0;
    }
    if (($st['hour_bucket'] ?? '') !== date('Y-m-d-H')) {
        $st['hour_bucket'] = date('Y-m-d-H');
        $st['sent_this_hour'] = 0;$st['simulated_hour']=0;
    }
    if(is_file(pathf('.pause-request'))){$st['paused']=true;$st['pause_reason']='Остановлено пользователем';}
    return $st;
}
function save_state(array $st): bool {
    $st['updated_at'] = now();
    return write_json(pathf('state.json'), $st);
}
function get_domain_state(bool $simulation=false): array { return read_json(pathf($simulation?'simulation_domains.json':'domain_state.json'),[]); }

function save_domain_state(array $ds,bool $simulation=false): bool { return write_json(pathf($simulation?'simulation_domains.json':'domain_state.json'),$ds); }

function current_base_url(): string {
    return rtrim((string)cfg('PUBLIC_URL','https://mailsender.wdsr.ru/'),'/').'/';
}

function panel_key(): string { return (string)cfg('PANEL_KEY', ''); }
function is_authorized(): bool {
    return panel_key()!==''&&isset($_SESSION['authenticated_at'],$_SESSION['key_fingerprint'])&&hash_equals(hash('sha256',panel_key()),(string)$_SESSION['key_fingerprint'])&&time()-(int)$_SESSION['authenticated_at']<28800;
}

function require_auth_json(): void { if(!is_authorized())json_response(['ok'=>false,'error'=>'Сессия завершена. Войдите заново.'],401); }

function json_response(array $data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function normalize_email(string $raw): string {
    $raw = trim($raw);
    $raw = preg_replace('/^["\']+|["\']+$/u', '', $raw);
    if (preg_match('/<([^>]+)>/', $raw, $m)) $raw = $m[1];
    $raw = trim(strtolower($raw));
    $raw = preg_replace('/[;,]+$/', '', $raw);
    return $raw;
}
function valid_email(string $email): bool {
    return strlen($email)<=254&&!preg_match('/[\x00-\x20\x7F]/',$email)&&(bool)filter_var($email,FILTER_VALIDATE_EMAIL);
}

function email_domain(string $email): string {
    $p = explode('@', $email);
    return strtolower(trim(end($p)));
}
function email_hash(string $email): string { return md5(strtolower(trim($email))); }
function hash_path(string $kind, string $email): string {
    $hash = email_hash($email);
    $prefix = substr($hash, 0, 2);
    $dir = pathf('hash_' . $kind);
    if (!is_dir($dir)&&!mailer_read_only()&&!mkdir($dir,0700,true)&&!is_dir($dir))throw new RuntimeException('Не удалось создать индекс.');
    return $dir . '/' . $prefix . '.txt';
}
function hash_exists_kind(string $kind, string $email): bool {
    $hash = email_hash($email);
    $file = hash_path($kind, $email);
    if (!file_exists($file)) return false;
    $fh = @fopen($file, 'r');
    if (!$fh) throw new RuntimeException('Не удалось прочитать индекс адресов.');
    while (($line = fgets($fh)) !== false) {
        if (trim($line) === $hash) { fclose($fh); return true; }
    }
    fclose($fh);
    return false;
}
function hash_add_kind(string $kind, string $email): void { mailer_assert_writable();
    if (!hash_exists_kind($kind, $email)) append_line(hash_path($kind, $email), email_hash($email));
}
function is_suppressed(string $email): bool {
    return hash_exists_kind('suppression', $email) || hash_exists_kind('sent', $email);
}
function add_suppression(string $email,string $reason): void {
    mailer_assert_writable();
    if(!hash_exists_kind('suppression',$email)){
        hash_add_kind('suppression',$email);append_line(pathf('suppression.txt'),implode("\t",[now(),$email,short_text($reason)]));
    }
}

function make_unsubscribe_url(string $email,array $settings): string {
    $base=trim($settings['base_url']?:current_base_url());$sig=hash_hmac('sha256','unsubscribe:'.strtolower($email),(string)cfg('UNSUBSCRIBE_SECRET',panel_key()));
    if(str_ends_with($base,'index.php'))$base=substr($base,0,-9);
    if(!str_ends_with($base,'unsubscribe.php'))$base=rtrim($base,'/').'/unsubscribe.php';
    return $base.'?email='.rawurlencode($email).'&sig='.rawurlencode($sig);
}

function verify_unsubscribe_sig(string $email,string $sig): bool {
    $secret=(string)cfg('UNSUBSCRIBE_SECRET',panel_key());
    return strlen($sig)===64&&hash_equals(hash_hmac('sha256','unsubscribe:'.strtolower($email),$secret),$sig);
}

function line_count(string $file): int {
    if (!file_exists($file)) return 0;
    $n = 0;
    $fh = @fopen($file, 'r');
    if (!$fh) return 0;
    while (!feof($fh)) {
        $line = fgets($fh);
        if ($line !== false && trim($line) !== '') $n++;
    }
    fclose($fh);
    return $n;
}
function file_size_human(string $file): string {
    $s = file_exists($file) ? filesize($file) : 0;
    if ($s > 1024*1024) return round($s/1024/1024, 2) . ' MB';
    if ($s > 1024) return round($s/1024, 2) . ' KB';
    return $s . ' B';
}
function effective_daily_limit(array $settings): int {
    $hard = max(0, (int)$settings['max_per_day']);
    if (empty($settings['warmup_enabled'])) return $hard;
    $start = strtotime($settings['warmup_start_date'] ?: date('Y-m-d')) ?: strtotime(date('Y-m-d'));
    $days = max(1, (int)$settings['warmup_days']);
    $dayNum = max(1, (int)floor((strtotime(date('Y-m-d')) - $start) / 86400) + 1);
    $startDaily = max(0, (int)$settings['warmup_start_daily']);
    $target = max($startDaily, (int)$settings['warmup_target_daily']);
    if ($days <= 1) $warm = $target;
    else {
        $ratio = min(1, max(0, ($dayNum - 1) / ($days - 1)));
        $warm = (int)round($startDaily + ($target - $startDaily) * $ratio);
    }
    return $hard > 0 ? min($hard, $warm) : $warm;
}
function allowed_time_window(array $settings): array {
    if (empty($settings['allowed_hours_enabled'])) return [true, 0, ''];
    $from = (int)$settings['allowed_hour_from'];
    $to = (int)$settings['allowed_hour_to'];
    $h = (int)date('G');
    if ($from === $to) return [true, 0, ''];
    $ok = ($from < $to) ? ($h >= $from && $h < $to) : ($h >= $from || $h < $to);
    if ($ok) return [true, 0, ''];
    $next = strtotime(date('Y-m-d') . sprintf(' %02d:00:00', $from));
    if ($next <= time()) $next += 86400;
    return [false, max(60, $next - time()), 'Вне разрешенного времени отправки'];
}
function can_send_now(string $domain, array $settings, array $state, array $domains): array {
    [$timeOk, $timeWait, $timeReason] = allowed_time_window($settings);
    if (!$timeOk) return ['ok'=>false, 'scope'=>'global', 'wait'=>$timeWait, 'reason'=>$timeReason];

    if (!empty($state['paused'])) return ['ok'=>false, 'scope'=>'global', 'wait'=>0, 'reason'=>$state['pause_reason'] ?: 'Пауза'];
    if (!empty($state['global_pause_until']) && $state['global_pause_until'] > time()) {
        return ['ok'=>false, 'scope'=>'global', 'wait'=>$state['global_pause_until'] - time(), 'reason'=>'Глобальная пауза после ответа сервера'];
    }
    $daily = effective_daily_limit($settings);
    if ($daily > 0 && (int)$state['sent_today'] >= $daily) {
        return ['ok'=>false, 'scope'=>'global', 'wait'=>max(60, strtotime('tomorrow') - time()), 'reason'=>'Дневной лимит исчерпан'];
    }
    $hour = max(0, (int)$settings['max_per_hour']);
    if ($hour > 0 && (int)$state['sent_this_hour'] >= $hour) {
        $nextHour = strtotime(date('Y-m-d H:00:00')) + 3600;
        return ['ok'=>false, 'scope'=>'global', 'wait'=>max(30, $nextHour - time()), 'reason'=>'Часовой лимит исчерпан'];
    }
    $minDelay = max(0, (int)$settings['min_global_delay_sec']);
    if ($minDelay > 0 && !empty($state['last_send_ts'])) {
        $left = $minDelay - (time() - (int)$state['last_send_ts']);
        if ($left > 0) return ['ok'=>false, 'scope'=>'global', 'wait'=>$left, 'reason'=>'Глобальная задержка между письмами'];
    }
    $d = $domains[$domain] ?? [];
    if (!empty($d['pause_until']) && $d['pause_until'] > time()) {
        return ['ok'=>false, 'scope'=>'domain', 'wait'=>$d['pause_until'] - time(), 'reason'=>'Домен на паузе: ' . ($d['reason'] ?? '')];
    }
    $domainDelay = max(0, (int)$settings['per_domain_delay_sec']);
    if ($domainDelay > 0 && !empty($d['last_sent'])) {
        $left = $domainDelay - (time() - (int)$d['last_sent']);
        if ($left > 0) return ['ok'=>false, 'scope'=>'domain', 'wait'=>$left, 'reason'=>'Задержка на домен ' . $domain];
    }
    return ['ok'=>true, 'scope'=>'', 'wait'=>0, 'reason'=>''];
}

function parse_queue_line(string $line): ?array {
    $line = trim($line);
    if ($line === '') return null;
    $parts = explode('|', $line);
    $email = normalize_email($parts[0] ?? '');
    $attempt = isset($parts[1]) ? max(0, (int)$parts[1]) : 0;
    if (!valid_email($email)) return null;
    return ['email'=>$email, 'attempt'=>$attempt];
}
function append_queue(string $email, int $attempt = 0): void {
    append_line(pathf('queue.txt'), strtolower($email) . '|' . max(0, $attempt));
}
function next_queue_item(array &$state,int $endOffset=0,string $file=''): ?array {
    $file=$file?:pathf('queue.txt');$fh=fopen($file,'rb');if(!$fh)throw new RuntimeException('Не удалось прочитать очередь.');
    try{
        $offset=max(0,(int)$state['queue_offset']);if(fseek($fh,$offset)!==0)throw new RuntimeException('Некорректная позиция очереди.');
        while(ftell($fh)<$endOffset&&($line=fgets($fh,8193))!==false){
            if(strlen($line)>=8192&&!str_ends_with($line,"\n"))throw new RuntimeException('Повреждённая строка очереди.');
            $state['queue_offset']=ftell($fh);$item=parse_queue_line($line);if($item)return $item;
        }
        return null;
    }finally{fclose($fh);}
}

function import_file(string $tmpPath,bool $allowSoftRequeue=true): array {
    mailer_assert_writable();
    $state=get_state();if(!$state['paused']||!empty($state['inflight']))throw new InvalidArgumentException('Остановите отправку и разрешите незавершённую операцию перед импортом.');
    if(!is_file($tmpPath)||filesize($tmpPath)>5242880)throw new InvalidArgumentException('Максимальный размер импорта — 5 МБ.');
    $rows=file($tmpPath,FILE_IGNORE_NEW_LINES);if($rows===false||count($rows)>100000)throw new InvalidArgumentException('Не удалось прочитать файл или превышен лимит 100 000 строк.');
    foreach($rows as $line)if(strlen($line)>8192)throw new InvalidArgumentException('Слишком длинная строка в файле.');
    $added=$dups=$invalid=$suppressed=$headers=0;$batch=[];
    foreach($rows as $n=>$line){
        $line=trim($line);if($n===0)$line=preg_replace('/^\xEF\xBB\xBF/','',$line);if($line==='')continue;
        $sep=str_contains($line,"\t")?"\t":(substr_count($line,';')>substr_count($line,',')?';':',');
        $fields=str_getcsv($line,$sep,'"','');$email='';
        foreach($fields as $field){$candidate=normalize_email($field);if(valid_email($candidate)){$email=$candidate;break;}}
        if($email===''){
            if($n===0&&count(array_filter($fields,static fn($f)=>preg_match('/^(email|e-mail|почта|электронная почта)$/iu',trim((string)$f))))){$headers++;continue;}
            $invalid++;continue;
        }
        if(hash_exists_kind('sent',$email)||hash_exists_kind('suppression',$email)){$suppressed++;continue;}
        if(isset($batch[$email])||hash_exists_kind('queue',$email)){$dups++;continue;}
        $batch[$email]=true;
    }
    foreach(array_keys($batch) as $email){append_queue($email);hash_add_kind('queue',$email);$added++;}
    $state['total_imported']+=$added+$dups+$invalid+$suppressed;$state['total_queued']+=$added;$state['total_duplicates']+=$dups;$state['total_invalid']+=$invalid;
    if($added)$state['queue_generation']++;
    $state['last_message']="Импорт: добавлено $added, повторов $dups, некорректных $invalid, исключено $suppressed";save_state($state);log_event('import',$state['last_message']);
    return ['ok'=>true,'added'=>$added,'duplicates'=>$dups,'invalid'=>$invalid,'suppressed'=>$suppressed,'headers_skipped'=>$headers];
}

function redistribute_queue(): array {
    mailer_assert_writable();
    $st=get_state();if(!$st['paused']||!empty($st['inflight']))throw new InvalidArgumentException('Перераспределение доступно только на паузе без незавершённой отправки.');
    $file=pathf('queue.txt');clearstatcache(true,$file);$size=filesize($file);
    if($size>26214400)throw new InvalidArgumentException('Перестроение ограничено очередью 25 МБ и 100 000 оставшихся адресов.');
    $offset=max(0,(int)$st['queue_offset']);if($offset>$size)throw new RuntimeException('Позиция за пределами очереди.');
    $byDomain=[];$total=0;$fh=fopen($file,'rb');if(!$fh)throw new RuntimeException('Не удалось прочитать очередь.');
    try{
        if(fseek($fh,$offset)!==0)throw new RuntimeException('Не удалось перейти к позиции очереди.');
        while(($line=fgets($fh,8193))!==false){
            if(strlen($line)>=8192&&!str_ends_with($line,"\n"))throw new RuntimeException('Повреждена строка очереди.');
            $item=parse_queue_line($line);if(!$item)continue;if(++$total>100000)throw new InvalidArgumentException('Для очереди больше 100 000 оставшихся адресов требуется отдельный обработчик.');
            $byDomain[email_domain($item['email'])][]=$item['email'].'|'.$item['attempt'];
        }
    }finally{fclose($fh);}
    if(!$total)return ['ok'=>true,'total'=>0,'domains'=>0];
    $keys=array_keys($byDomain);shuffle($keys);$tmp=tempnam(data_dir(),'.redistribute-');if($tmp===false)throw new RuntimeException('Не удалось создать временный файл.');
    try{
        chmod($tmp,0600);$out=fopen($tmp,'wb');if(!$out)throw new RuntimeException('Не удалось открыть временный файл.');
        try{
            if($offset){$in=fopen($file,'rb');if(!$in)throw new RuntimeException('Не удалось прочитать исходную очередь.');try{if(stream_copy_to_stream($in,$out,$offset)!==$offset)throw new RuntimeException('Обработанная часть скопирована не полностью.');}finally{fclose($in);}}
            $rounds=max(array_map('count',$byDomain));
            for($round=0;$round<$rounds;$round++)foreach($keys as $domain)if(isset($byDomain[$domain][$round])){$row=$byDomain[$domain][$round]."\n";if(fwrite($out,$row)!==strlen($row))throw new RuntimeException('Недостаточно места для перестроения.');}
            if(!fflush($out))throw new RuntimeException('Не удалось сохранить очередь.');if(function_exists('fsync'))fsync($out);
        }finally{fclose($out);}
        if(!rename($tmp,$file))throw new RuntimeException('Не удалось заменить очередь.');
    }finally{if(is_file($tmp))unlink($tmp);}
    $st['queue_generation']++;$st['last_message']='Очередь перераспределена по доменам';save_state($st);log_event('redistribute','Очередь перераспределена',['addresses'=>$total,'domains'=>count($keys)]);
    return ['ok'=>true,'total'=>$total,'domains'=>count($keys)];
}

function personalize(string $body,string $email,array $settings,bool $html=false): string {
    $vars=['{{email}}'=>$email,'{{domain}}'=>email_domain($email),'{{date}}'=>date('d.m.Y'),'{{subject}}'=>$settings['subject'],'{{unsubscribe_url}}'=>make_unsubscribe_url($email,$settings)];
    if($html)$vars=array_map('h',$vars);return strtr($body,$vars);
}

function smtpbz_send(string $email,array $settings): array {
    mailer_assert_writable();
    if(!empty($settings['dry_run']))return ['ok'=>true,'http'=>0,'raw'=>'Имитация без отправки','class'=>'simulation','reason'=>'Имитация'];
    if(defined('MAILER_TESTING')&&is_callable(cfg('TEST_TRANSPORT')))return call_user_func(cfg('TEST_TRANSPORT'),$email,$settings);
    if(cfg('ALLOW_LIVE_SEND',false)!==true)return ['ok'=>false,'http'=>0,'raw'=>'','class'=>'auth','reason'=>'Реальная отправка отключена в конфигурации сервера'];
    $apiKey=trim((string)cfg('SMTPBZ_API_KEY',''));
    if($apiKey===''||$apiKey==='PASTE_NEW_SMTPBZ_API_KEY_HERE')return ['ok'=>false,'http'=>0,'raw'=>'','class'=>'auth','reason'=>'Не настроен API-ключ SMTP.BZ'];
    if(!function_exists('curl_init'))return ['ok'=>false,'http'=>0,'raw'=>'','class'=>'auth','reason'=>'Недоступен PHP cURL'];
    $url=(string)cfg('SMTPBZ_URL','https://api.smtp.bz/v1/smtp/send');
    if($url!=='https://api.smtp.bz/v1/smtp/send')return ['ok'=>false,'http'=>0,'raw'=>'','class'=>'auth','reason'=>'Недопустимый адрес API'];
    $payload=message_payload($email,$settings);
    $retry=0;$curl=curl_init();
    curl_setopt_array($curl,[CURLOPT_URL=>$url,CURLOPT_POST=>true,CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>12,CURLOPT_CONNECTTIMEOUT=>4,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_PROTOCOLS=>CURLPROTO_HTTPS,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_HTTPHEADER=>['Authorization: '.$apiKey,'Accept: application/json'],CURLOPT_POSTFIELDS=>$payload,CURLOPT_HEADERFUNCTION=>static function($ch,$line)use(&$retry){if(stripos($line,'Retry-After:')===0){$v=trim(substr($line,12));$retry=ctype_digit($v)?(int)$v:max(0,(int)strtotime($v)-time());$retry=min(86400,max(0,$retry));}return strlen($line);}]);
    $response=curl_exec($curl);$error=curl_errno($curl);$http=(int)curl_getinfo($curl,CURLINFO_HTTP_CODE);curl_close($curl);
    if($error)return ['ok'=>false,'http'=>$http,'raw'=>'Сетевой сбой, код '.$error,'class'=>'ambiguous','reason'=>'Результат запроса неизвестен; требуется проверка журнала провайдера'];
    return classify_response($http,(string)$response)+['http'=>$http,'raw'=>short_text((string)$response,800),'retry_after'=>$retry];
}

function classify_response(int $http,string $raw): array {
    $l=strtolower($raw);$json=json_decode($raw,true);$explicitError=is_array($json)&&((array_key_exists('success',$json)&&$json['success']===false)||(array_key_exists('ok',$json)&&$json['ok']===false)||!empty($json['error'])||!empty($json['errors'])||(is_string($json['status']??null)&&in_array(strtolower($json['status']),['error','failed','failure'],true)));
    if($http>=200&&$http<300&&!$explicitError){
        $ack=is_array($json)&&(($json['success']??null)===true||($json['ok']??null)===true||in_array((is_string($json['status']??null)?strtolower($json['status']):''),['success','sent','queued'],true)||!empty($json['id'])||!empty($json['message_id'])||preg_match('/^(sent|queued|success)(?:\b|$)/i',(is_string($json['message']??null)?$json['message']:'')));
        if($ack)return ['ok'=>true,'class'=>'success','reason'=>'Принято API'];
        return ['ok'=>false,'class'=>'ambiguous','reason'=>'Неожиданный успешный ответ; проверьте журнал провайдера'];
    }
    if($http===401||$http===403)return ['ok'=>false,'class'=>'auth','reason'=>'Проверьте API-ключ и права отправителя'];
    if($http===429)return ['ok'=>false,'class'=>'rate','reason'=>'Лимит запросов провайдера'];
    if($http>=500||$http===0)return ['ok'=>false,'class'=>'soft','reason'=>'Временная ошибка сервиса'];
    if(preg_match('/(?:user unknown|no such user|invalid recipient|mailbox not found|recipient rejected)/i',$raw))return ['ok'=>false,'class'=>'hard','reason'=>'Адрес получателя отклонён'];
    if(preg_match('/greylist|temporar|try again|deferred/i',$raw))return ['ok'=>false,'class'=>'grey','reason'=>'Временный отказ получателя'];
    return ['ok'=>false,'class'=>'auth','reason'=>'Проверьте параметры письма и ответ API'];
}

function send_step(): array {
    mailer_assert_writable();
    $settings=get_settings();$state=get_state();$simulation=!empty($settings['dry_run']);
    $sent=$failed=$skipped=$deferred=$simulated=0;$messages=[];
    $result=static function(bool $done=false,int $wait=0,string $message='')use(&$sent,&$failed,&$skipped,&$deferred,&$simulated,&$messages){return compact('sent','failed','skipped','deferred','simulated','messages')+['ok'=>true,'done'=>$done,'wait'=>$wait,'message'=>$message];};
    if($state['paused'])return $result(false,0,$state['pause_reason']?:'Отправка на паузе');
    if(!empty($state['inflight'])){
        $state['paused']=true;$state['pause_reason']='Незавершённая отправка: проверьте журнал провайдера';save_state($state);return $result(false,0,$state['pause_reason']);
    }
    validate_start($settings,$state);
    if($simulation)prepare_simulation($state);
    $file=pathf($simulation?'simulation_queue.txt':'queue.txt');clearstatcache(true,$file);$end=filesize($file);
    $work=['queue_offset'=>(int)$state[$simulation?'simulation_offset':'queue_offset']];$domains=get_domain_state($simulation);$batchDomains=[];
    $deadline=microtime(true)+20;$limit=(int)$settings['batch_size'];$visited=0;$maxVisited=max(100,min(2000,$limit*25));$deferWait=PHP_INT_MAX;
    while($sent+$simulated+$failed<$limit&&$visited++<$maxVisited&&microtime(true)<$deadline){
        if(is_file(pathf('.pause-request'))){$state['paused']=true;$state['pause_reason']='Остановлено пользователем';persist_step($state,$work,$domains,$simulation);return $result(false,0,$state['pause_reason']);}
        refresh_periods($state);$before=$work['queue_offset'];$item=next_queue_item($work,$end,$file);
        if(!$item){
            clearstatcache(true,$file);$done=$work['queue_offset']>=filesize($file);
            $state['last_message']=$done?($simulation?'Имитация завершена':'Очередь обработана'):'Ожидание отложенных адресов';
            if($done){$state['paused']=true;$state['pause_reason']=$state['last_message'];}
            persist_step($state,$work,$domains,$simulation);return $result($done,$done?0:($deferWait===PHP_INT_MAX?1:max(1,$deferWait)),$state['last_message']);
        }
        $email=$item['email'];$attempt=(int)$item['attempt'];$domain=email_domain($email);
        if(hash_exists_kind('sent',$email)||hash_exists_kind('suppression',$email)){$skipped++;continue;}
        $limits=$state;
        if($simulation){$limits['global_pause_until']=0;$limits['sent_today']=$state['simulated_today'];$limits['sent_this_hour']=$state['simulated_hour'];$limits['last_send_ts']=$state['last_simulated_ts'];}
        $can=can_send_now($domain,$settings,$limits,$domains);
        if(isset($batchDomains[$domain])&&$can['ok'])$can=['ok'=>false,'scope'=>'domain','wait'=>1,'reason'=>'Один адрес домена за шаг'];
        if(!$can['ok']){
            if($can['scope']==='domain'&&$deferred<(int)$settings['defer_domain_limit_per_step']){
                append_line($file,$email.'|'.$attempt);if(!$simulation)$state['queue_generation']++;$deferred++;$deferWait=min($deferWait,max(1,(int)$can['wait']));continue;
            }
            // Адрес остаётся в очереди, когда лимит или пауза прерывает шаг.
            $work['queue_offset']=$before;$state['last_message']=$can['reason'];persist_step($state,$work,$domains,$simulation);
            return $result(false,max(1,(int)$can['wait']),$can['reason']);
        }
        if($simulation){
            append_line(pathf('simulated.tsv'),implode("\t",[now(),$email,$domain,'Имитация']));
            $simulated++;$state['simulated_total']++;$state['simulated_today']++;$state['simulated_hour']++;$state['last_simulated_ts']=time();
            $domains[$domain]['last_sent']=time();$batchDomains[$domain]=true;$messages[]='Проверено без отправки: '.$email;$state['last_message']='Имитация: '.$email;
        }else{
            if(microtime(true)+12.5>$deadline){$work['queue_offset']=$before;persist_step($state,$work,$domains,false);return $result(false,1,'Продолжение в следующем шаге');}
            // Сохраняем намерение до внешнего запроса. При сбое повтор требует решения оператора.
            $state['inflight']=['email'=>$email,'attempt'=>$attempt,'started_at'=>now(),'offset_before'=>$before,'total_sent_before'=>$state['total_sent'],'sent_today_before'=>$state['sent_today'],'sent_hour_before'=>$state['sent_this_hour'],'day'=>$state['current_day'],'hour'=>$state['hour_bucket']];persist_step($state,$work,$domains,false);
            $response=smtpbz_send($email,$settings);refresh_periods($state);$class=$response['class']??'ambiguous';$raw=short_text((string)($response['raw']??''),800);
            if(!empty($response['ok'])){
                hash_add_kind('sent',$email);append_line(pathf('sent.tsv'),implode("\t",[now(),$email,$domain,(int)$response['http'],$raw]));
                $sent++;$state['total_sent']++;$state['sent_today']++;$state['sent_this_hour']++;$state['last_send_ts']=time();$state['consecutive_errors']=0;
                $domains[$domain]['last_sent']=time();$domains[$domain]['reason']='';$batchDomains[$domain]=true;$state['last_message']='Принято API: '.$email;$messages[]=$state['last_message'];$state['inflight']=null;
            }else{
                $failed++;$state['total_failed']++;$state['consecutive_errors']++;$reason=(string)($response['reason']??'Неизвестный ответ');
                append_line(pathf('failed.tsv'),implode("\t",[now(),$email,$domain,$class,(int)($response['http']??0),short_text($reason),$attempt,$raw]));
                $state['last_message']=$reason;$messages[]=$email.': '.$reason;
                if($class==='ambiguous'){
                    $state['paused']=true;$state['pause_reason']='Результат отправки неизвестен. Требуется проверка у провайдера.';
                    persist_step($state,$work,$domains,false);return $result(false,0,$state['pause_reason']);
                }
                $state['inflight']=null;
                if($class==='hard'){
                    if(!hash_exists_kind('suppression',$email)){$state['total_suppressed']++;add_suppression($email,$reason);}
                }elseif($class==='auth'){
                    $work['queue_offset']=$before;$state['paused']=true;$state['pause_reason']=$reason;$state['global_pause_until']=time()+max(60,(int)$settings['auth_backoff_minutes']*60);
                }elseif($class==='rate'){
                    $work['queue_offset']=$before;$state['global_pause_until']=time()+max(60,(int)$settings['rate_backoff_minutes']*60,(int)($response['retry_after']??0));
                }else{
                    if($attempt+1<(int)$settings['max_attempts']){append_queue($email,$attempt+1);$state['queue_generation']++;}
                    // Исчерпание временных попыток не превращает адрес в постоянный стоп-лист.
                    if($class==='grey'){$domains[$domain]['pause_until']=time()+max(60,(int)$settings['greylist_backoff_minutes']*60);$domains[$domain]['reason']=$reason;}
                    else $state['global_pause_until']=time()+max(60,(int)$settings['soft_backoff_minutes']*60);
                }
                if((int)$settings['max_consecutive_errors']>0&&$state['consecutive_errors']>=(int)$settings['max_consecutive_errors']){$state['paused']=true;$state['pause_reason']='Автостоп после последовательных ошибок';}
            }
        }
        if(!empty($settings['stop_after_send'])&&($sent+$simulated)>0){$state['paused']=true;$state['pause_reason']='Автостоп после одного письма';}
        if(is_file(pathf('.pause-request'))){$state['paused']=true;$state['pause_reason']='Остановлено пользователем';}
        persist_step($state,$work,$domains,$simulation);
        if($state['paused'])return $result(false,0,$state['pause_reason']);
        if(!$simulation&&$state['global_pause_until']>time())return $result(false,$state['global_pause_until']-time(),$state['last_message']);
    }
    persist_step($state,$work,$domains,$simulation);return $result(false,0,$state['last_message']);
}

function diagnostics(): array {
    return [
        'php' => PHP_VERSION, 'live_send_allowed'=>cfg('ALLOW_LIVE_SEND',false)===true,
        'curl' => function_exists('curl_init'),
        'json' => function_exists('json_encode'),
        'data_dir' => data_dir(),
        'data_exists' => is_dir(data_dir()),
        'data_writable' => is_writable(data_dir()),
        'queue_size' => file_size_human(pathf('queue.txt')),
        'api_key_set' => trim((string)cfg('SMTPBZ_API_KEY')) !== '' && cfg('SMTPBZ_API_KEY') !== 'PASTE_NEW_SMTPBZ_API_KEY_HERE',
    ];
}
function status_payload(): array {
    $s=get_settings();$st=get_state();$sim=!empty($s['dry_run']);$ready=$sim&&(int)$st['simulation_generation']===(int)$st['queue_generation'];$file=pathf($ready?'simulation_queue.txt':'queue.txt');clearstatcache(true,$file);$size=is_file($file)?filesize($file):0;$offset=$sim&&!$ready?0:(int)($st[$sim?'simulation_offset':'queue_offset']??0);
    if($sim&&!$ready){$st['simulated_total']=0;$st['simulated_today']=0;$st['simulated_hour']=0;}
    return ['ok'=>true,'version'=>VERSION,'state'=>$st,'simulation'=>$sim,'effective_daily_limit'=>effective_daily_limit($s),'queue_bytes'=>$size,'queue_offset'=>$offset,'processed_pct'=>$size>0?round(min(100,$offset/$size*100),2):0,'counts'=>['sent_lines'=>(int)$st['total_sent'],'failed_lines'=>(int)$st['total_failed'],'suppression_lines'=>line_count(pathf('suppression.txt')),'unsubscribed_lines'=>line_count(pathf('unsubscribed.txt'))],'diagnostics'=>diagnostics()];
}

function message_payload(string $email,array $settings): array {
    $html=personalize($settings['html'],$email,$settings,true);$text=personalize($settings['text'],$email,$settings);$unsub=make_unsubscribe_url($email,$settings);
    if(!empty($settings['add_unsubscribe_to_body'])){
        if(!str_contains($settings['html'],'{{unsubscribe_url}}')){$link='<p><a href="'.h($unsub).'">Отписаться от рассылки</a></p>';$html=preg_match('~</body>~i',$html)?preg_replace('~</body>~i',$link.'</body>',$html,1):$html.$link;}
        if(!str_contains($settings['text'],'{{unsubscribe_url}}'))$text.="\n\nОтписаться: ".$unsub;
    }
    $headers=[['List-Unsubscribe'=>'<'.$unsub.'>']];
    return ['subject'=>$settings['subject'],'name'=>$settings['from_name'],'from'=>$settings['from_email'],'to'=>$email,'html'=>$html,'text'=>$text,'reply'=>$settings['reply_to'],'tag'=>$settings['headers_x_tag'],'headers'=>json_encode($headers,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)];
}

function operation_lock() {
    mailer_assert_writable();
    $fh=fopen(pathf('.operation.lock'),'c');
    if(!$fh)throw new RuntimeException('Не удалось открыть блокировку.');
    if(!flock($fh,LOCK_EX|LOCK_NB)){fclose($fh);throw new LogicException('Другая операция ещё выполняется. Повторите через несколько секунд.');}
    return $fh;
}
function release_operation($fh): void { if($fh===null)return;flock($fh,LOCK_UN);fclose($fh); }
function prepare_simulation(array &$state): void { mailer_assert_writable();
    if((int)$state['simulation_generation']===(int)$state['queue_generation']&&is_file(pathf('simulation_queue.txt')))return;
    if(!copy(pathf('queue.txt'),pathf('simulation_queue.txt')))throw new RuntimeException('Не удалось подготовить тестовую очередь.');
    $state['simulation_offset']=0;$state['simulation_generation']=$state['queue_generation'];$state['simulated_total']=0;$state['simulated_today']=0;$state['simulated_hour']=0;$state['last_simulated_ts']=0;save_domain_state([],true);save_state($state);
}
function persist_step(array $state,array $work,array $domains,bool $simulation): void {
    $state[$simulation?'simulation_offset':'queue_offset']=(int)$work['queue_offset'];save_domain_state($domains,$simulation);save_state($state);
}
function validate_start(array $settings,array $state): void {
    if(!empty($state['inflight']))throw new InvalidArgumentException('Сначала проверьте незавершённую отправку.');
    if(empty($settings['dry_run'])){
        if(cfg('ALLOW_LIVE_SEND',false)!==true&&!defined('MAILER_TESTING'))throw new InvalidArgumentException('На сервере разрешена только имитация.');
        if(!defined('MAILER_TESTING')&&trim((string)cfg('SMTPBZ_API_KEY',''))==='')throw new InvalidArgumentException('Не настроен API-ключ.');
        if(!valid_email($settings['from_email'])||$settings['subject']===''||$settings['html']==='')throw new InvalidArgumentException('Заполните отправителя, тему и HTML письма.');
    }
}
function refresh_periods(array &$st): void {
    if($st['current_day']!==date('Y-m-d')){$st['current_day']=date('Y-m-d');$st['sent_today']=0;$st['simulated_today']=0;}
    if($st['hour_bucket']!==date('Y-m-d-H')){$st['hour_bucket']=date('Y-m-d-H');$st['sent_this_hour']=0;$st['simulated_hour']=0;}
}
function resolve_delivery(string $decision): void {
    mailer_assert_writable();
    $st=get_state();$item=$st['inflight'];if(!$item||!$st['paused'])throw new InvalidArgumentException('Нет незавершённой отправки на паузе.');
    if(!in_array($decision,['sent','retry'],true))throw new InvalidArgumentException('Выберите результат проверки.');
    $known=hash_exists_kind('sent',$item['email']);
    if($decision==='retry'&&$known)throw new InvalidArgumentException('В индексе уже есть подтверждение приёма. Сверьте журнал и подтвердите отправку; повтор заблокирован.');
    if($decision==='sent'){
        if(!$known){hash_add_kind('sent',$item['email']);append_line(pathf('sent.tsv'),implode("\t",[now(),$item['email'],email_domain($item['email']),0,'Подтверждено оператором']));}
        if(array_key_exists('total_sent_before',$item)){
            $st['total_sent']=max((int)$st['total_sent'],(int)$item['total_sent_before']+1);
            if(($item['day']??'')===$st['current_day'])$st['sent_today']=max((int)$st['sent_today'],(int)$item['sent_today_before']+1);else $st['sent_today']++;
            if(($item['hour']??'')===$st['hour_bucket'])$st['sent_this_hour']=max((int)$st['sent_this_hour'],(int)$item['sent_hour_before']+1);else $st['sent_this_hour']++;
        }elseif(!$known){$st['total_sent']++;$st['sent_today']++;$st['sent_this_hour']++;}
        $st['last_send_ts']=time();$st['consecutive_errors']=0;$domains=get_domain_state();$domains[email_domain($item['email'])]['last_sent']=time();save_domain_state($domains);
    }else{append_queue($item['email'],(int)$item['attempt']);$st['queue_generation']++;}
    $st['inflight']=null;$st['last_message']='Результат отправки проверен оператором';save_state($st);log_event('recovery',$st['last_message'],['decision'=>$decision]);
}

