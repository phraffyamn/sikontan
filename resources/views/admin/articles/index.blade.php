@extends('layouts.admin')

@section('title', 'Manajemen Artikel')
@section('page-title', 'Manajemen Artikel')

@section('content')
<div class="space-y-4">
    <div class="flex justify-between items-center">
        <p class="text-gray-500 text-sm">Total: {{ $articles->total() }} artikel</p>
        <a href="{{ route('admin.articles.create') }}" class="bg-primary text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-green-700 transition">
            <i class="fas fa-plus mr-2"></i>Tambah Artikel
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-3 text-left text-gray-500 font-medium">Judul</th>
                    <th class="px-4 py-3 text-left text-gray-500 font-medium hidden md:table-cell">Kategori</th>
                    <th class="px-4 py-3 text-left text-gray-500 font-medium hidden lg:table-cell">Tanggal</th>
                    <th class="px-4 py-3 text-center text-gray-500 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($articles as $article)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <p class="font-medium text-gray-800 line-clamp-1">{{ $article->title }}</p>
                        <p class="text-xs text-gray-400">{{ $article->slug }}</p>
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        <span class="px-2 py-1 rounded-full text-xs font-medium
                            @if($article->category == 'Pertanahan') bg-green-100 text-green-700
                            @elseif($article->category == 'Properti') bg-blue-100 text-blue-700
                            @elseif($article->category == 'Perbankan') bg-purple-100 text-purple-700
                            @elseif($article->category == 'Hukum') bg-red-100 text-red-700
                            @else bg-gray-100 text-gray-600 @endif">
                            {{ $article->category }}
                        </span>
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell text-gray-500 text-xs">
                        {{ $article->published_at?->format('d M Y') ?? 'Draft' }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('articles.show', $article->slug) }}" target="_blank" class="text-gray-400 hover:text-blue-500 p-1.5 rounded-lg hover:bg-blue-50 transition" title="Lihat">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.articles.edit', $article) }}" class="text-gray-400 hover:text-primary p-1.5 rounded-lg hover:bg-green-50 transition" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-500 p-1.5 rounded-lg hover:bg-red-50 transition" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-12 text-center text-gray-400">
                        <i class="fas fa-newspaper text-4xl mb-3"></i>
                        <p>Belum ada artikel. <a href="{{ route('admin.articles.create') }}" class="text-primary hover:underline">Buat artikel baru</a></p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $articles->links() }}</div>
</div>
@endsection
