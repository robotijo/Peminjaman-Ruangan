<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->text('value')->nullable();
            $table->string('label')->nullable();
            $table->timestamps();
        });

        DB::table('app_settings')->insert([
            ['key' => 'booking_start', 'value' => '07:00', 'label' => 'Jam Buka Operasional', 'created_at' => now(), 'updated_at' => now()],
            ['key' => 'booking_end',   'value' => '21:00', 'label' => 'Jam Tutup Operasional', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('app_settings');
    }
};
