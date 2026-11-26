<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['id_user', 'nominal_keluar', 'note'])]
class TransaksiKasKeluar extends Model
{
    protected $table = 'tr_transaksi_kas_keluar';

    public function TotalKas(): HasMany
    {
        return $this->hasMany(TotalKas::class, 'id_transaksi_keluar', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}
