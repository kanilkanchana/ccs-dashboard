<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

final class CcsMasterCleanup
{
    private const GROUPS = [
        'customers' => ['Customers', ['customers','customer_portal_accounts','ccs_customer_email_otps']],
        'vehicles' => ['Vehicles', ['vehicles']],
        'jobs' => ['Repair jobs and battery records', ['repair_jobs','battery_service_records','battery_module_readings']],
        'sales' => ['Invoices and payments', ['invoices','invoice_items','payments','ccs_invoice_cancellations','ccs_payment_reversals']],
        'warranties' => ['Issued warranties, claims and service visits', ['warranties','warranty_claims','warranty_service_visits']],
        'warranty_rules' => ['Warranty rules', ['warranty_rules']],
        'stock' => ['Inventory items, stock units and movements', ['inventory_items','stock_units','stock_movements']],
        'purchases' => ['Supplier purchases and purchase payments', ['purchases','purchase_payments','supplier_payments']],
        'expenses' => ['Expenses', ['expenses','expense_items','expense_payments']],
        'website' => ['Website requests and booking message queue', ['ccs_website_requests','ccs_booking_whatsapp_outbox']],
        'care' => ['Customer Care records and message queue', ['ccs_care_auto_serial_keys','ccs_care_challenges','ccs_care_manual_requests','ccs_care_outbox','ccs_care_state']],
        'approvals' => ['Pending and historical business approvals', ['ccs_rule_approvals','ccs_rule_submissions']],
        'test_batches' => ['Test import tracking', ['ccs_test_imports']],
    ];

    private const LOGICAL_LINKS = [
        ['ccs_customer_email_otps','customer_id','customers'],
        ['ccs_care_outbox','customer_id','customers'],
        ['ccs_care_manual_requests','customer_id','customers'],
        ['ccs_care_state','customer_id','customers'],
        ['ccs_website_requests','customer_id','customers'],
        ['ccs_website_requests','vehicle_id','vehicles'],
        ['ccs_website_requests','repair_job_id','repair_jobs'],
        ['ccs_invoice_cancellations','invoice_id','invoices'],
        ['ccs_payment_reversals','payment_id','payments'],
    ];

    public function groups(): array
    {
        $available = [];
        foreach (self::GROUPS as $key => [$label, $tables]) {
            $existing = array_values(array_filter($tables, fn ($table) => Schema::hasTable($table)));
            if ($existing) $available[$key] = [$label, $existing];
        }
        return $available;
    }

    private function selectedRows(string $table, string $alias)
    {
        $query = DB::table($table.' as '.$alias);
        if (Schema::hasColumn($table, 'is_system_walkin')) {
            $query->where($alias.'.is_system_walkin', false);
        }
        return $query;
    }

    public function plan(array $categories): array
    {
        if (DB::connection()->getDriverName() !== 'sqlite' || !(int) DB::selectOne('PRAGMA foreign_keys')->foreign_keys) {
            throw ValidationException::withMessages(['cleanup'=>'Cleanup requires SQLite with foreign key checks enabled.']);
        }
        $groups = $this->groups();
        $targets = [];
        foreach ($categories as $category) {
            if (!isset($groups[$category])) throw ValidationException::withMessages(['cleanup'=>'A selected category is no longer available.']);
            foreach ($groups[$category][1] as $table) $targets[$table] = $category;
        }
        ksort($targets);
        $counts = [];
        $fingerprint = hash_init('sha256');
        foreach ($targets as $table => $category) {
            $query = $this->selectedRows($table, 'target');
            foreach (Schema::getColumnListing($table) as $column) $query->orderBy('target.'.$column);
            hash_update($fingerprint, serialize($table));
            $counts[$table] = 0;
            foreach ($query->cursor() as $row) {
                $counts[$table]++;
                hash_update($fingerprint, serialize((array) $row));
            }
        }

        $existingTables = array_column(Schema::getTables(), 'name');
        $edges = [];
        $blockers = [];
        foreach ($existingTables as $child) {
            foreach (Schema::getForeignKeys($child) as $fk) {
                if (isset($targets[$fk['foreign_table']])) {
                    $edges[] = [$child, $fk['columns'], $fk['foreign_table'], $fk['foreign_columns']];
                }
            }
        }
        foreach (self::LOGICAL_LINKS as [$child,$column,$parent]) {
            if (isset($targets[$parent]) && in_array($child, $existingTables, true) && Schema::hasColumn($child, $column)) {
                $edges[] = [$child, [$column], $parent, ['id']];
            }
        }
        foreach ($edges as [$child,$columns,$parent,$parentColumns]) {
            if (!$counts[$parent]) continue;
            if (in_array(null, $parentColumns, true)) {
                $primary = collect(Schema::getIndexes($parent))->firstWhere('primary', true);
                $parentColumns = $primary['columns'] ?? [];
            }
            if (count($columns) !== count($parentColumns) || !$parentColumns) {
                $blockers[] = "Could not resolve the relationship from $child to $parent.";
                continue;
            }
            $dependent = DB::table($child.' as child');
            if (isset($targets[$child])) {
                if (!Schema::hasColumn($child, 'is_system_walkin')) continue;
                $dependent->where('child.is_system_walkin', true);
            }
            $parentQuery = $this->selectedRows($parent, 'parent')->selectRaw('1');
            foreach ($columns as $index => $column) {
                $parentQuery->whereColumn('parent.'.$parentColumns[$index], 'child.'.$column);
            }
            if ($dependent->whereExists($parentQuery)->exists()) {
                $blockers[] = isset($targets[$child])
                    ? "$child has system walk-in records linked to $parent."
                    : "$child contains records linked to $parent. Include its category if available.";
            }
        }

        return ['counts'=>$counts, 'digest'=>hash_final($fingerprint), 'blockers'=>array_values(array_unique($blockers))];
    }

    public function delete(array $counts): void
    {
        DB::statement('PRAGMA defer_foreign_keys = ON');
        foreach ($counts as $table => $count) {
            // SQLite may cascade deletes into another explicitly selected table.
            if ($count) $this->selectedRows($table, 'target')->delete();
        }
        foreach ($counts as $table => $count) {
            if ($this->selectedRows($table, 'target')->exists()) {
                throw ValidationException::withMessages(['cleanup'=>"Some rows in $table could not be removed."]);
            }
        }
        if (DB::selectOne('PRAGMA foreign_key_check')) {
            throw ValidationException::withMessages(['cleanup'=>'Deleting these records would leave broken database relationships.']);
        }
    }
}
