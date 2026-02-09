@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
  <div class="max-w-md w-full bg-white p-8 rounded-lg shadow">
    <h2 class="mb-6 text-center text-3xl font-extrabold text-gray-900">Buat Akun</h2>

    @if($errors->any())
      <div class="mb-4 text-red-600 text-sm">{{ $errors->first() }}</div>
    @endif

    <form class="space-y-4" action="{{ route('register.perform') }}" method="POST">
      @csrf
      <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
        <input id="name" name="name" type="text" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" value="{{ old('name') }}">
      </div>

      <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
        <input id="email" name="email" type="email" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" value="{{ old('email') }}">
      </div>

      <div>
        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
        <input id="password" name="password" type="password" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
      </div>

      <div>
        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
        <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
      </div>

      <div>
        <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700">Daftar</button>
      </div>
    </form>

    <p class="mt-4 text-center text-sm">Sudah punya akun? <a href="{{ route('login') }}" class="text-indigo-600">Masuk</a></p>
  </div>
</div>
@endsection
