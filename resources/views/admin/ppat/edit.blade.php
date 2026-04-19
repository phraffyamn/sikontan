@extends('layouts.admin')

@section('title', 'Edit PPAT/Notaris')
@section('page-title', 'Edit Data PPAT/Notaris')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <form method="POST" action="{{ route('admin.ppat.update', $ppat) }}">
            @csrf @method('PUT')
            <div class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama *</label>
                        <input type="text" name="nama" value="{{ old('nama', $ppat->nama) }}" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Gelar</label>
                        <input type="text" name="gelar" value="{{ old('gelar', $ppat->gelar) }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis *</label>
                        <select name="jenis" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary bg-white">
                            <option value="PPAT" {{ old('jenis', $ppat->jenis) == 'PPAT' ? 'selected' : '' }}>PPAT</option>
                            <option value="Notaris" {{ old('jenis', $ppat->jenis) == 'Notaris' ? 'selected' : '' }}>Notaris</option>
                            <option value="Keduanya" {{ old('jenis', $ppat->jenis) == 'Keduanya' ? 'selected' : '' }}>PPAT & Notaris</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kota *</label>
                        <select name="kota" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary bg-white">
                            <option value="Bogor" {{ old('kota', $ppat->kota) == 'Bogor' ? 'selected' : '' }}>Bogor</option>
                            <option value="Depok" {{ old('kota', $ppat->kota) == 'Depok' ? 'selected' : '' }}>Depok</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                        <select name="aktif" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary bg-white">
                            <option value="1" {{ old('aktif', $ppat->aktif) ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ !old('aktif', $ppat->aktif) ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">No. SK</label>
                    <input type="text" name="no_sk" value="{{ old('no_sk', $ppat->no_sk) }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Kantor</label>
                    <textarea name="alamat" rows="3"
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary resize-none">{{ old('alamat', $ppat->alamat) }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">No. Telepon</label>
                        <input type="text" name="telp" value="{{ old('telp', $ppat->telp) }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email', $ppat->email) }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                </div>

                <div class="flex justify-between pt-2">
                    <a href="{{ route('admin.ppat.index') }}" class="bg-gray-100 text-gray-600 px-6 py-3 rounded-xl font-medium hover:bg-gray-200 transition">
                        Batal
                    </a>
                    <button type="submit" class="bg-primary text-white px-8 py-3 rounded-xl font-semibold hover:bg-green-700 transition">
                        <i class="fas fa-save mr-2"></i>Update Data
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
