@extends('layouts.member')

@section('title', 'Dashboard Member')
@section('page-title', 'Dashboard Member')

@section('content')
<div class="space-y-6">

    <!-- Welcome -->
    <div class="flex items-center space-x-3">
        <div class="w-12 h-12 bg-primary rounded-full flex items-center justify-center">
            <i class="fas fa-user text-white text-lg"></i>
        </div>
        <div>
            <h2 class="text-xl font-bold text-primary">Selamat datang, {{ $user->name }}!</h2>
            <p class="text-gray-500 text-sm">Akses penuh ke semua fitur SiKontan</p>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 shadow-sm text-center border border-gray-100">
            <div class="text-3xl font-bold text-primary">{{ $sessionCount }}</div>
            <div class="text-gray-500 text-sm mt-1">Sesi Konsultasi</div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm text-center border border-gray-100">
            <div class="text-3xl font-bold"><i class="fas fa-crown text-accent"></i></div>
            <div class="text-gray-500 text-sm mt-1">Status Member Aktif</div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm text-center border border-gray-100">
            <div class="text-3xl font-bold text-primary">24/7</div>
            <div class="text-gray-500 text-sm mt-1">Akses AI Chatbot</div>
        </div>
    </div>

    <!-- Quick Access -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
        <h2 class="text-lg font-bold text-primary mb-4">Akses Cepat</h2>
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
            <a href="{{ route('chat.index') }}" class="flex flex-col items-center p-4 bg-primary bg-opacity-5 rounded-xl hover:bg-opacity-10 transition text-center">
                <i class="fas fa-robot text-primary text-2xl mb-2"></i>
                <span class="text-xs font-medium text-gray-700">AI Chatbot</span>
            </a>
            <a href="{{ route('kalkulator.biaya-legalitas') }}" class="flex flex-col items-center p-4 bg-accent bg-opacity-20 rounded-xl hover:bg-opacity-30 transition text-center">
                <i class="fas fa-file-invoice-dollar text-primary text-2xl mb-2"></i>
                <span class="text-xs font-medium text-gray-700">Biaya Legalitas</span>
            </a>
            <a href="{{ route('kalkulator.rab') }}" class="flex flex-col items-center p-4 bg-orange-50 rounded-xl hover:bg-orange-100 transition text-center">
                <i class="fas fa-hard-hat text-orange-500 text-2xl mb-2"></i>
                <span class="text-xs font-medium text-gray-700">Kalkulator RAB</span>
            </a>
            <a href="{{ route('member.history') }}" class="flex flex-col items-center p-4 bg-blue-50 rounded-xl hover:bg-blue-100 transition text-center">
                <i class="fas fa-history text-blue-500 text-2xl mb-2"></i>
                <span class="text-xs font-medium text-gray-700">Riwayat</span>
            </a>
        </div>
    </div>

    <!-- Account Info -->
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
        <h2 class="text-lg font-bold text-primary mb-4">Informasi Akun</h2>
        <div class="space-y-3">
            <div class="flex items-center justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500 text-sm">Nama</span>
                <span class="font-medium text-gray-800">{{ $user->name }}</span>
            </div>
            <div class="flex items-center justify-between py-2 border-b border-gray-100">
                <span class="text-gray-500 text-sm">Email</span>
                <span class="font-medium text-gray-800">{{ $user->email }}</span>
            </div>
            <div class="flex items-center justify-between py-2">
                <span class="text-gray-500 text-sm">Status</span>
                <span class="bg-green-100 text-green-700 text-xs font-semibold px-3 py-1 rounded-full">
                    <i class="fas fa-crown mr-1"></i> Member Aktif
                </span>
            </div>
        </div>
    </div>

</div>
@endsection
