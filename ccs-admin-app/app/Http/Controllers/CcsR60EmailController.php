<?php
namespace App\Http\Controllers;
use App\Services\CcsR60EmailContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Log};
final class CcsR60EmailController extends Controller
{
    private function view(string $stage,array $extra=[]){return response()->view('customer.r57-login',['stage'=>$stage]+$extra)->header('Cache-Control','no-store, private')->header('Referrer-Policy','no-referrer')->header('X-Robots-Tag','noindex, nofollow')->header('X-Frame-Options','DENY')->header('X-Content-Type-Options','nosniff');}
    public function form(Request $r){$a=$r->attributes->get('portal_account');abort_unless($a,403);$c=DB::table('customers')->where('id',$a->customer_id)->whereNull('deleted_at')->first();return $c&&CcsR60EmailContact::canAdd($c)?$this->view('email-add'):redirect()->route('customer.home');}
    public function send(Request $r){$a=$r->attributes->get('portal_account');abort_unless($a,403);$d=$r->validate(['email'=>'required|email:rfc|max:254']);$hint=CcsR60EmailContact::request($a,$d['email']);return redirect()->route('customer.r60.email')->with('r57_status','Verification link accepted for sending to '.$hint.'. Open your email to save the address.');}
    public function link(){return $this->view('email-add-link');}
    public function verify(Request $r){$s=$r->input('token');$ok=false;try{if(is_string($s))$ok=CcsR60EmailContact::finish($s);}catch(\Throwable $e){Log::warning('CCS email enrollment failed',['type'=>get_class($e)]);}return $this->view('email-add-result',['success'=>$ok]);}
}
