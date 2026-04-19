@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Stat Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 shadow-sm border-l-4 border-primary">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Konsultasi</p>
                    <p class="text-3xl font-bold text-primary mt-1">{{ $stats['consultations'] }}</p>
                    @if($stats['pending_consultations'] > 0)
                    <span class="text-xs bg-orange-100 text-orange-700 px-2 py-0.5 rounded-full">{{ $stats['pending_consultations'] }} pending</span>
                    @endif
                </div>
                <div class="w-12 h-12 bg-primary bg-opacity-10 rounded-xl flex items-center justify-center">
                    <i class="fas fa-envelope text-primary text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border-l-4 border-secondary">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Artikel</p>
                    <p class="text-3xl font-bold text-secondary mt-1">{{ $stats['articles'] }}</p>
                    <span class="text-xs text-gray-400">Total diterbitkan</span>
                </div>
                <div class="w-12 h-12 bg-secondary bg-opacity-10 rounded-xl flex items-center justify-center">
                    <i class="fas fa-newspaper text-secondary text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border-l-4 border-accent">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">Sesi Chat AI</p>
                    <p class="text-3xl font-bold text-yellow-600 mt-1">{{ $stats['chat_sessions'] }}</p>
                    <span class="text-xs text-gray-400">Total percakapan</span>
                </div>
                <div class="w-12 h-12 bg-yellow-50 rounded-xl flex items-center justify-center">
                    <i class="fas fa-comments text-yellow-500 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-sm border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wide">PPAT & Notaris</p>
                    <p class="text-3xl font-bold text-blue-600 mt-1">{{ $stats['ppat_list'] }}</p>
                    <span class="text-xs text-gray-400">Terdaftar</span>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-tie text-blue-500 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-2xl p-5 shadow-sm">
        <h3 class="font-semibold text-gray-700 mb-4">Aksi Cepat</h3>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.articles.create') }}" class="flex items-center space-x-2 bg-primary text-white px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-green-700 transition">
                <i class="fas fa-plus"></i><span>Artikel Baru</span>
            </a>
            <a href="{{ route('admin.consultations.index', ['status' => 'pending']) }}" class="flex items-center space-x-2 bg-orange-500 text-white px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-orange-600 transition">
                <i class="fas fa-envelope-open"></i><span>Balas Konsultasi ({{ $stats['pending_consultations'] }})</span>
            </a>
            <a href="{{ route('admin.ppat.create') }}" class="flex items-center space-x-2 bg-blue-500 text-white px-4 py-2.5 rounded-xl text-sm font-medium hover:bg-blue-600 transition">
                <i class="fas fa-user-plus"></i><span>Tambah PPAT</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Consultations -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b flex justify-between items-center">
                <h3 class="font-semibold text-gray-700">Konsultasi Terbaru</h3>
                <a href="{{ route('admin.consultations.index') }}" class="text-primary text-sm hover:underline">Lihat Semua</a>
            </div>
            <div class="divide-y">
                @forelse($recentConsultations as $c)
                <div class="px-5 py-3 hover:bg-gray-50 flex items-start justify-between">
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-gray-800 text-sm truncate">{{ $c->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ $c->subject }}</p>
                        <p class="text-xs text-gray-400">{{ $c->created_at->diffForHumans() }}</p>
                    </div>
                    <div class="ml-3 flex-shrink-0">
                        <span class="text-xs px-2 py-1 rounded-full {{ $c->status == 'pending' ? 'bg-orange-100 text-orange-700' : 'bg-green-100 text-green-700' }}">
                            {{ $c->status == 'pending' ? 'Pending' : 'Dibalas' }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="px-5 py-8 text-center text-gray-400 text-sm">
                    <i class="fas fa-inbox text-3xl mb-2"></i>
                    <p>Belum ada konsultasi</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Articles -->
        <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b flex justify-between items-center">
                <h3 class="font-semibold text-gray-700">Artikel Terbaru</h3>
                <a href="{{ route('admin.articles.index') }}" class="text-primary text-sm hover:underline">Lihat Semua</a>
            </div>
            <div class="divide-y">
                @forelse($recentArticles as $a)
                <div class="px-5 py-3 hover:bg-gray-50 flex items-start justify-between">
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-gray-800 text-sm truncate">{{ $a->title }}</p>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700">{{ $a->category }}</span>
                            <span class="text-xs text-gray-400">{{ $a->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <a href="{{ route('admin.articles.edit', $a) }}" class="ml-3 text-gray-400 hover:text-primary flex-shrink-0">
                        <i class="fas fa-edit"></i>
                    </a>
                </div>
                @empty
                <div class="px-5 py-8 text-center text-gray-400 text-sm">
                    <i class="fas fa-newspaper text-3xl mb-2"></i>
                    <p>Belum ada artikel</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
