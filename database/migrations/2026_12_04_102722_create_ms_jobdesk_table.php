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
        Schema::create('ms_jobdesk', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        DB::table('ms_jobdesk')->insert([
            ['name' => 'Menyapu', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Mengepel', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Lap Kaca', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ms_jobdesk');
    }
};
