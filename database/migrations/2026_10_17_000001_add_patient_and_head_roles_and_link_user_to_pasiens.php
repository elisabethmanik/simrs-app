<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin','dokter','perawat','apoteker','farmasi','kasir','pasien','kepala_rs') NOT NULL DEFAULT 'admin'");
        }

        if (!Schema::hasColumn('pasiens', 'user_id')) {
            Schema::table('pasiens', function (Blueprint $table) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->unique()
                    ->after('id')
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('pasiens', 'user_id')) {
            Schema::table('pasiens', function (Blueprint $table) {
                $table->dropConstrainedForeignId('user_id');
            });
        }

        if (DB::getDriverName() === 'mysql') {
            DB::table('users')->whereIn('role', ['pasien', 'kepala_rs', 'farmasi'])->update(['role' => 'admin']);
            DB::statement("ALTER TABLE users MODIFY role ENUM('admin','dokter','perawat','apoteker','kasir') NOT NULL DEFAULT 'admin'");
        }
    }
};
