<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class M5Controller extends Controller
{
    function lat1(Request $request)
    {
        return $request->all();
    }
    public function lat2()
    {
        return view('m5.lat2');
    }
    function lat2_action(Request $request)
    {
        $request->validate([
            'nama' => 'required|min:5',
            'nilai' => 'required|numeric',
        ]);
        
        $nama = $request->input('nama');
        $nilai = $request->input('nilai');
        if ($nilai >= 60)
            $ket = 'Lulus';
        else
            $ket = 'Ulang';
        return view('m5.lat2_hasil', compact('nama', 'nilai', 'ket'));
    }
}
