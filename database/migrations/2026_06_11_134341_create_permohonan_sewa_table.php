<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permohonan_sewa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units');
            $table->foreignId('penyewa_id')->constrained('users');
            $table->string('dokumen_ktp', 255);
            $table->text('catatan')->nullable();
            $table->string('status', 30)->default('pending');
            $table->text('alasan_tolak')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['unit_id', 'penyewa_id']);
            $table->index(['unit_id', 'penyewa_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permohonan_sewa');
    }
};
