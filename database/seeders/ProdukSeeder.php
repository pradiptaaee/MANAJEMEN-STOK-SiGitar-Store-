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
            'tipe' => 'Les Paul',
            'id_kategori' => 2,
            'harga_beli' => 24000000,
            'harga_jual' => 48000000,
            'kelengkapan' => 'senar, pick, kabel',
            'stok' => '5',
        ]);
        DB::table('tb_produk')->insert([
            'nama_produk' => 'Yamaha',
            'tipe' => 'F310 Acoustic',
            'id_kategori' => 1,
            'harga_beli' => 5000000,
            'harga_jual' => 9800000,
            'kelengkapan' => 'senar, pick, kabel',
            'stok' => '5',
        ]);
        DB::table('tb_produk')->insert([
            'nama_produk' => 'Fender',
            'tipe' => 'Jazz bass',
            'id_kategori' => 3,
            'harga_beli' => 24000000,
            'harga_jual' => 30000000,
            'kelengkapan' => 'senar, kabel',
            'stok' => '5',
        ]);
        DB::table('tb_produk')->insert([
            'nama_produk' => 'taylor',
            'tipe' => 'acoustik/elektrik',
            'id_kategori' => 1,
            'harga_beli' => 4000000,
            'harga_jual' => 5000000,
            'kelengkapan' => 'senar, kabel',
            'stok' => '5',
        ]);
        DB::table('tb_produk')->insert([
            'nama_produk' => 'yamaha',
            'tipe' => 'PAC 612VIIX',
            'id_kategori' => 2,
            'harga_beli' => 24000000,
            'harga_jual' => 30000000,
            'kelengkapan' => 'senar, kabel',
            'stok' => '5',
        ]);
        DB::table('tb_produk')->insert([
            'nama_produk' => 'Gibson',
            'tipe' => 'telecaster',
            'id_kategori' => 2,
            'harga_beli' => 24000000,
            'harga_jual' => 30000000,
            'kelengkapan' => 'senar, kabel',
            'stok' => '5',
        ]);
        DB::table('tb_produk')->insert([
            'nama_produk' => 'Fender',
            'tipe' => 'startocaster',
            'id_kategori' => 2,
            'harga_beli' => 15000000,
            'harga_jual' => 18000000,
            'kelengkapan' => 'senar, kabel',
            'stok' => '5',
        ]);
        DB::table('tb_produk')->insert([
            'nama_produk' => 'JGS',
            'tipe' => 'bass',
            'id_kategori' => 3,
            'harga_beli' => 24000000,
            'harga_jual' => 30000000,
            'kelengkapan' => 'senar, kabel',
            'stok' => '5',
        ]);
        DB::table('tb_produk')->insert([
            'nama_produk' => 'yamaha',
            'tipe' => 'PAC 612VIIX',
            'id_kategori' => 1,
            'harga_beli' => 24000000,
            'harga_jual' => 30000000,
            'kelengkapan' => 'senar, kabel',
            'stok' => '5',
        ]);
        DB::table('tb_produk')->insert([
            'nama_produk' => 'fender',
            'tipe' => 'PAC 612VIIX',
            'id_kategori' => 1,
            'harga_beli' => 24000000,
            'harga_jual' => 30000000,
            'kelengkapan' => 'senar, kabel',
            'stok' => '5',
        ]);
        DB::table('tb_produk')->insert([
            [
                'nama_produk' => 'Fender',
                'tipe' => 'PAC 612VIIX',
                'id_kategori' => 1,
                'harga_beli' => 24000000,
                'harga_jual' => 30000000,
                'kelengkapan' => 'senar, kabel',
                'stok' => 5,
            ],
            [
                'nama_produk' => 'Gibson',
                'tipe' => 'Les Paul Standard',
                'id_kategori' => 1,
                'harga_beli' => 45000000,
                'harga_jual' => 55000000,
                'kelengkapan' => 'hard case, kabel, strap',
                'stok' => 3,
            ],
            [
                'nama_produk' => 'Ibanez',
                'tipe' => 'RG350DXZ',
                'id_kategori' => 1,
                'harga_beli' => 15000000,
                'harga_jual' => 20000000,
                'kelengkapan' => 'senar, tremolo bar',
                'stok' => 8,
            ],
            [
                'nama_produk' => 'Yamaha',
                'tipe' => 'Pacifica 112V',
                'id_kategori' => 2,
                'harga_beli' => 5000000,
                'harga_jual' => 7500000,
                'kelengkapan' => 'strap, pick',
                'stok' => 10,
            ],
            [
                'nama_produk' => 'Cort',
                'tipe' => 'Earth 70',
                'id_kategori' => 3,
                'harga_beli' => 3000000,
                'harga_jual' => 4500000,
                'kelengkapan' => 'soft case, pick',
                'stok' => 12,
            ],
        ]);

    }
}
