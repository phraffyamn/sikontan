@extends('layouts.admin')

@section('title', 'PPAT & Notaris')
@section('page-title', 'Manajemen PPAT & Notaris')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap gap-3 justify-between items-center">
        <div class="flex gap-2">
            <a href="{{ route('admin.ppat.index') }}" class="px-4 py-2 rounded-xl text-sm font-medium {{ !request('kota') ? 'bg-primary text-white' : 'bg-white text-gray-600' }}">Semua</a>
            <a href="{{ route('admin.ppat.index', ['kota' => 'Bogor']) }}" class="px-4 py-2 rounded-xl text-sm font-medium {{ request('kota') == 'Bogor' ? 'bg-primary text-white' : 'bg-white text-gray-600' }}">Bogor</a>
            <a href="{{ route('admin.ppat.index', ['kota' => 'Depok']) }}" class="px-4 py-2 rounded-xl text-sm font-medium {{ request('kota') == 'Depok' ? 'bg-primary text-white' : 'bg-white text-gray-600' }}">Depok</a>
        </div>
        <a href="{{ route('admin.ppat.create') }}" class="bg-primary text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-green-700 transition">
            <i class="fas fa-plus mr-2"></i>Tambah PPAT/Notaris
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-3 text-left text-gray-500 font-medium">Nama</th>
                    <th class="px-4 py-3 text-left text-gray-500 font-medium hidden md:table-cell">Jenis</th>
                    <th class="px-4 py-3 text-left text-gray-500 font-medium hidden lg:table-cell">Kota</th>
                    <th class="px-4 py-3 text-left text-gray-500 font-medium hidden xl:table-cell">Telp</th>
                    <th class="px-4 py-3 text-center text-gray-500 font-medium">Status</th>
                    <th class="px-4 py-3 text-center text-gray-500 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($ppatList as $ppat)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <p class="font-medium text-gray-800">{{ $ppat->nama }}</p>
                        @if($ppat->gelar)
                        <p class="text-xs text-gray-400">{{ $ppat->gelar }}</p>
                        @endif
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        <span class="text-xs px-2 py-1 rounded-full {{ $ppat->jenis == 'PPAT' ? 'bg-green-100 text-green-700' : ($ppat->jenis == 'Notaris' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700') }}">
                            {{ $ppat->jenis }}
                        </span>
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell text-gray-600">{{ $ppat->kota }}</td>
                    <td class="px-4 py-3 hidden xl:table-cell text-gray-600">{{ $ppat->telp ?? '-' }}</td>
                    <td class="px-4 py-3 text-center">
                        <span class="text-xs px-2 py-1 rounded-full {{ $ppat->aktif ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ $ppat->aktif ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.ppat.edit', $ppat) }}" class="text-primary hover:bg-green-50 p-1.5 rounded-lg transition">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.ppat.destroy', $ppat) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-gray-400 hover:text-red-500 p-1.5 rounded-lg hover:bg-red-50 transition">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-12 text-center text-gray-400">
                        <i class="fas fa-user-slash text-4xl mb-3"></i>
                        <p>Belum ada data PPAT/Notaris</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $ppatList->links() }}</div>
</div>
@endsection
