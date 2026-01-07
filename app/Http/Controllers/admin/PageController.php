<?php

namespace App\Http\Controllers\admin; // Tambahkan \Admin

use App\Http\Controllers\Controller;

use App\Models\Kategori;
use App\Models\Penjualan;
use App\Models\produk;
use Illuminate\Http\Request;

class PageController extends Controller
{
    function index()
    {
        $title = 'Dashboard';
        $jumlah_kategori = Kategori::count();
        $jumlah_produk = produk::count();
        $jumlah_penjualan = Penjualan::count();
        $total_penjualan = penjualan::sum('total');

        $penjualans = Penjualan::selectRaw('tanggal, SUM(total) AS total')
            ->groupBy('tanggal')->limit(30)->get();
        $data = [];
        $categories = [];
        foreach ($penjualans as $penjualan){
            $data[] = $penjualan->total * 1;
            $categories[] = $penjualan->tanggal;
        }
        return view('admin.dashboard', compact('title', 
        'jumlah_kategori', 
        'jumlah_produk', 
        'jumlah_penjualan', 
        'total_penjualan',
        'data', 
        'categories',));
    }
}
