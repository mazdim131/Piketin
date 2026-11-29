<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ms_pay_kas', function (Blueprint $table) {
            $table->enum('payment_method', ['QRIS'])->nullable();
            $table->enum('status', ['Pending', 'Done']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ms_pay_kas', function (Blueprint $table) {
            //
        });
    }
};
