@extends('layouts.admin')

@section('title', 'Tambah Artikel')
@section('page-title', 'Tambah Artikel Baru')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <form method="POST" action="{{ route('admin.articles.store') }}" x-data="{ loading: false }" @submit="loading = true">
            @csrf
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Artikel *</label>
                    <input type="text" name="title" value="{{ old('title') }}" required
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary"
                           placeholder="Judul artikel yang menarik">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori *</label>
                        <select name="category" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary bg-white">
                            @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ old('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Publikasi</label>
                        <input type="datetime-local" name="published_at" value="{{ old('published_at', now()->format('Y-m-d\TH:i')) }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Excerpt / Ringkasan</label>
                    <textarea name="excerpt" rows="2"
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary resize-none"
                              placeholder="Ringkasan singkat artikel (opsional, akan auto-generate dari konten jika kosong)">{{ old('excerpt') }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Konten Artikel *</label>
                    <textarea name="content" rows="18" required
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary resize-y font-mono text-sm"
                              placeholder="Tulis konten artikel di sini... Gunakan baris baru untuk paragraf baru.">{{ old('content') }}</textarea>
                    <p class="text-xs text-gray-400 mt-1">Gunakan enter/baris baru untuk paragraf. Format teks akan ditampilkan otomatis.</p>
                </div>

                <div class="flex justify-between pt-2">
                    <a href="{{ route('admin.articles.index') }}" class="bg-gray-100 text-gray-600 px-6 py-3 rounded-xl font-medium hover:bg-gray-200 transition">
                        Batal
                    </a>
                    <button type="submit" :disabled="loading" class="bg-primary text-white px-8 py-3 rounded-xl font-semibold hover:bg-green-700 transition disabled:opacity-70">
                        <span x-show="!loading"><i class="fas fa-save mr-2"></i>Simpan Artikel</span>
                        <span x-show="loading" x-cloak><i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
