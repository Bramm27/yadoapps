<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_fasilitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('nama', 100);

            $table->unique(['unit_id', 'nama']);
            $table->index('unit_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_fasilitas');
    }
};
