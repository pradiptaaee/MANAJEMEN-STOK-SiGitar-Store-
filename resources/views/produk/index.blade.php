@extends('layout.app')
@section('content')
    <div class="card mb-3">
        <div class="card-header">
            <form action="" class="row row-cols-auto g-1">
                <div class="col">
                    <input type="text" class="form-control" name="q" value="{{ $q }}" placeholder="cari produk..."/>
                </div>
                <div class="col">
                    <button class="btn btn-info">cari</button>
                </div>
            </form>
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
                <?php //$no = 1; ?>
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
                        <td><a href="">Edit </a>| 
                        <a href="">Hapus</a></td>                      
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