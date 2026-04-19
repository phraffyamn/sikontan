@extends('layouts.admin')

@section('title', 'Paket Konsultasi')
@section('page-title', 'Paket Konsultasi')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('admin.konsultasi.index') }}" class="text-gray-400 hover:text-gray-600 text-sm">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
        <a href="{{ route('admin.consultation-packages.create') }}" class="bg-primary text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-primary-light transition">
            <i class="fas fa-plus mr-2"></i> Tambah Paket
        </a>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Nama Paket</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Durasi</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Harga</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Status</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($packages as $pkg)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <p class="font-medium text-gray-800">{{ $pkg->name }}</p>
                        <p class="text-gray-400 text-xs">{{ Str::limit($pkg->description, 60) }}</p>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $pkg->duration_minutes }} menit</td>
                    <td class="px-6 py-4 font-medium text-primary">{{ $pkg->formatted_price }}</td>
                    <td class="px-6 py-4">
                        @if($pkg->is_active)
                        <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">Aktif</span>
                        @else
                        <span class="px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-500">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('admin.consultation-packages.edit', $pkg) }}" class="text-primary hover:text-primary-light">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.consultation-packages.destroy', $pkg) }}" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700"
                                        onclick="return confirm('Hapus paket ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                        <i class="fas fa-box-open text-3xl mb-3"></i>
                        <p>Belum ada paket.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
