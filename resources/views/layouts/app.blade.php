<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SiKontan') - Aplikasi Konsultan Pertanahan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary': '#2F6B3F',
                        'primary-light': '#3d8a52',
                        'secondary': '#7FB77E',
                        'accent': '#F7C85C',
                        'cream': '#FFF6C0',
                        'cream-dark': '#FFF0A0',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        .gradient-hero { background: linear-gradient(135deg, #2F6B3F 0%, #3d8a52 50%, #7FB77E 100%); }
        .card-hover { transition: transform 0.2s, box-shadow 0.2s; }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,0.15); }
        .nav-link { transition: color 0.2s, background-color 0.2s; }
        @media print { .no-print { display: none !important; } }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50 font-sans" x-data="{ mobileMenuOpen: false }">

    <!-- Navbar -->
    <nav class="bg-primary shadow-lg sticky top-0 z-50 no-print">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-accent rounded-full flex items-center justify-center">
                        <i class="fas fa-map-marked-alt text-primary text-lg"></i>
                    </div>
                    <div>
                        <span class="text-white font-bold text-xl">SiKontan</span>
                        <p class="text-green-200 text-xs leading-none">Konsultan Pertanahan</p>
                    </div>
                </a>

                <!-- Desktop Nav -->
                <div class="hidden lg:flex items-center space-x-1">
                    <a href="{{ route('home') }}" class="nav-link text-green-100 hover:text-white hover:bg-primary-light px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('home') ? 'bg-primary-light text-white' : '' }}">
                        <i class="fas fa-home mr-1"></i> Beranda
                    </a>
                    <a href="{{ route('articles.index') }}" class="nav-link text-green-100 hover:text-white hover:bg-primary-light px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('articles.*') ? 'bg-primary-light text-white' : '' }}">
                        <i class="fas fa-newspaper mr-1"></i> Informasi
                    </a>
                    <a href="{{ route('ppat.index') }}" class="nav-link text-green-100 hover:text-white hover:bg-primary-light px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('ppat.*') ? 'bg-primary-light text-white' : '' }}">
                        <i class="fas fa-user-tie mr-1"></i> PPAT
                    </a>
                    <a href="{{ route('konsultasi.index') }}" class="nav-link text-green-100 hover:text-white hover:bg-primary-light px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('konsultasi.*') ? 'bg-primary-light text-white' : '' }}">
                        <i class="fas fa-comments mr-1"></i> Konsultasi
                    </a>
                    @auth
                        @if(auth()->user()->is_consultant || auth()->user()->isAdmin())
                        <a href="{{ route('konsultan.dashboard') }}" class="nav-link text-green-100 hover:text-white hover:bg-primary-light px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('konsultan.*') ? 'bg-primary-light text-white' : '' }}">
                            <i class="fas fa-headset mr-1"></i> Panel Konsultan
                        </a>
                        @endif
                    @endauth
                    @auth
                        @if(auth()->user()->is_subscribed || auth()->user()->isAdmin())
                            <a href="{{ route('chat.index') }}" class="nav-link text-green-100 hover:text-white hover:bg-primary-light px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('chat.*') ? 'bg-primary-light text-white' : '' }}">
                                <i class="fas fa-robot mr-1"></i> AI Chatbot
                            </a>
                            <!-- Kalkulator Dropdown -->
                            <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                                <button class="nav-link text-green-100 hover:text-white hover:bg-primary-light px-3 py-2 rounded-md text-sm font-medium flex items-center {{ request()->routeIs('kalkulator.*') ? 'bg-primary-light text-white' : '' }}">
                                    <i class="fas fa-calculator mr-1"></i> Kalkulator <i class="fas fa-chevron-down ml-1 text-xs"></i>
                                </button>
                                <div x-show="open" x-cloak class="absolute top-full left-0 mt-1 w-56 bg-white rounded-lg shadow-xl border border-gray-100 py-1 z-50">
                                    <a href="{{ route('kalkulator.biaya-legalitas') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-cream hover:text-primary">
                                        <i class="fas fa-file-invoice-dollar mr-2 text-primary"></i> Biaya Legalitas
                                    </a>
                                    <a href="{{ route('kalkulator.rab') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-cream hover:text-primary">
                                        <i class="fas fa-hard-hat mr-2 text-primary"></i> RAB Bangunan
                                    </a>
                                    <a href="{{ route('kalkulator.cashflow') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-cream hover:text-primary">
                                        <i class="fas fa-chart-line mr-2 text-primary"></i> Cash Flow Rumah
                                    </a>
                                </div>
                            </div>
                        @endif
                    @endauth
                </div>

                <!-- Auth buttons -->
                <div class="hidden lg:flex items-center space-x-2">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="bg-accent text-primary px-4 py-2 rounded-lg text-sm font-semibold hover:bg-yellow-400 transition">
                                <i class="fas fa-tachometer-alt mr-1"></i> Dashboard
                            </a>
                        @elseif(auth()->user()->is_subscribed)
                            <!-- Member Area Dropdown -->
                            <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                                <button class="bg-accent text-primary px-4 py-2 rounded-lg text-sm font-semibold hover:bg-yellow-400 transition flex items-center">
                                    <i class="fas fa-crown mr-1"></i> Member Area <i class="fas fa-chevron-down ml-1 text-xs"></i>
                                </button>
                                <div x-show="open" x-cloak class="absolute top-full right-0 mt-1 w-52 bg-white rounded-lg shadow-xl border border-gray-100 py-1 z-50">
                                    <a href="{{ route('member.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-cream hover:text-primary">
                                        <i class="fas fa-tachometer-alt mr-2 text-primary"></i> Dashboard
                                    </a>
                                    <a href="{{ route('chat.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-cream hover:text-primary">
                                        <i class="fas fa-robot mr-2 text-primary"></i> AI Chatbot
                                    </a>
                                    <a href="{{ route('kalkulator.biaya-legalitas') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-cream hover:text-primary">
                                        <i class="fas fa-calculator mr-2 text-primary"></i> Kalkulator
                                    </a>
                                    <a href="{{ route('member.history') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-cream hover:text-primary">
                                        <i class="fas fa-history mr-2 text-primary"></i> Riwayat
                                    </a>
                                    <a href="{{ route('member.documents') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-cream hover:text-primary">
                                        <i class="fas fa-folder-open mr-2 text-primary"></i> Dokumen
                                    </a>
                                    <div class="border-t border-gray-100 my-1"></div>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                            <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('subscribe') }}" class="bg-accent text-primary px-4 py-2 rounded-lg text-sm font-semibold hover:bg-yellow-400 transition">
                                <i class="fas fa-star mr-1"></i> Berlangganan
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit" class="text-green-100 hover:text-white px-3 py-2 text-sm">
                                    <i class="fas fa-sign-out-alt mr-1"></i> Keluar
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="text-green-100 hover:text-white px-3 py-2 text-sm">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-accent text-primary px-4 py-2 rounded-lg text-sm font-semibold hover:bg-yellow-400 transition">Daftar</a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden text-white p-2">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileMenuOpen" x-cloak class="lg:hidden bg-primary-light border-t border-green-600">
            <div class="px-4 py-2 space-y-1">
                <a href="{{ route('home') }}" class="block text-green-100 hover:text-white py-2">
                    <i class="fas fa-home mr-2"></i> Beranda
                </a>
                <a href="{{ route('articles.index') }}" class="block text-green-100 hover:text-white py-2">
                    <i class="fas fa-newspaper mr-2"></i> Informasi
                </a>
                <a href="{{ route('ppat.index') }}" class="block text-green-100 hover:text-white py-2">
                    <i class="fas fa-user-tie mr-2"></i> PPAT & Notaris
                </a>
                @auth
                    @if(auth()->user()->is_subscribed || auth()->user()->isAdmin())
                        <a href="{{ route('chat.index') }}" class="block text-green-100 hover:text-white py-2">
                            <i class="fas fa-robot mr-2"></i> AI Chatbot
                        </a>
                        <a href="{{ route('kalkulator.biaya-legalitas') }}" class="block text-green-100 hover:text-white py-2">
                            <i class="fas fa-calculator mr-2"></i> Kalkulator Legalitas
                        </a>
                        <a href="{{ route('kalkulator.rab') }}" class="block text-green-100 hover:text-white py-2">
                            <i class="fas fa-hard-hat mr-2"></i> Kalkulator RAB
                        </a>
                        <a href="{{ route('kalkulator.cashflow') }}" class="block text-green-100 hover:text-white py-2">
                            <i class="fas fa-chart-line mr-2"></i> Cash Flow
                        </a>
                        <div class="border-t border-green-600 my-2"></div>
                        <a href="{{ route('member.dashboard') }}" class="block text-accent hover:text-white py-2 font-semibold">
                            <i class="fas fa-crown mr-2"></i> Member Area
                        </a>
                    @else
                        <a href="{{ route('subscribe') }}" class="block text-accent hover:text-white py-2 font-semibold">
                            <i class="fas fa-star mr-2"></i> Berlangganan
                        </a>
                    @endif
                @endauth
                <div class="border-t border-green-600 pt-2 mt-2">
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block text-green-100 hover:text-white py-2 w-full text-left">
                                <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block text-green-100 hover:text-white py-2">
                            <i class="fas fa-sign-in-alt mr-2"></i> Masuk
                        </a>
                        <a href="{{ route('register') }}" class="block text-green-100 hover:text-white py-2">
                            <i class="fas fa-user-plus mr-2"></i> Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             class="fixed top-20 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-2 no-print">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
            <button @click="show = false" class="ml-2"><i class="fas fa-times"></i></button>
        </div>
    @endif

    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             class="fixed top-20 right-4 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-2 no-print">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
            <button @click="show = false" class="ml-2"><i class="fas fa-times"></i></button>
        </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-primary text-white mt-16 no-print">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-2 mb-4">
                        <div class="w-10 h-10 bg-accent rounded-full flex items-center justify-center">
                            <i class="fas fa-map-marked-alt text-primary text-lg"></i>
                        </div>
                        <div>
                            <h3 class="text-white font-bold text-xl">SiKontan</h3>
                            <p class="text-green-200 text-xs">Aplikasi Konsultan Pertanahan</p>
                        </div>
                    </div>
                    <p class="text-green-200 text-sm leading-relaxed">
                        Platform konsultasi pertanahan terpercaya yang menyediakan informasi, alat bantu, dan panduan lengkap seputar pertanahan di Indonesia khususnya wilayah Bogor dan Depok.
                    </p>
                </div>
                <div>
                    <h4 class="font-semibold text-accent mb-3">Layanan</h4>
                    <ul class="space-y-2 text-sm text-green-200">
                        <li><a href="{{ route('chat.index') }}" class="hover:text-white"><i class="fas fa-robot mr-1"></i> AI Chatbot</a></li>
                        <li><a href="{{ route('articles.index') }}" class="hover:text-white"><i class="fas fa-newspaper mr-1"></i> Informasi</a></li>
                        <li><a href="{{ route('ppat.index') }}" class="hover:text-white"><i class="fas fa-user-tie mr-1"></i> PPAT & Notaris</a></li>
                        <li><a href="{{ route('kalkulator.biaya-legalitas') }}" class="hover:text-white"><i class="fas fa-calculator mr-1"></i> Kalkulator</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold text-accent mb-3">Kontak</h4>
                    <ul class="space-y-2 text-sm text-green-200">
                        <li><i class="fas fa-envelope mr-2"></i> info@sikontan.id</li>
                        <li><i class="fas fa-phone mr-2"></i> (0251) 123-4567</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i> Bogor, Jawa Barat</li>
                        <li class="flex space-x-3 mt-3">
                            <a href="#" class="text-green-200 hover:text-accent"><i class="fab fa-facebook fa-lg"></i></a>
                            <a href="#" class="text-green-200 hover:text-accent"><i class="fab fa-instagram fa-lg"></i></a>
                            <a href="#" class="text-green-200 hover:text-accent"><i class="fab fa-whatsapp fa-lg"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-green-700 mt-8 pt-6 text-center text-sm text-green-300">
                <p>&copy; {{ date('Y') }} SiKontan. Aplikasi Konsultan Pertanahan Indonesia. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
