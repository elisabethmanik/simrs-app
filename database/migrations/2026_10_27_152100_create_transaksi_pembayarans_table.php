<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_pembayarans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi')->unique();

            $table->foreignId('pendaftaran_id')
                ->unique()
                ->constrained('pendaftarans')
                ->cascadeOnDelete();

            $table->foreignId('pasien_id')
                ->constrained('pasiens')
                ->cascadeOnDelete();

            $table->decimal('biaya_konsultasi', 12, 2)->default(0);
            $table->decimal('biaya_tindakan', 12, 2)->default(0);
            $table->decimal('biaya_obat', 12, 2)->default(0);
            $table->decimal('total_tagihan', 12, 2)->default(0);

            $table->enum('metode_pembayaran', [
                'tunai',
                'transfer',
                'qris',
            ])->nullable();

            $table->enum('status', [
                'belum_bayar',
                'lunas',
            ])->default('belum_bayar');

            $table->foreignId('diproses_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('dibayar_at')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['status', 'dibayar_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_pembayarans');
    }
};