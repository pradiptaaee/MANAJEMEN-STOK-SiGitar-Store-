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
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('penjualan.update', $penjualan->id_penjualan) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="tanggal">tanggal</label>
            <input type="text" name="tanggal" class="form-control" value="{{ $penjualan->tanggal }}">
        </div>



        <div class="mb-3">
            <label for="id_produk" class="form-label">Produk</label>
            <select name="id_produk" id="id_produk" class="form-select" onchange="hitung()">
                <option value="" disabled selected>Pilih produk</option>
                @foreach ($produks as $produk)
                <option value="{{ $produk->id_produk }}"
                    data-harga="{{ $produk->harga_jual }}"
                    {{ old('id_produk') == $produk->id_produk ? 'selected' : '' }}>
                    {{ $produk->nama_produk }} - {{ $produk->tipe }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="harga">harga</label>
            <input type="text" name="harga" id="harga" class="form-control" value="{{ $penjualan->harga }}" readonly>
        </div>

        <div class="form-group">
            <label for="jumlah">jumlah</label>
            <input type="number" name="jumlah" id="jumlah" class="form-control" value="{{ $penjualan->jumlah }}" onkeyup="hitung()">
        </div>

        <div class="form-group">
            <label for="total">total</label>
            <input type="number" name="total" id="total" class="form-control" value="{{ $penjualan->total }}" readonly>
        </div>


        <div class="mb-3">
            <button type="submit" class="btn btn-info mt-3">Simpan Perubahan</button>
            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary mt-3">Kembali</a>
        </div>
    </form>
</div>

<script>
    function hitung() {
        let harga = $('select[name="id_produk"]').find(':selected').data('harga')
        let jumlah = $('input[name="jumlah"]').val()
        total = parseInt(harga) * parseInt(jumlah)
        $('input[name="harga"]').val(harga);
        $('input[name="total"]').val(total);
    }
</script>
@endsection