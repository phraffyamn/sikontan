@extends('layouts.app')

@section('title', $article->title)

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <!-- Breadcrumb -->
    <nav class="text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a>
        <span class="mx-2">/</span>
        <a href="{{ route('articles.index') }}" class="hover:text-primary">Informasi</a>
        <span class="mx-2">/</span>
        <span class="text-gray-700">{{ Str::limit($article->title, 40) }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Article -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <!-- Article Header Image -->
                <div class="h-56 flex items-center justify-center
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
                        text-white text-6xl opacity-40"></i>
                </div>

                <div class="p-8">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold
                            @if($article->category == 'Pertanahan') bg-green-100 text-green-700
                            @elseif($article->category == 'Properti') bg-blue-100 text-blue-700
                            @elseif($article->category == 'Perbankan') bg-purple-100 text-purple-700
                            @elseif($article->category == 'Hukum') bg-red-100 text-red-700
                            @else bg-gray-100 text-gray-600 @endif">
                            {{ $article->category }}
                        </span>
                        <span class="text-xs text-gray-400"><i class="fas fa-calendar mr-1"></i>{{ $article->published_at?->format('d F Y') }}</span>
                    </div>

                    <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-6 leading-tight">{{ $article->title }}</h1>

                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                        {!! nl2br(e($article->content)) !!}
                    </div>

                    <!-- Share -->
                    <div class="border-t border-gray-100 mt-8 pt-6 flex flex-wrap gap-3">
                        <span class="text-sm text-gray-500 self-center">Bagikan:</span>
                        <button onclick="copyUrl()" class="flex items-center space-x-2 bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg text-sm text-gray-600 transition">
                            <i class="fas fa-link"></i><span>Salin Link</span>
                        </button>
                        <a href="https://api.whatsapp.com/send?text={{ urlencode($article->title . ' - ' . url()->current()) }}"
                           target="_blank" rel="noopener"
                           class="flex items-center space-x-2 bg-green-50 hover:bg-green-100 px-4 py-2 rounded-lg text-sm text-green-700 transition">
                            <i class="fab fa-whatsapp"></i><span>WhatsApp</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Related Articles -->
            @if($related->count() > 0)
            <div class="bg-white rounded-2xl shadow-md p-5">
                <h3 class="font-bold text-primary mb-4">Artikel Terkait</h3>
                <div class="space-y-4">
                    @foreach($related as $rel)
                    <a href="{{ route('articles.show', $rel->slug) }}" class="flex gap-3 group">
                        <div class="w-16 h-14 rounded-lg flex items-center justify-center flex-shrink-0
                            @if($rel->category == 'Pertanahan') bg-green-100
                            @elseif($rel->category == 'Properti') bg-blue-100
                            @elseif($rel->category == 'Perbankan') bg-purple-100
                            @else bg-gray-100 @endif">
                            <i class="fas fa-newspaper text-primary text-sm"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-700 group-hover:text-primary line-clamp-2 leading-tight">{{ $rel->title }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $rel->published_at?->format('d M Y') }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- AI Chatbot CTA -->
            <div class="bg-primary text-white rounded-2xl p-5">
                <div class="w-12 h-12 bg-accent rounded-xl flex items-center justify-center mb-3">
                    <i class="fas fa-robot text-primary text-xl"></i>
                </div>
                <h3 class="font-bold mb-2">Ada Pertanyaan?</h3>
                <p class="text-green-200 text-sm mb-4">Gunakan AI Chatbot kami untuk konsultasi pertanahan secara langsung.</p>
                <a href="{{ route('chat.index') }}" class="bg-accent text-primary px-4 py-2 rounded-lg text-sm font-semibold hover:bg-yellow-400 transition block text-center">
                    <i class="fas fa-robot mr-1"></i> Mulai Chatbot
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function copyUrl() {
    navigator.clipboard.writeText(window.location.href);
    alert('Link berhasil disalin!');
}
</script>
@endpush
@endsection
