<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Sistem Peminjaman Buku</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif
        <style>
            body {
                font-family: 'Inter', system-ui, -apple-system, sans-serif;
            }
            .tab-underline {
                border-bottom: 2px solid transparent;
            }
            .tab-underline.active {
                border-bottom-color: rgb(37, 99, 235);
                color: rgb(37, 99, 235);
            }
        </style>
    </head>
    <body class="bg-gradient-to-br from-blue-50 via-white to-indigo-100 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 text-gray-900 dark:text-white min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            @auth
                <!-- Authenticated User Welcome -->
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-lg p-8 text-center">
                    <h1 class="text-3xl font-bold mb-4 text-blue-600 dark:text-blue-400">Selamat Datang! 👋</h1>
                    <p class="text-gray-600 dark:text-gray-300 mb-6">Anda sudah berhasil masuk ke sistem</p>
                    <a href="{{ route('home') }}" class="inline-block px-8 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-lg transition duration-200 shadow-md hover:shadow-lg">
                        Ke Dashboard
                    </a>
                </div>
            @else
                <!-- Tabbed Authentication Forms -->
                <div class="bg-white dark:bg-slate-800 rounded-lg shadow-xl overflow-hidden">
                    <!-- Tabs Header -->
                    <div class="flex border-b border-gray-200 dark:border-slate-700">
                        <button id="loginTabBtn" class="flex-1 py-4 px-6 font-semibold text-center tab-underline active transition-colors text-blue-600 dark:text-blue-400" onclick="switchTab('login')">
                            Masuk
                        </button>
                        <button id="registerTabBtn" class="flex-1 py-4 px-6 font-semibold text-center tab-underline transition-colors text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200" onclick="switchTab('register')">
                            Daftar
                        </button>
                    </div>

                    <!-- Login Form -->
                    <form id="loginForm" action="{{ route('login.perform') }}" method="POST" class="p-8">
                        @csrf
                        <h2 class="text-2xl font-bold mb-6">Masuk akun Anda</h2>

                        @if ($errors->has('email'))
                            <div class="mb-4 p-4 bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-100 rounded-lg text-sm border border-red-300 dark:border-red-700">
                                {{ $errors->first('email') }}
                            </div>
                        @endif

                        <div class="mb-4">
                            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                            <input 
                                type="email" 
                                id="email" 
                                name="email" 
                                value="{{ old('email') }}"
                                required 
                                autofocus
                                class="w-full px-4 py-2 border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300 dark:border-slate-600' }} rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                placeholder="user@example.com"
                            >
                        </div>

                        <div class="mb-4">
                            <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Password</label>
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                required 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                placeholder="••••••••"
                            >
                        </div>

                        <div class="mb-6 flex items-center">
                            <input 
                                type="checkbox" 
                                id="remember" 
                                name="remember" 
                                class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                            >
                            <label for="remember" class="ml-2 text-sm text-gray-600 dark:text-gray-400">Ingat saya</label>
                        </div>

                        <button 
                            type="submit" 
                            class="w-full py-2 px-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-lg transition duration-200 shadow-md hover:shadow-lg"
                        >
                            Masuk
                        </button>
                    </form>

                    <!-- Register Form -->
                    <form id="registerForm" action="{{ route('register.perform') }}" method="POST" class="p-8 hidden">
                        @csrf
                        <h2 class="text-2xl font-bold mb-6">Buat akun baru</h2>

                        @if ($errors->any() && Request::path() === 'register')
                            <div class="mb-4 p-4 bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-100 rounded-lg text-sm border border-red-300 dark:border-red-700">
                                @if ($errors->has('name'))
                                    {{ $errors->first('name') }}
                                @elseif ($errors->has('email'))
                                    {{ $errors->first('email') }}
                                @elseif ($errors->has('password'))
                                    {{ $errors->first('password') }}
                                @else
                                    {{ $errors->first() }}
                                @endif
                            </div>
                        @endif

                        <div class="mb-4">
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama Lengkap</label>
                            <input 
                                type="text" 
                                id="name" 
                                name="name" 
                                value="{{ old('name') }}"
                                required 
                                autofocus
                                class="w-full px-4 py-2 border {{ $errors->has('name') ? 'border-red-500' : 'border-gray-300 dark:border-slate-600' }} rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                placeholder="John Doe"
                            >
                        </div>

                        <div class="mb-4">
                            <label for="reg-email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                            <input 
                                type="email" 
                                id="reg-email" 
                                name="email" 
                                value="{{ old('email') }}"
                                required 
                                class="w-full px-4 py-2 border {{ $errors->has('email') ? 'border-red-500' : 'border-gray-300 dark:border-slate-600' }} rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                placeholder="user@example.com"
                            >
                        </div>

                        <div class="mb-4">
                            <label for="reg-password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Password</label>
                            <input 
                                type="password" 
                                id="reg-password" 
                                name="password" 
                                required 
                                class="w-full px-4 py-2 border {{ $errors->has('password') ? 'border-red-500' : 'border-gray-300 dark:border-slate-600' }} rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                placeholder="••••••••"
                            >
                        </div>

                        <div class="mb-6">
                            <label for="password-confirm" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Konfirmasi Password</label>
                            <input 
                                type="password" 
                                id="password-confirm" 
                                name="password_confirmation" 
                                required 
                                class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                                placeholder="••••••••"
                            >
                        </div>

                        <button 
                            type="submit" 
                            class="w-full py-2 px-4 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold rounded-lg transition duration-200 shadow-md hover:shadow-lg"
                        >
                            Daftar
                        </button>
                    </form>
                </div>
            @endauth
        </div>

        <script>
            function switchTab(tab) {
                const loginForm = document.getElementById('loginForm');
                const registerForm = document.getElementById('registerForm');
                const loginTabBtn = document.getElementById('loginTabBtn');
                const registerTabBtn = document.getElementById('registerTabBtn');

                if (tab === 'login') {
                    loginForm.classList.remove('hidden');
                    registerForm.classList.add('hidden');
                    loginTabBtn.classList.add('active', 'text-blue-600', 'dark:text-blue-400');
                    loginTabBtn.classList.remove('text-gray-600', 'dark:text-gray-400');
                    registerTabBtn.classList.remove('active', 'text-blue-600', 'dark:text-blue-400');
                    registerTabBtn.classList.add('text-gray-600', 'dark:text-gray-400');
                    document.getElementById('email')?.focus();
                } else {
                    loginForm.classList.add('hidden');
                    registerForm.classList.remove('hidden');
                    registerTabBtn.classList.add('active', 'text-blue-600', 'dark:text-blue-400');
                    registerTabBtn.classList.remove('text-gray-600', 'dark:text-gray-400');
                    loginTabBtn.classList.remove('active', 'text-blue-600', 'dark:text-blue-400');
                    loginTabBtn.classList.add('text-gray-600', 'dark:text-gray-400');
                    document.getElementById('name')?.focus();
                }
            }

            // Auto-switch to register tab if there are registration errors
            document.addEventListener('DOMContentLoaded', function() {
                const urlParams = new URL(window.location).pathname;
                if (urlParams.includes('register') && document.getElementById('registerForm')) {
                    switchTab('register');
                }
            });
        </script>
    </body>
</html>
