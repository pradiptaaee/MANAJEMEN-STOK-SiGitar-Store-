<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'SiGitar Store' }} || Store</title>
    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('css/layout.css')}}"> --}}
    <link rel="icon" type="image/png" href="asset/logoSiGitar2.png">
    <link href="https://bootswatch.com/5/flatly/bootstrap.min.css" rel="stylesheet">

    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script> --}}
    <!-- jquery -->
    {{-- <script src="{{ asset('js/jquery-3.7.1.min.js')}}"></script> --}}

    <!-- select2 -->
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" /> --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.full.min.js"></script>
    <script>
        $(function() {
            $('select').select2({
                theme: 'bootstrap-5'
            });
        });
    </script>
    <!-- select2 end -->
</head>

<body class="bg-gray-50">
    <div class="flex h-screen overflow-hidden">
        
            @include('partials.sidebar')
        

        <div class="flex-1 flex flex-col h-full overflow-hidden">

            <main class="flex-1 ml-80 overflow-y-auto p-6 scroll-smooth ">
                <div class="max-w-7xl mx-auto h-screen mb-10">
                    <h1 class="text-3xl font-bold text-gray-800 mb-6">{{ $title }}</h1>

                    @yield('content')
                </div>

                <footer class="bg-white border-t border-gray-200 py-4 mt-10">
                    <div class="max-w-7xl mx-auto px-6 text-center text-gray-600">
                        &copy; 2026, SiGitar Store by Adianta Enterprise.
                    </div>
                </footer>
            </main>

        </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-30 lg:hidden hidden"></div>

    <script>
        // Toggle sidebar on mobile
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
                sidebarOverlay.classList.toggle('hidden');
            });
        }

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
                sidebarOverlay.classList.add('hidden');
            });
        }

        // Dropdown toggle
        const dropdownButton = document.getElementById('dropdownButton');
        const dropdownMenu = document.getElementById('dropdownMenu');

        if (dropdownButton) {
            dropdownButton.addEventListener('click', () => {
                dropdownMenu.classList.toggle('hidden');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', (e) => {
                if (!dropdownButton.contains(e.target) && !dropdownMenu.contains(e.target)) {
                    dropdownMenu.classList.add('hidden');
                }
            });
        }
    </script>
</body>

</html>
