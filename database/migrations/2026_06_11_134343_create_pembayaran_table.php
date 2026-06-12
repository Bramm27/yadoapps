<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tagihan_id')->constrained('tagihan');
            $table->foreignId('dikonfirmasi_oleh')->nullable()->constrained('users');
            $table->decimal('jumlah_dibayar', 12, 2);
            $table->decimal('denda_dikenakan', 12, 2)->default(0.00);
            $table->string('metode', 20);
            $table->string('bukti_transfer', 255)->nullable();
            $table->timestamp('tanggal_bayar');
            $table->timestamp('dikonfirmasi_at')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['tagihan_id', 'dikonfirmasi_oleh']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
