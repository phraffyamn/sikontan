@extends('layouts.app')

@section('title', 'Pembayaran - SiKontan')

@section('content')
<div class="bg-cream min-h-screen py-16 px-4">
    <div class="max-w-lg mx-auto">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h1 class="text-2xl font-bold text-primary mb-6">Pembayaran</h1>

            @if(session('warning'))
            <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl mb-5">
                <i class="fas fa-exclamation-triangle mr-2"></i>{{ session('warning') }}
            </div>
            @endif

            <!-- Order Summary -->
            <div class="bg-cream rounded-xl p-5 mb-6">
                <h3 class="font-semibold text-gray-800 mb-3">Ringkasan Pesanan</h3>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Topik</span>
                        <span class="font-medium text-gray-800">{{ $session->topic }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Paket</span>
                        <span class="font-medium text-gray-800">{{ $session->package?->name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Durasi</span>
                        <span class="font-medium text-gray-800">{{ $session->duration_minutes }} menit</span>
                    </div>
                    <div class="border-t border-gray-200 pt-2 mt-2 flex justify-between">
                        <span class="font-semibold text-gray-800">Total</span>
                        <span class="font-bold text-primary text-lg">Rp {{ number_format($session->price_paid, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Payment Method -->
            <form method="POST" action="{{ route('konsultasi.payment.process', $session) }}" x-data="{ method: 'transfer' }">
                @csrf
                <h3 class="font-semibold text-gray-800 mb-3">Metode Pembayaran</h3>
                <div class="space-y-3 mb-6">
                    <label class="flex items-center p-4 border-2 rounded-xl cursor-pointer transition"
                           :class="method === 'transfer' ? 'border-primary bg-green-50' : 'border-gray-200'">
                        <input type="radio" name="payment_method" value="transfer" x-model="method" class="mr-3">
                        <div>
                            <p class="font-medium text-gray-800"><i class="fas fa-university mr-2 text-primary"></i>Transfer Bank</p>
                            <p class="text-gray-500 text-xs">BCA / Mandiri / BNI / BRI</p>
                        </div>
                    </label>
                    <label class="flex items-center p-4 border-2 rounded-xl cursor-pointer transition"
                           :class="method === 'cod' ? 'border-primary bg-green-50' : 'border-gray-200'">
                        <input type="radio" name="payment_method" value="cod" x-model="method" class="mr-3">
                        <div>
                            <p class="font-medium text-gray-800"><i class="fas fa-money-bill mr-2 text-green-600"></i>Bayar Nanti (Demo)</p>
                            <p class="text-gray-500 text-xs">Khusus demo — simulasi pembayaran langsung</p>
                        </div>
                    </label>
                </div>

                <div x-show="method === 'transfer'" class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-5">
                    <p class="text-sm text-blue-800 font-medium mb-2"><i class="fas fa-info-circle mr-1"></i>Instruksi Transfer</p>
                    <p class="text-sm text-blue-700">Transfer ke: <strong>BCA 1234567890 a.n. SiKontan</strong></p>
                    <p class="text-sm text-blue-700 mt-1">Nominal: <strong>Rp {{ number_format($session->price_paid, 0, ',', '.') }}</strong></p>
                    <p class="text-xs text-blue-500 mt-2">Klik "Konfirmasi Pembayaran" setelah transfer selesai.</p>
                </div>

                <button type="submit" class="w-full bg-primary text-white py-3 rounded-xl font-semibold hover:bg-primary-light transition">
                    <i class="fas fa-check mr-2"></i> Konfirmasi Pembayaran
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
