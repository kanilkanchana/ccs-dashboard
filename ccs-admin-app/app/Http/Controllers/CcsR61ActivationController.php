<?php
namespace App\Http\Controllers;
use App\Services\{CcsAdministration,CcsR61EmailEnrollment};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
final class CcsR61ActivationController extends Controller {
 private function owner(Request $r): void {abort_unless($r->user('web')&&app(CcsAdministration::class)->owner($r->user('web')),403);}
 private function view(?string $key=null,?string $code=null) {return response()->view('ccs.r61-activation-key',compact('key','code'))->header('Cache-Control','no-store, private')->header('Referrer-Policy','no-referrer')->header('X-Frame-Options','DENY');}
 public function form(Request $r){$this->owner($r);return $this->view();}
 public function issue(Request $r){$this->owner($r);$d=$r->validate(['customer_code'=>'required|string|max:100','password'=>'required|string|max:200','confirmed'=>'accepted']);if(!Hash::check($d['password'],$r->user('web')->password))throw ValidationException::withMessages(['password'=>'Owner password is incorrect.']);$code=strtoupper(trim($d['customer_code']));return $this->view(CcsR61EmailEnrollment::issueKey($code,(int)$r->user('web')->id),$code);}
}
