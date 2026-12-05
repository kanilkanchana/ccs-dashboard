<?php
namespace App\Services;

final class CcsSeasonalR2 {
    public const SEASONS = [
        'christmas'=>'Christmas', 'avurudu'=>'Sinhala & Tamil New Year', 'vesak'=>'Vesak',
        'deepavali'=>'Deepavali', 'new-year'=>'International New Year', 'independence'=>'Independence Day',
        'ramadan'=>'Ramadan', 'eid'=>'Eid al-Fitr', 'poson'=>'Poson Poya', 'valentines'=>"Valentine's Day",
        'halloween'=>'Halloween', 'thaipongal'=>'Thai Pongal', 'custom-event'=>'Custom celebration',
    ];
    // The dashboard and public site share the same domain directory; never accept a path from a request.
    private function path(): string {
        $public = realpath(dirname(base_path()).'/public_html');
        if (!$public) throw new \RuntimeException('Public website folder unavailable.');
        $file=$public.'/seasonal-engine/config/seasonal-settings.json';
        if (!is_file($file)||is_link($file)||realpath($file)!==$file) throw new \RuntimeException('Seasonal config unavailable.');
        return $file;
    }
    private function decode(string $file): array {
        $raw=file_get_contents($file);
        if ($raw===false||strlen($raw)>200000) throw new \RuntimeException('Seasonal config unreadable.');
        $data=json_decode($raw,true,32,JSON_THROW_ON_ERROR);
        if (!is_array($data)||($data['version']??null)!==1) throw new \RuntimeException('Seasonal config invalid.');
        return $data;
    }
    public function read(): ?array {
        try {return $this->decode($this->path());} catch (\Throwable $e) {return null;}
    }
    public function save(array $v): array {
        $file=$this->path();
        $lock=fopen(storage_path('framework/ccs-seasonal-r2.lock'),'c');
        if (!$lock) throw new \RuntimeException('Seasonal settings lock unavailable.');
        try {
            if (!flock($lock,LOCK_EX)) throw new \RuntimeException('Seasonal settings lock failed.');
            $data=$this->decode($file);
            $old=is_array($data['santa']??null)?$data['santa']:[];
            $previousSeason = [$data['mode']??'automatic',$data['manual']??null];
            // An explicit owner override is independent of the annual automatic calendar.
            // Old cached R2/R2.1 forms do not send these fields: preserve the current season.
            if (array_key_exists('season_manual',$v)) {
                $id=$v['season_id']??null;
                if (!is_string($id)||!isset(self::SEASONS[$id])) throw new \InvalidArgumentException('Select a valid season.');
                $data['mode']=(bool)$v['season_manual']?'manual':'automatic';
                $data['manual']=['id'=>$id,'approved'=>true,'override'=>true];
            }
            $seasonChanged=$previousSeason!==[$data['mode']??'automatic',$data['manual']??null];
            if ($v['intent']==='fly'&&($data['mode']??'automatic')==='manual'&&($data['manual']['id']??null)!=='christmas') {
                throw new \InvalidArgumentException('Santa flies only in Christmas. Select Christmas or turn Manual season off before Fly now.');
            }
            $data['enabled']=(bool)$v['seasonal_enabled'];
            $data['emergencyOff']=!$data['enabled'];
            $santa=array_merge($old,['enabled'=>(bool)$v['santa_enabled'],'mode'=>$v['santa_mode'],'firstDelay'=>(int)$v['santa_delay'],'interval'=>(int)$v['santa_interval'],'duration'=>(int)$v['santa_duration']]);
            // Do not let an old manual launch reappear after turning settings off or switching modes.
            if ($seasonChanged||!$data['enabled']||!$santa['enabled']||$santa['mode']!=='manual'||($old['mode']??'')!=='manual') $santa['trigger']=null;
            if ($v['intent']==='fly') $santa['trigger']=['id'=>bin2hex(random_bytes(16)),'expiresAt'=>time()+120];
            $data['santa']=$santa;
            $json=json_encode($data,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)."\n";
            $tmp=tempnam(dirname($file),'.ccs-seasonal-');
            if ($tmp===false) throw new \RuntimeException('Seasonal config temporary file failed.');
            try {
                if (file_put_contents($tmp,$json)!==strlen($json)||!chmod($tmp,fileperms($file)&0777)||!rename($tmp,$file)) throw new \RuntimeException('Seasonal config write failed.');
            } finally {if(is_file($tmp)) unlink($tmp);}
            return ['enabled'=>$data['enabled'],'mode'=>$data['mode']??'automatic','manual'=>$data['manual']??null,'santa'=>$santa,'intent'=>$v['intent']];
        } finally {flock($lock,LOCK_UN);fclose($lock);}
    }
}
