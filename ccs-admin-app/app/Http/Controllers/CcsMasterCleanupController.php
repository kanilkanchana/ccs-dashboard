<?php

namespace App\Http\Controllers;

use App\Models\CcsDeveloperAccount;
use App\Services\CcsMasterCleanup;
use App\Services\CcsSqliteBackup;
use Illuminate\Contracts\Foundation\MaintenanceMode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class CcsMasterCleanupController extends Controller
{
    private const SESSION_KEY = 'ccs_master_cleanup_review';

    public function index(Request $request, CcsMasterCleanup $cleanup)
    {
        $developer = $this->actor($request);
        $plan = $request->session()->get(self::SESSION_KEY);
        if (!is_array($plan) || $plan['expires'] < time() || $plan['actor'] !== $developer->id || $plan['version'] !== $developer->access_version) $plan = null;
        return view('developer.master-cleanup', ['developer'=>$developer,'groups'=>$cleanup->groups(),'plan'=>$plan]);
    }

    public function preview(Request $request, CcsMasterCleanup $cleanup)
    {
        $developer = $this->actor($request);
        $request->session()->forget(self::SESSION_KEY);
        $input = $request->validate(['categories'=>'required|array|min:1|max:13','categories.*'=>'required|string|distinct|max:40']);
        $snapshot = DB::transaction(fn () => $cleanup->plan($input['categories']));
        $request->session()->put(self::SESSION_KEY, [
            'token'=>Str::random(48), 'actor'=>$developer->id, 'version'=>$developer->access_version,
            'categories'=>$input['categories'], 'snapshot'=>$snapshot, 'expires'=>time()+600,
        ]);
        return redirect()->route('developer.master-cleanup');
    }

    public function apply(Request $request, CcsMasterCleanup $cleanup, CcsSqliteBackup $backups)
    {
        $developer = $this->actor($request);
        $input = $request->validate(['token'=>'required|string|size:48','confirmation'=>'required|in:CLEAN-MASTER-DATA','current_password'=>'required|string|max:128']);
        $plan = $request->session()->get(self::SESSION_KEY);
        if (!is_array($plan) || !hash_equals($plan['token'], $input['token']) || $plan['actor'] !== $developer->id ||
            $plan['version'] !== $developer->access_version || $plan['expires'] < time() ||
            $plan['snapshot']['blockers'] || !array_sum($plan['snapshot']['counts'])) {
            throw ValidationException::withMessages(['cleanup'=>'Run a fresh preview with records eligible for deletion.']);
        }
        if (!Hash::check($input['current_password'], $developer->password)) {
            throw ValidationException::withMessages(['current_password'=>'Current developer password is incorrect.']);
        }

        $lock = $request->attributes->get('ccs_database_lock');
        if (!is_resource($lock) || !flock($lock, LOCK_EX | LOCK_NB)) {
            throw ValidationException::withMessages(['cleanup'=>'Another request is using the database. Try again.']);
        }
        $mode = app(MaintenanceMode::class);
        $activated = false;
        try {
            if ($mode->active()) throw ValidationException::withMessages(['cleanup'=>'The application is already in maintenance.']);
            $mode->activate(['time'=>time(),'status'=>503,'retry'=>15]);
            $activated = true;
            $backup = $backups->create(null, 'before_master_data_cleanup');
            DB::transaction(function () use ($developer, $cleanup, $plan, $backup) {
                $fresh = CcsDeveloperAccount::find($developer->id);
                abort_unless($fresh && $fresh->active && $fresh->can_clear_data && $fresh->can_manage_accounts &&
                    $fresh->access_version === $developer->access_version && $fresh->password === $developer->password, 403);
                $snapshot = $cleanup->plan($plan['categories']);
                if ($snapshot !== $plan['snapshot']) {
                    throw ValidationException::withMessages(['cleanup'=>'Records changed after preview. Run a new preview.']);
                }
                $cleanup->delete($snapshot['counts']);
                DB::table('ccs_developer_events')->insert([
                    'developer_account_id'=>$developer->id,'action'=>'master_data_cleanup',
                    'details'=>json_encode(['categories'=>$plan['categories'],'counts'=>$snapshot['counts'],'backup_id'=>$backup['id']], JSON_THROW_ON_ERROR),
                    'created_at'=>now(),'updated_at'=>now(),
                ]);
            });
            $request->session()->forget(self::SESSION_KEY);
            return redirect()->route('developer.master-cleanup')->with('success',
                number_format(array_sum($plan['snapshot']['counts'])).' records removed. Backup: '.$backup['id']);
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            report($e);
            throw ValidationException::withMessages(['cleanup'=>'Cleanup failed. Changes were rolled back. Check the application log.']);
        } finally {
            if ($activated) $mode->deactivate();
            flock($lock, LOCK_SH);
        }
    }

    private function actor(Request $request): CcsDeveloperAccount
    {
        $developer = $request->attributes->get('ccs_developer');
        abort_unless($developer instanceof CcsDeveloperAccount && $developer->active && $developer->can_clear_data && $developer->can_manage_accounts, 403);
        return $developer;
    }
}
