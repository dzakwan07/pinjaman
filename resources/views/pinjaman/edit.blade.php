@extends('layouts.app')

@section('title', 'Edit Pinjaman')
@section('header', 'Edit Data Pinjaman')

@section('content')
<div class="bg-white shadow rounded-lg p-6 max-w-2xl">
    <form action="{{ route('pinjaman.update', $pinjaman->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Peminjam</label>
            <select name="user_id" class="w-full border border-gray-300 rounded px-3 py-2 @error('user_id') border-red-500 @enderror" required>
                <option value="">-- Pilih Peminjam --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $pinjaman->user_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
            @error('user_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Buku</label>
            <select name="buku_id" class="w-full border border-gray-300 rounded px-3 py-2 @error('buku_id') border-red-500 @enderror" required>
                <option value="">-- Pilih Buku --</option>
                @foreach($bukus as $buku)
                    <option value="{{ $buku->id }}" {{ $pinjaman->buku_id == $buku->id ? 'selected' : '' }}>
                        {{ $buku->judul }}
                    </option>
                @endforeach
            </select>
            @error('buku_id') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" value="{{ $pinjaman->tanggal_pinjam }}" class="w-full border border-gray-300 rounded px-3 py-2 @error('tanggal_pinjam') border-red-500 @enderror" required>
            @error('tanggal_pinjam') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" value="{{ $pinjaman->tanggal_kembali }}" class="w-full border border-gray-300 rounded px-3 py-2 @error('tanggal_kembali') border-red-500 @enderror" required>
            @error('tanggal_kembali') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Status</label>
            <select name="status" class="w-full border border-gray-300 rounded px-3 py-2 @error('status') border-red-500 @enderror" required>
                <option value="dipinjam" {{ $pinjaman->status == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="dikembalikan" {{ $pinjaman->status == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
            </select>
            @error('status') <p class="text-red-500 text-sm">{{ $message }}</p> @enderror
        </div>

        <div class="flex space-x-3">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Perbarui
            </button>
            <a href="{{ route('pinjaman.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded hover:bg-gray-500">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
