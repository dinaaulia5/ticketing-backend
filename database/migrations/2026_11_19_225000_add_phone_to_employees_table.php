<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('employees') && !Schema::hasColumn('employees', 'phone')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->string('phone', 25)->nullable()->after('departement_code');
            });
        }

        // Otomatis isi nomor telepon pegawai yang sudah ada
        try {
            DB::table('employees')->whereNull('phone')->orWhere('phone', '')->update([
                'phone' => '083107274211',
            ]);
        } catch (\Throwable $e) {
            // Abaikan jika tabel kosong
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('employees') && Schema::hasColumn('employees', 'phone')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->dropColumn('phone');
            });
        }
    }
};
