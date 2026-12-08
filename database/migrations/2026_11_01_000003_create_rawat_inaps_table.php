<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rawat_inaps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasiens')->cascadeOnDelete();
            $table->foreignId('dokter_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('pendaftaran_id')->nullable()->constrained('pendaftarans')->nullOnDelete();
            $table->foreignId('tempat_tidur_id')->nullable()->constrained('tempat_tidurs')->nullOnDelete();
            $table->string('kelas_diminta', 50);
            $table->text('diagnosa_awal');
            $table->text('catatan_instruksi')->nullable();
            $table->enum('status', ['permintaan', 'dirawat', 'siap_pulang', 'pulang', 'batal'])->default('permintaan');
            $table->dateTime('tanggal_masuk')->nullable();
            $table->dateTime('tanggal_keluar')->nullable();
            $table->unsignedInteger('jumlah_hari')->nullable();
            $table->decimal('biaya_kamar', 12, 2)->default(0);
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rawat_inaps');
    }
};
