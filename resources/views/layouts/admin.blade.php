<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - SiKontan Admin</title>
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
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
    @stack('styles')
</head>
<body class="bg-gray-100 font-sans" x-data="{ sidebarOpen: true, mobileOpen: false }">

    <!-- Admin Layout -->
    <div class="flex h-screen overflow-hidden">

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'w-64' : 'w-16'"
               class="bg-primary text-white transition-all duration-300 flex-shrink-0 hidden lg:flex flex-col">
            <!-- Logo -->
            <div class="flex items-center px-4 h-16 border-b border-green-700">
                <div class="w-8 h-8 bg-accent rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-map-marked-alt text-primary text-sm"></i>
                </div>
                <div x-show="sidebarOpen" x-cloak class="ml-3 overflow-hidden">
                    <p class="font-bold text-sm">SiKontan</p>
                    <p class="text-green-300 text-xs">Admin Panel</p>
                </div>
            </div>

            <!-- Nav -->
            <nav class="flex-1 py-4 overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-sm hover:bg-primary-light transition {{ request()->routeIs('admin.dashboard') ? 'bg-primary-light' : '' }}">
                    <i class="fas fa-tachometer-alt w-5 text-center flex-shrink-0"></i>
                    <span x-show="sidebarOpen" x-cloak class="ml-3">Dashboard</span>
                </a>
                <a href="{{ route('admin.articles.index') }}" class="flex items-center px-4 py-3 text-sm hover:bg-primary-light transition {{ request()->routeIs('admin.articles.*') ? 'bg-primary-light' : '' }}">
                    <i class="fas fa-newspaper w-5 text-center flex-shrink-0"></i>
                    <span x-show="sidebarOpen" x-cloak class="ml-3">Artikel</span>
                </a>
                <a href="{{ route('admin.consultations.index') }}" class="flex items-center px-4 py-3 text-sm hover:bg-primary-light transition {{ request()->routeIs('admin.consultations.*') ? 'bg-primary-light' : '' }}">
                    <i class="fas fa-envelope w-5 text-center flex-shrink-0"></i>
                    <span x-show="sidebarOpen" x-cloak class="ml-3">Konsultasi</span>
                </a>
                <a href="{{ route('admin.ppat.index') }}" class="flex items-center px-4 py-3 text-sm hover:bg-primary-light transition {{ request()->routeIs('admin.ppat.*') ? 'bg-primary-light' : '' }}">
                    <i class="fas fa-user-tie w-5 text-center flex-shrink-0"></i>
                    <span x-show="sidebarOpen" x-cloak class="ml-3">PPAT & Notaris</span>
                </a>
                <a href="{{ route('admin.chats.index') }}" class="flex items-center px-4 py-3 text-sm hover:bg-primary-light transition {{ request()->routeIs('admin.chats.*') ? 'bg-primary-light' : '' }}">
                    <i class="fas fa-comments w-5 text-center flex-shrink-0"></i>
                    <span x-show="sidebarOpen" x-cloak class="ml-3">Log Chat</span>
                </a>
                <a href="{{ route('admin.subscriptions.index') }}" class="flex items-center px-4 py-3 text-sm hover:bg-primary-light transition {{ request()->routeIs('admin.subscriptions.*') ? 'bg-primary-light' : '' }}">
                    <i class="fas fa-crown w-5 text-center flex-shrink-0"></i>
                    <span x-show="sidebarOpen" x-cloak class="ml-3">Subscriber</span>
                </a>
                <a href="{{ route('admin.knowledge-base.index') }}" class="flex items-center px-4 py-3 text-sm hover:bg-primary-light transition {{ request()->routeIs('admin.knowledge-base.*') ? 'bg-primary-light' : '' }}">
                    <i class="fas fa-book w-5 text-center flex-shrink-0"></i>
                    <span x-show="sidebarOpen" x-cloak class="ml-3">Knowledge Base</span>
                </a>
                <a href="{{ route('admin.konsultasi.index') }}" class="flex items-center px-4 py-3 text-sm hover:bg-primary-light transition {{ request()->routeIs('admin.konsultasi.*') ? 'bg-primary-light' : '' }}">
                    <i class="fas fa-video w-5 text-center flex-shrink-0"></i>
                    <span x-show="sidebarOpen" x-cloak class="ml-3">Konsultasi Berbayar</span>
                </a>
                <div class="border-t border-green-700 my-3"></div>
                <a href="{{ route('home') }}" class="flex items-center px-4 py-3 text-sm hover:bg-primary-light transition">
                    <i class="fas fa-globe w-5 text-center flex-shrink-0"></i>
                    <span x-show="sidebarOpen" x-cloak class="ml-3">Lihat Website</span>
                </a>
            </nav>

            <!-- Toggle -->
            <button @click="sidebarOpen = !sidebarOpen" class="p-4 border-t border-green-700 text-green-300 hover:text-white">
                <i :class="sidebarOpen ? 'fa-chevron-left' : 'fa-chevron-right'" class="fas"></i>
            </button>
        </aside>

        <!-- Main -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm h-16 flex items-center justify-between px-4 lg:px-6">
                <div class="flex items-center space-x-4">
                    <button @click="mobileOpen = !mobileOpen" class="lg:hidden text-gray-600">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h1 class="text-lg font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center space-x-3">
                    <span class="text-sm text-gray-600">{{ auth()->user()->name ?? 'Admin' }}</span>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-50 text-red-600 px-3 py-2 rounded-lg text-sm hover:bg-red-100 transition">
                            <i class="fas fa-sign-out-alt mr-1"></i> Keluar
                        </button>
                    </form>
                </div>
            </header>

            <!-- Flash Messages -->
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     class="mx-4 lg:mx-6 mt-4 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg flex items-center justify-between">
                    <span><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</span>
                    <button @click="show = false"><i class="fas fa-times text-sm"></i></button>
                </div>
            @endif

            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                     class="mx-4 lg:mx-6 mt-4 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg flex items-center justify-between">
                    <span><i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}</span>
                    <button @click="show = false"><i class="fas fa-times text-sm"></i></button>
                </div>
            @endif

            @if($errors->any())
                <div class="mx-4 lg:mx-6 mt-4 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
                    <p class="font-semibold mb-1"><i class="fas fa-exclamation-triangle mr-2"></i>Terjadi kesalahan:</p>
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-4 lg:p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div x-show="mobileOpen" x-cloak @click="mobileOpen = false"
         class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"></div>
    <div x-show="mobileOpen" x-cloak
         class="fixed left-0 top-0 h-full w-64 bg-primary z-50 lg:hidden overflow-y-auto">
        <div class="flex items-center px-4 h-16 border-b border-green-700">
            <div class="w-8 h-8 bg-accent rounded-full flex items-center justify-center">
                <i class="fas fa-map-marked-alt text-primary text-sm"></i>
            </div>
            <div class="ml-3">
                <p class="font-bold text-white text-sm">SiKontan Admin</p>
            </div>
        </div>
        <nav class="py-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-white text-sm hover:bg-primary-light">
                <i class="fas fa-tachometer-alt w-5"></i><span class="ml-3">Dashboard</span>
            </a>
            <a href="{{ route('admin.articles.index') }}" class="flex items-center px-4 py-3 text-white text-sm hover:bg-primary-light">
                <i class="fas fa-newspaper w-5"></i><span class="ml-3">Artikel</span>
            </a>
            <a href="{{ route('admin.consultations.index') }}" class="flex items-center px-4 py-3 text-white text-sm hover:bg-primary-light">
                <i class="fas fa-envelope w-5"></i><span class="ml-3">Konsultasi</span>
            </a>
            <a href="{{ route('admin.ppat.index') }}" class="flex items-center px-4 py-3 text-white text-sm hover:bg-primary-light">
                <i class="fas fa-user-tie w-5"></i><span class="ml-3">PPAT & Notaris</span>
            </a>
            <a href="{{ route('admin.chats.index') }}" class="flex items-center px-4 py-3 text-white text-sm hover:bg-primary-light">
                <i class="fas fa-comments w-5"></i><span class="ml-3">Log Chat</span>
            </a>
            <a href="{{ route('admin.subscriptions.index') }}" class="flex items-center px-4 py-3 text-white text-sm hover:bg-primary-light">
                <i class="fas fa-crown w-5"></i><span class="ml-3">Subscriber</span>
            </a>
            <a href="{{ route('admin.knowledge-base.index') }}" class="flex items-center px-4 py-3 text-white text-sm hover:bg-primary-light">
                <i class="fas fa-book w-5"></i><span class="ml-3">Knowledge Base</span>
            </a>
            <a href="{{ route('admin.konsultasi.index') }}" class="flex items-center px-4 py-3 text-white text-sm hover:bg-primary-light">
                <i class="fas fa-video w-5"></i><span class="ml-3">Konsultasi Berbayar</span>
            </a>
        </nav>
    </div>

    @stack('scripts')
</body>
</html>
