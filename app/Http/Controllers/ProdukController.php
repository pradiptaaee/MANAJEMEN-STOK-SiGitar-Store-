<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $title = 'Data Produk';
        $q = $request->query('q');
        // $produks = Produk::get();
        $produks = Produk::where('nama_produk', 'like', '%'. $q . '%')
            ->leftJoin('tb_kategori', 'tb_kategori.id_kategori', 'tb_produk.id_kategori')
            ->paginate(7)
            ->withQueryString();
        $no = $produks->firstItem();
        return view('produk.index', compact('title', 'produks', 'q', 'no'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Tambah Produk';
        $kategori = Kategori::all();
        return view('produk.create', compact('kategori', 'title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data
        $validated = $request->validate([
            'nama_produk' => 'required|max:255',
            'tipe' => 'required|max:255',
            'id_kategori' => 'required|exists:tb_kategori,id_kategori',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'kelengkapan' => 'required|max:255',
            'stok' => 'required|numeric',
        ]);

        // Simpan data ke database
        Produk::create($validated);


        $produk = new produk($request->all());
        $produk->save();
        return redirect()
        ->route('produk.index')
        ->with(['message' => 'data berasil ditambah']); // Redirect ke halaman index dengan pesan sukses

       
    }

    /**
     * Display the specified resource.
     */
    public function show(produk $produk)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $title = 'Edit Produk';
        // Cari data produk berdasarkan id
        $produk = Produk::findOrFail($id);

        // Ambil data kategori untuk dropdown
        $kategori = Kategori::all();

        // Kirim data ke view
        return view('produk.edit', compact('title', 'produk', 'kategori'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'tipe' => 'required|string|max:255',
            'id_kategori' => 'required|integer',
            'harga_beli' => 'required|integer',
            'harga_jual' => 'required|integer',
            'kelengkapan' => 'required|string',
            'stok' => 'required|integer',
        ]);

        // Cari data produk berdasarkan id
        $produk = Produk::findOrFail($id);

        // Update data produk
        $produk->update($request->all());

        // Redirect dengan pesan sukses
        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        // Cari data produk berdasarkan id
        $produk = Produk::findOrFail($id);

        // Hapus data
        $produk->delete();

        // Redirect dengan pesan sukses
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus!');
    }
}
