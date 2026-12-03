<?php
namespace App\Http\Controllers;
use App\Services\{CcsCustomerDeleteR87,CcsDeveloperDatabaseChanges,CcsSqliteBackup};
use Illuminate\Contracts\Foundation\MaintenanceMode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Schema};
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
final class CcsDatabaseR87Controller extends Controller {
    private function actor(Request $r){$d=$r->attributes->get('ccs_developer');abort_unless($d&&$d->active&&$d->can_clear_data&&$d->can_manage_accounts,403);app(CcsDeveloperDatabaseChanges::class)->authorize($d,'delete');return $d;}
    private function locked(Request $r,string $reason,callable $fn){
        $lock=$r->attributes->get('ccs_database_lock');if(!is_resource($lock)||!flock($lock,LOCK_EX|LOCK_NB))throw ValidationException::withMessages(['data'=>'Another database request is active. Retry shortly.']);
        $mode=app(MaintenanceMode::class);$active=false;
        try{
            $queue=config('queue.default');if(!in_array($queue,['database','sync','null'],true)||($queue==='database'&&((config('queue.connections.database.connection')&&config('queue.connections.database.connection')!==config('database.default'))||config('queue.connections.database.table','jobs')!=='jobs'||DB::table('jobs')->exists())))throw ValidationException::withMessages(['data'=>'Pause external queue workers or clear the standard database queue before maintenance.']);
            if($mode->active())throw ValidationException::withMessages(['data'=>'Maintenance is already active.']);$mode->activate(['time'=>time(),'status'=>503,'retry'=>15]);$active=true;
            $backup=app(CcsSqliteBackup::class)->create(null,$reason);
            return DB::transaction(fn()=>$fn($backup),1);
        }finally{if($active)$mode->deactivate();flock($lock,LOCK_SH);}
    }
    private function audit($dev,string $action,array $data):void {DB::table('ccs_developer_events')->insert(['developer_account_id'=>$dev->id,'action'=>$action,'details'=>json_encode($data,JSON_THROW_ON_ERROR),'created_at'=>now(),'updated_at'=>now()]);}
    public function customer(Request $r,int $id,CcsCustomerDeleteR87 $service){
        $developer=$this->actor($r);$plan=DB::transaction(fn()=>$service->plan($id));$token=Str::random(48);
        $r->session()->put('ccs_r92_customer_archive',['token'=>$token,'id'=>$id,'digest'=>$plan['digest'],'actor'=>$developer->id,'version'=>$developer->access_version,'expires'=>time()+600]);
        return view('developer.r87-customer-delete',compact('developer','plan','token'));
    }
    public function deleteCustomer(Request $r,int $id,CcsCustomerDeleteR87 $service){
        $developer=$this->actor($r);app(CcsDeveloperDatabaseChanges::class)->password($r);$d=$r->validate(['token'=>'required|string|size:48','phrase'=>'required|string','confirm'=>'accepted']);$old=$r->session()->get('ccs_r92_customer_archive');
        abort_unless(is_array($old)&&hash_equals($old['token'],$d['token'])&&$old['id']===$id&&$old['actor']===$developer->id&&$old['version']===$developer->access_version&&$old['expires']>=time(),409,'Preview expired.');
        if($d['phrase']!=='ARCHIVE CUSTOMER '.$id)throw ValidationException::withMessages(['phrase'=>'Type ARCHIVE CUSTOMER '.$id]);
        try{$backup=$this->locked($r,'before_r92_customer_archive',function($backup)use($service,$id,$old,$developer){
            $plan=$service->plan($id);if(!hash_equals($old['digest'],$plan['digest'])||$plan['archive_blockers'])throw ValidationException::withMessages(['data'=>'Related records or blockers changed. Preview again.']);
            $service->delete($plan);$this->audit($developer,'r92_customer_archive',['customer_id'=>$id,'retained_counts'=>$plan['counts'],'backup_id'=>$backup['id']]);return $backup;
        });}catch(ValidationException $e){throw $e;}catch(\Throwable $e){report($e);throw ValidationException::withMessages(['data'=>'Archive failed. Transaction rolled back. Check the private application log.']);}
        $r->session()->forget('ccs_r92_customer_archive');return redirect()->route('developer.database',['table'=>'customers'])->with('success','Customer archived. Vehicle, invoice, payment and all linked records retained. Backup: '.$backup['id']);
    }
    private function column(string $table,string $col): array {
        if(DB::connection()->getDriverName()!=='sqlite'||!preg_match('/\A[a-zA-Z][a-zA-Z0-9_]*\z/D',$table)||!preg_match('/\Acustom_[a-zA-Z0-9_]+\z/D',$col)||!in_array($table,['customers','vehicles','repair_jobs','inventory_items'],true))throw ValidationException::withMessages(['column'=>'Only custom_ columns on reviewed business tables may be physically deleted. Standard schema is protected.']);
        abort_unless(Schema::hasColumn($table,$col),404);
        foreach(Schema::getIndexes($table) as $index)if(in_array($col,$index['columns'],true))throw ValidationException::withMessages(['column'=>'Indexed or primary key columns are protected.']);
        foreach(Schema::getTables() as $t)foreach(Schema::getForeignKeys($t['name']) as $fk)if(($t['name']===$table&&in_array($col,$fk['columns'],true))||($fk['foreign_table']===$table&&in_array($col,$fk['foreign_columns'],true)))throw ValidationException::withMessages(['column'=>'Foreign key columns are protected.']);
        if(DB::selectOne('PRAGMA foreign_key_check'))throw ValidationException::withMessages(['column'=>'Existing database relationship errors must be fixed first.']);
        $n=DB::table($table)->whereNotNull($col)->count();$digest=hash_init('sha256');
        hash_update($digest,serialize(DB::select("SELECT type,name,tbl_name,sql FROM sqlite_master ORDER BY type,name")));
        foreach(DB::table($table)->selectRaw('rowid AS r87_identity')->addSelect($col)->orderBy('rowid')->cursor() as $row)hash_update($digest,serialize((array)$row));
        return ['table'=>$table,'column'=>$col,'count'=>$n,'digest'=>hash_final($digest)];
    }
    public function columnPreview(Request $r){$developer=$this->actor($r);$d=$r->validate(['table'=>'required|string|max:100','column'=>'required|string|max:100']);$plan=$this->column($d['table'],$d['column']);$token=Str::random(48);$r->session()->put('ccs_r87_column',['token'=>$token,'plan'=>$plan,'actor'=>$developer->id,'version'=>$developer->access_version,'expires'=>time()+600]);return view('developer.r87-column-delete',compact('developer','plan','token'));}
    public function dropColumn(Request $r){
        $dev=$this->actor($r);app(CcsDeveloperDatabaseChanges::class)->password($r);$d=$r->validate(['token'=>'required|string|size:48','phrase'=>'required|string','confirm'=>'accepted']);$old=$r->session()->get('ccs_r87_column');
        abort_unless(is_array($old)&&hash_equals($old['token'],$d['token'])&&$old['actor']===$dev->id&&$old['version']===$dev->access_version&&$old['expires']>=time(),409,'Preview expired.');
        $p=$old['plan'];if($d['phrase']!=='DROP '.$p['table'].'.'.$p['column'])throw ValidationException::withMessages(['phrase'=>'Confirmation phrase does not match.']);
        try{$backup=$this->locked($r,'before_r87_drop_column',function($backup)use($p,$dev){
            if($this->column($p['table'],$p['column'])!==$p)throw ValidationException::withMessages(['column'=>'Schema changed. Preview again.']);
            DB::statement('ALTER TABLE "'.$p['table'].'" DROP COLUMN "'.$p['column'].'"');
            if(Schema::hasColumn($p['table'],$p['column'])||DB::selectOne('PRAGMA foreign_key_check')||DB::selectOne('PRAGMA integrity_check')->integrity_check!=='ok')throw new \RuntimeException('Schema integrity check failed.');
            $this->audit($dev,'r87_drop_custom_column',['table'=>$p['table'],'column'=>$p['column'],'backup_id'=>$backup['id']]);return $backup;
        });}catch(ValidationException $e){throw $e;}catch(\Throwable $e){report($e);throw ValidationException::withMessages(['column'=>'Column not removed. SQLite dependency or integrity check failed.']);}
        $r->session()->forget('ccs_r87_column');return redirect()->route('developer.database',['table'=>$p['table'],'pane'=>'structure'])->with('success','Custom column deleted. Backup: '.$backup['id']);
    }
}
