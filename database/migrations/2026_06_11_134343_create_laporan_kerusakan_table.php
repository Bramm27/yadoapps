<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_kerusakan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kontrak_id')->constrained('kontrak');
            $table->foreignId('teknisi_id')->nullable()->constrained('users');
            $table->foreignId('manajer_id')->nullable()->constrained('users');
            $table->string('judul', 150);
            $table->text('deskripsi');
            $table->string('urgensi', 20);
            $table->string('status', 30)->default('dilaporkan');
            $table->decimal('biaya_perbaikan', 12, 2)->nullable();
            $table->text('catatan_teknisi')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->tinyInteger('konfirmasi_penyewa')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['kontrak_id', 'teknisi_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_kerusakan');
    }
};
