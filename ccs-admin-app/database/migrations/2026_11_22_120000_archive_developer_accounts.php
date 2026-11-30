<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('ccs_developer_accounts', 'archived_at')) {
            Schema::table('ccs_developer_accounts', function (Blueprint $table) {
                $table->timestamp('archived_at')->nullable();
            });
        }
    }
};
