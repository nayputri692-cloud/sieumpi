<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $fillable = ['umkm_id', 'nama_produk', 'harga', 'deskripsi', 'gambar', 'tanggal_produksi'];

    public function umkm()
    {
        return $this->belongsTo(Umkm::class);
    }
}