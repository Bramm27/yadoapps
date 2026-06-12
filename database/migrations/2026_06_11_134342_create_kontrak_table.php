<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kontrak', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units');
            $table->foreignId('penyewa_id')->constrained('users');
            $table->foreignId('manajer_id')->constrained('users');
            $table->string('nomor_kontrak', 50)->unique();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->decimal('harga_sewa_kontrak', 12, 2);
            $table->decimal('jumlah_deposit', 12, 2);
            $table->string('deposit_status', 20)->default('ditahan');
            $table->decimal('potongan_deposit', 12, 2)->default(0.00);
            $table->string('status', 20)->default('aktif');
            $table->string('file_kontrak', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['unit_id', 'penyewa_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kontrak');
    }
};
