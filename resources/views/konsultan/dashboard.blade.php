@extends('layouts.app')

@section('title', 'Panel Konsultan - SiKontan')

@section('content')
<div class="bg-cream min-h-screen py-10 px-4">
    <div class="max-w-5xl mx-auto">

        @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-5 py-4 rounded-xl mb-6 flex items-center space-x-3">
            <i class="fas fa-check-circle text-green-500"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif
        @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-xl mb-6 flex items-center space-x-3">
            <i class="fas fa-times-circle text-red-500"></i>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-primary">Panel Konsultan</h1>
                <p class="text-gray-500 text-sm">Kelola sesi konsultasi Anda</p>
            </div>
            @if($consultant)
            <div class="flex items-center space-x-3">
                <span class="text-sm text-gray-500">Status:</span>
                <form method="POST" action="{{ route('konsultan.session.end', ['session' => 0]) }}" style="display:none"></form>
                @if($consultant->is_available)
                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">
                    <span class="w-2 h-2 bg-green-500 rounded-full inline-block mr-1 animate-pulse"></span> Online
                </span>
                @else
                <span class="bg-gray-100 text-gray-500 px-3 py-1 rounded-full text-sm font-medium">Sibuk</span>
                @endif
            </div>
            @endif
        </div>

        <!-- Waiting Sessions -->
        <div class="mb-8">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-clock text-yellow-500 mr-2"></i>
                Menunggu Konsultan ({{ $waiting->count() }})
            </h2>
            @if($waiting->isEmpty())
            <div class="bg-white rounded-2xl p-8 text-center text-gray-400 border border-gray-100 shadow-sm">
                <i class="fas fa-inbox text-3xl mb-3"></i>
                <p>Tidak ada sesi yang menunggu</p>
            </div>
            @else
            <div class="space-y-3">
                @foreach($waiting as $s)
                <div class="bg-white rounded-2xl p-5 border border-yellow-200 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $s->topic }}</p>
                        <p class="text-gray-500 text-sm">{{ $s->user->name }} • {{ $s->package?->name }} ({{ $s->duration_minutes }} menit)</p>
                        <p class="text-gray-400 text-xs mt-1">{{ $s->created_at->diffForHumans() }}</p>
                    </div>
                    <form method="POST" action="{{ route('konsultan.session.accept', $s) }}">
                        @csrf
                        <button type="submit" class="bg-green-500 text-white px-5 py-2 rounded-xl text-sm font-medium hover:bg-green-600 transition">
                            <i class="fas fa-play mr-1"></i> Terima
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        <!-- Active Sessions -->
        @if($active->count())
        <div class="mb-8">
            <h2 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-circle text-green-500 mr-2"></i>
                Sesi Aktif ({{ $active->count() }})
            </h2>
            <div class="space-y-3">
                @foreach($active as $s)
                <div class="bg-white rounded-2xl p-5 border border-green-200 shadow-sm flex items-center justify-between" x-data="{ seconds: {{ $s->remaining_seconds }} }" x-init="setInterval(() => { if(seconds > 0) seconds-- }, 1000)">
                    <div>
                        <p class="font-semibold text-gray-800">{{ $s->topic }}</p>
                        <p class="text-gray-500 text-sm">{{ $s->user->name }} • Mulai: {{ $s->started_at?->format('H:i') }}</p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <span class="font-mono font-bold text-lg" :class="seconds < 120 ? 'text-red-600' : 'text-primary'"
                              x-text="Math.floor(seconds/60).toString().padStart(2,'0') + ':' + (seconds%60).toString().padStart(2,'0')">
                            --:--
                        </span>
                        <a href="{{ route('konsultan.session.room', $s) }}" class="bg-primary text-white px-4 py-2 rounded-xl text-sm font-medium hover:bg-primary-light transition">
                            <i class="fas fa-comments mr-1"></i> Buka Chat
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Recent Completed -->
        @if($recent->count())
        <div>
            <h2 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-history text-gray-400 mr-2"></i>
                Sesi Terakhir
            </h2>
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500">Pengguna</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500">Topik</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500">Durasi</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500">Rating</th>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($recent as $s)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-3 font-medium text-gray-800">{{ $s->user->name }}</td>
                            <td class="px-5 py-3 text-gray-600 max-w-xs truncate">{{ $s->topic }}</td>
                            <td class="px-5 py-3 text-gray-500">{{ $s->package?->name }}</td>
                            <td class="px-5 py-3">
                                @if($s->rating)
                                <span class="text-yellow-500">{{ str_repeat('★', $s->rating) }}{{ str_repeat('☆', 5 - $s->rating) }}</span>
                                @else
                                <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-gray-400 text-xs">{{ $s->ended_at?->format('d M Y H:i') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
