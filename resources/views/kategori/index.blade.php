@extends('layout.app')
@section('content')
@if (session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif
<div class="card mb-3">
    <form action="" class="row row-cols-auto g-1 p-4">
        <div class="col">
            <input type="text" class="form-control" name="q" value="{{ $q }}" placeholder="cari produk..." />
        </div>
        <div class="col">
            <button class="btn btn-info">cari</button>
        </div>
        <div class="col">
            <a href="{{ route('kategori.create') }}" class="btn btn-info float-end">tambah</a>
        </div>
    </form>
    <div class="table-responsive">
        <table class="table table-hover table-bordered table-striped m-0">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>Nama</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <?php $no = 1;
            ?>
            @foreach ($kategoris as $kategori)
            <tr>
                <td>{{ $no++ }}</td>
                <td>{{ $kategori->nama_kategori }}</td>
                <td> <a href="{{ route('kategori.edit', $kategori->id_kategori) }}" class="btn btn-warning">Ubah</a>
                    <form action="{{ route('kategori.destroy', $kategori->id_kategori) }}" method="POST" style="display: inline-block;">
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
    @if ($kategoris->hasPages())
    <div class="card-footer">
        {{ $kategoris->links() }}
    </div>
    @endif
</div>
@endsection