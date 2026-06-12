<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pemilik_id')->constrained('users');
            $table->unsignedTinyInteger('unit_tipe_id');
            $table->foreign('unit_tipe_id')->references('id')->on('unit_tipe');
            $table->string('kode_unit', 20)->unique();
            $table->string('nama', 100);
            $table->text('alamat');
            $table->decimal('luas', 8, 2);
            $table->decimal('harga_sewa', 12, 2);
            $table->decimal('deposit', 12, 2);
            $table->string('status', 20)->default('tersedia');
            $table->text('deskripsi')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['pemilik_id', 'unit_tipe_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
