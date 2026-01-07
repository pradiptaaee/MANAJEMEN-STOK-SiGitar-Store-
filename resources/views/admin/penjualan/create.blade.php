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
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('penjualan.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}">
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


        <div class="mb-3">
            <label for="harga" class="form-label">Harga</label>
            <input type="text" name="harga" id="harga" class="form-control" value="{{ old('harga') }}" readonly>
        </div>

        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah</label>
            <input type="text" name="jumlah" id="jumlah" class="form-control" value="{{ old('jumlah') }}" onkeyup="hitung()">
        </div>

        <div class="mb-3">
            <label for="total" class="form-label">Total</label>
            <input type="text" name="total" id="total" class="form-control" value="{{ 'total' }}" readonly>
        </div>


        <div class="mb-3">

            <button type="submit" class="btn btn-info">Simpan</button>
            <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Batal</a>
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