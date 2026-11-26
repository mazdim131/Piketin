<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['id_user', 'nominal_masuk', 'note'])]
class TransaksiKasMasuk extends Model
{
    protected $table = 'tr_transaksi_kas_masuk';

    public function TotalKas(): HasMany
    {
        return $this->hasMany(TotalKas::class, 'id_transaksi_masuk', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}
