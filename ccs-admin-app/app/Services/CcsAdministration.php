<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
class CcsAdministration {
 public function role($user): string {
  if(!$user)return 'guest';
  if(($user->ccs_role??'')==='technician')return 'technician';
  if(in_array(strtolower((string)$user->email),config('ccs_admin.owner_emails',[]),true))return 'owner';
  $role=$user->ccs_role??'legacy';return in_array($role,['staff','legacy'],true)?'cashier':$role;
 }
 public function loginAllowed($user): bool {return $user && (bool)($user->ccs_active??false) && empty($user->ccs_archived_at) && in_array($this->role($user),['owner','manager','cashier'],true);}
 public function owner($user): bool {return $this->loginAllowed($user)&&$this->role($user)==='owner';}
 public function can($user,string $route,string $method='GET'): bool {
  if(!$this->loginAllowed($user))return false;
  if(str_starts_with($route,'t.'))$route='ccs.'.substr($route,2);
  $role=$this->role($user);if($role==='owner')return true;
  if(in_array($route,['ccs.dashboard','dashboard','ccs.settings','ccs.settings.language','ccs.settings.preferences','ccs.settings.ui-mode','ccs.settings.input-method','ccs.settings.theme'],true))return true;
  if(str_starts_with($route,'ccs.settings')||str_starts_with($route,'ccs.gmail.')||str_starts_with($route,'ccs.messages.')||in_array($route,['ccs.stock.trial','ccs.warranties.approve','ccs.warranties.rules.approve','ccs.claims.decision','ccs.pos.rules.decision','ccs.warranties.reminders','ccs.website.facebook.connection','ccs.website.facebook.settings'],true))return false;
  if(str_starts_with($route,'ccs.website.content')||str_starts_with($route,'ccs.website.facebook.'))return $role==='manager';
  if(str_starts_with($route,'ccs.website.'))return $role==='manager' && in_array($route,['ccs.website.index','ccs.website.show','ccs.website.update','ccs.website.save-customer','ccs.website.vehicle','ccs.website.convert'],true);
  if(str_starts_with($route,'ccs.customer-access'))return str_starts_with($route,'ccs.customer-access.serial-preview')&&$method==='GET';
  foreach(['ccs.customers','ccs.vehicles','ccs.jobs','ccs.stock','ccs.pos','ccs.invoices','ccs.invoice-items','ccs.payments','ccs.credit','ccs.warranties','ccs.claims','ccs.notifications','ccs.serial-records'] as $prefix)if($route===$prefix||str_starts_with($route,$prefix.'.'))return true;
  return in_array($route,['ccs.purchases','ccs.api.search.nic'],true);
 }
 public function preferences(int $userId): array {return array_merge(['input_method'=>'english','scanner'=>'camera','paper'=>'a4','invoice_locale'=>'en','label_width'=>50,'label_height'=>30,'notify_jobs'=>true,'notify_stock'=>true,'notify_warranty'=>true,'notify_claims'=>true],json_decode(DB::table('ccs_staff_preferences')->where('user_id',$userId)->value('preferences')??'[]',true)??[]);}
 public function setting(string $key,$default=null){$value=DB::table('ccs_system_settings')->where('key',$key)->value('value');return $value===null?$default:json_decode($value,true);}
 public function audit($userId,string $action,string $entity,$id=null,array $meta=[]): void {DB::table('audit_logs')->insert(['user_id'=>$userId,'action'=>$action,'entity_type'=>$entity,'entity_id'=>$id,'metadata'=>json_encode($meta),'created_at'=>now(),'updated_at'=>now()]);}
}
