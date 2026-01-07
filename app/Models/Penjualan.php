<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'tb_penjualan';
    protected $primaryKey = 'id_penjualan';
    protected $fillable = ['tanggal', 'id_produk', 'jumlah', 'harga', 'total', 'id_user'];

}
