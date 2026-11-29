<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

final class CcsDeveloperPurge
{
    public const LABELS = [
        'sales' => 'Sales and invoices',
        'expenses' => 'Expenses',
        'stock' => 'Inventory items and stock movements',
    ];

    public function available(): array
    {
        return array_filter(self::LABELS, static fn ($label, $key) => match ($key) {
            'sales' => Schema::hasColumns('invoices', ['id', 'issued_at', 'created_at'])
                && Schema::hasColumns('invoice_items', ['id', 'invoice_id']),
            'expenses' => Schema::hasColumns('expenses', ['id', 'expense_date']),
            'stock' => Schema::hasColumns('stock_movements', ['id', 'created_at'])
                && Schema::hasColumns('inventory_items', ['id', 'created_at']),
        }, ARRAY_FILTER_USE_BOTH);
    }

    public function snapshot(array $filters, ?callable $record = null): array
    {
        $this->verifyDatabase();
        if (array_diff($filters['categories'], array_keys($this->available()))) {
            throw new RuntimeException('A selected category is unavailable in this database.');
        }

        $counts = [];
        $digest = hash_init('sha256');
        foreach ($this->queries($filters) as $table => $query) {
            $counts[$table] = 0;
            hash_update($digest, $table . "\n");
            foreach ($query->orderBy('id')->cursor() as $row) {
                $json = json_encode((array) $row, JSON_THROW_ON_ERROR);
                hash_update($digest, $json . "\n");
                $counts[$table]++;
                if ($record !== null) {
                    $record($table, $row->id, $json);
                }
            }
        }

        return ['counts' => $counts, 'fingerprint' => hash_final($digest)];
    }

    public function delete(array $filters, array $expected): void
    {
        foreach ($this->queries($filters) as $table => $query) {
            $before = (int) DB::selectOne('SELECT total_changes() AS count')->count;
            $deleted = $query->delete();
            $after = (int) DB::selectOne('SELECT total_changes() AS count')->count;
            if ($deleted !== $expected[$table] || $after - $before !== $deleted) {
                throw new RuntimeException("Unexpected related changes while deleting $table. Rolled back.");
            }
        }
        if (DB::select('PRAGMA foreign_key_check')) {
            throw new RuntimeException('Database relationship check failed. Rolled back.');
        }
    }

    private function verifyDatabase(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite' ||
            (int) DB::selectOne('PRAGMA foreign_keys')->foreign_keys !== 1) {
            throw new RuntimeException('This purge requires SQLite with foreign keys enabled.');
        }
        if (DB::selectOne("SELECT name FROM sqlite_master WHERE type = 'trigger' LIMIT 1") ||
            DB::selectOne("SELECT name FROM sqlite_temp_master WHERE type = 'trigger' LIMIT 1")) {
            throw new RuntimeException('This database has triggers. Review their effects before purging.');
        }
    }

    private function queries(array $filters): array
    {
        $range = [$filters['start'], $filters['end']];
        $tables = [];
        if (in_array('sales', $filters['categories'], true)) {
            $invoices = DB::table('invoices')->whereRaw(
                'DATE(COALESCE(issued_at, created_at)) BETWEEN ? AND ?', $range
            );
            $tables['invoice_items'] = DB::table('invoice_items')->whereIn('invoice_id', (clone $invoices)->select('id'));
            $tables['invoices'] = $invoices;
        }
        if (in_array('expenses', $filters['categories'], true)) {
            $tables['expenses'] = DB::table('expenses')->whereRaw('DATE(expense_date) BETWEEN ? AND ?', $range);
        }
        if (in_array('stock', $filters['categories'], true)) {
            $tables['stock_movements'] = DB::table('stock_movements')->whereRaw('DATE(created_at) BETWEEN ? AND ?', $range);
            $tables['inventory_items'] = DB::table('inventory_items')->whereRaw('DATE(created_at) BETWEEN ? AND ?', $range);
        }

        return $tables;
    }
}
