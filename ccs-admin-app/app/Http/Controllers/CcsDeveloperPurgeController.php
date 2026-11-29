<?php

namespace App\Http\Controllers;

use App\Models\CcsDeveloperAccount;
use App\Services\CcsDeveloperPurge;
use App\Services\CcsSqliteBackup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

final class CcsDeveloperPurgeController extends Controller
{
    public function index(Request $request, CcsDeveloperPurge $purge)
    {
        $developer = $this->actor($request);
        return view('developer.purge', ['developer' => $developer, 'categories' => $purge->available()]);
    }

    public function preview(Request $request, CcsDeveloperPurge $purge)
    {
        $developer = $this->actor($request);
        $filters = $request->validate([
            'mode' => 'required|in:day,range',
            'start' => 'required|date_format:Y-m-d',
            'end' => 'exclude_if:mode,day|required|date_format:Y-m-d|after_or_equal:start',
            'categories' => 'required|array|min:1|max:3',
            'categories.*' => 'required|string|distinct|in:sales,expenses,stock',
        ]);
        $filters['end'] ??= $filters['start'];
        try {
            $snapshot = DB::transaction(fn () => $purge->snapshot($filters));
        } catch (Throwable $error) {
            report($error);
            return back()->withErrors(['purge' => 'Preview unavailable. Check selected tables and database configuration.']);
        }
        $plan = [
            'token' => Str::random(48), 'developer' => $developer->id,
            'version' => $developer->access_version, 'expires' => time() + 600,
            'filters' => $filters, 'snapshot' => $snapshot,
        ];
        $request->session()->put('ccs_selective_purge', $plan);

        return redirect()->route('developer.purge');
    }

    public function apply(Request $request, CcsDeveloperPurge $purge, CcsSqliteBackup $backups)
    {
        $developer = $this->actor($request);
        $token = $request->input('token');
        $password = $request->input('current_password');
        $plan = $request->session()->get('ccs_selective_purge');
        if (!$plan || !is_string($token) || !hash_equals($plan['token'], $token) ||
            $plan['developer'] !== $developer->id || $plan['version'] !== $developer->access_version ||
            $plan['expires'] < time() || !array_sum($plan['snapshot']['counts'])) {
            return back()->withErrors(['purge' => 'Prepare a fresh preview with matching records.']);
        }
        if ($request->input('confirmation') !== 'CONFIRM-DELETE' || !is_string($password) ||
            strlen($password) > 128 || !Hash::check($password, $developer->password)) {
            return back()->withErrors(['purge' => 'Check the confirmation phrase and developer password.']);
        }

        $request->session()->forget('ccs_selective_purge');
        $id = (string) Str::uuid();
        $path = $backups->root() . '/purge-' . $id . '.csv';
        $file = fopen($path, 'xb');
        if ($file === false) {
            return back()->withErrors(['purge' => 'Could not create the backup.']);
        }

        try {
            if (!chmod($path, 0600)) {
                throw new RuntimeException('Could not protect the backup.');
            }
            DB::transaction(function () use ($purge, $developer, $plan, $file, $id): void {
                $fresh = CcsDeveloperAccount::find($developer->id);
                if (!$fresh || !$fresh->active || !$fresh->can_clear_data ||
                    $fresh->access_version !== $developer->access_version || $fresh->password !== $developer->password) {
                    throw new RuntimeException('Developer access changed.');
                }

                $write = static function (array $row) use ($file): void {
                    if (fputcsv($file, $row, ',', '"', '') === false) {
                        throw new RuntimeException('Could not write the backup.');
                    }
                };
                $write(['table', 'id', 'row_json']);
                $current = $purge->snapshot(
                    $plan['filters'],
                    static fn ($table, $rowId, $json) => $write([$table, $rowId, $json])
                );
                if ($current !== $plan['snapshot'] || !fflush($file) || !fsync($file)) {
                    throw new RuntimeException('The preview changed or the backup could not be saved.');
                }

                $purge->delete($plan['filters'], $current['counts']);
                DB::table('ccs_developer_events')->insert([
                    'developer_account_id' => $developer->id,
                    'action' => 'selective_data_purge',
                    'details' => json_encode([
                        'filters' => $plan['filters'], 'counts' => $current['counts'], 'backup_id' => $id,
                    ], JSON_THROW_ON_ERROR),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
        } catch (Throwable $error) {
            report($error);
            fclose($file);
            return back()->withErrors(['purge' => 'Purge rolled back. Check related records, backup storage, and preview again.']);
        }
        fclose($file);

        return response()->download($path, 'ccs-purge-' . $id . '.csv');
    }

    private function actor(Request $request): CcsDeveloperAccount
    {
        $developer = $request->attributes->get('ccs_developer');
        abort_unless($developer instanceof CcsDeveloperAccount && $developer->can_clear_data, 403);
        return $developer;
    }
}
