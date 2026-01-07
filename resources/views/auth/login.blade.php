<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title }}</title>
    
    @vite('resources/css/app.css')
    
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
    <link rel="icon" type="image/png" href="{{ asset('asset/logoSiGitar2.png') }}">
</head>

<body class="bg-[#fbfbff] min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        
        <div class="bg-[#ffffff] p-8 rounded-2xl shadow-2xl border border-white/10">
            <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-black tracking-tight">{{ $title }}</h1>
            <p class="text-gray-400 mt-2">Silakan masuk ke akun Anda</p>
        </div>

            <form method="POST" action="{{ route('login.action') }}">
                @csrf

                @if ($errors->any())
                <div class="mb-6 p-4 bg-red-500/10 border border-red-500/50 rounded-lg">
                    <ul class="text-red-400 text-sm list-disc list-inside">
                        @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="mb-5">
                    <label class="block text-gray-500 text-sm font-medium mb-2">Username</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                            <i class="fa fa-user"></i>
                        </span>
                        <input type="text" name="username" placeholder="Masukkan username"
                            class="w-full pl-10 pr-4 py-3 bg-[#ffffff] border border-gray-700 rounded-xl text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                            required>
                    </div>
                </div>

                <div class="mb-5">
                    <label class="block text-gray-500 text-sm font-medium mb-2">Password</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-500">
                            <i class="fa fa-lock"></i>
                        </span>
                        <input type="password" id="password" name="password" placeholder="••••••••"
                            class="w-full pl-10 pr-12 py-3 bg-[#ffffff] border border-gray-700 rounded-xl text-gray-600 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                            required>
                        <button type="button" id="togglePassword" 
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-white transition-colors">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center mb-6">
                    <input type="checkbox" id="remember" name="remember" 
                        class="w-4 h-4 text-blue-600 bg-[#0d1031] border-gray-700 rounded focus:ring-blue-500">
                    <label for="remember" class="ml-2 text-sm text-gray-400">Ingat saya</label>
                </div>

                <button type="submit" 
                    class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg shadow-blue-900/20 transform transition-all active:scale-[0.98]">
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-8 text-center">
                <a href="#" class="text-sm text-gray-500 hover:text-blue-400 transition-colors">
                    <i class="fa fa-arrow-left mr-2"></i>Kembali ke SiGitar Store
                </a>
            </div>
        </div>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordField = document.getElementById('password');

        togglePassword.addEventListener('click', function() {
            const isPassword = passwordField.getAttribute('type') === 'password';
            passwordField.setAttribute('type', isPassword ? 'text' : 'password');
            
            const icon = this.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
    </script>
</body>
</html>