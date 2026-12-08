<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    protected $fillable = [
        'user_id',
        'nama_usaha',
        'kategori',
        'deskripsi',
        'alamat',
        'gambar',
        'status',
    ];

    public function produks()
    {
        return $this->hasMany(Produk::class);
    }
}

