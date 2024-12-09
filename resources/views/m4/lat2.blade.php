<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    Hallo nama saya <b>{{$nama}}</b>,
    saya mendapatkan nilai <b>{{$nilai}}</b>
    @if ($nilai <=20)
        (E)
    @elseif ($nilai <= 40)
        (D)
    @elseif ($nilai <= 60)
        (C)
    @elseif ($nilai <=80)
        (B)
    @else
        (A)
    @endif
</body>
</html>
