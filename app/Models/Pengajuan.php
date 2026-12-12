<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengajuan extends Model
{
    protected $table = 'peminjaman';

    protected $fillable = [
        'barang_id',
        'nama_peminjam',
        'jumlah',
        'tanggal_pinjam',
        'keperluan',
        'status',
    ];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}