@extends('layouts.app')

@section('title', 'Pesan Konsultasi - SiKontan')

@section('content')
<div class="bg-cream min-h-screen py-16 px-4">
    <div class="max-w-lg mx-auto">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <div class="mb-6">
                <a href="{{ route('konsultasi.index') }}" class="text-gray-400 hover:text-gray-600 text-sm">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
            </div>

            <h1 class="text-2xl font-bold text-primary mb-2">Pesan Konsultasi</h1>

            <!-- Package Summary -->
            <div class="bg-cream rounded-xl p-4 mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $package->name }}</p>
                        <p class="text-gray-500 text-sm"><i class="fas fa-clock mr-1"></i>{{ $package->duration_minutes }} menit</p>
                    </div>
                    <div class="text-right">
                        <p class="text-2xl font-bold text-primary">{{ $package->formatted_price }}</p>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('konsultasi.book.store', $package) }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                        <input type="text" value="{{ auth()->user()->name }}" disabled
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 text-sm text-gray-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Topik / Pertanyaan Utama *</label>
                        <input type="text" name="topic" value="{{ old('topic') }}" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary text-sm"
                               placeholder="Contoh: Proses balik nama sertifikat rumah warisan">
                        @error('topic')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        <p class="text-gray-400 text-xs mt-1">Deskripsikan secara singkat apa yang ingin Anda konsultasikan.</p>
                    </div>
                </div>
                <button type="submit" class="mt-6 w-full bg-primary text-white py-3 rounded-xl font-semibold hover:bg-primary-light transition">
                    <i class="fas fa-arrow-right mr-2"></i> Lanjut ke Pembayaran
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
