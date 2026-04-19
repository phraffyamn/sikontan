@extends('layouts.app')

@section('title', 'Informasi Pertanahan')

@section('content')
<!-- Header -->
<div class="bg-primary py-12 px-4">
    <div class="max-w-7xl mx-auto text-center">
        <h1 class="text-3xl font-bold text-white mb-2"><i class="fas fa-newspaper mr-2 text-accent"></i>Informasi Pertanahan</h1>
        <p class="text-green-200">Artikel dan berita terkini seputar pertanahan, properti, dan hukum agraria</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-10">
    <!-- Search & Filter -->
    <form method="GET" action="{{ route('articles.index') }}" class="bg-white rounded-2xl shadow-md p-6 mb-8 flex flex-col md:flex-row gap-4">
        <div class="flex-1 relative">
            <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari artikel..."
                   class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary">
        </div>
        <select name="category" class="px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary bg-white">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-primary text-white px-6 py-3 rounded-xl font-medium hover:bg-primary-light transition">
            <i class="fas fa-search mr-2"></i>Cari
        </button>
        @if(request('search') || request('category'))
        <a href="{{ route('articles.index') }}" class="bg-gray-100 text-gray-600 px-6 py-3 rounded-xl font-medium hover:bg-gray-200 transition text-center">
            Reset
        </a>
        @endif
    </form>

    <!-- Category Badges -->
    <div class="flex flex-wrap gap-2 mb-6">
        <a href="{{ route('articles.index') }}"
           class="px-4 py-2 rounded-full text-sm font-medium transition {{ !request('category') ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:bg-cream border border-gray-200' }}">
            Semua
        </a>
        @foreach($categories as $cat)
        <a href="{{ route('articles.index', ['category' => $cat]) }}"
           class="px-4 py-2 rounded-full text-sm font-medium transition {{ request('category') == $cat ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:bg-cream border border-gray-200' }}">
            {{ $cat }}
        </a>
        @endforeach
    </div>

    @if($articles->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($articles as $article)
        <a href="{{ route('articles.show', $article->slug) }}" class="card-hover bg-white rounded-2xl shadow-md border border-gray-100 overflow-hidden block">
            <div class="h-44 flex items-center justify-center
                @if($article->category == 'Pertanahan') bg-gradient-to-br from-green-600 to-green-400
                @elseif($article->category == 'Properti') bg-gradient-to-br from-blue-600 to-blue-400
                @elseif($article->category == 'Perbankan') bg-gradient-to-br from-purple-600 to-purple-400
                @elseif($article->category == 'Hukum') bg-gradient-to-br from-red-600 to-red-400
                @else bg-gradient-to-br from-gray-600 to-gray-400 @endif">
                <i class="fas
                    @if($article->category == 'Pertanahan') fa-map-marked-alt
                    @elseif($article->category == 'Properti') fa-home
                    @elseif($article->category == 'Perbankan') fa-university
                    @elseif($article->category == 'Hukum') fa-balance-scale
                    @else fa-newspaper @endif
                    text-white text-4xl opacity-60"></i>
            </div>
            <div class="p-5">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold mb-3
                    @if($article->category == 'Pertanahan') bg-green-100 text-green-700
                    @elseif($article->category == 'Properti') bg-blue-100 text-blue-700
                    @elseif($article->category == 'Perbankan') bg-purple-100 text-purple-700
                    @elseif($article->category == 'Hukum') bg-red-100 text-red-700
                    @else bg-gray-100 text-gray-600 @endif">
                    {{ $article->category }}
                </span>
                <h3 class="font-bold text-gray-800 mb-2 leading-snug line-clamp-2">{{ $article->title }}</h3>
                <p class="text-gray-500 text-sm line-clamp-3 mb-4 leading-relaxed">{{ $article->excerpt }}</p>
                <div class="flex items-center justify-between text-xs text-gray-400">
                    <span><i class="fas fa-calendar mr-1"></i>{{ $article->published_at?->format('d M Y') }}</span>
                    <span class="text-primary font-medium">Baca <i class="fas fa-arrow-right ml-1"></i></span>
                </div>
            </div>
        </a>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $articles->links() }}
    </div>
    @else
    <div class="text-center py-20">
        <i class="fas fa-search text-gray-300 text-6xl mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-500 mb-2">Tidak Ada Artikel</h3>
        <p class="text-gray-400">{{ request('search') ? 'Tidak ditemukan artikel untuk pencarian "' . request('search') . '"' : 'Belum ada artikel yang dipublikasikan.' }}</p>
        @if(request('search') || request('category'))
        <a href="{{ route('articles.index') }}" class="mt-4 inline-block text-primary hover:underline">Lihat semua artikel</a>
        @endif
    </div>
    @endif
</div>
@endsection
