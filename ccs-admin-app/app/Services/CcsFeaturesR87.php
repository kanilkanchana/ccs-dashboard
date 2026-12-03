<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
final class CcsFeaturesR87
{
    public const DEFAULTS = ['require_email'=>true,'customer_login'=>true,'website_offers'=>true];
    public static function values(): array {
        $raw=DB::table('ccs_system_settings')->where('key','ccs_r87:features')->value('value');
        $saved=json_decode((string)$raw,true);$out=self::DEFAULTS;
        if(is_array($saved))foreach($out as $key=>$value)if(isset($saved[$key])&&is_bool($saved[$key]))$out[$key]=$saved[$key];
        return $out;
    }
    public static function on(string $key): bool {return self::values()[$key]??false;}
    /** Public feature state only; no credentials or internal configuration. */
    public static function publicScript(): string {
        $flags=self::values();$public=['customer_login'=>$flags['customer_login'],'website_offers'=>$flags['website_offers']];
        return 'window.CCS_PUBLIC_FEATURES='.json_encode($public,JSON_THROW_ON_ERROR).';'.<<<'JS'
(function(){
 const f=window.CCS_PUBLIC_FEATURES;
 const apply=()=>{for(const a of document.querySelectorAll('a[href]')){
  let u;try{u=new URL(a.getAttribute('href'),location.href);}catch(_){continue;}
  if(!['ccssolutions.lk','www.ccssolutions.lk','admin.ccssolutions.lk'].includes(u.hostname))continue;
  const p=u.pathname.replace(/\/$/,'');
  if((!f.customer_login&&(/\/login\.html$/i.test(p)||p==='/customer/login'||p==='/customer'))||(!f.website_offers&&/\/offers\.html$/i.test(p))){a.hidden=true;a.style.setProperty('display','none','important');}
 }};
 if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',apply,{once:true});else apply();
})();
JS;
    }
    public static function emailRule(): string {return (self::on('require_email')?'required':'nullable').'|email:rfc|max:254';}
}
