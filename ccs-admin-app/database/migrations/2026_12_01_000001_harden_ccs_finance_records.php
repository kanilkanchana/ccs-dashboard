<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table): void {
            $table->uuid('finalization_request_token')->nullable()->unique();
            $table->string('finalization_fingerprint', 64)->nullable();
            $table->index(['repair_job_id', 'status']);
        });
        Schema::table('invoice_items', function (Blueprint $table): void {
            $table->decimal('unit_cost_lkr', 12, 2)->nullable();
            $table->index('invoice_id');
        });
        Schema::table('payments', function (Blueprint $table): void {
            $table->decimal('tendered_lkr', 12, 2)->nullable();
            $table->index(['invoice_id', 'paid_at']);
            $table->index('paid_at');
        });
        if (DB::connection()->getDriverName() === 'sqlite') {
            DB::statement("CREATE UNIQUE INDEX invoices_one_open_per_job ON invoices (repair_job_id) WHERE status <> 'void'");
        }
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            DB::statement('DROP INDEX IF EXISTS invoices_one_open_per_job');
        }
        Schema::table('payments', function (Blueprint $table): void {
            $table->dropIndex(['invoice_id', 'paid_at']);
            $table->dropIndex(['paid_at']);
            $table->dropColumn('tendered_lkr');
        });
        Schema::table('invoice_items', function (Blueprint $table): void {
            $table->dropIndex(['invoice_id']);
            $table->dropColumn('unit_cost_lkr');
        });
        Schema::table('invoices', function (Blueprint $table): void {
            $table->dropIndex(['repair_job_id', 'status']);
            $table->dropUnique(['finalization_request_token']);
            $table->dropColumn(['finalization_request_token', 'finalization_fingerprint']);
        });
    }
};
