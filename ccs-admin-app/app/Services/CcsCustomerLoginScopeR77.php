<?php
namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Server-owned login scope; never trust vehicle IDs or customer IDs from the browser. */
final class CcsCustomerLoginScopeR77
{
    public const KEY = 'ccs_customer_login_scope_r77';
    public const ATTR = 'ccs_customer_vehicle_scope_r77';

    public static function normalizePhone(string $raw): ?string
    {
        return CcsPhoneFormatR81::normalize($raw);
    }

    public static function customerByPhone(string $raw): ?object
    {
        $phone=self::normalizePhone($raw);if($phone===null)return null;
        // Both registered contact fields are supported. Ambiguous contact numbers fail closed.
        $match=null;
        foreach(DB::table('customers')->whereNull('deleted_at')->where('is_system_walkin',false)
            ->where(fn($q)=>$q->whereNotNull('phone')->orWhereNotNull('whatsapp'))->select('id','phone','whatsapp')->cursor() as $c){
            if(self::normalizePhone((string)$c->phone)!==$phone&&self::normalizePhone((string)$c->whatsapp)!==$phone)continue;
            if($match!==null)return null;
            $match=$c;
        }
        return $match;
    }

    public static function ownsVehicle(int $customerId,int $vehicleId): bool
    {
        return $customerId>0&&$vehicleId>0&&DB::table('vehicles')->where('customer_id',$customerId)->where('id',$vehicleId)
            ->whereNull('deleted_at')->where('is_system_walkin',false)->exists();
    }

    public static function store(Request $r,object $a,string $mode,?int $vehicleId,?string $shareRevision=null): void
    {
        if($mode==='plate')abort_unless($vehicleId&&self::ownsVehicle((int)$a->customer_id,$vehicleId),403);
        else abort_unless($mode==='phone'&&$vehicleId===null,403);
        if($shareRevision!==null)abort_unless($mode==='plate'&&CcsVehicleShareR78::sessionValid($a,(int)$vehicleId,$shareRevision),403);
        $r->session()->put(self::KEY,['share_revision'=>$shareRevision,'account_id'=>(int)$a->id,'customer_id'=>(int)$a->customer_id,'mode'=>$mode,'vehicle_id'=>$vehicleId]);
    }

    /** False = invalid session; true = valid customer-wide session; int = scoped vehicle ID. */
    public static function resolve(Request $r,?object $a): int|bool
    {
        $s=$r->session()->get(self::KEY);
        if(!$a||!is_array($s)||($s['account_id']??null)!==(int)$a->id||($s['customer_id']??null)!==(int)$a->customer_id||!array_key_exists('vehicle_id',$s))return false;
        if(($s['mode']??null)==='phone'&&$s['vehicle_id']===null&&($s['share_revision']??null)===null)return true;
        if(($s['mode']??null)!=='plate'||!is_int($s['vehicle_id'])||!self::ownsVehicle((int)$a->customer_id,$s['vehicle_id']))return false;
        if(($s['share_revision']??null)!==null&&(!is_string($s['share_revision'])||!CcsVehicleShareR78::sessionValid($a,$s['vehicle_id'],$s['share_revision'])))return false;
        return $s['vehicle_id'];
    }

    public static function guest(Request $r): bool
    {return is_int($r->attributes->get(self::ATTR))&&is_string(($r->session()->get(self::KEY)??[])['share_revision']??null);}

    public static function vehicle(Request $r): ?int
    {
        // CustomerPortalAccess sets this attribute only after scope and original authorization checks.
        $value=$r->attributes->get(self::ATTR);
        abort_unless($value===true||(is_int($value)&&$value>0),403);
        return $value===true?null:$value;
    }
}
