<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tb_kategori')->insert([
            ['nama_kategori' => 'Gitar Akustik'],
            ['nama_kategori' => 'Gitar Elektrik'],
            ['nama_kategori' => 'Bass'],
            ['nama_kategori' => 'Ukulele'],
        ]);
    }
}
