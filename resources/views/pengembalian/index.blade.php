@extends('layouts.app')

@section('title', 'Pengembalian Buku')
@section('header', 'Pengembalian Buku')

@section('content')
<div class="bg-white rounded-xl shadow-md p-6">
    <h2 class="text-2xl font-bold mb-6">Daftar Buku yang Sudah Dikembalikan</h2>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">{{ session('success') }}</div>
    @endif

    @if($dikembalikan->isEmpty())
        <div class="text-center py-12">
            <p class="text-gray-500 text-lg">Belum ada buku yang dikembalikan</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($dikembalikan as $p)
            <div class="bg-white border border-gray-200 rounded-lg hover:shadow-lg transition-shadow duration-300 overflow-hidden">
                <div class="p-6">
                    <!-- Book Title -->
                    <h3 class="text-lg font-bold text-gray-800 mb-2 truncate">{{ $p->buku->judul ?? '-' }}</h3>
                    
                    <!-- Borrower Name -->
                    <p class="text-sm text-gray-600 mb-4">
                        <span class="font-semibold">Peminjam:</span> {{ $p->user->name ?? '-' }}
                    </p>

                    <!-- Date Information -->
                    <div class="space-y-3 mb-4 text-sm">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Tanggal Pinjam:</span>
                            <span class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Tanggal Kembali:</span>
                            <span class="font-medium text-gray-800">{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d-m-Y') }}</span>
                        </div>
                    </div>

                    <!-- Status Badge -->
                    <div class="flex items-center justify-between">
                        <span class="inline-block px-3 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                            ✓ Dikembalikan
                        </span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
