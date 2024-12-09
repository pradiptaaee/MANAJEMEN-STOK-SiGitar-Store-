<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <p>Halo nama saya <b>{{$nama}}</b></p>
    <p>Hobi saya antara lain:</p>
    <ul>
        @foreach ($hobi as $h)
            <li>{{$h}}</li>
        @endforeach
    </ul>
    <p>Berikut skill yang saya miliki:</p>
    <ol>
        @for ($a = 0; $a < count($skill); $a++)
            <li>{{$skill[$a]}}</li>
        @endfor
    </ol>
</body>
</html>
