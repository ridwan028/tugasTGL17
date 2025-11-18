<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class Barang extends Model
{
    use HasFactory;

    protected $table = 'barang';

    protected $fillable = [
        'nama_barang',
        'asal_barang',
        'jumlah_barang',
        'kategori',
        'tanggal_masuk',
    ];
    public function distribusis()
    {
        return $this->hasMany(Distribusi::class, 'barang_id');
    }
}
