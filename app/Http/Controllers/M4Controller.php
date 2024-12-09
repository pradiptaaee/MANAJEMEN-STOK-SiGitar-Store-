<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class M4Controller extends Controller
{
    function lat1()
    {
        
        $nama = 'Dea Prasiska';
        $alamat = 'Br.Piakan Sibangkaja';
        return view('m4.lat1', compact('nama', 'alamat'));
    }
    function lat2()
    {
        
        $nama = 'Dea Prasiska';
        $nilai = '95';
        return view('m4.lat2', compact('nama', 'nilai'));
    }
    public function lat3()
    {
        $nama = 'Dea Prasiska';
        $hobi = ['Bernyanyi', 'Ngoding', 'Makan', 'Tidur', 'Membaca'];
        $skill = ['PHP', 'CSS', 'HTML', 'Database'];
        return view('m4.lat3', compact('nama', 'hobi', 'skill'));
    }
    function lat4()
    {
        $nama = 'Dea Prasiska';
        $alamat = 'Br.Piakan Sibangkaja';
        return view('m4.lat4', compact('nama', 'alamat'));
    }
    function identitas()
    {
        
        $nama = 'Dea Prasiska';
        $alamat = 'Br.Piakan Sibangkaja';
        return view('m4.identitas', compact('nama', 'alamat'));
    }
    function pendidikan()
    {
        return view('m4.pendidikan');
    }
    function skill()
    {
        $skill = ['PHP', 'CSS', 'HTML', 'Database'];
        return view('m4.skill', compact('nama', 'skill'));
    }

}
