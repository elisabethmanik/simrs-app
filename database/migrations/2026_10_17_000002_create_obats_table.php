<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obats', function (Blueprint $table) {
            $table->id();
            $table->string('kode_obat', 50)->unique();
            $table->string('nama_obat');
            $table->string('kategori')->nullable();
            $table->string('kandungan')->nullable();
            $table->string('satuan', 50);
            $table->unsignedInteger('stok')->default(0);
            $table->unsignedInteger('stok_minimum')->default(10);
            $table->decimal('harga_beli', 14, 2)->default(0);
            $table->decimal('harga_jual', 14, 2)->default(0);
            $table->date('tanggal_kedaluwarsa')->nullable();
            $table->timestamps();

            $table->index(['nama_obat', 'kategori']);
            $table->index('stok');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obats');
    }
};
