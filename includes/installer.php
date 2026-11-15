<?php
declare(strict_types=1);

final class MailSenderInstaller {
    private string $root;
    private array $state;
    private array $checks=[];
    public function __construct(string $root) {
        $this->root=(string)realpath($root);
        ini_set('session.use_strict_mode','1');ini_set('session.use_only_cookies','1');
        session_name('MAILSENDER_INSTALL');
        session_set_cookie_params(['httponly'=>true,'secure'=>$this->https(),'samesite'=>'Strict','path'=>'/']);
        if(!session_start())throw new RuntimeException('Недоступны сессии установщика.');
        $old=$_SESSION['mailer_install']??[];
        if(!is_array($old)||($old['root']??'')!==hash('sha256',$this->root)||($old['expires']??0)<time()){
            $host=$_SERVER['HTTP_HOST']??'localhost';
            if(!preg_match('/^[A-Za-z0-9.\[\]:-]+$/D',$host))$host='localhost';
            $old=['root'=>hash('sha256',$this->root),'step'=>'welcome','csrf'=>bin2hex(random_bytes(32)),'claim'=>bin2hex(random_bytes(20)),'expires'=>time()+1800,'values'=>[
                'public_url'=>($this->https()?'https':'http').'://'.$host.'/','storage_mode'=>'auto',
                'storage_dir'=>dirname($this->root).'/mailsender-private-'.substr(hash('sha256',$this->root),0,10),
                'timezone'=>'Europe/Moscow','company_name'=>'Моя компания','owner_name'=>'','owner_email'=>'','training'=>false]];
        }
        $this->state=$old;
    }
    private function https(): bool {return !empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off';}
    private function local(): bool {
        return PHP_SAPI==='cli-server'&&in_array($_SERVER['REMOTE_ADDR']??'',['127.0.0.1','::1'],true)&&in_array($_SERVER['SERVER_ADDR']??(PHP_SAPI==='cli-server'?($_SERVER['SERVER_NAME']??''):''),['127.0.0.1','::1'],true);
    }
    private function scalar(string $key,int $max=2048): string {
        $value=$_POST[$key]??'';
        if(!is_string($value)||strlen($value)>$max||preg_match('//u',$value)!==1||preg_match('/[\x00-\x1f\x7f]/',$value))throw new InvalidArgumentException('Проверьте формат и длину полей.');
        return trim($value);
    }
    private function save(): void {$_SESSION['mailer_install']=$this->state;}
    private function write(string $path,string $raw,bool $exclusive=false): void {
        $fh=fopen($path,$exclusive?'xb':'wb');
        if(!$fh)throw new RuntimeException('Не удалось создать файл установки.');
        try{chmod($path,0600);if(fwrite($fh,$raw)!==strlen($raw)||!fflush($fh))throw new RuntimeException('Не удалось сохранить файл установки.');if(function_exists('fsync')&&!fsync($fh))throw new RuntimeException('Не удалось подтвердить запись на диск.');}finally{fclose($fh);}
    }
    private function json(array $data): string {return json_encode($data,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR);}
    public function requirements(): array {
        $this->checks=[];
        $add=function(string $label,bool $ok,string $hint):void{$this->checks[]=['label'=>$label,'ok'=>$ok,'hint'=>$hint];};
        $add('PHP 8.3 или новее',PHP_VERSION_ID>=80300,'Выберите подходящую версию PHP в панели хостинга.');
        foreach(['curl','openssl','json','session','filter','hash'] as $extension)$add('Расширение '.$extension,extension_loaded($extension),'Включите расширение в настройках PHP.');
        foreach(['random_bytes','password_hash','password_verify','flock','rename','tempnam'] as $fn)$add('Функция '.$fn,function_exists($fn),'Функция должна быть разрешена в настройках хостинга.');
        $crypto=false;
        try{$sample=bin2hex(random_bytes(16));$crypto=password_verify($sample,password_hash($sample,PASSWORD_BCRYPT,['cost'=>4]));}catch(Throwable){}
        $add('Генерация и проверка пароля',$crypto,'Проверьте стандартные функции криптографии PHP.');
        $add('HTTPS',$this->https()||$this->local(),'Подключите HTTPS и передайте признак HTTPS в PHP-FPM.');
        $base=dirname($_SERVER['SCRIPT_NAME']??'/install.php');
        $add('Отдельный домен',$base==='/'||$base==='\\','Разместите приложение в корне отдельного сайта.');
        $config=$this->root.'/config';$writable=is_dir($config)&&is_writable($config)&&!is_link($config);
        if($writable){
            $probe=$config.'/.permission-'.bin2hex(random_bytes(6));
            $writable=@file_put_contents($probe,'1',LOCK_EX)===1;
            if(is_file($probe)){$writable=@unlink($probe)&&$writable;}
        }
        $add('Запись параметров установки',$writable,'Разрешите PHP запись в каталог config. Права 777 не нужны.');
        return $this->checks;
    }
    private function ready(): bool {
        foreach($this->requirements() as $check)if(!$check['ok'])return false;
        return true;
    }
    private function validateSettings(): void {
        $v=$this->state['values'];
        foreach(['public_url','storage_mode','storage_dir','timezone','company_name'] as $field)$v[$field]=$this->scalar($field);
        $url=parse_url($v['public_url']);$current=parse_url(($this->https()?'https':'http').'://'.($_SERVER['HTTP_HOST']??'').'/');
        if(!$url||!$current||!in_array($url['scheme']??'',['http','https'],true)||(($url['scheme']??'')!=='https'&&!$this->local())||strtolower($url['host']??'')!==strtolower($current['host']??'')||($url['port']??(($url['scheme']??'')==='https'?443:80))!==($current['port']??($this->https()?443:80))||!in_array($url['path']??'',['','/'],true)||isset($url['query'],$url['fragment'])||isset($url['query'])||isset($url['fragment'])||isset($url['user'])||isset($url['pass']))throw new InvalidArgumentException('Укажите HTTPS-адрес текущего сайта без подпапок и параметров.');
        if(!in_array($v['timezone'],DateTimeZone::listIdentifiers(),true))throw new InvalidArgumentException('Выберите корректный часовой пояс.');
        if($v['company_name']===''||strlen($v['company_name'])>300)throw new InvalidArgumentException('Укажите название компании до 300 байт UTF-8.');
        if(!in_array($v['storage_mode'],['auto','external','protected'],true))throw new InvalidArgumentException('Выберите способ размещения данных.');
        $v['public_url']=rtrim($v['public_url'],'/').'/';$this->state['values']=$v;
        $this->prepareStorage(false);
    }
    private function canonicalCandidate(string $path): string {
        if($path===''||str_contains($path,'://')||str_contains($path,'\\')||str_contains($path,"\0")||!str_starts_with($path,'/')||preg_match('~(?:^|/)\.\.?(?:/|$)~',$path))throw new InvalidArgumentException('Укажите абсолютный путь без переходов между каталогами.');
        $path=rtrim($path,'/');
        $parent=@realpath(dirname($path));
        if(!$parent||!is_dir($parent))throw new RuntimeException('Родительская папка недоступна. Проверьте путь и ограничения хостинга.',10);
        if(is_link($path)||str_contains(basename($path),':'))throw new InvalidArgumentException('Недопустимый путь хранилища.');
        for($p=$path;$p!==dirname($p);$p=dirname($p))if(is_link($p))throw new InvalidArgumentException('Для хранилища нельзя использовать символические ссылки.');
        return $parent.'/'.basename($path);
    }
    private function claimStorage(string $path,bool $inside): string {
        $path=$this->canonicalCandidate($path);
        if(!$inside&&($path===$this->root||str_starts_with($path,$this->root.'/')))throw new InvalidArgumentException('Для внешнего хранилища выберите папку вне сайта.');
        if(!is_dir($path)&&!@mkdir($path,0700))throw new RuntimeException('PHP не может создать приватную папку.',10);
        $marker=$path.'/.setup-claim';
        if(is_file($marker)){
            if(is_link($marker)||!hash_equals($this->state['claim'],trim((string)file_get_contents($marker))))throw new RuntimeException('Папка уже занята другой установкой.');
        }else{
            if(count(array_diff(scandir($path),['.','..']))>0)throw new RuntimeException('Используйте новую пустую папку. Существующие данные не изменялись.');
            $this->write($marker,$this->state['claim'],true);
        }
        if(is_file($path.'/.install.lock')||is_link($path.'/.install.lock'))throw new RuntimeException('В папке уже начата установка. Сохраните файлы и проверьте причину остановки.');
        return $path;
    }
    private function guardProbe(string $storage): void {
        $v=$this->state['values'];$url=parse_url($v['public_url']);
        $address=$_SERVER['SERVER_ADDR']??(PHP_SAPI==='cli-server'?($_SERVER['SERVER_NAME']??''):'');
        if(!filter_var($address,FILTER_VALIDATE_IP))throw new RuntimeException('Не удалось определить адрес сервера для проверки защиты.');
        $nonce=bin2hex(random_bytes(20));$files=[];
        try{
            foreach(['txt','json','php','log'] as $ext){
                $name='probe-'.bin2hex(random_bytes(8)).'.'.$ext;$path=$storage.'/'.$name;
                $body=$ext==='php'?'<?php echo '.var_export($nonce,true).';':$nonce;
                $this->write($path,$body,true);$files[]=$path;
                $probe=$v['public_url'].'var/private/'.$name;$port=$url['port']??($url['scheme']==='https'?443:80);
                $ch=curl_init($probe);
                $resolved=str_contains($address,':')?'['.$address.']':$address;
                curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>6,CURLOPT_CONNECTTIMEOUT=>3,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_PROXY=>'',CURLOPT_PROTOCOLS=>CURLPROTO_HTTP|CURLPROTO_HTTPS,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_RESOLVE=>[$url['host'].':'.$port.':'.$resolved]]);
                $response=curl_exec($ch);$error=curl_errno($ch);$status=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);curl_close($ch);
                if($error||!in_array($status,[403,404],true)||$response===false||str_contains($response,$nonce))throw new RuntimeException('HTTP-защита приватной папки не подтверждена. Примените правила сервера из инструкции или выберите внешнюю папку.');
            }
        }finally{foreach($files as $file)if(is_file($file))unlink($file);}
    }
    private function prepareStorage(bool $recheck): string {
        $v=$this->state['values'];$mode=$v['storage_mode'];$selected='';
        if($mode!=='protected'){
            try{$selected=$this->claimStorage($v['storage_dir'],false);}
            catch(Throwable $error){if($mode==='external'||$error->getCode()!==10)throw $error;}
        }
        if($selected===''){
            $var=$this->root.'/var';
            if(is_link($var))throw new RuntimeException('Каталог var не должен быть ссылкой.');
            if(!is_dir($var)&&!mkdir($var,0700))throw new RuntimeException('Не удалось создать защищённую папку сайта.');
            $selected=$this->claimStorage($var.'/private',true);
            if(!is_file($selected.'/.htaccess'))$this->write($selected.'/.htaccess',"Require all denied\n");
            if(!is_file($selected.'/index.html'))$this->write($selected.'/index.html','');
            $this->guardProbe($selected);$v['selected_mode']='protected';
        }else{$v['selected_mode']='external';}
        $v['selected_storage']=$selected;$this->state['values']=$v;
        return $selected;
    }
    private function owner(): void {
        $v=$this->state['values'];$v['owner_name']=$this->scalar('owner_name',300);$v['owner_email']=strtolower($this->scalar('owner_email',254));
        $password=$_POST['owner_password']??'';$confirmation=$_POST['owner_confirm']??'';
        unset($_POST['owner_password'],$_POST['owner_confirm']);
        if($v['owner_name']===''||!filter_var($v['owner_email'],FILTER_VALIDATE_EMAIL))throw new InvalidArgumentException('Укажите имя владельца и корректный email.');
        if(!is_string($password)||!is_string($confirmation)||strlen($password)>72||preg_match('//u',$password)!==1||preg_match_all('/./us',$password)<12||trim($password)===''||preg_match('/[\x00-\x1f\x7f]/',$password))throw new InvalidArgumentException('Пароль: от 12 символов и до 72 байт UTF-8, без управляющих символов.');
        if(!hash_equals($password,$confirmation))throw new InvalidArgumentException('Подтверждение пароля не совпадает.');
        $this->state['owner_hash']=password_hash($password,PASSWORD_BCRYPT,['cost'=>12]);$this->state['values']=$v;
    }
    private function installed(): bool {
        return mailer_is_configured($this->root)||file_exists($this->root.'/config/install.lock')||is_link($this->root.'/config/install.lock');
    }
    private function commit(): void {
        if($this->state['step']!=='review'||!isset($this->state['owner_hash'])||!$this->ready())throw new RuntimeException('Сначала пройдите все шаги проверки.');
        $choice=$_POST['training']??'0';if(!is_string($choice)||!in_array($choice,['0','1'],true))throw new InvalidArgumentException('Выберите начальные данные.');$training=$choice==='1';$storage=$this->prepareStorage(true);$v=$this->state['values'];
        $id=bin2hex(random_bytes(16));$lock=$this->root.'/config/install.lock';
        $this->write($lock,$this->json(['installation_id'=>$id,'phase'=>'preparing']),true);
        try{
            $this->write($storage.'/.install.lock',$id,true);
            foreach(['data','sessions','tmp','logs'] as $sub)if(!mkdir($storage.'/'.$sub,0700))throw new RuntimeException('Не удалось подготовить папки установки.');
            $config=['PANEL_KEY'=>bin2hex(random_bytes(32)),'ALLOW_PANEL_KEY_LOGIN'=>false,'UNSUBSCRIBE_SECRET'=>bin2hex(random_bytes(32)),'OWNER_NAME'=>$v['owner_name'],'OWNER_EMAIL'=>$v['owner_email'],'OWNER_PASSWORD_HASH'=>$this->state['owner_hash'],'SMTPBZ_API_KEY'=>'','SMTPBZ_URL'=>'https://api.smtp.bz/v1/smtp/send','ALLOW_LIVE_SEND'=>false,'PUBLIC_DEMO'=>false,'READ_ONLY'=>false,'TRAINING_DATA'=>$training,'PUBLIC_URL'=>$v['public_url'],'DATA_DIR'=>$storage.'/data','SESSION_DIR'=>$storage.'/sessions','TIMEZONE'=>$v['timezone'],'DEBUG'=>false,'INSTALLATION_ID'=>$id,'INSTALLED_AT'=>gmdate('c')];
            date_default_timezone_set($v['timezone']);
            require_once __DIR__.'/demo-data.php';mailer_seed_data($storage.'/data',$training,$v['company_name']);
            $private=$storage.'/config.php';$this->write($private,"<?php\nreturn ".var_export($config,true).";\n",true);
            $pointer=$this->root.'/config/installed.json';$tmp=$this->root.'/config/.installed-'.bin2hex(random_bytes(8));
            $this->write($tmp,$this->json(['installation_id'=>$id,'config_file'=>$private]),true);
            if(!rename($tmp,$pointer))throw new RuntimeException('Не удалось включить установленную систему.');
            $this->write($lock,$this->json(['installation_id'=>$id,'phase'=>'complete']));
            $this->state=['root'=>hash('sha256',$this->root),'step'=>'complete','csrf'=>bin2hex(random_bytes(32)),'claim'=>$this->state['claim'],'expires'=>time()+600,'values'=>['owner_email'=>$v['owner_email'],'training'=>$training]];
        }catch(Throwable $error){unset($this->state['owner_hash']);$this->state['step']='locked';error_log('MailSender installation stopped: '.$error->getMessage());throw new RuntimeException('Установка остановлена. Повторный запуск заблокирован, чтобы сохранить созданные файлы. Проверьте журнал и инструкцию восстановления.');}
    }
    public function handle(): array {
        $error='';$method=$_SERVER['REQUEST_METHOD']??'GET';
        if($this->installed()){
            if($method==='GET'&&$this->state['step']==='complete'&&($this->state['expires']??0)>time())return ['step'=>'complete','values'=>$this->state['values'],'csrf'=>$this->state['csrf'],'checks'=>[],'error'=>''];
            http_response_code(410);return ['step'=>'locked','values'=>[],'csrf'=>'','checks'=>[],'error'=>'Установка уже выполнена или была начата. Повторная установка запрещена.'];
        }
        if(!in_array($method,['GET','POST'],true)){http_response_code(405);return ['step'=>'locked','values'=>[],'csrf'=>'','checks'=>[],'error'=>'Метод не поддерживается.'];}
        if($method==='POST'){
            try{
                if(!is_string($_POST['csrf']??null)||!hash_equals($this->state['csrf'],$_POST['csrf'])){http_response_code(403);throw new InvalidArgumentException('Обновите страницу установщика.');}
                if(!is_string($_POST['step']??null)||$_POST['step']!==$this->state['step'])throw new InvalidArgumentException('Шаг устарел. Продолжите с текущего экрана.');
                $action=$_POST['action']??'next';
                if($action==='back'){
                    $previous=['requirements'=>'welcome','settings'=>'requirements','owner'=>'settings','review'=>'owner'];
                    $this->state['step']=$previous[$this->state['step']]??'welcome';
                }elseif($action==='next'){
                    switch($this->state['step']){
                        case 'welcome':$this->state['step']='requirements';break;
                        case 'requirements':if(!$this->ready())throw new RuntimeException('Подготовьте отмеченные требования хостинга.');$this->state['step']='settings';break;
                        case 'settings':$this->validateSettings();$this->state['step']='owner';break;
                        case 'owner':$this->owner();$this->state['step']='review';break;
                        default:throw new InvalidArgumentException('Недопустимый переход установки.');
                    }
                }elseif($action==='install'){$this->commit();}
                else throw new InvalidArgumentException('Неизвестное действие установщика.');
                $this->save();header('Location: install.php',true,303);return ['redirect'=>true];
            }catch(Throwable $exception){$error=$exception->getMessage();if(http_response_code()<400)http_response_code(422);}
        }
        $this->save();
        return ['step'=>$this->state['step'],'values'=>$this->state['values'],'csrf'=>$this->state['csrf'],'checks'=>$this->state['step']==='requirements'?$this->requirements():[],'error'=>$error];
    }
}

