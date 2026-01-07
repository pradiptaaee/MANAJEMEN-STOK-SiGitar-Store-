@extends('layout.app')

@section('content')
<div class="container">
    <!-- Pesan Error Validasi -->
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class=" mb-3">
            <label for="nama_produk" class="form-label">Nama Produk</label>
            <input type="text" name="nama_produk" id="nama_produk" class="form-control" value="{{ old('nama_produk') }}">
        </div>

        <div class="mb-3">
            <label for="tipe" class="form-label">Tipe</label>
            <input type="text" name="tipe" id="tipe" class="form-control" value="{{ old('tipe') }}">
        </div>

        <div class="mb-3">
            <label for="id_kategori" class="form-label">Kategori</label>
            <select name="id_kategori" id="id_kategori" class="form-select">
                <option value="" disabled selected>Pilih Kategori</option>
                @foreach($kategori as $k)
                <option value="{{ $k->id_kategori }}" {{ old('id_kategori') == $k->id_kategori ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="harga_beli" class="form-label">Harga Beli</label>
            <input type="number" name="harga_beli" id="harga_beli" class="form-control" value="{{ old('harga_beli') }}">
        </div>

        <div class="mb-3">
            <label for="harga_jual" class="form-label">Harga Jual</label>
            <input type="number" name="harga_jual" id="harga_jual" class="form-control" value="{{ old('harga_jual') }}">
        </div>

        <div class="mb-3">
            <label for="kelengkapan" class="form-label">Kelengkapan</label>
            <input type="text" name="kelengkapan" id="kelengkapan" class="form-control" value="{{ old('kelengkapan') }}">
        </div>

        <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" name="stok" id="stok" class="form-control" value="{{ old('stok') }}">
        </div>

        <div class="mb-3">
            <label for="gambar" class="form-label">Upload Gambar Produk</label>
            <input type="file" name="gambar" class="form-control" accept="image/*" value="{{ old('gambar') }}">
        </div>

        <button type="submit" class="btn btn-info">Simpan</button>
        <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection