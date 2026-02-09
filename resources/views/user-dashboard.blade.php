@extends('layouts.app')

@section('title', 'Dashboard Saya')
@section('header', 'Dashboard Peminjaman Buku')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">
    <!-- Header Sambutan -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">Halo, {{ Auth::user()->name }}! 👋</h1>
        <p class="text-gray-600">Kelola dan pantau peminjaman buku Anda di sini</p>
    </div>

    <!-- Statistik Peminjaman User -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        <!-- Total Pinjaman -->
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Total Pinjaman</p>
                    <h3 class="text-4xl font-bold text-blue-600">{{ $totalPinjaman }}</h3>
                </div>
                <div class="text-blue-100 text-5xl">📚</div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Semua riwayat peminjaman Anda</p>
        </div>

        <!-- Sedang Dipinjam -->
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Sedang Dipinjam</p>
                    <h3 class="text-4xl font-bold text-yellow-600">{{ $sedangDipinjam }}</h3>
                </div>
                <div class="text-yellow-100 text-5xl">📖</div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Buku yang masih harus dikembalikan</p>
        </div>

        <!-- Sudah Dikembalikan -->
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Sudah Dikembalikan</p>
                    <h3 class="text-4xl font-bold text-green-600">{{ $sudahDikembalikan }}</h3>
                </div>
                <div class="text-green-100 text-5xl">✅</div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Buku yang telah dikembalikan</p>
        </div>
    </div>

    <!-- Buku Sedang Dipinjam -->
    @if($peminjamanAktif->count() > 0)
    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">📖 Buku Sedang Dipinjam</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($peminjamanAktif as $p)
            <div class="bg-gradient-to-br from-yellow-50 to-orange-50 border-2 border-yellow-200 rounded-lg p-4">
                @if($p->buku->gambar)
                <div class="mb-3 rounded-lg overflow-hidden bg-gray-200 h-40 flex items-center justify-center">
                    <img src="{{ asset('storage/' . $p->buku->gambar) }}" alt="{{ $p->buku->judul }}" class="w-full h-full object-cover">
                </div>
                @else
                <div class="mb-3 rounded-lg overflow-hidden bg-gradient-to-br from-blue-400 to-purple-500 h-40 flex items-center justify-center">
                    <span class="text-white text-5xl">📚</span>
                </div>
                @endif
                <div class="mb-3">
                    <h3 class="text-lg font-semibold text-gray-800">{{ $p->buku->judul }}</h3>
                    <p class="text-sm text-gray-600">{{ $p->buku->penulis }}</p>
                </div>
                
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tanggal Pinjam:</span>
                        <span class="font-medium">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Harus Dikembalikan:</span>
                        <span class="font-medium {{ \Carbon\Carbon::parse($p->tanggal_kembali)->isPast() ? 'text-red-600' : 'text-green-600' }}">
                            {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}
                        </span>
                    </div>
                    @if(\Carbon\Carbon::parse($p->tanggal_kembali)->isPast())
                    <div class="bg-red-100 border border-red-300 rounded p-2 mt-2">
                        <p class="text-red-600 text-xs font-semibold">⚠️ Sudah Melewati Deadline!</p>
                    </div>
                    @else
                    <div class="text-gray-600 text-xs">
                        Sisa: <span class="font-semibold">{{ \Carbon\Carbon::parse($p->tanggal_kembali)->diffInDays(\Carbon\Carbon::now()) }} hari</span>
                    </div>
                    @endif
                </div>

                <div class="mt-4 pt-4 border-t border-yellow-200">
                    <form action="{{ route('pinjaman.kembalikan', $p->id) }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-3 py-2 rounded font-semibold transition" onclick="return confirm('Konfirmasi pengembalian buku ini?')">
                            Kembalikan Buku
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <div class="bg-white rounded-xl shadow-md p-6 mb-8 text-center">
        <p class="text-gray-500 text-lg">Anda saat ini tidak meminjam buku apapun</p>
        <a href="{{ route('buku.index') }}" class="inline-block mt-4 bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded font-semibold">
            Jelajahi Buku
        </a>
    </div>
    @endif

    <!-- Riwayat Peminjaman -->
    @if($riwayatPeminjaman->count() > 0)
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">📋 Riwayat Peminjaman</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">Judul Buku</th>
                        <th class="px-4 py-3 text-left font-semibold">Penulis</th>
                        <th class="px-4 py-3 text-left font-semibold">Tgl Pinjam</th>
                        <th class="px-4 py-3 text-left font-semibold">Tgl Kembali</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayatPeminjaman as $p)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $p->buku->judul ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $p->buku->penulis ?? '-' }}</td>
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                        <td class="px-4 py-3">{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <span class="px-3 py-1 rounded font-semibold text-white text-xs 
                                {{ $p->status == 'dipinjam' ? 'bg-yellow-500' : 'bg-green-500' }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
