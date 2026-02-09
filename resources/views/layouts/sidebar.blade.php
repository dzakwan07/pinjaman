<aside class="w-64 bg-blue-700 text-white hidden md:block">
    <div class="p-5 text-2xl font-bold border-b border-blue-500">
        📚 Perpustakaan
    </div>
    <nav class="p-4 space-y-2">
        <a href="{{ route('home') }}" class="block {{ request()->routeIs('home') ? 'bg-blue-600' : 'hover:bg-blue-600' }} px-4 py-2 rounded transition">Dashboard</a>
        <a href="{{ route('buku.index') }}" class="block {{ request()->routeIs('buku.*') ? 'bg-blue-600' : 'hover:bg-blue-600' }} px-4 py-2 rounded transition">Data Buku</a>
        <a href="{{ route('pinjaman.index') }}" class="block {{ request()->routeIs('pinjaman.*') ? 'bg-blue-600' : 'hover:bg-blue-600' }} px-4 py-2 rounded transition">Pinjaman</a>
        <a href="{{ route('pengembalian.index') }}" class="block {{ request()->routeIs('pengembalian.*') ? 'bg-blue-600' : 'hover:bg-blue-600' }} px-4 py-2 rounded transition">Pengembalian</a>

        <form action="{{ route('logout') }}" method="POST" class="mt-6">
            @csrf
            <button type="submit" class="w-full text-left hover:bg-red-600 px-4 py-2 rounded transition">Logout</button>
        </form>
    </nav>
</aside>