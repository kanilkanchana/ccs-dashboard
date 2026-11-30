<?php
namespace App\Services;
use Illuminate\Support\Facades\{DB,Schema};
class CcsWebsiteSettings {
 public function values(): array {
  $out=['enabled'=>(bool)config('ccs_website.enabled',false),'origins'=>array_values(config('ccs_website.origins',[])),'disabled_origins'=>[],'origin_timing'=>[],'lookup_mode'=>'disabled'];
  if(!Schema::hasTable('ccs_website_settings'))return array_merge($out,['enabled'=>false]);
  foreach(DB::table('ccs_website_settings')->get(['key','value']) as $row){if(array_key_exists($row->key,$out)){$out[$row->key]=json_decode($row->value,true);}}
  if(!is_bool($out['enabled'])||!is_array($out['origins'])||!is_array($out['disabled_origins'])||!in_array($out['lookup_mode'],['disabled','plate_serial','plate_only'],true))return ['enabled'=>false,'origins'=>[],'disabled_origins'=>[],'lookup_mode'=>'disabled'];
  foreach(['origins','disabled_origins'] as $key){
   if(count(array_filter($out[$key],'is_string'))!==count($out[$key]))return ['enabled'=>false,'origins'=>[],'disabled_origins'=>[],'lookup_mode'=>'disabled'];
   $out[$key]=array_values(array_unique($out[$key]));
  }
  // The existing public middleware only receives the active origins.
  $out['origins']=array_values(array_diff($out['origins'],$out['disabled_origins']));
  $timing=[];foreach(array_merge($out['origins'],$out['disabled_origins']) as $url){$row=is_array($out['origin_timing'])?($out['origin_timing'][$url]??[]):[];if(!is_array($row))$row=[];$timing[$url]=['scan'=>max(0,min(60,(int)($row['scan']??2))),'refresh'=>max(0,min(60,(int)($row['refresh']??2)))];}$out['origin_timing']=$timing;
  return $out;
 }
 public function save(array $values): void {foreach($values as $key=>$value)DB::table('ccs_website_settings')->updateOrInsert(['key'=>$key],['value'=>json_encode($value),'created_at'=>now(),'updated_at'=>now()]);}
 public function ready(): bool {return Schema::hasTable('ccs_website_requests')&&Schema::hasTable('ccs_website_settings');}
}
