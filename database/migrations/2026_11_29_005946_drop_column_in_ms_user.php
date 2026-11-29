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
        Schema::table('ms_user', function (Blueprint $table) {
            if (Schema::hasColumn('ms_user', 'id_kelas')) {
                $table->dropForeign(['id_kelas']);
            }

            $candidates = ['id_kelas', 'deleted_at'];
            $toDrop = array_values(array_filter(
                $candidates,
                fn (string $col) => Schema::hasColumn('ms_user', $col)
            ));

            if ($toDrop !== []) {
                $table->dropColumn($toDrop);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ms_user', function (Blueprint $table) {
            $table->dropForeign('ms_user_id_kelas_foreign');
            $table->dropColumn(['deleted_at']);
        });
    }
};
