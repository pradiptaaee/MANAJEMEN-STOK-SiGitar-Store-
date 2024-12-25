<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>SiGitar Store</title>
  <link rel="stylesheet" href="{{ asset('css/layout.css')}}">
  <link rel="icon" type="image/png" href="../asset/logoSiGitar2.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</head>

<body>
  <nav class="navbar navbar-expand-lg mb-3  ">
    <div class="container-fluid">
      <div class="logo">
        <img src="../asset/logoSiGitar2.png" alt="" class="logoimg">
        <a class="navbar-brand fw-bold text-info fs-4" href="#">SiGitar</a>
      </div>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link text-info " href="{{ route('home') }}">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-info" href="{{ route('user.index') }}">User</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-info" href="{{ route('produk.index') }}">Produk</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-info" href="{{ route('kategori.index') }}">Kategori</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-info" href="#">Password</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-info" href="{{ route('user.logout')}}">Logout</a>
          </li>
        </ul>
      </div>
    </div>
    <div class="">
      <img src="asset/ce.jpeg" alt="foto" class="profil" style="width: 50px; height:50px;">
    </div>
  </nav>

  <div class="container">
    <h1>
      {{ $title }}
    </h1>
    @yield('content')
  </div>
</body>

</html>