<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('store_orders', function (Blueprint $table): void {
            $table->string('payment_status', 20)->default('unpaid')->after('payment_proof_path');
        });

        DB::table('store_orders')->whereNotNull('payment_proof_path')->update(['payment_status' => 'submitted']);
    }

    public function down(): void
    {
        Schema::table('store_orders', function (Blueprint $table): void {
            $table->dropColumn('payment_status');
        });
    }
};
