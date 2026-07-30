<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrasi', function (Blueprint $table) {
            $table->id();
            $table->char('no_pendaftaran', 10)->unique();
            $table->foreignId('pasien_id')->constrained('pasien')->cascadeOnDelete();
            $table->foreignId('jadwal_praktek_id')->constrained('jadwal_praktek')->cascadeOnDelete();
            $table->date('tanggal_kunjungan');
            $table->unsignedInteger('no_antrian');
            $table->enum('status', ['menunggu', 'selesai', 'batal'])->default('menunggu');
            $table->timestamps();

            $table->index(['tanggal_kunjungan']);
            $table->index(['jadwal_praktek_id', 'tanggal_kunjungan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrasi');
    }
};
