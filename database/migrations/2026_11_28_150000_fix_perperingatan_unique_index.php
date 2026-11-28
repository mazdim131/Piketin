<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('ms_peringatan')
            ->whereNull('periode_minggu')
            ->update(['periode_minggu' => DB::raw('DATE(tanggal_peringatan)')]);

        Schema::table('ms_peringatan', function (Blueprint $table) {
            $table->index('id_user', 'ms_peringatan_id_user_index');
        });

        Schema::table('ms_peringatan', function (Blueprint $table) {
            $table->dropUnique('peringatan_user_minggu_unique');
            $table->unique(['id_user', 'periode_minggu'], 'peringatan_user_minggu_unique');
        });
    }

    public function down(): void
    {
        Schema::table('ms_peringatan', function (Blueprint $table) {
            $table->dropUnique('peringatan_user_minggu_unique');
            $table->unique(['id_user'], 'peringatan_user_minggu_unique');
        });
    }
};
