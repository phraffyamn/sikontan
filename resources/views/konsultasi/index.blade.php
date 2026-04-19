@extends('layouts.app')

@section('title', 'Konsultasi Langsung - SiKontan')

@section('content')
<div class="bg-cream min-h-screen py-16 px-4">
    <div class="max-w-5xl mx-auto">

        @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-xl mb-8 flex items-center space-x-3">
            <i class="fas fa-check-circle text-green-500"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        <!-- Header -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center bg-primary bg-opacity-10 rounded-full px-4 py-2 mb-4">
                <i class="fas fa-comments text-primary mr-2"></i>
                <span class="text-primary text-sm font-semibold">Konsultasi Langsung</span>
            </div>
            <h1 class="text-4xl font-bold text-primary mb-4">Chat dengan Konsultan Ahli</h1>
            <p class="text-gray-600 text-lg max-w-xl mx-auto">Konsultasikan masalah pertanahan Anda secara langsung dengan konsultan berpengalaman. Bayar per sesi, tanpa komitmen jangka panjang.</p>
            @if($availableConsultants > 0)
            <div class="mt-4 inline-flex items-center text-green-600 bg-green-50 px-4 py-2 rounded-full text-sm">
                <span class="w-2 h-2 bg-green-500 rounded-full mr-2 animate-pulse"></span>
                {{ $availableConsultants }} konsultan tersedia sekarang
            </div>
            @else
            <div class="mt-4 inline-flex items-center text-gray-500 bg-gray-100 px-4 py-2 rounded-full text-sm">
                <span class="w-2 h-2 bg-gray-400 rounded-full mr-2"></span>
                Tidak ada konsultan online saat ini
            </div>
            @endif
        </div>

        <!-- How it Works -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-12">
            @foreach([
                ['icon' => 'fa-box-open', 'step' => '1', 'title' => 'Pilih Paket', 'desc' => 'Pilih durasi sesuai kebutuhan Anda'],
                ['icon' => 'fa-credit-card', 'step' => '2', 'title' => 'Bayar', 'desc' => 'Lakukan pembayaran dengan mudah'],
                ['icon' => 'fa-comments', 'step' => '3', 'title' => 'Chat Langsung', 'desc' => 'Mulai konsultasi dengan konsultan ahli'],
                ['icon' => 'fa-star', 'step' => '4', 'title' => 'Beri Ulasan', 'desc' => 'Bantu tingkatkan kualitas layanan kami'],
            ] as $item)
            <div class="bg-white rounded-2xl p-5 text-center shadow-sm border border-gray-100">
                <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center mx-auto mb-3">
                    <span class="text-white font-bold text-sm">{{ $item['step'] }}</span>
                </div>
                <i class="fas {{ $item['icon'] }} text-primary text-xl mb-2"></i>
                <h3 class="font-semibold text-gray-800 text-sm mb-1">{{ $item['title'] }}</h3>
                <p class="text-gray-500 text-xs">{{ $item['desc'] }}</p>
            </div>
            @endforeach
        </div>

        <!-- Packages -->
        <h2 class="text-2xl font-bold text-primary mb-6 text-center">Pilih Paket Konsultasi</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            @forelse($packages as $package)
            <div class="bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden hover:shadow-lg transition {{ $loop->iteration === 2 ? 'border-primary border-2 relative' : '' }}">
                @if($loop->iteration === 2)
                <div class="absolute top-0 inset-x-0 bg-primary text-white text-center text-xs font-semibold py-1">PALING POPULER</div>
                @endif
                <div class="p-6 {{ $loop->iteration === 2 ? 'pt-8' : '' }}">
                    <h3 class="font-bold text-gray-800 text-lg mb-1">{{ $package->name }}</h3>
                    <p class="text-gray-500 text-sm mb-4">{{ $package->description }}</p>
                    <div class="flex items-baseline space-x-1 mb-2">
                        <span class="text-3xl font-bold text-primary">{{ $package->formatted_price }}</span>
                    </div>
                    <p class="text-gray-400 text-sm mb-6">
                        <i class="fas fa-clock mr-1"></i> {{ $package->duration_minutes }} menit
                    </p>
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

        <!-- My Sessions -->
        @auth
        @php
            $mySessions = \App\Models\ConsultationSession::where('user_id', auth()->id())
                ->with('package')->latest()->limit(5)->get();
        @endphp
        @if($mySessions->count())
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h3 class="font-bold text-gray-800 mb-4"><i class="fas fa-history mr-2 text-primary"></i>Sesi Terakhir Saya</h3>
            <div class="space-y-3">
                @foreach($mySessions as $s)
                <div class="flex items-center justify-between py-3 border-b border-gray-50 last:border-0">
                    <div>
                        <p class="font-medium text-gray-800 text-sm">{{ $s->topic }}</p>
                        <p class="text-gray-400 text-xs">{{ $s->package?->name }} • {{ $s->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            @if($s->status === 'active') bg-green-100 text-green-700
                            @elseif($s->status === 'waiting') bg-yellow-100 text-yellow-700
                            @elseif($s->status === 'completed') bg-blue-100 text-blue-700
                            @else bg-gray-100 text-gray-500 @endif">
                            {{ ucfirst($s->status) }}
                        </span>
                        @if(in_array($s->status, ['active', 'waiting']))
                        <a href="{{ route('konsultasi.room', $s) }}" class="text-primary text-sm hover:underline">Buka</a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        @endauth

    </div>
</div>
@endsection
