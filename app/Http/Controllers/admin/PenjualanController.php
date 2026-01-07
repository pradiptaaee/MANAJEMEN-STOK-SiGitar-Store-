<?php

namespace App\Http\Controllers\admin; // Tambahkan \Admin

use App\Http\Controllers\Controller;

use App\Models\Penjualan;
use App\Models\produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $title = 'Data Penjualan';
        $q = $request->query('q');
        // $produks = Produk::get();
        $penjualans = Penjualan::where('tanggal', 'like', '%' . $q . '%')
            ->leftJoin('tb_produk', 'tb_produk.id_produk', 'tb_penjualan.id_produk')
            ->leftJoin('tb_user', 'tb_user.id_user', 'tb_penjualan.id_user')
            ->paginate(7)
            ->withQueryString();
        $no = $penjualans->firstItem();
        return view('admin.penjualan.index', compact('title', 'penjualans', 'q', 'no'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Tambah Penjualan';
        $produks = Produk::orderBy('nama_produk')->get();
        return view('admin.penjualan.create', compact('title', 'produks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data
        $validated = $request->validate([
            'tanggal' => 'required',
            'id_produk' => 'required',
            'harga' => 'required',
            'jumlah' => 'required',
            'total' => 'required',
            
        ]);

        // Simpan data ke database
       


        $penjualan = new penjualan($request->all());
        $penjualan->id_user = Auth::id();
        $penjualan->save();
        return redirect()
            ->route('admin.penjualan.index')
            ->with('success', 'Data Berhasil Ditambah!'); // Redirect ke halaman index dengan pesan sukses
    }

    /**
     * Display the specified resource.
     */
    public function show(Penjualan $penjualan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $title = 'Edit Penjualan';
        // $penjualan = Penjualan::all();
        $penjualan = Penjualan::findOrFail($id);
        $produks = Produk::all();

        // Kirim data ke view
        return view('admin.penjualan.edit', compact('title', 'penjualan', 'produks'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Penjualan $penjualan)
    {
        // Validasi input
        $request->validate([
            'tanggal' => 'required',
            'id_produk' => 'required',
            'harga' => 'required',
            'jumlah' => 'required',
            'total' => 'required',
        ]);

        // Cari data produk berdasarkan id
        // $penjualan = Penjualan::findOrFail($id);

        // $penjualan = Penjualan::all();

        // Update data produk
        $penjualan->update($request->all());

        // Redirect dengan pesan sukses
        return redirect()->route('admin.penjualan.index')->with('success', 'Data berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Cari data produk berdasarkan id
        // $penjualan = Penjualan::all();
        $penjualan = Penjualan::findOrFail($id);

        // Hapus data
        $penjualan->delete();

        // Redirect dengan pesan sukses
        return redirect()->route('admin.penjualan.index')->with('success', 'Data berhasil dihapus!');
    }
}
