@extends('layouts.admin')

@section('title', 'Edit Knowledge Base')
@section('page-title', 'Edit Knowledge Base')

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ route('admin.knowledge-base.update', $knowledgeBase) }}">
            @csrf @method('PUT')
            <div class="space-y-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Judul *</label>
                    <input type="text" name="title" value="{{ old('title', $knowledgeBase->title) }}" required
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                    @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                        <select name="category" required class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                            @foreach(['regulasi', 'prosedur', 'biaya', 'template'] as $cat)
                            <option value="{{ $cat }}" {{ old('category', $knowledgeBase->category) === $cat ? 'selected' : '' }}>
                                {{ ucfirst($cat) }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Urutan</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $knowledgeBase->sort_order) }}"
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Konten *</label>
                    <textarea name="content" rows="10" required
                              class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary text-sm font-mono resize-y">{{ old('content', $knowledgeBase->content) }}</textarea>
                </div>
                <div class="flex items-center space-x-2">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                           {{ old('is_active', $knowledgeBase->is_active) ? 'checked' : '' }} class="rounded">
                    <label for="is_active" class="text-sm font-medium text-gray-700">Aktif</label>
                </div>
            </div>
            <div class="flex items-center space-x-3 mt-6 pt-5 border-t border-gray-100">
                <button type="submit" class="bg-primary text-white px-6 py-2.5 rounded-xl text-sm font-medium hover:bg-primary-light transition">
                    <i class="fas fa-save mr-2"></i> Perbarui
                </button>
                <a href="{{ route('admin.knowledge-base.index') }}" class="text-gray-500 hover:text-gray-700 text-sm">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
