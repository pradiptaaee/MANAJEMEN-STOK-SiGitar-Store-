@extends('layout.app')
@section('content')
    @auth
        <div class="container bg-info">          
            <p>Welcome <b>{{ Auth::user()->nama_user }}</b></p>
        </div>
    @else 
        <p>Welcome</p>
    @endauth 

    <div class="container">
        <div class="col bg-danger">
            <h1>ini kontainer</h1>
        </div>
    </div>
@endsection