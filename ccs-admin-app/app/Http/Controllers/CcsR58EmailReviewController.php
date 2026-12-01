<?php
namespace App\Http\Controllers;
use App\Services\{CcsAdministration,CcsR58EmailEnrollment};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Hash};
use Illuminate\Validation\ValidationException;
final class CcsR58EmailReviewController extends Controller
{
    private function owner(Request $r): void {abort_unless($r->user('web')&&app(CcsAdministration::class)->owner($r->user('web')),403);}
    public function index(Request $r){
        $this->owner($r);$items=[];
        foreach(DB::table('ccs_system_settings')->where('key','like',CcsR58EmailEnrollment::PREFIX.'%')->orderByDesc('updated_at')->limit(300)->get(['key','value']) as $row){
            $e=json_decode($row->value,true);if(!is_array($e)||($e['state']??'')!=='pending'||($e['expires']??0)<time())continue;
            $id=(int)substr($row->key,strlen(CcsR58EmailEnrollment::PREFIX));
            $c=DB::table('customers')->where('id',$id)->whereNull('deleted_at')->where('is_system_walkin',false)->first(['id','customer_code','name','whatsapp','email']);
            if($c)$items[]=['customer'=>$c,'request'=>$e];
        }
        return response()->view('ccs.r58-email-review',compact('items'))->header('Cache-Control','no-store, private');
    }
    public function decide(Request $r,int $id){
        $this->owner($r);$d=$r->validate(['request_id'=>'required|string|size:32','decision'=>'required|in:approve,reject','password'=>'required|string|max:200','identity_confirmed'=>'required_if:decision,approve|nullable|accepted']);
        if(!Hash::check($d['password'],$r->user('web')->password))throw ValidationException::withMessages(['password'=>'Owner password is incorrect.']);
        CcsR58EmailEnrollment::decide($id,$d['request_id'],$d['decision'],(int)$r->user('web')->id);
        return back()->with('success',$d['decision']==='approve'?'Email enrollment approved. Ask the customer to retry login; email ownership is confirmed when the secure link is redeemed.':'Request rejected.');
    }
}
