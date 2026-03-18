<?php
// database/migrations/2024_xx_xx_xxxxxx_create_laporans_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('judul');
            $table->text('deskripsi');
            $table->string('lokasi');
            $table->string('latitude', 20);
            $table->string('longitude', 20);
            $table->string('foto')->nullable();
            $table->enum('status', ['pending', 'diverifikasi', 'ditolak', 'diproses', 'selesai'])->default('pending');
            $table->text('catatan_penolakan')->nullable();
            $table->timestamp('tanggal_laporan')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};