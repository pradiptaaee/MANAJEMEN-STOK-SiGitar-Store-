<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('tb_user')->insert([
            'nama_user' => 'Dipta',
            'username' => 'dipta',
            'password' => Hash::make('kingdipta'),
            'telpon' => '0987654321',
            'level' => 'Owner',
            'email' => 'pradipta@gmail.com',
        ]);
        DB::table('tb_user')->insert([
            'nama_user' => 'steven',
            'username' => 'steven',
            'password' => Hash::make('inisteven'),
            'telpon' => '19738637342',
            'level' => 'admin',
            'email' => 'stevenganteng@gmail.com',
        ]);
        DB::table('tb_user')->insert([
            'nama_user' => 'kevin stylo',
            'username' => 'kevin',
            'password' => Hash::make('inikevin'),
            'telpon' => '195678987112',
            'level' => 'member',
            'email' => 'kevinstylo@gmail.com',
        ]);
    }
}
