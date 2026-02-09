@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="p-6 bg-gray-50 min-h-screen">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">Dashboard Perpustakaan</h1>
        <p class="text-gray-600">Selamat datang di sistem manajemen perpustakaan</p>
    </div>

    <!-- Statistik Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Buku -->
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Total Buku</p>
                    <h3 class="text-4xl font-bold text-blue-600">{{ number_format($totalBuku ?? 0) }}</h3>
                </div>
                <div class="text-blue-100 text-5xl">📚</div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Total koleksi buku (salinan tersedia)</p>
        </div>

        <!-- Sedang Dipinjam -->
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Sedang Dipinjam</p>
                    <h3 class="text-4xl font-bold text-yellow-600">{{ $sedangDipinjam ?? 0 }}</h3>
                </div>
                <div class="text-yellow-100 text-5xl">📖</div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Buku yang sedang dalam status dipinjam</p>
        </div>

        <!-- Dikembalikan -->
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Dikembalikan</p>
                    <h3 class="text-4xl font-bold text-green-600">{{ $sudahDikembalikan ?? 0 }}</h3>
                </div>
                <div class="text-green-100 text-5xl">✅</div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Buku yang sudah kembali</p>
        </div>

        <!-- Total Peminjam -->
        <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold">Total Peminjam</p>
                    <h3 class="text-4xl font-bold text-purple-600">{{ $totalPeminjam ?? 0 }}</h3>
                </div>
                <div class="text-purple-100 text-5xl">👥</div>
            </div>
            <p class="text-gray-400 text-xs mt-2">Jumlah anggota</p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Akses Cepat</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <a href="{{ route('buku.index') }}" class="bg-blue-50 hover:bg-blue-100 border-2 border-blue-200 p-4 rounded-lg transition">
                <p class="text-blue-600 font-semibold">Kelola Buku</p>
                <p class="text-gray-600 text-sm">Lihat dan kelola data buku</p>
            </a>
            <a href="{{ route('pinjaman.index') }}" class="bg-yellow-50 hover:bg-yellow-100 border-2 border-yellow-200 p-4 rounded-lg transition">
                <p class="text-yellow-600 font-semibold">Daftar Pinjaman</p>
                <p class="text-gray-600 text-sm">Kelola peminjaman buku</p>
            </a>
            <a href="{{ route('pinjaman.create') }}" class="bg-green-50 hover:bg-green-100 border-2 border-green-200 p-4 rounded-lg transition">
                <p class="text-green-600 font-semibold">Tambah Pinjaman</p>
                <p class="text-gray-600 text-sm">Catat peminjaman baru</p>
            </a>
        </div>
    </div>

    <!-- Pinjaman Terbaru -->
    @if(isset($pinjamanTerbaru) && $pinjamanTerbaru->count() > 0)
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Pinjaman Terbaru</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Peminjam</th>
                        <th class="px-4 py-2 text-left">Buku</th>
                        <th class="px-4 py-2 text-left">Tanggal Pinjam</th>
                        <th class="px-4 py-2 text-left">Status</th>
                        <th class="px-4 py-2 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pinjamanTerbaru as $p)
                    <tr class="border-t hover:bg-gray-50">
                        <td class="px-4 py-2">{{ $p->user->name ?? '-' }}</td>
                        <td class="px-4 py-2">{{ $p->buku->judul ?? '-' }}</td>
                        <td class="px-4 py-2">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y') }}</td>
                        <td class="px-4 py-2">
                            <span class="px-3 py-1 rounded text-white text-xs {{ $p->status == 'dipinjam' ? 'bg-yellow-500' : 'bg-green-500' }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-2 text-center">
                            <a href="{{ route('pinjaman.show', $p->id) }}" class="text-blue-600 hover:text-blue-800 text-xs">Lihat</a>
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
