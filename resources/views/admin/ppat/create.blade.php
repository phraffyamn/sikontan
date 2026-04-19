@extends('layouts.admin')

@section('title', 'Tambah PPAT/Notaris')
@section('page-title', 'Tambah Data PPAT/Notaris')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <form method="POST" action="{{ route('admin.ppat.store') }}">
            @csrf
            <div class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama *</label>
                        <input type="text" name="nama" value="{{ old('nama') }}" required
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary"
                               placeholder="Nama PPAT/Notaris">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Gelar</label>
                        <input type="text" name="gelar" value="{{ old('gelar') }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary"
                               placeholder="S.H., M.Kn.">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis *</label>
                        <select name="jenis" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary bg-white">
                            <option value="PPAT" {{ old('jenis') == 'PPAT' ? 'selected' : '' }}>PPAT</option>
                            <option value="Notaris" {{ old('jenis') == 'Notaris' ? 'selected' : '' }}>Notaris</option>
                            <option value="Keduanya" {{ old('jenis') == 'Keduanya' ? 'selected' : '' }}>PPAT & Notaris</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kota *</label>
                        <select name="kota" required class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary bg-white">
                            <option value="Bogor" {{ old('kota') == 'Bogor' ? 'selected' : '' }}>Bogor</option>
                            <option value="Depok" {{ old('kota') == 'Depok' ? 'selected' : '' }}>Depok</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                        <select name="aktif" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary bg-white">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">No. SK</label>
                    <input type="text" name="no_sk" value="{{ old('no_sk') }}"
                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary"
                           placeholder="SK-PPAT/2024/001">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Kantor</label>
                    <textarea name="alamat" rows="3"
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary resize-none"
                              placeholder="Alamat lengkap kantor">{{ old('alamat') }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">No. Telepon</label>
                        <input type="text" name="telp" value="{{ old('telp') }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary"
                               placeholder="0251-8xxxxxx">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary"
                               placeholder="email@kantor.com">
                    </div>
                </div>

                <div class="flex justify-between pt-2">
                    <a href="{{ route('admin.ppat.index') }}" class="bg-gray-100 text-gray-600 px-6 py-3 rounded-xl font-medium hover:bg-gray-200 transition">
                        Batal
                    </a>
                    <button type="submit" class="bg-primary text-white px-8 py-3 rounded-xl font-semibold hover:bg-green-700 transition">
                        <i class="fas fa-save mr-2"></i>Simpan Data
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
