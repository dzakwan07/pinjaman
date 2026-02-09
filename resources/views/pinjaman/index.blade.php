@extends('layouts.app')

@section('title', 'Data Pinjaman')
@section('header', 'Data Pinjaman')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">
    <!-- Header Section -->
    <div class="mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Daftar Pinjaman</h1>
                <p class="text-gray-600 text-sm mt-1">Kelola semua peminjaman buku</p>
            </div>
            <a href="{{ route('buku.index') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-semibold w-fit">+ Pinjam Buku Baru</a>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filter & Search -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" action="{{ route('pinjaman.index') }}" class="flex flex-col md:flex-row gap-4">
            <select name="status" class="border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="">Semua Status</option>
                <option value="dipinjam" {{ request('status') === 'dipinjam' ? 'selected' : '' }}>Sedang Dipinjam</option>
                <option value="dikembalikan" {{ request('status') === 'dikembalikan' ? 'selected' : '' }}>Sudah Dikembalikan</option>
            </select>
            
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold">Filter</button>
            
            @if(request('status'))
                <a href="{{ route('pinjaman.index') }}" class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-lg font-semibold text-center">Reset</a>
            @endif
        </form>
    </div>

    <!-- Pinjaman Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($pinjaman as $p)
            <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-lg transition">
                <!-- Status Badge -->
                <div class="px-4 pt-4 pb-0 flex justify-end">
                    <span class="px-3 py-1 rounded-full text-xs font-bold text-white {{ $p->status == 'dipinjam' ? 'bg-yellow-500' : 'bg-green-600' }}">
                        {{ ucfirst($p->status) }}
                    </span>
                </div>

                <!-- Content -->
                <div class="p-4">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">{{ $p->buku->judul }}</h3>
                    <p class="text-sm text-gray-600 mb-4">{{ $p->buku->penulis }} • {{ $p->buku->tahun }}</p>

                    <div class="space-y-2 text-sm border-t border-gray-200 pt-4">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Peminjam</span>
                            <span class="font-semibold">{{ $p->user->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tgl Pinjam</span>
                            <span class="font-semibold">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tgl Kembali</span>
                            <span class="font-semibold {{ \Carbon\Carbon::parse($p->tanggal_kembali)->isPast() && $p->status == 'dipinjam' ? 'text-red-600' : '' }}">
                                {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}
                            </span>
                        </div>
                        @if($p->status == 'dipinjam')
                        <div class="flex justify-between">
                            <span class="text-gray-600">Sisa</span>
                            <span class="font-semibold text-blue-600">{{ \Carbon\Carbon::parse($p->tanggal_kembali)->diffInDays(\Carbon\Carbon::now()) }} hari</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div class="px-4 py-3 bg-gray-50 border-t border-gray-200 flex gap-2">
                    <a href="{{ route('pinjaman.show', $p->id) }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 rounded text-center text-sm font-semibold transition">
                        Lihat
                    </a>
                    @if($p->status == 'dipinjam')
                        <form action="{{ route('pinjaman.kembalikan', $p->id) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded text-sm font-semibold transition" onclick="return confirm('Kembalikan buku ini?')">
                                Kembalikan
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full">
                <div class="bg-white rounded-lg shadow-md p-12 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2" />
                    </svg>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Belum Ada Pinjaman</h3>
                    <p class="text-gray-600 mb-6">Anda belum meminjam buku apapun. Mulai pinjam buku sekarang!</p>
                    <a href="{{ route('buku.index') }}" class="inline-block bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg font-semibold">
                        Pinjam Buku
                    </a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection