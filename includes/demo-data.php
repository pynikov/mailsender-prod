<?php
declare(strict_types=1);

/** Создаёт только новый набор. Рабочее хранилище не перезаписывается. */
function mailer_seed_data(string $directory,bool $training,string $company='Моя компания'): void {
    if(is_dir($directory)&&count(array_diff(scandir($directory),['.','..']))>0)throw new RuntimeException('Каталог данных должен быть пустым.');
    if(!is_dir($directory)&&!mkdir($directory,0700,true))throw new RuntimeException('Не удалось создать каталог данных.');
    foreach(['hash_queue','hash_sent','hash_suppression','exports'] as $sub)if(!mkdir($directory.'/'.$sub,0700))throw new RuntimeException('Не удалось создать индекс данных.');
    $put=static function(string $name,string $content)use($directory):void{
        $path=$directory.'/'.$name;
        if(file_put_contents($path,$content,LOCK_EX)!==strlen($content))throw new RuntimeException('Не удалось сохранить начальные данные.');
        chmod($path,0600);
    };
    $json=static fn($v)=>json_encode($v,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT|JSON_THROW_ON_ERROR);
    foreach(['queue.txt','sent.tsv','failed.tsv','suppression.txt','unsubscribed.txt','events.log','simulated.tsv'] as $file)$put($file,'');
    $settings=['dry_run'=>true,'campaign_name'=>$training?'Новости партнёров — учебный пример':'Первая кампания','from_name'=>$company,'from_email'=>'news@sever-project.example','reply_to'=>'reply@sever-project.example','subject'=>$training?'Новости и полезные материалы для партнёров':'Информационное письмо'];
    $state=['paused'=>true,'pause_reason'=>'Готово к работе','last_message'=>'Добавьте получателей, чтобы начать обработку.','updated_at'=>date('Y-m-d H:i:s'),'current_day'=>date('Y-m-d'),'hour_bucket'=>date('Y-m-d-H')];
    if($training){
        $people=['anna.sokolova','dmitry.volkov','elena.morozova','sergey.petrov','olga.kuznetsova','alexey.orlov','maria.lebedeva','pavel.smirnov','natalia.fedorova','ivan.romanov','irina.kozlova','andrey.nikitin','svetlana.belova','maxim.egorov','ekaterina.pavlova','nikolay.zakharov','tatiana.ilyina','roman.gusev','yulia.zaytseva','artem.ivanov','veronika.krylova','mikhail.savin','alina.komarova','denis.alekseev','polina.vlasova','kirill.tikhonov','valeria.bykova','viktor.solovev','anastasia.sorokina','oleg.markov'];
        $companies=['sever-logistika','kontur-proekt','volga-servis','granat-snab','meridian-stroy','ladoga-resurs','vektor-tehnika','atlas-komplekt','baltika-inzh','sfera-profi'];
        $today=0;$hour=0;$queue='';$simulation='';$offset=0;$index=0;$queueHashes=[];$log='';
        foreach($people as $person)foreach($companies as $domain){
            $email=$person.'@'.$domain.'.example';$line=$email."|0\n";$queue.=$line;
            $hash=md5($email);$queueHashes[substr($hash,0,2)][]=$hash;
            if($index<195){
                $offset+=strlen($line);
                $stamp=time()-(195-$index)*420;$time=date('Y-m-d H:i:s',$stamp);if(date('Y-m-d',$stamp)===date('Y-m-d'))$today++;if(date('Y-m-d-H',$stamp)===date('Y-m-d-H'))$hour++;
                $simulation.=$time."\t".$email."\t".$domain.".example\tУчебная имитация\n";
                if($index>=183)$log.=$time.' Проверено без отправки: '.$email."\n";
            }
            $index++;
        }
        $put('queue.txt',$queue);$put('simulation_queue.txt',$queue);$put('simulated.tsv',$simulation);$put('events.log',$log);
        foreach($queueHashes as $prefix=>$hashes)$put('hash_queue/'.$prefix.'.txt',implode("\n",$hashes)."\n");
        $suppression='';$unsubscribed='';$suppHashes=[];
        foreach(['office@lesnoy-proekt.example','zakupki@novaya-liniya.example','info@ural-komplekt.example','partners@rassvet-servis.example','manager@prioritet-snab.example'] as $i=>$email){
            $hash=md5($email);$suppHashes[substr($hash,0,2)][]=$hash;
            $time=date('Y-m-d H:i:s',time()-86400*($i+1));$suppression.=$time."\t".$email."\t".($i<2?'Учебная отписка':'Учебное исключение')."\n";
            if($i<2)$unsubscribed.=$time."\t".$email."\n";
        }
        $put('suppression.txt',$suppression);$put('unsubscribed.txt',$unsubscribed);
        foreach($suppHashes as $prefix=>$hashes)$put('hash_suppression/'.$prefix.'.txt',implode("\n",$hashes)."\n");
        $put('simulation_domains.json','{}');
        $state+=['queue_offset'=>0,'queue_generation'=>1,'simulation_generation'=>1,'simulation_offset'=>$offset,'simulated_total'=>195,'simulated_today'=>$today,'simulated_hour'=>$hour,'total_imported'=>300,'total_queued'=>300,'total_sent'=>0,'total_failed'=>0,'total_suppressed'=>5];
        $state['last_message']='Учебный пример: обработка приостановлена';
        $state['pause_reason']='Учебная кампания на паузе';
        $settings['from_name']='Северный проект';
    }
    $put('settings.json',$json($settings));$put('state.json',$json($state));$put('domain_state.json','{}');
}
