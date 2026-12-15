<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('delivery_pricing_settings', function (Blueprint $table): void {
            $table->id();
            $table->decimal('origin_latitude', 10, 7)->nullable();
            $table->decimal('origin_longitude', 10, 7)->nullable();
            $table->unsignedInteger('fee_up_to_3_km')->default(50000);
            $table->unsignedInteger('fee_up_to_8_km')->nullable();
            $table->unsignedInteger('fee_up_to_15_km')->nullable();
            $table->timestamps();
        });

        Schema::table('store_orders', function (Blueprint $table): void {
            $table->decimal('delivery_distance_km', 8, 2)->nullable()->after('delivery_longitude');
            $table->string('delivery_rate_tier', 32)->nullable()->after('delivery_distance_km');
        });

        DB::table('delivery_pricing_settings')->insert([
            'fee_up_to_3_km' => 50000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('store_orders', function (Blueprint $table): void {
            $table->dropColumn(['delivery_distance_km', 'delivery_rate_tier']);
        });

        Schema::dropIfExists('delivery_pricing_settings');
    }
};
