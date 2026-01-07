<aside id="sidebar-admin" class="fixed inset-y-0 left-0 w-72 bg-[#ffffff] border-r border-white/5 flex flex-col z-50 font-sans shadow-2xl transition-all duration-300">

    {{-- 1. HEADER: Logo SiGitar --}}
    <div class="h-20 flex items-center justify-center relative overflow-hidden shrink-0 border-b border-gray/5">
        {{-- Ambient Glow Background --}}
        <div class="absolute top-0 w-full h-full bg-gradient-to-b from-blue-900/20 to-transparent blur-3xl pointer-events-none"></div>

        {{-- Container Logo SiGitar --}}
        <div class="relative z-10 w-48 px-4 flex items-center gap-3 opacity-90 hover:opacity-100 transition-opacity duration-300">
            <img src="{{ asset('asset/logoSiGitar2.png') }}" class="w-10 h-auto drop-shadow-[0_0_8px_rgba(59,130,246,0.5)]" alt="Logo">
            <div class="flex flex-col">
                <span class="text-gray-900 font-bold text-xl tracking-wider leading-none">SiGitar</span>
                <span class="text-[10px] text-blue-400 font-bold tracking-[0.2em] uppercase">Store</span>
            </div>
        </div>
    </div>

    {{-- 2. NAVIGATION --}}
    <nav class="flex-1 overflow-y-auto px-4 py-4 space-y-2 no-scrollbar">


        {{-- Dashboard --}}
        <a href="{{ route('admin.dashboard') }}"
           class="no-underline group flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all duration-300 
                  {{ request()->routeIs('admin.dashboard') 
                     ? 'bg-blue-500/10 text-blue-400 border-blue-500/20 shadow-[inset_0_1px_0_0_rgba(255,255,255,0.05)]' 
                     : 'text-gray-500 hover:text-blue-400 hover:bg-white/5' }}">
            <i class="fa fa-house text-lg {{ request()->routeIs('admin.dashboard') ? 'text-blue-400' : 'group-hover:text-blue-400 transition-colors' }}"></i>
            <span class="text-sm font-medium tracking-wide">Dashboard</span>
        </a>

        {{-- SECTION: MANAJEMEN STOK --}}
        <div class="px-4 mt-8 mb-2">
            <span class="text-[10px] uppercase tracking-[0.15em] text-gray-600 font-bold">Inventaris</span>
        </div>

        {{-- Produk --}}
        <a href="{{ route('admin.produk.index') }}"
           class="no-underline group flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all duration-300 
                  {{ request()->routeIs('admin.produk.*') 
                     ? 'bg-blue-500/10 text-blue-400 border-blue-500/20' 
                     : 'text-gray-500 hover:text-blue-400 hover:bg-white/5' }}">
            <i class="fa fa-box-open text-lg {{ request()->routeIs('admin.produk.*') ? 'text-blue-400' : 'group-hover:text-blue-400 transition-colors' }}"></i>
            <span class="text-sm font-medium tracking-wide">Data Produk</span>
        </a>

        {{-- Kategori --}}
        <a href="{{ route('admin.kategori.index') }}"
           class="no-underline group flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all duration-300 
                  {{ request()->routeIs('admin.kategori.*') 
                     ? 'bg-blue-500/10  text-blue-400 border-blue-500/20' 
                     : 'text-gray-500 hover:text-blue-400 hover:bg-white/5' }}">
            <i class="fa fa-layer-group text-lg {{ request()->routeIs('admin.kategori.*') ? 'text-blue-400' : 'group-hover:text-blue-400 transition-colors' }}"></i>
            <span class="text-sm font-medium tracking-wide">Kategori</span>
        </a>

        {{-- SECTION: TRANSAKSI --}}
        <div class="px-4 mt-8 mb-2">
            <span class="text-[10px] uppercase tracking-[0.15em] text-gray-600 font-bold">Laporan</span>
        </div>

        {{-- Penjualan --}}
        <a href="{{ route('admin.penjualan.index') }}"
           class="no-underline group flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all duration-300 
                  {{ request()->routeIs('admin.penjualan.*') 
                     ? 'bg-blue-500/10 text-blue-400 border-blue-500/20' 
                     : 'text-gray-500 hover:text-blue-400 hover:bg-white/5' }}">
            <i class="fa fa-sack-dollar text-lg {{ request()->routeIs('admin.penjualan.*') ? 'text-blue-400' : 'group-hover:text-blue-400 transition-colors' }}"></i>
            <span class="text-sm font-medium tracking-wide">Data Penjualan</span>
        </a>

        {{-- User Management --}}
        <a href="{{ route('admin.user.index') }}"
           class="no-underline group flex items-center gap-3 px-4 py-3.5 rounded-xl transition-all duration-300 
                  {{ request()->routeIs('admin.user.*') 
                     ? 'bg-blue-500/10 text-blue-400 border-blue-500/20' 
                     : 'text-gray-500 hover:text-blue hover:bg-white/5' }}">
            <i class="fa fa-user-circle text-lg {{ request()->routeIs('admin.user.*') ? 'text-blue-400' : 'group-hover:text-blue-400 transition-colors' }}"></i>
            <span class="text-sm font-medium tracking-wide">Manajemen User</span>
        </a>

    </nav>

    {{-- 3. FOOTER: Profile --}}
    <div class="p-4 mx-4 mb-4 shrink-0">
        <div class="bg-gradient-to-r from-gray-100 to-white rounded-2xl p-3 border border-white/5 shadow-2xl relative overflow-hidden group">
            
            <div class="absolute -right-6 -top-6 w-20 h-20 bg-blue-500/10 blur-[40px] group-hover:bg-blue-500/20 transition-all duration-500"></div>

            <div class="flex items-center justify-between relative z-10">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-blue-400 flex items-center justify-center text-gray-600 font-bold shadow-lg ring-2 ring-blue-500/20">
                        {{ substr(Auth::user()->nama_user ?? 'A', 0, 1) }}
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-bold text-gray-800 tracking-wide truncate w-24">
                            {{ Auth::user()->nama_user ?? 'Admin' }}
                        </span>
                        <span class="text-[10px] text-blue-400 uppercase font-semibold italic">Online</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-8 h-8 flex items-center justify-center rounded-lg bg-white/5 hover:bg-red-500/20 hover:text-red-400 text-gray-400 transition-all duration-300" title="Keluar">
                        <i class="fa fa-right-from-bracket text-xl"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</aside>

<style>
    /* Hilangkan scrollbar tapi tetap bisa scroll */
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>