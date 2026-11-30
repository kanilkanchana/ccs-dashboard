<?php
namespace App\Http\Controllers;
use App\Services\{CcsWebsiteSettings,CcsAdministration};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Hash,Validator};
use Illuminate\Validation\ValidationException;
class CcsWebsiteSettingsController extends Controller {
 private function owner(Request $r): void {abort_unless(app(CcsAdministration::class)->owner($r->user('web')),403);}
 public function index(Request $r,CcsWebsiteSettings $settings){$this->owner($r);return view('ccs.website-settings',['values'=>$settings->values(),'ready'=>$settings->ready()]);}
 private function validOrigin(string $origin): string {
  $origin=trim($origin);$u=parse_url($origin);
  if(!$u||!isset($u['scheme'],$u['host'])||isset($u['user'])||isset($u['pass'])||isset($u['query'])||isset($u['fragment'])||isset($u['path'])||strlen($origin)>255||preg_match('/[\s\\\\]/',$origin)||!in_array($u['scheme'],['http','https'],true)||($u['scheme']==='http'&&!app()->environment('local'))||!filter_var($origin,FILTER_VALIDATE_URL))throw ValidationException::withMessages(['origins'=>'Use exact HTTPS origins without a path, credentials, query, or trailing slash.']);
  $scheme=strtolower($u['scheme']);$host=strtolower($u['host']);$port=$u['port']??null;
  if($port===443&&$scheme==='https'||$port===80&&$scheme==='http')$port=null;
  return $scheme.'://'.$host.($port!==null?':'.$port:'');
 }
 public function save(Request $r,CcsWebsiteSettings $settings){
  $this->owner($r);abort_unless($settings->ready(),503,'Run the website migration first.');
  // Retain compatibility with the previous textarea form; do not allow it to silently remove disabled URLs.
  $rowsMode=$r->boolean('origin_rows_present');
  $v=Validator::make($r->all(),['current_password'=>'required|string|max:200','enabled'=>'nullable|boolean','origin_rows_present'=>'nullable|boolean','origin_rows'=>'nullable|array|max:40','origin_rows.*'=>'array:url,active,scan,refresh','origin_rows.*.scan'=>'required|integer|min:0|max:60','origin_rows.*.refresh'=>'required|integer|min:0|max:60','origin_rows.*.url'=>'required|string|max:255','origin_rows.*.active'=>'nullable|boolean','settings_version'=>'nullable|string|size:64','origins'=>$rowsMode?'nullable|string|max:3000':'required|string|max:3000']);
  if($v->fails()||!Hash::check((string)$r->input('current_password'),$r->user('web')->getAuthPassword()))return back()->withErrors($v->fails()?$v->errors():['settings'=>'Check the current owner password.'])->withInput($r->except('current_password'));
  $enabled=$r->boolean('enabled');$active=[];$disabled=[];$timing=[];
  if($rowsMode){
   $seen=[];foreach($v->validated()['origin_rows']??[] as $row){$url=$this->validOrigin($row['url']);if(isset($seen[$url]))throw ValidationException::withMessages(['origins'=>'Each website origin must be unique.']);$seen[$url]=true;$timing[$url]=['scan'=>(int)$row['scan'],'refresh'=>(int)$row['refresh']];if(!empty($row['active']))$active[]=$url;else $disabled[]=$url;}
  }else{
   foreach(array_filter(array_map('trim',preg_split('/[\r\n,]+/',$r->input('origins')))) as $url)$active[]=$this->validOrigin($url);
   $active=array_values(array_unique($active));
  }
  if($enabled&&!$active)throw ValidationException::withMessages(['origins'=>'Enable at least one website origin, or disable the public website connection.']);
  DB::transaction(function()use($r,$settings,$enabled,$rowsMode,$active,$disabled,$timing){
   // Lock shared settings before checking the version or writing the allowlist.
   if(\Illuminate\Support\Facades\Schema::hasTable('ccs_rules_mutex'))app(\App\Services\CcsHumanRules::class)->lock();
   $current=$settings->values();
   if($rowsMode){
    $version=hash('sha256',json_encode([$current['enabled'],$current['origins'],$current['disabled_origins'],$current['origin_timing']??[]]));
    if(!hash_equals($version,(string)$r->input('settings_version')))throw ValidationException::withMessages(['settings'=>'Connection settings changed. Reset the page and review the latest values before saving.']);
   }else{
    $disabled=array_values(array_diff($current['disabled_origins'],$active));$timing=array_intersect_key($current['origin_timing']??[],array_flip(array_merge($active,$disabled)));
   }
   $settings->save(['enabled'=>$enabled,'origins'=>$active,'disabled_origins'=>$disabled,'origin_timing'=>$timing]);app(CcsAdministration::class)->audit($r->user('web')->id,'website_connection_saved','setting',null,['enabled'=>$enabled,'origins'=>$active,'disabled_origins'=>$disabled,'origin_timing'=>$timing]);
  },3);
  return back()->with('success','Website connection settings saved. No customer or business records changed.');
 }
 public function developer(Request $r,CcsWebsiteSettings $settings){$developer=$r->attributes->get('ccs_developer');abort_unless($developer,403);return view('developer.website',['developer'=>$developer,'values'=>$settings->values()]);}
 public function developerSave(Request $r,CcsWebsiteSettings $settings){
  $dev=$r->attributes->get('ccs_developer');abort_unless($dev&&$dev->active,403);$v=Validator::make($r->all(),['current_password'=>'required|string|max:128','lookup_mode'=>'required|in:disabled,plate_serial,plate_only']);
  if($v->fails()||!Hash::check((string)$r->input('current_password'),$dev->password))return back()->withErrors(['settings'=>'Check the current developer password and lookup mode.']);
  if($r->input('lookup_mode')!=='disabled'&&!$r->boolean('ack_public'))return back()->withErrors(['lookup_mode'=>'Confirm that this is an unverified public view of vehicle/serial/warranty/status records.']);
  DB::transaction(function()use($r,$settings,$dev){$settings->save(['lookup_mode'=>$r->input('lookup_mode')]);DB::table('ccs_developer_events')->insert(['developer_account_id'=>$dev->id,'action'=>'website_lookup_policy_saved','details'=>json_encode(['lookup_mode'=>$r->input('lookup_mode')]),'created_at'=>now(),'updated_at'=>now()]);});
  return back()->with('success','Public lookup policy saved. Private customer identity, contact details and invoice balances remain excluded.');
 }
}
