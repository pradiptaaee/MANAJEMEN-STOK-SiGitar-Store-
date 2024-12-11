@extends('layout.app')
@section('content')
    @auth
        <p>Welcome <b>{{ Auth::user()->nama_user }}</b></p>
    @else 
        <p>Welcome</p>
    @endauth 

    <div class="container">
        
    </div>
@endsection