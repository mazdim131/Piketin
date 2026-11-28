<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ms_peringatan', function (Blueprint $table) {
            $table->enum('status_peringatan', ['belum_dibaca', 'dibaca', 'Lunas', 'Belum Lunas'])
                ->default('belum_dibaca')
                ->change();
        });

        DB::table('ms_peringatan')
            ->whereIn('status_peringatan', ['belum_dibaca', 'dibaca'])
            ->update(['status_peringatan' => 'Belum Lunas']);

        Schema::table('ms_peringatan', function (Blueprint $table) {
            $table->enum('status_peringatan', ['Lunas', 'Belum Lunas'])
                ->default('Belum Lunas')
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ms_peringatan', function (Blueprint $table) {
            $table->enum('status_peringatan', ['belum_dibaca', 'dibaca', 'Lunas', 'Belum Lunas'])
                ->default('belum_dibaca')
                ->change();
        });

        DB::table('ms_peringatan')
            ->whereIn('status_peringatan', ['Lunas', 'Belum Lunas'])
            ->update(['status_peringatan' => 'belum_dibaca']);

        Schema::table('ms_peringatan', function (Blueprint $table) {
            $table->enum('status_peringatan', ['belum_dibaca', 'dibaca'])
                ->default('belum_dibaca')
                ->change();
        });
    }
};
