@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section class="gradient-hero text-white py-20 px-4">
    <div class="max-w-7xl mx-auto text-center">
        <div class="inline-flex items-center bg-white bg-opacity-20 rounded-full px-4 py-2 mb-6">
            <i class="fas fa-map-marked-alt text-accent mr-2"></i>
            <span class="text-sm font-medium">Platform Konsultasi Pertanahan #1 di Bogor & Depok</span>
        </div>
        <h1 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
            Konsultasi Pertanahan<br><span class="text-accent">Terpercaya</span>
        </h1>
        <p class="text-xl text-green-100 mb-8 max-w-2xl mx-auto leading-relaxed">
            Dapatkan informasi pertanahan, konsultasi AI 24/7, kalkulator biaya legalitas, dan direktori PPAT terlengkap di satu platform.
        </p>
        @php $canAccess = auth()->check() && (auth()->user()->is_subscribed || auth()->user()->isAdmin()); @endphp
        @if($canAccess)
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('chat.index') }}" class="bg-accent text-primary px-8 py-4 rounded-xl font-bold text-lg hover:bg-yellow-400 transition transform hover:scale-105 shadow-lg">
                <i class="fas fa-robot mr-2"></i> Mulai Konsultasi AI
            </a>
            <a href="{{ route('kalkulator.biaya-legalitas') }}" class="bg-white bg-opacity-20 text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-opacity-30 transition border border-white border-opacity-40">
                <i class="fas fa-calculator mr-2"></i> Hitung Biaya
            </a>
        </div>
        @endif
        <!-- Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mt-16 max-w-3xl mx-auto">
            <div class="text-center">
                <div class="text-3xl font-bold text-accent">15+</div>
                <div class="text-green-200 text-sm mt-1">PPAT & Notaris</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-accent">6</div>
                <div class="text-green-200 text-sm mt-1">Modul Layanan</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-accent">24/7</div>
                <div class="text-green-200 text-sm mt-1">Chatbot AI</div>
            </div>
            <div class="text-center">
                <div class="text-3xl font-bold text-accent">100%</div>
                <div class="text-green-200 text-sm mt-1">Gratis Akses</div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Access Cards -->
<section class="py-16 px-4 bg-cream">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-primary mb-3">Layanan Kami</h2>
            <p class="text-gray-600 max-w-xl mx-auto">Semua kebutuhan konsultasi pertanahan tersedia dalam satu platform terintegrasi</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- AI Chatbot -->
            <div class="bg-white rounded-2xl p-6 shadow-md border border-green-100">
                <div class="w-14 h-14 bg-primary rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-robot text-white text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">AI Chatbot Pertanahan</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Konsultasi langsung dengan AI yang terlatih khusus masalah pertanahan, BPN, sertifikat, dan hukum agraria.</p>
                <span class="inline-block mt-4 text-xs text-primary bg-green-50 border border-green-200 px-2 py-1 rounded-full"><i class="fas fa-crown mr-1"></i> Member</span>
            </div>

            <!-- Informasi -->
            <div class="bg-white rounded-2xl p-6 shadow-md border border-green-100">
                <div class="w-14 h-14 bg-secondary rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-newspaper text-white text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Informasi Pertanahan</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Artikel dan berita terkini seputar pertanahan, properti, perbankan, dan hukum agraria Indonesia.</p>
                <span class="inline-block mt-4 text-xs text-green-700 bg-green-50 border border-green-200 px-2 py-1 rounded-full"><i class="fas fa-globe mr-1"></i> Gratis</span>
            </div>

            <!-- Kalkulator Legalitas -->
            <div class="bg-white rounded-2xl p-6 shadow-md border border-green-100">
                <div class="w-14 h-14 bg-accent rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-file-invoice-dollar text-primary text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Kalkulator Biaya Legalitas</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Hitung estimasi biaya BPHTB, PPh, AJB, balik nama sertifikat, dan biaya legalitas lainnya.</p>
                <span class="inline-block mt-4 text-xs text-primary bg-green-50 border border-green-200 px-2 py-1 rounded-full"><i class="fas fa-crown mr-1"></i> Member</span>
            </div>

            <!-- PPAT -->
            <div class="bg-white rounded-2xl p-6 shadow-md border border-green-100">
                <div class="w-14 h-14 bg-blue-500 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-user-tie text-white text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Direktori PPAT & Notaris</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Temukan PPAT dan Notaris terpercaya di Bogor dan Depok lengkap dengan kontak dan wilayah kerja.</p>
                <span class="inline-block mt-4 text-xs text-green-700 bg-green-50 border border-green-200 px-2 py-1 rounded-full"><i class="fas fa-globe mr-1"></i> Gratis</span>
            </div>

            <!-- RAB -->
            <div class="bg-white rounded-2xl p-6 shadow-md border border-green-100">
                <div class="w-14 h-14 bg-orange-500 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-hard-hat text-white text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Kalkulator RAB Bangunan</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Estimasi rencana anggaran biaya pembangunan rumah berdasarkan luas, lantai, dan tipe finishing.</p>
                <span class="inline-block mt-4 text-xs text-primary bg-green-50 border border-green-200 px-2 py-1 rounded-full"><i class="fas fa-crown mr-1"></i> Member</span>
            </div>

            <!-- Cash Flow -->
            <div class="bg-white rounded-2xl p-6 shadow-md border border-green-100">
                <div class="w-14 h-14 bg-purple-500 rounded-xl flex items-center justify-center mb-4">
                    <i class="fas fa-chart-line text-white text-2xl"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 mb-2">Cash Flow Rencana Rumah</h3>
                <p class="text-gray-500 text-sm leading-relaxed">Rencanakan keuangan pembangunan rumah dengan proyeksi cash flow dan skenario KPR 3 tenor.</p>
                <span class="inline-block mt-4 text-xs text-primary bg-green-50 border border-green-200 px-2 py-1 rounded-full"><i class="fas fa-crown mr-1"></i> Member</span>
            </div>
        </div>
    </div>
</section>

<!-- Latest Articles -->
@if($latestArticles->count() > 0)
<section class="py-16 px-4 bg-white">
    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-10">
            <div>
                <h2 class="text-3xl font-bold text-primary mb-2">Informasi Terbaru</h2>
                <p class="text-gray-500">Artikel dan berita terkini seputar pertanahan</p>
            </div>
            <a href="{{ route('articles.index') }}" class="hidden md:flex items-center text-primary font-medium hover:text-primary-light transition">
                Lihat Semua <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($latestArticles as $article)
            <a href="{{ route('articles.show', $article->slug) }}" class="card-hover bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden block">
                <div class="bg-gradient-to-br from-primary to-secondary h-40 flex items-center justify-center">
                    <i class="fas fa-newspaper text-white text-4xl opacity-50"></i>
                </div>
                <div class="p-5">
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold mb-3
                        @if($article->category == 'Pertanahan') bg-green-100 text-green-700
                        @elseif($article->category == 'Properti') bg-blue-100 text-blue-700
                        @elseif($article->category == 'Perbankan') bg-purple-100 text-purple-700
                        @elseif($article->category == 'Hukum') bg-red-100 text-red-700
                        @else bg-gray-100 text-gray-600 @endif">
                        {{ $article->category }}
                    </span>
                    <h3 class="font-bold text-gray-800 mb-2 line-clamp-2 leading-tight">{{ $article->title }}</h3>
                    <p class="text-gray-500 text-sm line-clamp-2 mb-3">{{ $article->excerpt }}</p>
                    <div class="flex items-center text-xs text-gray-400">
                        <i class="fas fa-calendar mr-1"></i>
                        {{ $article->published_at?->format('d M Y') }}
                    </div>
                </div>
            </a>
            @endforeach
        </div>
        <div class="text-center mt-8 md:hidden">
            <a href="{{ route('articles.index') }}" class="inline-flex items-center text-primary font-medium border border-primary px-6 py-3 rounded-xl hover:bg-primary hover:text-white transition">
                Lihat Semua Artikel <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>
@endif

<!-- Konsultasi Berbayar CTA Section -->
<section class="py-16 px-4 bg-cream" id="konsultasi">
    <div class="max-w-4xl mx-auto text-center">
        <div class="inline-flex items-center bg-primary bg-opacity-10 rounded-full px-4 py-2 mb-4">
            <i class="fas fa-comments text-primary mr-2"></i>
            <span class="text-primary text-sm font-semibold">Konsultasi Langsung</span>
        </div>
        <h2 class="text-3xl font-bold text-primary mb-3">Chat dengan Konsultan Ahli</h2>
        <p class="text-gray-600 mb-8 max-w-xl mx-auto">Konsultasikan masalah pertanahan Anda secara langsung dengan konsultan berpengalaman. Bayar per menit, tanpa komitmen.</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('konsultasi.index') }}" class="bg-primary text-white px-8 py-3 rounded-xl font-semibold hover:bg-primary-light transition inline-flex items-center justify-center">
                <i class="fas fa-video mr-2"></i> Mulai Konsultasi
            </a>
            <a href="{{ route('subscribe') }}" class="bg-white text-primary border-2 border-primary px-8 py-3 rounded-xl font-semibold hover:bg-cream transition inline-flex items-center justify-center">
                <i class="fas fa-crown mr-2"></i> Lihat Paket
            </a>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-16 px-4 bg-primary text-white">
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold mb-4">Mengapa Memilih SiKontan?</h2>
                <p class="text-green-200 mb-6 leading-relaxed">
                    SiKontan hadir sebagai solusi digital terpadu untuk kebutuhan konsultasi pertanahan masyarakat Indonesia, khususnya wilayah Bogor dan Depok.
                </p>
                <ul class="space-y-4">
                    <li class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-accent rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-check text-primary text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold">AI Chatbot Terlatih Khusus</p>
                            <p class="text-green-200 text-sm">Ditenagai Claude AI dengan pengetahuan mendalam tentang hukum pertanahan Indonesia</p>
                        </div>
                    </li>
                    <li class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-accent rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-check text-primary text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold">Informasi Terupdate</p>
                            <p class="text-green-200 text-sm">Artikel dan panduan selalu diperbarui sesuai regulasi terkini</p>
                        </div>
                    </li>
                    <li class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-accent rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-check text-primary text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold">Kalkulator Lengkap & Akurat</p>
                            <p class="text-green-200 text-sm">Estimasi biaya legalitas, RAB bangunan, dan proyeksi keuangan dalam satu platform</p>
                        </div>
                    </li>
                    <li class="flex items-start space-x-3">
                        <div class="w-8 h-8 bg-accent rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-check text-primary text-sm"></i>
                        </div>
                        <div>
                            <p class="font-semibold">Direktori PPAT Terpercaya</p>
                            <p class="text-green-200 text-sm">Database PPAT dan Notaris terverifikasi di Bogor dan Depok</p>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white bg-opacity-10 rounded-2xl p-6 text-center">
                    <i class="fas fa-robot text-accent text-4xl mb-3"></i>
                    <p class="font-bold text-lg">AI Chatbot</p>
                    <p class="text-green-200 text-sm">Konsultasi 24/7</p>
                </div>
                <div class="bg-white bg-opacity-10 rounded-2xl p-6 text-center">
                    <i class="fas fa-calculator text-accent text-4xl mb-3"></i>
                    <p class="font-bold text-lg">3 Kalkulator</p>
                    <p class="text-green-200 text-sm">Estimasi Akurat</p>
                </div>
                <div class="bg-white bg-opacity-10 rounded-2xl p-6 text-center">
                    <i class="fas fa-user-tie text-accent text-4xl mb-3"></i>
                    <p class="font-bold text-lg">15+ PPAT</p>
                    <p class="text-green-200 text-sm">Terverifikasi</p>
                </div>
                <div class="bg-white bg-opacity-10 rounded-2xl p-6 text-center">
                    <i class="fas fa-shield-alt text-accent text-4xl mb-3"></i>
                    <p class="font-bold text-lg">Terpercaya</p>
                    <p class="text-green-200 text-sm">Data Akurat</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
