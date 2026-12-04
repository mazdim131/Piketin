<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE ms_jadwal_piket MODIFY jobdesk VARCHAR(255) NOT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE ms_jadwal_piket MODIFY jobdesk ENUM('Menyapu','Mengepel','Lap Kaca') NOT NULL");
    }
};
