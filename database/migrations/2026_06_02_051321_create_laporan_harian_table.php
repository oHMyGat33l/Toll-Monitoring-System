<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('laporan_harian', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->foreignId('gerbang_id')
                ->constrained('gerbang')
                ->onDelete('cascade');

            $table->date('tanggal');

            $table->enum('shift', [
                'Pagi',
                'Siang',
                'Malam'
            ]);

            // Kendaraan Masuk
            $table->unsignedInteger('gol1_masuk')->default(0);
            $table->unsignedInteger('gol2_masuk')->default(0);
            $table->unsignedInteger('gol3_masuk')->default(0);
            $table->unsignedInteger('gol4_masuk')->default(0);
            $table->unsignedInteger('gol5_masuk')->default(0);

            // Kendaraan Keluar
            $table->unsignedInteger('gol1_keluar')->default(0);
            $table->unsignedInteger('gol2_keluar')->default(0);
            $table->unsignedInteger('gol3_keluar')->default(0);
            $table->unsignedInteger('gol4_keluar')->default(0);
            $table->unsignedInteger('gol5_keluar')->default(0);

            // Total Otomatis
            $table->unsignedInteger('total_masuk')->default(0);
            $table->unsignedInteger('total_keluar')->default(0);
            $table->unsignedInteger('total_keseluruhan')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_harian');
    }
};