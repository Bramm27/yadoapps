<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_foto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('path', 255);
            $table->tinyInteger('urutan')->default(0);
            $table->timestamp('created_at')->useCurrent();

            $table->index('unit_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_foto');
    }
};
