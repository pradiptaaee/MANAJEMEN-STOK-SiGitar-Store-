@extends('layout.app')

@section('content')
<div class="container bg-light p-4 mx-3 rounded shadow">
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

    <form action="{{ route('user.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama_user" class="form-label">Nama user</label>
            <input type="text" name="nama_user" id="nama_user" class="form-control" value="{{ old('nama_user') }}">
        </div>

        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username" class="form-control" value="{{ old('username') }}">
        </div>


        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control" value="{{ old('password') }}">
        </div>

        <div class="mb-3">
            <label for="Telpon" class="form-label">Telpon</label>
            <input type="number" name="telpon" id="Telpon" class="form-control" value="{{ old('telpon') }}">
        </div>

        <div class="mb-3">
            <label for="Email" class="form-label">Email</label>
            <input type="email" name="email" id="Email" class="form-control" value="{{ old('email') }}">
        </div>

        <div class="mb-3">
            <label>Level</label>
            <select name="level" class="form-select">
                <!-- <option value="" disabled selected>Level anda</option> -->
                @foreach($levels as $level)
                @if (old('level') == $level)
                <option value="{{ $level }}" selected> {{$level}}</option>
                @else
                <option value="{{ $level }}"> {{$level}}</option>
                @endif
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('user.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection