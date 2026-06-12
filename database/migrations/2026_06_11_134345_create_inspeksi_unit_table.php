<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspeksi_unit', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units');
            $table->foreignId('kontrak_id')->nullable()->constrained('kontrak');
            $table->foreignId('manajer_id')->constrained('users');
            $table->foreignId('teknisi_id')->nullable()->constrained('users');
            $table->date('tanggal_inspeksi');
            $table->string('kondisi', 30);
            $table->text('catatan')->nullable();
            $table->decimal('biaya_perbaikan', 12, 2)->default(0.00);
            $table->timestamps();

            $table->index(['unit_id', 'kontrak_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspeksi_unit');
    }
};
