@extends('layouts.app')

@section('title', 'Peminjaman Buku')
@section('header', 'Form Peminjaman Buku')

@section('content')
<div class="max-w-4xl mx-auto p-6">
    @if($errors->any())
        <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-lg">
            <p class="font-semibold mb-2">Ada yang tidak sesuai:</p>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Bagian Kiri: Detail Buku -->
        <div class="md:col-span-1">
            <div class="bg-white rounded-lg shadow-md overflow-hidden sticky top-6">
                @if($buku)
                    <!-- Cover Buku -->
                    <div class="w-full h-48 bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-white opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6l4 2" />
                        </svg>
                    </div>

                    <!-- Info Buku -->
                    <div class="p-4">
                        <h3 class="text-lg font-bold text-gray-800">{{ $buku->judul }}</h3>
                        <p class="text-sm text-gray-600 mt-1">{{ $buku->penulis }}</p>
                        <p class="text-xs text-gray-500 mt-1">{{ $buku->penerbit }} • {{ $buku->tahun }}</p>
                        
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <p class="text-sm text-gray-700"><strong>Stok Tersedia:</strong></p>
                            <p class="text-2xl font-bold text-green-600">{{ $buku->stok }}</p>
                        </div>

                        <div class="mt-4 p-3 bg-blue-50 rounded">
                            <p class="text-xs text-gray-600">ID Buku: <span class="font-mono font-bold">{{ $buku->id }}</span></p>
                        </div>
                    </div>
                @else
                    <div class="p-6 text-center text-gray-500">
                        <p>Pilih buku untuk ditampilkan</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Bagian Kanan: Form -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Formulir Peminjaman</h2>
                
                <form action="{{ route('pinjaman.store') }}" method="POST">
                    @csrf

                    <!-- Nama Peminjam (Auto-fill User) -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Nama Peminjam</label>
                        <input type="text" value="{{ Auth::user()->name }}" disabled class="w-full border border-gray-300 rounded-lg px-4 py-2 bg-gray-100 text-gray-700">
                        <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
                        <p class="text-xs text-gray-500 mt-1">Anda masuk sebagai: <strong>{{ Auth::user()->email }}</strong></p>
                    </div>

                    <!-- Pilih Buku -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Pilih Buku <span class="text-red-500">*</span></label>
                        <select name="buku_id" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('buku_id') border-red-500 @enderror" required>
                            <option value="">-- Pilih Buku --</option>
                            @foreach($bukus as $b)
                                <option value="{{ $b->id }}" {{ old('buku_id') == $b->id || ($buku && $buku->id == $b->id) ? 'selected' : '' }}>
                                    {{ $b->judul }} (Stok: {{ $b->stok }})
                                </option>
                            @endforeach
                        </select>
                        @error('buku_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Tanggal Pinjam -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Tanggal Pinjam <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_pinjam" value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal_pinjam') border-red-500 @enderror" required>
                        @error('tanggal_pinjam') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Tanggal Kembali -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Tanggal Kembali <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali', date('Y-m-d', strtotime('+7 days'))) }}" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal_kembali') border-red-500 @enderror" required>
                        @error('tanggal_kembali') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                        <p class="text-xs text-gray-500 mt-1">Default 7 hari dari tanggal pinjam</p>
                    </div>

                    <!-- Info Durasi -->
                    <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <p class="text-sm text-gray-700"><strong>Estimasi Durasi:</strong> <span id="duration" class="text-blue-600 font-bold">-</span></p>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex space-x-3">
                        <button type="submit" class="flex-1 bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg transition">
                            ✓ Pinjam Buku
                        </button>
                        <a href="{{ route('buku.index') }}" class="flex-1 bg-gray-400 hover:bg-gray-500 text-white font-bold py-3 rounded-lg text-center transition">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Update durasi peminjaman
    const tanggalPinjamInput = document.querySelector('input[name="tanggal_pinjam"]');
    const tanggalKembaliInput = document.querySelector('input[name="tanggal_kembali"]');
    const durationSpan = document.getElementById('duration');

    function updateDuration() {
        const pinjam = new Date(tanggalPinjamInput.value);
        const kembali = new Date(tanggalKembaliInput.value);
        
        if (pinjam && kembali && pinjam < kembali) {
            const diffTime = kembali - pinjam;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            durationSpan.textContent = diffDays + ' hari';
        } else {
            durationSpan.textContent = '-';
        }
    }

    tanggalPinjamInput.addEventListener('change', updateDuration);
    tanggalKembaliInput.addEventListener('change', updateDuration);
    updateDuration();
</script>
@endsection