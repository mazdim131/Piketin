<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ms_peringatan', function (Blueprint $table) {
            $table->date('periode_minggu')->nullable()->after('tanggal_peringatan');
            $table->unique(['id_user', 'periode_minggu'], 'peringatan_user_minggu_unique');
        });
    }

    public function down(): void
    {
        Schema::table('ms_peringatan', function (Blueprint $table) {
            $table->dropUnique('peringatan_user_minggu_unique');
            $table->dropColumn('periode_minggu');
        });
    }
};
