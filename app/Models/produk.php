<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class produk extends Model
{
    protected $table = 'tb_produk';
    protected $primaryKey = 'id_produk';
    protected $fillable = ['nama_produk', 'tipe', 'id_kategori', 'harga_beli', 'harga_jual','kelengkapan', 'stok', 'gambar'];
}
