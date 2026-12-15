<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPeminjaman extends Model
{
    protected $table = 'detail_peminjaman';

    protected $fillable = [
        'peminjaman_id',
    ];

    public function peminjaman(): BelongsTo
    {
        return $this->belongsTo(Pengajuan::class, 'peminjaman_id');
    }
}