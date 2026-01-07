<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tb_penjualan')->insert([
            'tanggal' => '2025-01-01',
            'id_produk' => 1,
            'harga' => 38335000,
            'jumlah' => 1,
            'total' => 38335000,
            'id_user' => 1,
        ]);
        DB::table('tb_penjualan')->insert([
            'tanggal' => '2025-01-05',
            'id_produk' => 2,
            'harga' => 18500000,
            'jumlah' => 2,
            'total' => 37000000,
            'id_user' => 1,
        ]);
        DB::table('tb_penjualan')->insert([
            'tanggal' => '2025-01-10',
            'id_produk' => 3,
            'harga' => 34000000,
            'jumlah' => 2,
            'total' => 68000000,
            'id_user' => 2,
        ]);
        DB::table('tb_penjualan')->insert([
            'tanggal' => '2025-01-12',
            'id_produk' => 4,
            'harga' => 23750000,
            'jumlah' => 2,
            'total' => 47500000,
            'id_user' => 2,
        ]);
        DB::table('tb_penjualan')->insert([
            'tanggal' => '2025-01-25',
            'id_produk' => 1,
            'harga' => 38335000,
            'jumlah' => 1,
            'total' => 39335000,
            'id_user' => 4,
        ]);
        DB::table('tb_penjualan')->insert([
            'tanggal' => '2025-01-30',
            'id_produk' => 2,
            'harga' => 18500000,
            'jumlah' => 1,
            'total' => 18000000,
            'id_user' => 3,
        ]);
        DB::table('tb_penjualan')->insert([
            'tanggal' => '2025-02-05',
            'id_produk' => 4,
            'harga' => 23750000,
            'jumlah' => 1,
            'total' => 23750000,
            'id_user' => 1,
        ]);
        
        
    }
}
