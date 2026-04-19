@extends('layouts.admin')

@section('title', 'Kelola Konsultan')
@section('page-title', 'Kelola Konsultan')

@section('content')
<div class="space-y-6">

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl">
        <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
    </div>
    @endif

    <!-- Active Consultants -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">Konsultan Aktif ({{ $consultants->total() }})</h2>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Nama</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Spesialisasi</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Rating</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Sesi</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Status</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($consultants as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <p class="font-medium text-gray-800">{{ $user->name }}</p>
                        <p class="text-gray-400 text-xs">{{ $user->email }}</p>
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $user->consultant?->specialization ?? '—' }}</td>
                    <td class="px-6 py-4">
                        @if($user->consultant?->rating)
                        <span class="text-yellow-500">{{ number_format($user->consultant->rating, 1) }} ★</span>
                        @else
                        <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-gray-600">{{ $user->consultant?->total_sessions ?? 0 }}</td>
                    <td class="px-6 py-4">
                        @if($user->consultant?->is_available)
                        <span class="px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">Online</span>
                        @else
                        <span class="px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-500">Offline</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <form method="POST" action="{{ route('admin.consultants.toggle', $user) }}" class="inline">
                            @csrf
                            <button type="submit" class="text-red-500 hover:text-red-700 text-xs border border-red-200 px-2 py-1 rounded-lg hover:bg-red-50 transition"
                                    onclick="return confirm('Hapus status konsultan {{ $user->name }}?')">
                                <i class="fas fa-ban mr-1"></i> Cabut
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada konsultan.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($consultants->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">{{ $consultants->links() }}</div>
        @endif
    </div>

    <!-- Non-Consultant Users -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h2 class="font-semibold text-gray-800">Jadikan Konsultan</h2>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Pengguna</th>
                    <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($nonConsultants as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <p class="font-medium text-gray-800">{{ $user->name }}</p>
                        <p class="text-gray-400 text-xs">{{ $user->email }}</p>
                    </td>
                    <td class="px-6 py-4">
                        <form method="POST" action="{{ route('admin.consultants.toggle', $user) }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-primary text-white px-3 py-1 rounded-lg text-xs font-medium hover:bg-primary-light transition">
                                <i class="fas fa-user-tie mr-1"></i> Jadikan Konsultan
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="2" class="px-6 py-8 text-center text-gray-400">Semua pengguna sudah menjadi konsultan.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($nonConsultants->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">{{ $nonConsultants->links() }}</div>
        @endif
    </div>

</div>
@endsection
