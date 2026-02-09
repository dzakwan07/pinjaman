@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<div class="container">
    <h4>Tambah Buku Baru</h4>

    <!-- Tombol kembali ke halaman index -->
    <a href="{{ route('buku.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    <!-- Form tambah buku -->
    <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="judul" class="form-label">Judul Buku</label>
            <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul') }}" required>
            @error('judul')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="penulis" class="form-label">Penulis</label>
            <input type="text" name="penulis" id="penulis" class="form-control" value="{{ old('penulis') }}" required>
            @error('penulis')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="penerbit" class="form-label">Penerbit</label>
            <input type="text" name="penerbit" id="penerbit" class="form-control" value="{{ old('penerbit') }}" required>
            @error('penerbit')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tahun" class="form-label">Tahun Terbit</label>
            <input type="number" name="tahun" id="tahun" class="form-control" value="{{ old('tahun') }}" required>
            @error('tahun')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" name="stok" id="stok" class="form-control" value="{{ old('stok', 0) }}" min="0" required>
            @error('stok')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="gambar" class="form-label">Gambar Buku (Opsional)</label>
            <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
            <small class="text-muted">Format: JPEG, PNG, JPG, GIF | Ukuran maksimal: 2MB</small>
            @error('gambar')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
