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
<div class="bg-white rounded-xl shadow-md overflow-hidden">
    
    <!-- Header with Search and Add Button -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-4">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <!-- Search Form -->
            <form action="" method="GET" class="flex flex-col sm:flex-row gap-2 flex-1">
                <div class="relative flex-1 max-w-md">
                    <input 
                        type="text" 
                        class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-blue-300 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition-all" 
                        name="q" 
                        value="{{ $q }}" 
                        placeholder="Cari produk..." 
                    />
                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-medium px-6 py-2.5 rounded-lg transition-colors duration-200 flex items-center justify-center gap-2 shadow-md hover:shadow-lg">
                    <i class="fa-solid fa-search"></i>
                    <span>Cari</span>
                </button>
            </form>

            <!-- Add Button -->
            <a href="{{ route('admin.produk.create') }}" class="bg-white text-blue-600 hover:bg-blue-50 font-medium px-6 py-2.5 rounded-lg transition-colors duration-200 flex items-center justify-center gap-2 shadow-md hover:shadow-lg">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Produk</span>
            </a>
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gray-100 border-b border-gray-200">
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">No</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Nama</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Tipe</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Kategori</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Harga Beli</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Harga Jual</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Kelengkapan</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Stok</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Gambar</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse ($produks as $produk)
                <tr class="hover:bg-gray-50 transition-colors duration-150">
                    <td class="px-4 py-4 text-sm text-gray-700">{{ $no++ }}</td>
                    <td class="px-4 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $produk->nama_produk }}</div>
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-700">{{ $produk->tipe }}</td>
                    <td class="px-4 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ $produk->nama_kategori }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-700">
                        <span class="font-medium text-green-600">Rp {{ number_format($produk->harga_beli, 0, ',', '.') }}</span>
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-700">
                        <span class="font-medium text-blue-600">Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}</span>
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-700">{{ $produk->kelengkapan }}</td>
                    <td class="px-4 py-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold {{ $produk->stok > 10 ? 'bg-green-100 text-green-800' : ($produk->stok > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ $produk->stok }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-center">
                        @if($produk->gambar)
                            <img src="{{ asset('storage/' . $produk->gambar) }}" 
                                 alt="Gambar Produk" 
                                 class="h-20 w-20 object-cover rounded-lg shadow-md mx-auto cursor-pointer hover:scale-110 transition-transform duration-200"
                                 onclick="showImageModal('{{ asset('storage/' . $produk->gambar) }}')"
                            />
                        @else
                            <div class="flex items-center justify-center h-20 w-20 bg-gray-100 rounded-lg mx-auto">
                                <i class="fas fa-image text-gray-400 text-2xl"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-4 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <!-- Edit Button -->
                            <a href="{{ route('admin.produk.edit', $produk->id_produk) }}" 
                               class="inline-flex items-center px-3 py-2 bg-yellow-500 hover:bg-yellow-600 text-white text-sm font-medium rounded-lg transition-colors duration-200 shadow-sm hover:shadow-md"
                               title="Edit">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </a>
                            
                            <!-- Delete Button -->
                            <form action="{{ route('admin.produk.destroy', $produk->id_produk) }}" 
                                  method="POST" 
                                  class="inline-block"
                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="inline-flex items-center px-3 py-2 bg-red-500 hover:bg-red-600 text-white text-sm font-medium rounded-lg transition-colors duration-200 shadow-sm hover:shadow-md"
                                        title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="px-4 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-4xl mb-2 text-gray-300"></i>
                        <p class="text-lg font-medium">Tidak ada data produk</p>
                        <p class="text-sm">Silakan tambahkan produk baru</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if ($produks->hasPages())
    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700">
                Menampilkan 
                <span class="font-medium">{{ $produks->firstItem() }}</span>
                sampai
                <span class="font-medium">{{ $produks->lastItem() }}</span>
                dari
                <span class="font-medium">{{ $produks->total() }}</span>
                produk
            </div>
            <div class="flex gap-1">
                {{-- Previous Page Link --}}
                @if ($produks->onFirstPage())
                    <span class="px-3 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300 rounded-lg cursor-not-allowed">
                        <i class="fas fa-chevron-left"></i>
                    </span>
                @else
                    <a href="{{ $produks->previousPageUrl() }}" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($produks->links()->elements as $element)
                    @if (is_string($element))
                        <span class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $produks->currentPage())
                                <span class="px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-blue-600 rounded-lg">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($produks->hasMorePages())
                    <a href="{{ $produks->nextPageUrl() }}" class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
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

<!-- Image Modal -->
<div id="imageModal" class="hidden fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center p-4" onclick="closeImageModal()">
    <div class="relative max-w-4xl max-h-full">
        <button onclick="closeImageModal()" class="absolute -top-10 right-0 text-white hover:text-gray-300 text-3xl font-bold">
            <i class="fas fa-times"></i>
        </button>
        <img id="modalImage" src="" alt="Preview" class="max-w-full max-h-[90vh] rounded-lg shadow-2xl">
    </div>
</div>

<script>
function showImageModal(imageSrc) {
    document.getElementById('imageModal').classList.remove('hidden');
    document.getElementById('modalImage').src = imageSrc;
    document.body.style.overflow = 'hidden';
}

function closeImageModal() {
    document.getElementById('imageModal').classList.add('hidden');
    document.body.style.overflow = 'auto';
}

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeImageModal();
    }
});
</script>

@endsection