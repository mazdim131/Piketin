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
        Schema::create('say_student', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->nullable()->constrained('ms_user');
            $table->enum('method', ['Online', 'Offline'])->default('Offline');
            $table->string('description')->nullable()->default('melakukan kegiatan sapa siswa');
            $table->enum('status', ['Pending', 'Done'])->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('say_student');
    }
};
