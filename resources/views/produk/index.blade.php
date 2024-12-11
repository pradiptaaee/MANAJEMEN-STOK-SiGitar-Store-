@extends('layout.app')
@section('content')
@if (session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif
<div class="card mb-3">
    <div class="card-header d-flex bg-primary">
        <form action="" class="row row-cols-auto g-1">
            <div class="col">
                <input type="text" class="form-control" name="q" value="{{ $q }}" placeholder="cari produk..." />
            </div>
            <div class="col">
                <button class="btn btn-info">cari</button>
            </div>
        </form>
        <div class="col">
            <a href="{{ route('produk.create') }}" class="btn btn-info float-end">tambah</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover table-bordered table-striped m-0">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>Nama</th>
                    <th>Tipe</th>
                    <th>Kategori</th>
                    <th>Beli</th>
                    <th>Jual</th>
                    <th>Kelengkapan</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <?php //$no = 1; 
            ?>
            @foreach ($produks as $produk)
            <tr>
                <td>{{ $no++ }}</td>
                <td>{{ $produk->nama_produk }}</td>
                <td>{{ $produk->tipe }}</td>
                <td>{{ $produk->nama_kategori }}</td>
                <td>{{ $produk->harga_beli }}</td>
                <td>{{ $produk->harga_jual }}</td>
                <td>{{ $produk->kelengkapan }}</td>
                <td>{{ $produk->stok }}</td>
                <td> <a href="{{ route('produk.edit', $produk->id_produk) }}" class="btn btn-warning">Edit</a>|
                    <form action="{{ route('produk.destroy', $produk->id_produk) }}" method="POST" style="display: inline-block;">
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                            Hapus
                        </button>
                    </form>

                </td>
            </tr>
            @endforeach
        </table>
    </div>
    @if ($produks->hasPages())
    <div class="card-footer">
        {{ $produks->links() }}
    </div>
    @endif
</div>
@endsection

