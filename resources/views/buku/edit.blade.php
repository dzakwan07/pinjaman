@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<div class="container">
    <h4>Edit Data Buku</h4>

    <a href="{{ route('buku.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="judul" class="form-label">Judul Buku</label>
            <input type="text" name="judul" id="judul" class="form-control" value="{{ old('judul', $buku->judul) }}" required>
            @error('judul')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="penulis" class="form-label">Penulis</label>
            <input type="text" name="penulis" id="penulis" class="form-control" value="{{ old('penulis', $buku->penulis) }}" required>
            @error('penulis')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="penerbit" class="form-label">Penerbit</label>
            <input type="text" name="penerbit" id="penerbit" class="form-control" value="{{ old('penerbit', $buku->penerbit) }}" required>
            @error('penerbit')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tahun" class="form-label">Tahun Terbit</label>
            <input type="number" name="tahun" id="tahun" class="form-control" value="{{ old('tahun', $buku->tahun) }}" required>
            @error('tahun')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" name="stok" id="stok" class="form-control" value="{{ old('stok', $buku->stok) }}" min="0" required>
            @error('stok')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="gambar" class="form-label">Gambar Buku (Opsional)</label>
            @if($buku->gambar)
            <div class="mb-2">
                <img src="{{ asset('storage/' . $buku->gambar) }}" alt="{{ $buku->judul }}" class="img-thumbnail" style="max-width: 200px;">
            </div>
            @endif
            <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
            <small class="text-muted">Format: JPEG, PNG, JPG, GIF | Ukuran maksimal: 2MB</small>
            @error('gambar')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Perbarui</button>
    </form>
</div>
@endsection
