<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - SiKontan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config = { theme: { extend: { colors: { 'primary': '#2F6B3F', 'accent': '#F7C85C', 'cream': '#FFF6C0' } } } }</script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-primary min-h-screen flex items-center justify-center px-4">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-accent rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-map-marked-alt text-primary text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-white">SiKontan Admin</h1>
            <p class="text-green-200 mt-1">Panel Administrasi</p>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl p-8">
            @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-5 text-sm">
                {{ session('success') }}
            </div>
            @endif
            @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-5 text-sm">
                @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
                @endforeach
            </div>
            @endif

            <form method="POST" action="{{ route('admin.login') }}" x-data="{ loading: false }" @submit="loading = true">
                @csrf
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email Admin</label>
                        <div class="relative">
                            <i class="fas fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                   class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary"
                                   placeholder="admin@sikontan.id">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="password" name="password" required
                                   class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary"
                                   placeholder="Masukkan password">
                        </div>
                    </div>
                </div>
                <button type="submit" :disabled="loading"
                        class="w-full mt-6 bg-primary text-white py-3 rounded-xl font-bold hover:bg-green-700 transition disabled:opacity-70">
                    <span x-show="!loading"><i class="fas fa-sign-in-alt mr-2"></i>Masuk ke Panel Admin</span>
                    <span x-show="loading" x-cloak><i class="fas fa-spinner fa-spin mr-2"></i>Memverifikasi...</span>
                </button>
            </form>

            <div class="mt-6 p-4 bg-cream rounded-xl text-sm text-gray-600">
                <p class="font-semibold mb-1"><i class="fas fa-info-circle mr-1 text-primary"></i>Demo Credentials:</p>
                <p>Email: <span class="font-mono text-primary">admin@sikontan.id</span></p>
                <p>Password: <span class="font-mono text-primary">admin123</span></p>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('home') }}" class="text-sm text-gray-400 hover:text-primary">
                    <i class="fas fa-arrow-left mr-1"></i>Kembali ke Website
                </a>
            </div>
        </div>
    </div>
</body>
</html>
