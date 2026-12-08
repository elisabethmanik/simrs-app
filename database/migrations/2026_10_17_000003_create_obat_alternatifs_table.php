<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('obat_alternatifs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('obat_id')->constrained('obats')->cascadeOnDelete();
            $table->foreignId('alternatif_obat_id')->constrained('obats')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['obat_id', 'alternatif_obat_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('obat_alternatifs');
    }
};
