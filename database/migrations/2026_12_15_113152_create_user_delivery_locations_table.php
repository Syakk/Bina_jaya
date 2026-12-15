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
        Schema::create('user_delivery_locations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('label', 80);
            $table->text('address');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->index(['user_id', 'label']);
            $table->timestamps();
        });

        Schema::table('store_orders', function (Blueprint $table): void {
            $table->string('delivery_location_label', 80)->nullable()->after('delivery_address');
        });

        DB::table('users')
            ->where(function ($query): void {
                $query->whereNotNull('address')
                    ->orWhere(function ($coordinateQuery): void {
                        $coordinateQuery->whereNotNull('delivery_latitude')
                            ->whereNotNull('delivery_longitude');
                    });
            })
            ->orderBy('id')
            ->chunkById(100, function ($users): void {
                foreach ($users as $user) {
                    DB::table('user_delivery_locations')->insert([
                        'user_id' => $user->id,
                        'label' => 'Lokasi utama',
                        'address' => filled($user->address) ? $user->address : 'Lengkapi alamat ini di Akun Saya.',
                        'latitude' => $user->delivery_latitude,
                        'longitude' => $user->delivery_longitude,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('store_orders', function (Blueprint $table): void {
            $table->dropColumn('delivery_location_label');
        });

        Schema::dropIfExists('user_delivery_locations');
    }
};
