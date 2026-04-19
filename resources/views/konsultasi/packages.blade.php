@extends('layouts.app')

@section('title', 'Paket Konsultasi - SiKontan')

@section('content')
<div class="bg-cream min-h-screen py-16 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-bold text-primary mb-3">Paket Konsultasi</h1>
            <p class="text-gray-600">Pilih paket yang sesuai dengan kebutuhan Anda</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($packages as $package)
            <div class="bg-white rounded-2xl shadow-md border {{ $loop->iteration === 2 ? 'border-primary border-2' : 'border-gray-100' }} overflow-hidden hover:shadow-lg transition relative">
                @if($loop->iteration === 2)
                <div class="bg-primary text-white text-center text-xs font-semibold py-1">PALING POPULER</div>
                @endif
                <div class="p-6">
                    <h3 class="font-bold text-gray-800 text-lg mb-2">{{ $package->name }}</h3>
                    <p class="text-gray-500 text-sm mb-4">{{ $package->description }}</p>
                    <div class="text-3xl font-bold text-primary mb-1">{{ $package->formatted_price }}</div>
                    <p class="text-gray-400 text-sm mb-6"><i class="fas fa-clock mr-1"></i>{{ $package->duration_minutes }} menit</p>
                    @auth
                    <a href="{{ route('konsultasi.book', $package) }}"
                       class="block text-center w-full py-3 rounded-xl font-semibold transition {{ $loop->iteration === 2 ? 'bg-primary text-white hover:bg-primary-light' : 'border-2 border-primary text-primary hover:bg-primary hover:text-white' }}">
                        Pilih Paket
                    </a>
                    @else
                    <a href="{{ route('login') }}"
                       class="block text-center w-full py-3 rounded-xl font-semibold border-2 border-primary text-primary hover:bg-primary hover:text-white transition">
                        Login untuk Pesan
                    </a>
                    @endauth
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center text-gray-400 py-12">
                <i class="fas fa-box-open text-4xl mb-3"></i>
                <p>Belum ada paket tersedia.</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
