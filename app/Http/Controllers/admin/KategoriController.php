<?php

namespace App\Http\Controllers\admin; // Tambahkan \Admin

use App\Http\Controllers\Controller;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $title = 'Data Kategori';
        $q = $request->query('q');
        // $produks = Produk::get();
        $kategoris = Kategori::where('nama_kategori', 'like', '%' . $q . '%')
            // ->leftJoin('tb_kategori', 'tb_kategori.id_kategori', 'tb_produk.id_kategori')
            ->paginate(7)
            ->withQueryString();
        $no = $kategoris->firstItem();
        // $kategoris = Kategori::all();
        return view('admin.kategori.index', compact('title', 'kategoris', 'q', 'no'));
    }

    public function create()
    {
        $title = 'Tambah Kategori';
        
        return view('admin.kategori.create', compact( 'title'));
    }

    public function store(Request $request)
    {
        // Validasi data
        $validated = $request->validate([
            'nama_kategori' => 'required|max:255',
            
        ]);

        // Simpan data ke database
        kategori::create($validated);


        //$kategori = new kategori($request->all());
        // $kategori->save();
        return redirect()
            ->route('admin.kategori.index')
            ->with(['success' => 'data berasil ditambah']); // Redirect ke halaman index dengan pesan sukses


    }

    public function edit($id)
    {
        $title = 'edit kategori';
        // Cari data produk berdasarkan id
        $kategori = kategori::findOrFail($id);

        // Ambil data kategori untuk dropdown
        // $kategori = Kategori::all();

        // Kirim data ke view
        return view('admin.kategori.edit', compact( 'title','kategori'));
    }
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'nama_kategori' => 'required|string|max:255',
            
        ]);

        // Cari data produk berdasarkan id
        $kategori = kategori::findOrFail($id);

        // Update data produk
        $kategori->update($request->all());

        // Redirect dengan pesan sukses
        return redirect()->route('admin.kategori.index')->with('success', 'Data berhasil diperbarui!');
    }


    public function destroy($id)
    {
        // Cari data produk berdasarkan id
        $kategori = kategori::findOrFail($id);

        // Hapus data
        $kategori->delete();

        // Redirect dengan pesan sukses
        return redirect()->route('admin.kategori.index')->with('success', 'Data berhasil dihapus!');
    }
}
