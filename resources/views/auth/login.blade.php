@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="min-h-screen bg-cream flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-map-marked-alt text-white text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-primary">Masuk ke SiKontan</h1>
            <p class="text-gray-500 mt-1">Konsultasi Pertanahan Terpercaya</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8">
            @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm">
                @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" x-data="{ loading: false }" @submit="loading = true">
                @csrf
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                               placeholder="email@anda.com">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input type="password" name="password" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                               placeholder="Masukkan password">
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="remember" id="remember" class="rounded border-gray-300 text-primary focus:ring-primary">
                        <label for="remember" class="ml-2 text-sm text-gray-600">Ingat Saya</label>
                    </div>
                </div>
                <button type="submit" :disabled="loading"
                        class="w-full mt-6 bg-primary text-white py-3 rounded-xl font-semibold hover:bg-primary-light transition disabled:opacity-70">
                    <span x-show="!loading"><i class="fas fa-sign-in-alt mr-2"></i>Masuk</span>
                    <span x-show="loading" x-cloak><i class="fas fa-spinner fa-spin mr-2"></i>Memproses...</span>
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Belum punya akun? <a href="{{ route('register') }}" class="text-primary font-medium hover:underline">Daftar Sekarang</a>
            </p>
        </div>
    </div>
</div>
@endsection
