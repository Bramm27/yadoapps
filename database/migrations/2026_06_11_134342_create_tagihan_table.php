<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kontrak_id')->constrained('kontrak');
            $table->date('periode_bulan');
            $table->decimal('jumlah_sewa', 12, 2);
            $table->decimal('jumlah_listrik', 12, 2)->default(0.00);
            $table->decimal('jumlah_air', 12, 2)->default(0.00);
            $table->date('jatuh_tempo');
            $table->string('status', 30)->default('belum_bayar');
            $table->timestamps();

            $table->unique(['kontrak_id', 'periode_bulan']);
            $table->index(['kontrak_id', 'status', 'jatuh_tempo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
