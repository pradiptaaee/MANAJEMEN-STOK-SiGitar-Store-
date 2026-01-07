@extends('layout.app')

@section('content')
<div class="container">
    <!-- <h1>{{$title}}</h1> -->

    <!-- Tampilkan pesan error -->
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class=" form-group">
            <label for="nama_produk">Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" value="{{ $produk->nama_produk }}">
        </div>

        <div class="form-group">
            <label for="tipe">Tipe</label>
            <input type="text" name="tipe" class="form-control" value="{{ $produk->tipe }}">
        </div>

        <div class="form-group">
            <label for="id_kategori">Kategori</label>
            <select name="id_kategori" class="form-control">
                @foreach ($kategori as $kat)
                <option value="{{ $kat->id_kategori }}" {{ $kat->id_kategori == $produk->id_kategori ? 'selected' : '' }}>
                    {{ $kat->nama_kategori }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="harga_beli">Harga Beli</label>
            <input type="number" name="harga_beli" class="form-control" value="{{ $produk->harga_beli }}">
        </div>

        <div class="form-group">
            <label for="harga_jual">Harga Jual</label>
            <input type="number" name="harga_jual" class="form-control" value="{{ $produk->harga_jual }}">
        </div>

        <div class="form-group">
            <label for="kelengkapan">Kelengkapan</label>
            <input type="text" name="kelengkapan" class="form-control" value="{{ $produk->kelengkapan }}">
        </div>

        <div class="form-group">
            <label for="stok">Stok</label>
            <input type="number" name="stok" class="form-control" value="{{ $produk->stok }}">
        </div>

        <label for="gambar">Upload Gambar Baru (Opsional)</label>
        <input type="file" name="gambar" class="form-control" accept="image/*">

        <!-- Menampilkan gambar lama jika ada -->
        @if($produk->gambar)
        <p>Gambar Saat Ini:</p>
        <img src="{{ asset('storage/' . $produk->gambar) }}" alt="Gambar Produk" width="150" max-height="200">
        @else
        <p>Tidak ada gambar tersedia</p>
        @endif

        <button type="submit" class="btn btn-info">Simpan Perubahan</button>
        <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection