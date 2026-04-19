@extends('layouts.member')

@section('title', 'Riwayat Konsultasi')
@section('page-title', 'Riwayat Konsultasi')

@section('content')
<div class="bg-cream min-h-screen py-8 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-primary">Riwayat Konsultasi</h1>
                <p class="text-gray-500 text-sm mt-1">Semua sesi chat AI Anda</p>
            </div>
            <a href="{{ route('member.dashboard') }}" class="text-primary hover:text-primary-light text-sm flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Dashboard
            </a>
        </div>

        @if($sessions->count() > 0)
        <div class="space-y-3">
            @foreach($sessions as $session)
            <div class="bg-white rounded-2xl p-5 shadow-md border border-green-50 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-10 h-10 bg-primary bg-opacity-10 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-comments text-primary"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-800">{{ $session->title ?? 'Sesi Konsultasi' }}</p>
                        <p class="text-gray-400 text-xs mt-0.5">
                            {{ $session->messages_count }} pesan &bull; {{ $session->created_at->format('d M Y, H:i') }}
                        </p>
                    </div>
                </div>
                <a href="{{ route('chat.index') }}" class="text-primary hover:text-primary-light text-sm font-medium">
                    Lanjutkan <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $sessions->links() }}</div>
        @else
        <div class="bg-white rounded-2xl p-12 shadow-md text-center">
            <i class="fas fa-comments text-gray-300 text-5xl mb-4"></i>
            <h3 class="text-gray-500 font-medium mb-2">Belum ada riwayat konsultasi</h3>
            <p class="text-gray-400 text-sm mb-6">Mulai chat dengan AI Chatbot untuk memulai konsultasi.</p>
            <a href="{{ route('chat.index') }}" class="bg-primary text-white px-6 py-3 rounded-xl text-sm font-semibold hover:bg-primary-light transition">
                <i class="fas fa-robot mr-2"></i> Mulai Konsultasi
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
