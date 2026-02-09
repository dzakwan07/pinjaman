@extends('layouts.app')

@section('title', 'Detail Pinjaman')
@section('header', 'Detail Pinjaman Buku')

@section('content')
<div class="max-w-4xl mx-auto p-6">
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <!-- Header -->
        <div class="bg-blue-600 text-white p-6">
            <h1 class="text-2xl font-bold">Detail Pinjaman</h1>
            <p class="text-blue-100 mt-1">ID Pinjaman: #{{ $pinjaman->id }}</p>
        </div>

        <!-- Content -->
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Info Peminjam -->
                <div class="border border-gray-200 rounded-lg p-4">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">👤 Info Peminjam</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-600">Nama</p>
                            <p class="font-semibold text-gray-800">{{ $pinjaman->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Email</p>
                            <p class="font-semibold text-gray-800">{{ $pinjaman->user->email }}</p>
                        </div>
                    </div>
                </div>

                <!-- Info Buku -->
                <div class="border border-gray-200 rounded-lg p-4">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">📚 Info Buku</h3>
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-600">Judul</p>
                            <p class="font-semibold text-gray-800">{{ $pinjaman->buku->judul }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Penulis</p>
                            <p class="font-semibold text-gray-800">{{ $pinjaman->buku->penulis }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Penerbit</p>
                            <p class="font-semibold text-gray-800">{{ $pinjaman->buku->penerbit }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Timeline Peminjaman -->
            <div class="border border-gray-200 rounded-lg p-4 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">📅 Timeline Peminjaman</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Pinjam</p>
                        <p class="text-xl font-bold text-blue-600">{{ \Carbon\Carbon::parse($pinjaman->tanggal_pinjam)->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal Kembali</p>
                        <p class="text-xl font-bold {{ \Carbon\Carbon::parse($pinjaman->tanggal_kembali)->isPast() ? 'text-red-600' : 'text-green-600' }}">
                            {{ \Carbon\Carbon::parse($pinjaman->tanggal_kembali)->format('d M Y') }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Status -->
            <div class="border border-gray-200 rounded-lg p-4 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">🔖 Status</h3>
                <div class="flex items-center space-x-4">
                    <span class="px-4 py-2 rounded-full text-white font-bold {{ $pinjaman->status == 'dipinjam' ? 'bg-yellow-500' : 'bg-green-500' }}">
                        {{ ucfirst($pinjaman->status) }}
                    </span>
                    
                    @if($pinjaman->status == 'dipinjam')
                        <span class="text-sm text-gray-600">
                            Sisa: <span class="font-bold text-blue-600">{{ \Carbon\Carbon::parse($pinjaman->tanggal_kembali)->diffInDays(\Carbon\Carbon::now()) }} hari</span>
                        </span>
                    @else
                        <span class="text-sm text-gray-600">Buku sudah dikembalikan</span>
                    @endif
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex flex-col md:flex-row gap-3">
                <a href="{{ route('home') }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg text-center transition">
                    ← Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
