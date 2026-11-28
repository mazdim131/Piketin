<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE tr_absensi_piket MODIFY status ENUM('Menunggu konfirmasi','Hadir','Tidak Hadir') NOT NULL DEFAULT 'Menunggu konfirmasi'");
        }
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE tr_absensi_piket MODIFY status ENUM('Menunggu konfirmasi','Hadir') NOT NULL DEFAULT 'Menunggu konfirmasi'");
        }
    }
};
