<?php

namespace App\Http\Controllers\admin; // Tambahkan \Admin

use App\Http\Controllers\Controller;

use App\Models\Kategori;
use App\Models\produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
        return view('admin.produk.index', compact('title', 'produks', 'q', 'no'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = 'Tambah Produk';
        $kategori = Kategori::all();
        return view('admin.produk.create', compact('kategori', 'title'));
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
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Proses upload gambar jika ada
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('produk_images', 'public');
            $validated['gambar'] = $gambarPath;
        }
        // Simpan data ke database
        Produk::create($validated);


        $produk = new produk($request->all());
    
        return redirect()
        ->route('admin.produk.index')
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
        return view('admin.produk.edit', compact('title', 'produk', 'kategori'));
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
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png'
        ]);

        // Cari data produk berdasarkan id
        $produk = Produk::findOrFail($id);

        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('produk', 'public');
            $produk->gambar = $gambarPath;
        }

        // Update data produk
        // $produk->update($request->all());
        $produk->nama_produk = $request->nama_produk;
        $produk->save();

        // Redirect dengan pesan sukses
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui!');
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
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus!');
    }
}
