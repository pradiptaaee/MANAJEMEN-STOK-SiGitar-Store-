<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-info mb-3 px-4">
        <div class="container-fluid">
          <a class="navbar-brand" href="#">SiGitar</a>
          <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
              <li class="nav-item">
                <a class="nav-link"  href="">Home</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">User</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{ route('produk.index') }}">Produk</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Password</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="{{ route('user.logout')}}">Logout</a>
              </li>
            </ul>
          </div>
        </div>
      </nav>
      <div class="container">
        <h1>{{ $title }}</h1>
        @yield('content')
      </div>
</body>
</html>