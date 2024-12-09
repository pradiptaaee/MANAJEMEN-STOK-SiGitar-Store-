@extends('m4.layout')
@section('content')
    <h2>Skill</h2>
    <p>Berikut skil yang saya miliki:</p>
    <ol>
        @for ($a = 0; $a < count($skill); $a++)
    </ol>
@endsection
