<?php
namespace App\Services;
use Illuminate\Support\Facades\{DB,Hash};

/** Separate vehicle-only credential. Only a hash and revocable revision are stored. */
final class CcsVehicleShareR78 {
 public static function key(int $vehicle): string {return 'ccs_r78:vehicle-share:'.$vehicle;}
 public static function epoch(): string {return (string)app(CcsSqliteBackup::class)->epoch();}
 public static function current(object $account,int $vehicle): ?array {
  if(!CcsCustomerLoginScopeR77::ownsVehicle((int)$account->customer_id,$vehicle))return null;
  $s=json_decode((string)DB::table('ccs_system_settings')->where('key',self::key($vehicle))->value('value'),true);
  if(!is_array($s)||($s['customer_id']??null)!==(int)$account->customer_id||($s['account_id']??null)!==(int)$account->id||($s['account_version']??null)!==(int)$account->access_version||($s['epoch']??null)!==self::epoch()||!is_string($s['hash']??null)||!is_string($s['revision']??null))return null;
  return $s;
 }
 public static function verify(object $account,int $vehicle,string $password): ?string {
  $s=self::current($account,$vehicle);return $s&&strlen($password)<=72&&Hash::check($password,$s['hash'])?$s['revision']:null;
 }
 public static function sessionValid(object $account,int $vehicle,string $revision): bool {
  $s=self::current($account,$vehicle);return $s&&hash_equals($s['revision'],$revision);
 }
 public static function change(object $account,int $vehicle,string $action,string $ownerPassword): ?string {
  return DB::transaction(function()use($account,$vehicle,$action,$ownerPassword){
   $a=DB::table('customer_portal_accounts')->where('id',$account->id)->where('customer_id',$account->customer_id)->lockForUpdate()->first();
   $v=DB::table('vehicles')->where('id',$vehicle)->where('customer_id',$account->customer_id)->whereNull('deleted_at')->where('is_system_walkin',false)->lockForUpdate()->first();
   abort_unless($a&&$a->active&&(int)$a->access_version===(int)$account->access_version&&$v,403);
   if(!Hash::check($ownerPassword,$a->password))throw \Illuminate\Validation\ValidationException::withMessages(['password'=>'The account password is incorrect.']);
   if($action==='revoke'){DB::table('ccs_system_settings')->where('key',self::key($vehicle))->delete();return null;}
   abort_unless($action==='generate',422);
   // Random 96-bit secret; never equal a chosen short account password.
   do{$secret=bin2hex(random_bytes(12));}while(Hash::check($secret,$a->password));
   $value=['customer_id'=>(int)$a->customer_id,'account_id'=>(int)$a->id,'account_version'=>(int)$a->access_version,'epoch'=>self::epoch(),'hash'=>Hash::make($secret),'revision'=>bin2hex(random_bytes(16))];
   DB::table('ccs_system_settings')->upsert([['key'=>self::key($vehicle),'value'=>json_encode($value,JSON_THROW_ON_ERROR),'created_at'=>now(),'updated_at'=>now()]],['key'],['value','updated_at']);
   // Permanent marker: code-only rollback cannot safely reinterpret old delegated sessions.
   DB::table('ccs_system_settings')->insertOrIgnore(['key'=>'ccs_r78:share-used','value'=>'true','created_at'=>now(),'updated_at'=>now()]);
   return $secret;
  },3);
 }
}
