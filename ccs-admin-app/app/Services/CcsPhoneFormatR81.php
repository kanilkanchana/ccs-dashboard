<?php
namespace App\Services;

/** Canonical Sri Lankan contact numbers, retaining explicit international numbers. */
final class CcsPhoneFormatR81
{
    public static function normalize(?string $raw): ?string
    {
        $raw=trim((string)$raw);
        if($raw===''||!preg_match('/^\+?[0-9\s().-]+$/D',$raw))return null;
        $p=preg_replace('/[\s().-]+/','',$raw);
        if(preg_match('/^(?:\+?94|0094)0?([1-9][0-9]{8})$/D',$p,$m))return '+94'.$m[1];
        if(preg_match('/^0([1-9][0-9]{8})$/D',$p,$m))return '+94'.$m[1];
        if(preg_match('/^([1-9][0-9]{8})$/D',$p,$m))return '+94'.$m[1];
        if(str_starts_with($p,'00'))$p='+'.substr($p,2);
        if(str_starts_with($p,'+94'))return null;
        return preg_match('/^\+[1-9][0-9]{7,14}$/D',$p)?$p:null;
    }

    /** Called before existing customer validation; do not replace deliberate WhatsApp overrides. */
    public static function prepareStaff(\Illuminate\Http\Request $r,?object $old): void
    {
        $phone=$r->input('phone');$wa=$r->input('whatsapp');
        $p=is_string($phone)?self::normalize($phone):null;
        $w=is_string($wa)?self::normalize($wa):null;
        $oldP=self::normalize($old->phone??null);$oldW=self::normalize($old->whatsapp??null);
        $merge=[];
        if($p!==null)$merge['phone']=$p;
        if($w!==null)$merge['whatsapp']=$w;
        if($p!==null&&!$r->boolean('r81_wa_manual')){
            if(!$old&&($wa===null||$wa===''))$merge['whatsapp']=$p;
            elseif($old&&$p!==$oldP&&
                (($old->whatsapp??null)===null||($old->whatsapp??'')===''||($oldW!==null&&$oldW===$oldP))&&
                (($wa===null||$wa==='')||($w!==null&&$w===$oldW)))$merge['whatsapp']=$p;
        }
        if($merge)$r->merge($merge);
    }
}
