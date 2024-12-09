<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{$title}}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</head>
<body class="bg-info">
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-4 mx-auto">
                <form method="POST" action="{{ route('user.login.action')}}">
                    @csrf
                    <div class="card">
                        <div class="card-header">
                            {{ $title }}
                        </div>
                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert" alert-info>
                                    <ul>
                                        @foreach ($errors->all() as $err)
                                            <li>{{ $err }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <div class="mb-3">
                                <input class="form-control" type="text" placeholder="Username" name="username"/>
                            </div>
                            <div class="mb-3">
                                <input class="form-control" type="text" placeholder="Password" name="password"/>
                            </div>
                            <div class="card-footer">
                                <button class="btn btn-primary w-100">Login</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>