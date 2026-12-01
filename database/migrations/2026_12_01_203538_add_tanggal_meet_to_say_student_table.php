<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('say_student', function (Blueprint $table) {
            $table->date('tanggal_meet')->nullable()->after('method');
        });
    }

    public function down(): void
    {
        Schema::table('say_student', function (Blueprint $table) {
            $table->dropColumn('tanggal_meet');
        });
    }
};
