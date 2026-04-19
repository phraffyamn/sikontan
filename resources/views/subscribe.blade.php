@extends('layouts.app')

@section('title', 'Berlangganan SiKontan')

@section('content')
<div class="bg-cream min-h-screen py-16 px-4">
    <div class="max-w-4xl mx-auto">

        @if(session('warning'))
        <div class="bg-amber-50 border border-amber-300 text-amber-800 px-5 py-4 rounded-xl mb-8 flex items-center space-x-3">
            <i class="fas fa-lock text-amber-500 text-lg"></i>
            <span>{{ session('warning') }}</span>
        </div>
        @endif

        <!-- Header -->
        <div class="text-center mb-12">
            <div class="inline-flex items-center bg-primary bg-opacity-10 rounded-full px-4 py-2 mb-4">
                <i class="fas fa-crown text-accent mr-2"></i>
                <span class="text-primary text-sm font-semibold">Member Area</span>
            </div>
            <h1 class="text-4xl font-bold text-primary mb-4">Akses Semua Fitur Premium</h1>
            <p class="text-gray-600 text-lg max-w-xl mx-auto">Dapatkan akses penuh ke AI Chatbot, semua kalkulator, dan panduan hukum pertanahan eksklusif.</p>
        </div>

        <!-- Benefit Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
            <div class="bg-white rounded-2xl p-6 shadow-md border border-green-100 flex items-start space-x-4">
                <div class="w-12 h-12 bg-primary rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-robot text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 mb-1">AI Chatbot 24/7</h3>
                    <p class="text-gray-500 text-sm">Konsultasi pertanahan kapan saja dengan AI yang terlatih khusus hukum agraria Indonesia.</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-md border border-green-100 flex items-start space-x-4">
                <div class="w-12 h-12 bg-accent rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-calculator text-primary text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 mb-1">3 Kalkulator Lengkap</h3>
                    <p class="text-gray-500 text-sm">Hitung biaya legalitas, RAB bangunan, dan proyeksi cash flow KPR dengan akurat.</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-md border border-green-100 flex items-start space-x-4">
                <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-history text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 mb-1">Riwayat Konsultasi</h3>
                    <p class="text-gray-500 text-sm">Simpan dan akses kembali semua riwayat konsultasi AI Anda kapan saja.</p>
                </div>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-md border border-green-100 flex items-start space-x-4">
                <div class="w-12 h-12 bg-purple-500 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-folder-open text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 mb-1">Dokumen & Template</h3>
                    <p class="text-gray-500 text-sm">Akses template dokumen pertanahan yang siap pakai dan panduan hukum eksklusif.</p>
                </div>
            </div>
        </div>

        <!-- Request Form (for logged-in users) -->
        @auth
            @php $hasPending = \App\Models\SubscriptionRequest::where('user_id', auth()->id())->whereIn('status', ['pending','approved'])->exists(); @endphp

            @if(auth()->user()->is_subscribed)
            <div class="bg-green-50 border border-green-200 rounded-2xl p-8 text-center">
                <i class="fas fa-check-circle text-green-500 text-4xl mb-3"></i>
                <h2 class="text-xl font-bold text-green-800 mb-2">Anda sudah menjadi Member!</h2>
                <a href="{{ route('member.dashboard') }}" class="inline-block bg-primary text-white px-6 py-3 rounded-xl font-semibold hover:bg-primary-light transition mt-3">
                    <i class="fas fa-crown mr-2"></i> Buka Member Area
                </a>
            </div>
            @elseif($hasPending)
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-8 text-center">
                <i class="fas fa-clock text-amber-500 text-4xl mb-3"></i>
                <h2 class="text-xl font-bold text-amber-800 mb-2">Permintaan sedang diproses</h2>
                <p class="text-amber-700">Permintaan berlangganan Anda sudah diterima. Admin akan mengaktifkan akses Anda dalam 1×24 jam.</p>
            </div>
            @else
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-primary mb-2">Ajukan Permintaan Berlangganan</h2>
                <p class="text-gray-500 mb-6">Isi formulir berikut dan admin kami akan mengaktifkan akses Anda dalam 1×24 jam.</p>

                @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-5">
                    <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                </div>
                @endif

                <form method="POST" action="{{ route('subscribe.request') }}">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                            <input type="text" value="{{ auth()->user()->name }}" disabled
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 text-sm text-gray-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="text" value="{{ auth()->user()->email }}" disabled
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl bg-gray-50 text-sm text-gray-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pesan / Keterangan</label>
                            <textarea name="notes" rows="3"
                                      class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary text-sm resize-none"
                                      placeholder="Ceritakan kebutuhan Anda...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="mt-5 w-full bg-primary text-white py-3 rounded-xl font-semibold hover:bg-primary-light transition">
                        <i class="fas fa-paper-plane mr-2"></i> Kirim Permintaan
                    </button>
                </form>
            </div>
            @endif
        @else
        <!-- CTA for guests -->
        <div class="bg-primary text-white rounded-2xl p-10 text-center shadow-xl">
            <i class="fas fa-crown text-accent text-5xl mb-4"></i>
            <h2 class="text-2xl font-bold mb-3">Daftar untuk Berlangganan</h2>
            <p class="text-green-200 mb-6 max-w-md mx-auto">Buat akun terlebih dahulu, lalu ajukan permintaan berlangganan. Admin akan mengaktifkan akses Anda.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('register') }}" class="bg-accent text-primary px-8 py-3 rounded-xl font-semibold hover:bg-yellow-400 transition">
                    <i class="fas fa-user-plus mr-2"></i> Daftar Akun
                </a>
                <a href="{{ route('login') }}" class="bg-white bg-opacity-20 text-white px-8 py-3 rounded-xl font-semibold hover:bg-opacity-30 transition border border-white border-opacity-40">
                    <i class="fas fa-sign-in-alt mr-2"></i> Sudah punya akun
                </a>
            </div>
        </div>
        @endauth

    </div>
</div>
@endsection
