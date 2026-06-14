<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permohonan_sewa', function (Blueprint $table) {
            // Drop unique constraint lama yang terlalu ketat
            $table->dropUnique('permohonan_sewa_unit_id_penyewa_id_unique');
        });
    }

    public function down(): void
    {
        Schema::table('permohonan_sewa', function (Blueprint $table) {
            $table->unique(['unit_id', 'penyewa_id']);
        });
    }
};
