<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Dashboard Perpustakaan')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    {{-- Sidebar --}}
    @include('layouts.sidebar')

    {{-- Main content --}}
    <main class="flex-1 flex flex-col">

        {{-- Topbar --}}
        <header class="bg-white shadow p-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-gray-700">@yield('header', 'Dashboard')</h1>
            <div>
                @guest
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('login') }}" class="text-gray-600 hover:underline">Masuk</a>
                        <a href="{{ route('register') }}" class="text-gray-600 hover:underline">Daftar</a>
                    </div>
                @else
                    <div class="flex items-center space-x-3">
                        <span class="text-gray-600">{{ Auth::user()->name }}</span>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:underline">Logout</button>
                        </form>

                        <img src="https://i.pravatar.cc/40" class="rounded-full" alt="avatar">
                    </div>
                @endguest
            </div>
        </header>

        {{-- Page content --}}
        <div class="p-6 flex-1 overflow-auto">
            @yield('content')
        </div>

    </main>
</div>

</body>
</html>
