@extends('layouts.member')

@section('title', 'Dokumen & Template')
@section('page-title', 'Dokumen & Template')

@section('content')
<div class="bg-cream min-h-screen py-8 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-primary">Dokumen & Template</h1>
                <p class="text-gray-500 text-sm mt-1">Template dokumen pertanahan siap pakai</p>
            </div>
            <a href="{{ route('member.dashboard') }}" class="text-primary hover:text-primary-light text-sm flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Dashboard
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach([
                ['icon' => 'fa-file-contract', 'color' => 'bg-primary', 'title' => 'Surat Perjanjian Jual Beli (SPJB)', 'desc' => 'Template SPJB tanah yang umum digunakan sebelum proses AJB di PPAT.'],
                ['icon' => 'fa-file-invoice', 'color' => 'bg-blue-500', 'title' => 'Surat Kuasa Jual', 'desc' => 'Template surat kuasa untuk mewakilkan penjualan properti kepada pihak lain.'],
                ['icon' => 'fa-receipt', 'color' => 'bg-accent', 'title' => 'Kwitansi Jual Beli', 'desc' => 'Format kwitansi standar untuk transaksi jual beli properti.'],
                ['icon' => 'fa-file-alt', 'color' => 'bg-secondary', 'title' => 'Checklist Dokumen AJB', 'desc' => 'Daftar lengkap dokumen yang dibutuhkan untuk proses AJB di PPAT.'],
                ['icon' => 'fa-calculator', 'color' => 'bg-orange-500', 'title' => 'Panduan Hitung BPHTB', 'desc' => 'Panduan lengkap cara menghitung BPHTB untuk pembeli dan penjual.'],
                ['icon' => 'fa-book', 'color' => 'bg-purple-500', 'title' => 'Panduan Balik Nama Sertifikat', 'desc' => 'Langkah-langkah proses balik nama sertifikat di BPN/ATR.'],
            ] as $doc)
            <div class="bg-white rounded-2xl p-5 shadow-md border border-green-50 flex items-start space-x-4">
                <div class="w-12 h-12 {{ $doc['color'] }} rounded-xl flex items-center justify-center flex-shrink-0">
                    <i class="fas {{ $doc['icon'] }} text-white text-lg"></i>
                </div>
                <div class="flex-1">
                    <h3 class="font-bold text-gray-800 mb-1 text-sm">{{ $doc['title'] }}</h3>
                    <p class="text-gray-500 text-xs leading-relaxed mb-3">{{ $doc['desc'] }}</p>
                    <span class="inline-block text-xs text-gray-400 bg-gray-100 px-3 py-1 rounded-full">
                        <i class="fas fa-clock mr-1"></i> Segera hadir
                    </span>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-8 bg-primary bg-opacity-5 border border-primary border-opacity-20 rounded-2xl p-6 text-center">
            <i class="fas fa-bell text-primary text-2xl mb-3"></i>
            <p class="text-primary font-medium mb-1">Dokumen dalam persiapan</p>
            <p class="text-gray-500 text-sm">Template akan segera tersedia. Hubungi kami untuk mendapatkan dokumen lebih cepat.</p>
        </div>
    </div>
</div>
@endsection
