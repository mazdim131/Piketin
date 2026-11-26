<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['id_user', 'id_jadwal_piket', 'status_peringatan', 'tanggal_peringatan', 'periode_minggu'])]
class Peringatan extends Model
{
    protected $table = 'ms_peringatan';

    protected function casts(): array
    {
        return [
            'tanggal_peringatan' => 'datetime',
            'periode_minggu' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function jadwalPiket(): BelongsTo
    {
        return $this->belongsTo(JadwalPiket::class, 'id_jadwal_piket', 'id');
    }
}
