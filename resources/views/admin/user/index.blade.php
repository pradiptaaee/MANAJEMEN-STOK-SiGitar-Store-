@extends('layout.app')
@section('content')


<div class="container">
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    <!-- <h1>{{$title}}</h1> -->
    <div class="card mb-3">
        <div class="card-header d-flex bg-primary">
            <form action="" class="row row-cols-auto g-1">
                <div class="col">
                    <input type="text" class="form-control" name="q" value="{{ $q }}" placeholder="cari user..." />
                </div>
                <div class="col">
                    <button class="btn btn-success"><i class="fa fa-search"></i> cari</button>
                </div>
            </form>
            <div class="col">
                <a href="{{ route('admin.user.create') }}" class="btn btn-outline-info float-end"><i class="fa fa-plus"></i> tambah</a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover table-bordered table-striped m-0 text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Telpon</th>
                        <th>Level</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <?php $no = 1; ?>
                @foreach ($users as $user)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $user->nama_user}}</td>
                    <td>{{ $user->username}}</td>
                    <td>{{ $user->email}}</td>
                    <td>{{ $user->telpon}}</td>
                    <td>{{ $user->level}}</td>
                    <td> <a href="{{ route('admin.user.edit', $user) }}" class="btn btn-outline-warning"><i class="fa fa-edit"></i></a>
                        <form action="{{ route('admin.user.destroy', $user) }}" method="POST" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>

                    </td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
</div>
@endsection