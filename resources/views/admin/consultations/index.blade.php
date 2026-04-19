@extends('layouts.admin')

@section('title', 'Konsultasi')
@section('page-title', 'Manajemen Konsultasi')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('admin.consultations.index') }}" class="px-4 py-2 rounded-xl text-sm font-medium transition {{ !request('status') ? 'bg-primary text-white' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
            Semua
        </a>
        <a href="{{ route('admin.consultations.index', ['status' => 'pending']) }}" class="px-4 py-2 rounded-xl text-sm font-medium transition {{ request('status') == 'pending' ? 'bg-orange-500 text-white' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
            <i class="fas fa-clock mr-1"></i>Pending
        </a>
        <a href="{{ route('admin.consultations.index', ['status' => 'replied']) }}" class="px-4 py-2 rounded-xl text-sm font-medium transition {{ request('status') == 'replied' ? 'bg-green-500 text-white' : 'bg-white text-gray-600 hover:bg-gray-50' }}">
            <i class="fas fa-check mr-1"></i>Dibalas
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-3 text-left text-gray-500 font-medium">Pengirim</th>
                    <th class="px-4 py-3 text-left text-gray-500 font-medium hidden md:table-cell">Subjek</th>
                    <th class="px-4 py-3 text-left text-gray-500 font-medium hidden lg:table-cell">Tanggal</th>
                    <th class="px-4 py-3 text-center text-gray-500 font-medium">Status</th>
                    <th class="px-4 py-3 text-center text-gray-500 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($consultations as $c)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <p class="font-medium text-gray-800">{{ $c->name }}</p>
                        <p class="text-xs text-gray-400">{{ $c->email }}</p>
                        @if($c->phone)
                        <p class="text-xs text-gray-400">{{ $c->phone }}</p>
                        @endif
                    </td>
                    <td class="px-4 py-3 hidden md:table-cell">
                        <p class="font-medium text-gray-700 line-clamp-1">{{ $c->subject }}</p>
                        <p class="text-xs text-gray-400 line-clamp-1">{{ Str::limit($c->message, 60) }}</p>
                    </td>
                    <td class="px-4 py-3 hidden lg:table-cell text-gray-500 text-xs">
                        {{ $c->created_at->format('d M Y H:i') }}
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="text-xs px-2 py-1 rounded-full {{ $c->status == 'pending' ? 'bg-orange-100 text-orange-700' : 'bg-green-100 text-green-700' }}">
                            {{ $c->status == 'pending' ? 'Pending' : 'Dibalas' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.consultations.show', $c) }}" class="text-primary hover:bg-green-50 p-1.5 rounded-lg transition" title="Detail & Balas">
                                <i class="fas fa-reply"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.consultations.destroy', $c) }}" onsubmit="return confirm('Hapus konsultasi ini?')">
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
                    <td colspan="5" class="py-12 text-center text-gray-400">
                        <i class="fas fa-inbox text-4xl mb-3"></i>
                        <p>Tidak ada konsultasi</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $consultations->links() }}</div>
</div>
@endsection
