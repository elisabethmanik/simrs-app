<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rawat_inaps', function (Blueprint $table) {
            $table->enum('status_bayar', ['belum_bayar', 'lunas'])->default('belum_bayar')->after('biaya_kamar');
            $table->enum('metode_pembayaran', ['tunai', 'transfer', 'qris'])->nullable()->after('status_bayar');
            $table->dateTime('dibayar_at')->nullable()->after('metode_pembayaran');
            $table->foreignId('dibayar_oleh')->nullable()->after('dibayar_at')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('rawat_inaps', function (Blueprint $table) {
            $table->dropForeign(['dibayar_oleh']);
            $table->dropColumn(['status_bayar', 'metode_pembayaran', 'dibayar_at', 'dibayar_oleh']);
        });
    }
};
