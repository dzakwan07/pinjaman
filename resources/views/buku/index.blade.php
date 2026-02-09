@extends('layouts.app')

@section('title', 'Data Buku')
@section('header', 'Data Buku')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">
    <!-- Header Section -->
    <div class="mb-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Jelajahi Buku</h1>
                <p class="text-gray-600 text-sm mt-1">Temukan dan pinjam buku favorit Anda</p>
            </div>

        </div>
    </div>

    <!-- Search & Filter Section -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" action="{{ route('buku.index') }}" class="flex flex-col md:flex-row gap-4">
            <input type="text" name="search" placeholder="Cari judul atau penulis..." value="{{ request('search') }}" class="flex-1 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            
            <select name="status" class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Status</option>
                <option value="tersedia" {{ request('status') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="habis" {{ request('status') === 'habis' ? 'selected' : '' }}>Habis</option>
            </select>
            
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold">Cari</button>
            
            @if(request('search') || request('status'))
                <a href="{{ route('buku.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-lg font-semibold text-center">Reset</a>
            @endif
        </form>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Books Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($buku as $b)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition transform hover:-translate-y-1">
                <!-- Book Cover Placeholder -->
                <div class="w-full h-48 bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-white opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2" />
                    </svg>
                </div>

                <!-- Book Info -->
                <div class="p-4">
                    <h3 class="text-lg font-bold text-gray-800 mb-1 truncate">{{ $b->judul }}</h3>
                    <p class="text-sm text-gray-600 mb-2">{{ $b->penulis }}</p>
                    <p class="text-xs text-gray-500 mb-3">{{ $b->penerbit }} • {{ $b->tahun }}</p>
                    
                    <!-- Stock Status -->
                    <div class="mb-3 pb-3 border-b border-gray-200">
                        @if($b->stok > 0)
                            <span class="inline-block px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full">Tersedia ({{ $b->stok }})</span>
                        @else
                            <span class="inline-block px-3 py-1 bg-red-100 text-red-700 text-xs font-semibold rounded-full">Habis</span>
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div class="px-4 py-3 bg-gray-50">
                    @if($b->stok > 0)
                        <a href="{{ route('pinjaman.create') }}?buku_id={{ $b->id }}" class="block w-full bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded font-semibold text-center transition">
                            Pinjam Buku
                        </a>
                    @else
                        <button class="block w-full bg-gray-300 text-gray-600 px-3 py-2 rounded font-semibold text-center cursor-not-allowed" disabled>
                            Tidak Tersedia
                        </button>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2" />
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Buku Tidak Ditemukan</h3>
                    <p class="text-gray-600 mb-6">Coba ubah filter atau pencarian Anda</p>
                    <a href="{{ route('buku.index') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold">
                        Lihat Semua Buku
                    </a>
                </div>
            </div>
        @endforelse
    </div>

</div>
@endsection
