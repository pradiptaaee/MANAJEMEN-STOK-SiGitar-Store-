@extends('layout.app')
@section('content')

<head>
    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
</head>

<!-- Success Alert -->
@if (session('success'))
<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-center shadow-sm animate-fade-in" role="alert">
    <i class="fas fa-check-circle mr-3 text-xl"></i>
    <span>{{ session('success') }}</span>
</div>
@endif

<!-- Header Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-transform duration-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm font-medium mb-1">Total Kategori</p>
                <h3 class="text-3xl font-bold">{{ $kategoris->total() }}</h3>
            </div>
            <div class="bg-white/20 rounded-full p-4">
                <i class="fas fa-layer-group text-3xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-transform duration-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-purple-100 text-sm font-medium mb-1">Kategori Aktif</p>
                <h3 class="text-3xl font-bold">{{ $kategoris->count() }}</h3>
            </div>
            <div class="bg-white/20 rounded-full p-4">
                <i class="fas fa-tags text-3xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-transform duration-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm font-medium mb-1">Halaman</p>
                <h3 class="text-3xl font-bold">{{ $kategoris->currentPage() }}/{{ $kategoris->lastPage() }}</h3>
            </div>
            <div class="bg-white/20 rounded-full p-4">
                <i class="fas fa-file-alt text-3xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Card -->
<div class="bg-white rounded-xl shadow-xl overflow-hidden">
    
    <!-- Header with Search and Add Button -->
    <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 px-6 py-5">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-white mb-1">Manajemen Kategori</h2>
                <p class="text-indigo-100 text-sm">Kelola semua kategori produk Anda</p>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
                <!-- Search Form -->
                <form action="" method="GET" class="flex gap-2">
                    <div class="relative">
                        <input 
                            type="text" 
                            class="w-full sm:w-64 pl-10 pr-4 py-2.5 rounded-lg border-2 border-white/20 bg-white/10 text-white placeholder-white/60 focus:outline-none focus:ring-2 focus:ring-white focus:border-transparent transition-all backdrop-blur-sm" 
                            name="q" 
                            value="{{ $q }}" 
                            placeholder="Cari kategori..." 
                        />
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-white/60"></i>
                    </div>
                    <button type="submit" class="bg-white text-indigo-600 hover:bg-indigo-50 font-medium px-6 py-2.5 rounded-lg transition-all duration-200 shadow-md hover:shadow-lg">
                        <i class="fa-solid fa-search mr-2"></i>
                        Cari
                    </button>
                </form>

                <!-- Add Button -->
                <a href="{{ route('admin.kategori.create') }}" class="bg-green-500 hover:bg-green-600 text-white font-medium px-6 py-2.5 rounded-lg transition-all duration-200 flex items-center justify-center gap-2 shadow-md hover:shadow-lg">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tambah Kategori</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Grid View for Categories -->
    <div class="p-6">
        @if($kategoris->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 mb-6">
            @php $no = ($kategoris->currentPage() - 1) * $kategoris->perPage() + 1; @endphp
            @foreach ($kategoris as $kategori)
            <div class="group relative bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl p-6 border-2 border-gray-200 hover:border-indigo-400 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                <!-- Number Badge -->
                <div class="absolute top-4 right-4 bg-indigo-600 text-white text-xs font-bold rounded-full h-8 w-8 flex items-center justify-center shadow-lg">
                    {{ $no++ }}
                </div>

                <!-- Icon -->
                <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full h-16 w-16 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                    <i class="fas fa-tag text-white text-2xl"></i>
                </div>

                <!-- Category Name -->
                <h3 class="text-lg font-bold text-gray-800 mb-4 group-hover:text-indigo-600 transition-colors">
                    {{ $kategori->nama_kategori }}
                </h3>

                <!-- Action Buttons -->
                <div class="flex gap-2">
                    <a href="{{ route('admin.kategori.edit', $kategori->id_kategori) }}" 
                       class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-medium py-2.5 rounded-lg transition-all duration-200 flex items-center justify-center gap-2 shadow-sm hover:shadow-md"
                       title="Edit Kategori">
                        <i class="fa-solid fa-edit"></i>
                        <span class="text-sm">Edit</span>
                    </a>
                    
                    <form action="{{ route('admin.kategori.destroy', $kategori->id_kategori) }}" 
                          method="POST" 
                          class="flex-1"
                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori {{ $kategori->nama_kategori }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full bg-red-500 hover:bg-red-600 text-white font-medium py-2.5 rounded-lg transition-all duration-200 flex items-center justify-center gap-2 shadow-sm hover:shadow-md"
                                title="Hapus Kategori">
                            <i class="fa-solid fa-trash"></i>
                            <span class="text-sm">Hapus</span>
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Table View (Alternative) -->
        <div class="mt-8">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-list text-indigo-600"></i>
                    Daftar Lengkap Kategori
                </h3>
            </div>
            
            <div class="overflow-x-auto rounded-lg border border-gray-200">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
                            <th class="px-6 py-4 text-left text-sm font-semibold uppercase tracking-wider">No</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold uppercase tracking-wider">Nama Kategori</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @php $no = ($kategoris->currentPage() - 1) * $kategoris->perPage() + 1; @endphp
                        @foreach ($kategoris as $kategori)
                        <tr class="hover:bg-indigo-50 transition-colors duration-150">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                <div class="flex items-center">
                                    <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-xs font-bold">
                                        {{ $no++ }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg h-10 w-10 flex items-center justify-center shadow-sm">
                                        <i class="fas fa-tag text-white"></i>
                                    </div>
                                    <span class="text-sm font-semibold text-gray-900">{{ $kategori->nama_kategori }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.kategori.edit', $kategori->id_kategori) }}" 
                                       class="inline-flex items-center px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-medium rounded-lg transition-colors duration-200 shadow-sm hover:shadow-md"
                                       title="Edit">
                                        <i class="fa-solid fa-edit mr-1"></i>
                                        Edit
                                    </a>
                                    
                                    <form action="{{ route('admin.kategori.destroy', $kategori->id_kategori) }}" 
                                          method="POST" 
                                          class="inline-block"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori {{ $kategori->nama_kategori }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="inline-flex items-center px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-lg transition-colors duration-200 shadow-sm hover:shadow-md"
                                                title="Hapus">
                                            <i class="fa-solid fa-trash mr-1"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @else
        <!-- Empty State -->
        <div class="text-center py-16">
            <div class="inline-flex items-center justify-center w-24 h-24 bg-gray-100 rounded-full mb-4">
                <i class="fas fa-inbox text-4xl text-gray-400"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Kategori</h3>
            <p class="text-gray-600 mb-6">Mulai tambahkan kategori untuk mengelola produk Anda</p>
            <a href="{{ route('admin.kategori.create') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium px-6 py-3 rounded-lg transition-colors duration-200 shadow-lg hover:shadow-xl">
                <i class="fa-solid fa-plus"></i>
                Tambah Kategori Pertama
            </a>
        </div>
        @endif
    </div>

    <!-- Pagination -->
    @if ($kategoris->hasPages())
    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="text-sm text-gray-700">
                Menampilkan 
                <span class="font-semibold text-indigo-600">{{ $kategoris->firstItem() }}</span>
                sampai
                <span class="font-semibold text-indigo-600">{{ $kategoris->lastItem() }}</span>
                dari
                <span class="font-semibold text-indigo-600">{{ $kategoris->total() }}</span>
                kategori
            </div>
            <div class="flex gap-1">
                {{-- Previous Page Link --}}
                @if ($kategoris->onFirstPage())
                    <span class="px-4 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300 rounded-lg cursor-not-allowed">
                        <i class="fas fa-chevron-left"></i>
                    </span>
                @else
                    <a href="{{ $kategoris->previousPageUrl() }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-300 transition-all">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($kategoris->links()->elements as $element)
                    @if (is_string($element))
                        <span class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $kategoris->currentPage())
                                <span class="px-4 py-2 text-sm font-medium text-white bg-indigo-600 border border-indigo-600 rounded-lg shadow-md">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-300 transition-all">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($kategoris->hasMorePages())
                    <a href="{{ $kategoris->nextPageUrl() }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 hover:border-indigo-300 transition-all">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                @else
                    <span class="px-4 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300 rounded-lg cursor-not-allowed">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>

<style>
@keyframes fade-in {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in {
    animation: fade-in 0.3s ease-out;
}
</style>

@endsection