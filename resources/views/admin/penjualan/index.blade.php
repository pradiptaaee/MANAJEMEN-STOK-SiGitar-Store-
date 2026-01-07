@extends('layout.app')
@section('content')

<head>
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css')}}">
</head>

<!-- Success Alert -->
@if (session('success'))
<div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-center shadow-sm" role="alert">
    <i class="fas fa-check-circle mr-3 text-xl"></i>
    <span>{{ session('success') }}</span>
</div>
@endif

<!-- Main Card -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    
    <!-- Header with Search and Add Button -->
    <div class="bg-blue-600 px-6 py-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <!-- Search Form -->
            <form action="" method="GET" class="flex flex-col sm:flex-row gap-2 flex-1">
                <div class="relative flex-1 max-w-md">
                    <input 
                        type="text" 
                        class="w-full px-4 py-2 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent" 
                        name="q" 
                        value="{{ $q }}" 
                        placeholder="Cari transaksi..." 
                    />
                </div>
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-medium px-6 py-2 rounded-lg transition-colors duration-200 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-search"></i>
                    <span>Cari</span>
                </button>
            </form>

            <!-- Add Button -->
            <a href="{{ route('admin.penjualan.create') }}" class="bg-white text-blue-600 hover:bg-gray-50 font-medium px-6 py-2 rounded-lg transition-colors duration-200 flex items-center justify-center gap-2">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah</span>
            </a>
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-100 border-b">
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">No</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Tanggal</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Produk</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Harga</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Jumlah</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Total</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase">User</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @php $no = ($penjualans->currentPage() - 1) * $penjualans->perPage() + 1; @endphp
                @forelse ($penjualans as $penjualan)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $no++ }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ \Carbon\Carbon::parse($penjualan->tanggal)->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $penjualan->nama_produk }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">Rp {{ number_format($penjualan->harga, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $penjualan->jumlah }}</td>
                    <td class="px-4 py-3 text-sm font-semibold text-blue-600">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $penjualan->nama_user }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-center gap-2">
                            <!-- Edit Button -->
                            <a href="{{ route('admin.penjualan.edit', $penjualan) }}" 
                               class="inline-flex items-center px-3 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-medium rounded-md transition-colors duration-200"
                               title="Edit">
                                <i class="fa-solid fa-edit"></i>
                            </a>
                            
                            <!-- Delete Button -->
                            <form action="{{ route('admin.penjualan.destroy', $penjualan) }}" 
                                  method="POST" 
                                  class="inline-block"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="inline-flex items-center px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-md transition-colors duration-200"
                                        title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-3xl mb-2 text-gray-300"></i>
                        <p class="text-sm">Tidak ada data penjualan</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if ($penjualans->hasPages())
    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700">
                Menampilkan 
                <span class="font-medium">{{ $penjualans->firstItem() }}</span>
                sampai
                <span class="font-medium">{{ $penjualans->lastItem() }}</span>
                dari
                <span class="font-medium">{{ $penjualans->total() }}</span>
                transaksi
            </div>
            <div class="flex gap-1">
                {{-- Previous Page Link --}}
                @if ($penjualans->onFirstPage())
                    <span class="px-3 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300 rounded-lg cursor-not-allowed">
                        <i class="fas fa-chevron-left"></i>
                    </span>
                @else
                    <a href="{{ $penjualans->previousPageUrl() }}" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($penjualans->links()->elements as $element)
                    @if (is_string($element))
                        <span class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $penjualans->currentPage())
                                <span class="px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-blue-600 rounded-lg">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($penjualans->hasMorePages())
                    <a href="{{ $penjualans->nextPageUrl() }}" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                @else
                    <span class="px-3 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300 rounded-lg cursor-not-allowed">
                        <i class="fas fa-chevron-right"></i>
                    </span>
                @endif
            </div>
        </div>
    </div>
    @endif
</div>

@endsection