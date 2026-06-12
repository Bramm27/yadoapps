<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permohonan_dokumen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('permohonan_id')->constrained('permohonan_sewa')->cascadeOnDelete();
            $table->string('nama_dokumen', 100);
            $table->string('path', 255);
            $table->timestamp('created_at')->useCurrent();

            $table->index('permohonan_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permohonan_dokumen');
    }
};
