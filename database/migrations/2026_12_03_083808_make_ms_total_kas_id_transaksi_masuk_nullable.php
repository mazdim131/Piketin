<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** {@inheritDoc} */
    public function up(): void
    {
        Schema::table('ms_total_kas', function (Blueprint $table) {
            $table->foreignId('id_transaksi_masuk')->nullable()->change();
        });
    }

    /** {@inheritDoc} */
    public function down(): void
    {
        Schema::table('ms_total_kas', function (Blueprint $table) {
            $table->foreignId('id_transaksi_masuk')->nullable(false)->change();
        });
    }
};
