@extends('layout.app')

@section('content')
<div class="container">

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

    <form action="{{ route('user.update', $user) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nama_user">Nama</label>
            <input type="text" name="nama_user" class="form-control" value="{{ old('nama_user',$user->nama_user) }}">
        </div>
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" name="username" class="form-control" value="{{old('username',  $user->username )}}">
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" class="form-control">
            <p class="form-text">kosongkan jika tak ingin mengubah password!</p>
        </div>
        <div class="form-group">
            <label for="telpon">Telpon</label>
            <input type="text" name="telpon" class="form-control" value="{{old('telpon',  $user->telpon )}}">
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="text" name="email" class="form-control" value="{{old('email',  $user->email )}}">
        </div>
        <div class="mb-3">
            <label>Level</label>
            <select name="level" class="form-select" value="{{old('level',  $user->level )}}">
                <!-- <option value="" disabled selected>Level anda</option> -->
                @foreach($levels as $level)
                @if (old('level') == $level)
                <option value=" {{ $level }}" selected> {{$level}}</option>
                @else
                <option value="{{ $level }}"> {{$level}}</option>
                @endif
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-info">Simpan Perubahan</button>
        <a href="{{ route('user.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection