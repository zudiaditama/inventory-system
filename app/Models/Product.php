<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_produk', 'kategori', 'satuan', 'stok', 'harga', 'keterangan',
    ];

    public function stokMasuk()
    {
        return $this->hasMany(StokMasuk::class, 'produk_id');
    }

    public function stokKeluar()
    {
        return $this->hasMany(StokKeluar::class, 'produk_id');
    }
}
