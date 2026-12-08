<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tempat_tidurs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kamar_id')->constrained('kamars')->cascadeOnDelete();
            $table->string('nomor', 50);
            $table->enum('status', ['tersedia', 'terisi', 'dibersihkan'])->default('tersedia');
            $table->timestamps();

            $table->unique(['kamar_id', 'nomor']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tempat_tidurs');
    }
};
