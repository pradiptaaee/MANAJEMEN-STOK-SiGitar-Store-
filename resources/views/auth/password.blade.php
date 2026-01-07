@extends('layout.app')
@section('content')

<head>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
</head>

<div class="container d-flex justify-content-center">
    <!-- Pesan Error Validasi -->

    <div class="row bg-light p-4 mt-3 rounded shadow" style="width:500px;">
        <h4 class="text-center mb-4 text-info">Ubah Password</h4>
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
        <form action="{{ route('user.password.action') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="nama_produk" class="form-label">Password lama</label>
                <input type="password" name="pass1" class="form-control">
            </div>
            <div class="mb-3">
                <label for="nama_produk" class="form-label">Password baru</label>
                <input type="password" name="pass2" class="form-control">
            </div>
            <div class="mb-3">
                <label for="nama_produk" class="form-label">confirm Password baru</label>
                <input type="password" name="pass3" class="form-control">
            </div>
            <div class="mb-3">
                <button type="submit" class="btn btn-info">Ubah password</button>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-danger">Kembali</a>
            </div>

        </form>

    </div>
</div>
@endsection