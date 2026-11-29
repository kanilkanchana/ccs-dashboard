<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Http\Controllers\CcsDatabaseViewerController;

class CcsDeveloperBusinessEdits
{
    private const ROW_ID = '__ccs_explorer_rowid';
    private const CONTROL_TABLES = [
        'users', 'password_reset_tokens', 'personal_access_tokens', 'sessions',
        'ccs_developer_accounts', 'ccs_developer_db_permissions', 'ccs_developer_db_changes',
        'ccs_customer_portal_accounts', 'ccs_customer_email_otps',
    ];
    private const CONTROL_COLUMNS = [
        'active', 'permissions', 'role', 'roles', 'rules_key', 'access_version', 'authorized_by',
        'remember_token', 'email_verified_at', 'archived_at', 'operation_id', 'backup_id',
        'can_manage_accounts', 'can_clear_data', 'can_add', 'can_edit', 'can_delete',
    ];

    public static function definition(string $table): array
    {
        if (DB::connection()->getDriverName() !== 'sqlite' || str_starts_with($table, 'sqlite_') || in_array(strtolower($table), self::CONTROL_TABLES, true)) {
            return ['keys'=>[], 'fields'=>[], 'rowid'=>null];
        }
        $version = DB::selectOne('select sqlite_version() as version')->version;
        if (version_compare($version, '3.37.0', '<')) {
            return ['keys'=>[], 'fields'=>[], 'rowid'=>null];
        }
        $record = DB::selectOne("select type, wr from pragma_table_list where schema = 'main' and name = ?", [$table]);
        if (!$record || $record->type !== 'table') {
            return ['keys'=>[], 'fields'=>[], 'rowid'=>null];
        }
        $columns = DB::select('select name, type, "notnull" as required, pk, hidden from pragma_table_xinfo(?)', [$table]);
        $names = array_map(fn ($column) => strtolower($column->name), $columns);
        $primary = array_values(array_filter($columns, fn ($column) => $column->pk));
        usort($primary, fn ($a, $b) => $a->pk <=> $b->pk);
        $keys = array_column($primary, 'name');
        $rowid = null;
        if (!$record->wr && !in_array(self::ROW_ID, $names, true)) {
            foreach (['_rowid_', 'rowid', 'oid'] as $alias) {
                if (!in_array($alias, $names, true)) {
                    $rowid = $alias;
                    break;
                }
            }
        }
        $keys = $rowid ? [self::ROW_ID] : $keys;
        if (!$keys || array_filter($keys, [CcsDatabaseViewerController::class, 'sensitive'])) {
            return ['keys'=>[], 'fields'=>[], 'rowid'=>null];
        }
        $fields = [];
        foreach ($columns as $column) {
            $name = strtolower($column->name);
            if ($column->hidden || $column->pk || preg_match('/blob/i', $column->type)
                || CcsDatabaseViewerController::sensitive($name) || in_array($name, self::CONTROL_COLUMNS, true)
                || preg_match('/^(?:can_|is_admin|is_super)/', $name)) continue;
            $fields[$column->name] = $column;
        }
        return compact('keys', 'fields', 'rowid');
    }

    public static function fields(string $table): array
    {
        return array_keys(self::definition($table)['fields']);
    }

    public static function withIdentity($query, array $definition)
    {
        if ($definition['rowid']) {
            $query->selectRaw($definition['rowid'].' as '.self::ROW_ID);
        }
        return $query;
    }

    public static function identity(object $row, array $definition): array
    {
        return array_intersect_key((array) $row, array_flip($definition['keys']));
    }

    public static function eligible(object $row, array $definition): bool
    {
        $identity = self::identity($row, $definition);
        return $definition['fields'] && count($identity) === count($definition['keys'])
            && !in_array(null, $identity, true);
    }

    private static function query(string $table, array $definition, array $identity)
    {
        abort_unless(count($identity) === count($definition['keys'])
            && !array_diff(array_keys($identity), $definition['keys']), 422);
        $query = DB::table($table);
        foreach ($identity as $key => $value) {
            abort_unless(is_string($value) || is_int($value), 422);
            $query->where($key === self::ROW_ID ? $definition['rowid'] : $key, '=', $value);
        }
        return $query;
    }

    public static function revision(object $row, array $definition): string
    {
        $values = array_intersect_key((array) $row, array_flip([...array_keys($definition['fields']), ...$definition['keys'], 'updated_at']));
        ksort($values);
        return hash('sha256', json_encode($values, JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE));
    }

    public function preview(Request $request, string $table, int $id, CcsDeveloperDatabaseChanges $access): array
    {
        $definition = self::definition($table);
        abort_unless($definition['fields'], 422);
        $actor = $request->attributes->get('ccs_developer');
        $access->authorize($actor, 'edit');
        $input = $request->validate([
            'reason'=>'required|string|min:10|max:500',
            'business_values'=>'required|string|max:60000',
            'business_key'=>'required|string|max:12000',
            'expected_version'=>'required|string|size:64',
        ]);
        $identity = json_decode($input['business_key'], true);
        abort_unless(is_array($identity), 422);
        $row = self::withIdentity(self::query($table, $definition, $identity)->select('*'), $definition)->first();
        abort_unless($row && self::eligible($row, $definition), 404);
        abort_unless(hash_equals(self::revision($row, $definition), $input['expected_version']), 409, 'The row changed. Refresh it and retry.');
        $values = json_decode($input['business_values'], true);
        abort_unless(is_array($values) && $values && !array_diff(array_keys($values), array_keys($definition['fields'])), 422);
        foreach ($values as $name => &$value) {
            $column = $definition['fields'][$name];
            abort_unless($value === null || is_string($value), 422);
            if ($value === '' && !$column->required) $value = null;
            abort_if($value === null && $column->required, 422, $name.' requires a value.');
            if ($value !== null && preg_match('/int|bool/i', $column->type)) {
                abort_unless(filter_var($value, FILTER_VALIDATE_INT) !== false, 422, $name.' requires an integer.');
                $value = (int) $value;
            } elseif ($value !== null && preg_match('/real|float|double|decimal|numeric/i', $column->type)) {
                abort_unless(is_numeric($value) && is_finite((float) $value), 422, $name.' requires a number.');
            }
        }
        unset($value);
        $before = array_intersect_key((array) $row, $values);
        $values = array_filter($values, fn ($value, $key) => $value !== $before[$key], ARRAY_FILTER_USE_BOTH);
        abort_unless($values, 422, 'There are no changes to save.');
        return [
            'operation_id'=>(string)Str::uuid(), 'developer_id'=>$actor->id, 'access_version'=>$actor->access_version,
            'action'=>'edit', 'row_id'=>$id ?: (int) ($identity[self::ROW_ID] ?? 0), 'identity'=>$identity, 'table'=>$table, 'before'=>array_intersect_key($before, $values),
            'after'=>$values, 'fingerprint'=>$input['expected_version'], 'reason'=>$input['reason'], 'expires'=>time()+600,
        ];
    }

    public function commit(array $plan, int $developerId, string $backupId): int
    {
        $table = $plan['table'];
        $definition = self::definition($table);
        abort_unless($definition['fields'] && !array_diff(array_keys($plan['after']), array_keys($definition['fields'])), 422);
        return DB::transaction(function () use ($plan, $table, $definition, $developerId, $backupId) {
            $id = $plan['row_id'];
            $query = self::query($table, $definition, $plan['identity']);
            $row = self::withIdentity((clone $query)->select('*'), $definition)->first();
            abort_unless($row && self::eligible($row, $definition) && hash_equals(self::revision($row, $definition), $plan['fingerprint']), 409, 'The row changed. Refresh it and retry.');
            $now = now();
            $values = $plan['after'];
            if (property_exists($row, 'updated_at')) $values += ['updated_at'=>$now];
            abort_unless($query->update($values) === 1, 409);
            DB::table('ccs_developer_db_changes')->insert([
                'operation_id'=>$plan['operation_id'], 'developer_account_id'=>$developerId,
                'action'=>'edit', 'table_name'=>$table, 'row_id'=>$id,
                'before_json'=>json_encode($plan['before'], JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE),
                'after_json'=>json_encode($plan['after'], JSON_THROW_ON_ERROR),
                'reason'=>$plan['reason'], 'backup_id'=>$backupId, 'created_at'=>$now, 'updated_at'=>$now,
            ]);
            return $id;
        });
    }
}
