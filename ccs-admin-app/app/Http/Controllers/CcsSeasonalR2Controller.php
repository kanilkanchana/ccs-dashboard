<?php
namespace App\Http\Controllers;

use App\Services\{CcsAdministration,CcsSeasonalR2};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash,Validator};

final class CcsSeasonalR2Controller extends Controller {
    public function index(Request $r) {
        abort_unless(app(CcsAdministration::class)->owner($r->user('web')),403);
        return view('ccs.website-effects');
    }
    public function save(Request $r,CcsSeasonalR2 $settings) {
        $user=$r->user('web');$admin=app(CcsAdministration::class);
        abort_unless($admin->owner($user),403);
        $back=fn()=>redirect()->to(route('ccs.website.content.effects').'#ccs-seasonal-r2');
        $v=Validator::make($r->only(['season_manual','season_id','seasonal_enabled','santa_enabled','santa_mode','santa_delay','santa_interval','santa_duration','intent','current_password']),[
            'season_manual'=>'sometimes|required|boolean','season_id'=>'required_with:season_manual|in:'.implode(',',array_keys(CcsSeasonalR2::SEASONS)),
            'seasonal_enabled'=>'required|boolean','santa_enabled'=>'required|boolean','santa_mode'=>'required|in:automatic,manual',
            'santa_delay'=>'required|integer|min:0|max:120','santa_interval'=>'required|integer|min:5|max:900','santa_duration'=>'required|integer|min:4|max:30',
            'intent'=>'nullable|in:save,automatic,manual,fly','current_password'=>'required|string|max:200',
        ]);
        if($v->fails()) return $back()->with('ccs_seasonal_error',$v->errors()->first());
        if(!Hash::check((string)$r->input('current_password'),$user->getAuthPassword())) return $back()->with('ccs_seasonal_error','Check the current owner password.');
        $data=$v->validated();unset($data['current_password']);
        // R2.1: the named submit button is authoritative; no select widget or JS required.
        $intent=$data['intent']??'save';
        if($intent==='automatic'||$intent==='manual') $data['santa_mode']=$intent;
        if($intent==='fly') {
            if(!$r->boolean('seasonal_enabled')||!$r->boolean('santa_enabled')) return $back()->with('ccs_seasonal_error','Enable All seasonal effects and Santa flight before Fly now.');
            $data['santa_mode']='manual';
        }
        $data['intent']=$intent==='fly'?'fly':'save';
        try {$saved=$settings->save($data);}catch(\InvalidArgumentException $e){return $back()->with('ccs_seasonal_error',$e->getMessage());}catch(\Throwable $e){report($e);return $back()->with('ccs_seasonal_error','Could not save the public seasonal configuration. Check the installation and file permissions.');}
        // Audit is separate from business transactions; no passwords are ever recorded.
        try {$admin->audit($user->id,'website_seasonal_saved','setting',null,$saved);}catch(\Throwable $e){report($e);return $back()->with('ccs_seasonal_success','Seasonal configuration saved. Audit logging failed; check the application log.');}
        $seasonLabel=($saved['mode']??'automatic')==='manual'?'Manual mode ON: '.(CcsSeasonalR2::SEASONS[$saved['manual']['id']??'']??'Configured season'):'Automatic calendar ON';
        return $back()->with('ccs_seasonal_success',$seasonLabel.'. '.($data['intent']==='fly'?'Manual mode saved. Santa flight requested for the next 2 minutes. Eligible Christmas pages receive it on their next settings poll.':'Seasonal settings saved. Flight mode: '.($data['santa_mode']==='manual'?'Manual':'Automatic repeat').'. Visible website tabs refresh settings approximately every 10 seconds.'));
    }
}
