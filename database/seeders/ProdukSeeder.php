<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tb_produk')->insert([
            'nama_produk' => 'Gibson',
            'tipe' => 'Les Paul Classic Electric Guitar',
            'id_kategori' => 2,
            'harga_beli' => 30000000,
            'harga_jual' => 38335000,
            'kelengkapan' => 'senar, kabel jack',
            'stok' => '5',
        ]);
        DB::table('tb_produk')->insert([
            'nama_produk' => 'Yamaha',
            'tipe' => 'APX1200II',
            'id_kategori' => 1,
            'harga_beli' => 12000000,
            'harga_jual' => 18500000,
            'kelengkapan' => 'senar, pick, kabel',
            'stok' => '3',
        ]);
        DB::table('tb_produk')->insert([
            'nama_produk' => 'Fender',
            'tipe' => 'American Elite Startocaster HSS',
            'id_kategori' => 2,
            'harga_beli' => 30000000,
            'harga_jual' => 34000000,
            'kelengkapan' => 'Senar, Kabel jack',
            'stok' => '5',
        ]);
        DB::table('tb_produk')->insert([
            'nama_produk' => 'taylor',
            'tipe' => '224CE Special edition',
            'id_kategori' => 1,
            'harga_beli' => 18500000,
            'harga_jual' => 23750000,
            'kelengkapan' => 'senar, kabel',
            'stok' => '3',
        ]);
        
        
    }
}
