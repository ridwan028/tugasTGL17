<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Distribusi extends Model
{
     protected $table = 'distribusi';

    protected $fillable = [
        'barang_id',
        'jumlah_distribusi',
        'tujuan_distribusi',
        'status',
        'tanggal_distribusi',
    ];
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'barang_id');
    }
}
