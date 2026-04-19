@extends('layouts.admin')

@section('title', $package->exists ? 'Edit Paket' : 'Tambah Paket')
@section('page-title', $package->exists ? 'Edit Paket' : 'Tambah Paket')

@section('content')
<div class="max-w-lg">
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <form method="POST" action="{{ $package->exists ? route('admin.consultation-packages.update', $package) : route('admin.consultation-packages.store') }}">
            @csrf
            @if($package->exists) @method('PUT') @endif
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Paket *</label>
                    <input type="text" name="name" value="{{ old('name', $package->name) }}" required
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                    @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                    <textarea name="description" rows="3"
                              class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary text-sm resize-none">{{ old('description', $package->description) }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Durasi (menit) *</label>
                        <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $package->duration_minutes) }}" min="5" max="180" required
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Harga (Rp) *</label>
                        <input type="number" name="price" value="{{ old('price', $package->price) }}" min="0" required
                               class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Urutan</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $package->sort_order ?? 0) }}" min="0"
                           class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary text-sm">
                </div>
                <div class="flex items-center space-x-2">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                           {{ old('is_active', $package->is_active ?? true) ? 'checked' : '' }} class="rounded">
                    <label for="is_active" class="text-sm font-medium text-gray-700">Aktif</label>
                </div>
            </div>
            <div class="flex items-center space-x-3 mt-6 pt-5 border-t border-gray-100">
                <button type="submit" class="bg-primary text-white px-6 py-2.5 rounded-xl text-sm font-medium hover:bg-primary-light transition">
                    <i class="fas fa-save mr-2"></i> {{ $package->exists ? 'Perbarui' : 'Simpan' }}
                </button>
                <a href="{{ route('admin.consultation-packages.index') }}" class="text-gray-500 hover:text-gray-700 text-sm">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
