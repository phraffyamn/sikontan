@extends('layouts.admin')

@section('title', 'Konsultasi Berbayar')
@section('page-title', 'Konsultasi Berbayar')

@section('content')
<div class="space-y-6">

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 mb-1">Menunggu</p>
            <p class="text-2xl font-bold text-yellow-600">{{ $stats['waiting'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 mb-1">Aktif</p>
            <p class="text-2xl font-bold text-green-600">{{ $stats['active'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 mb-1">Selesai</p>
            <p class="text-2xl font-bold text-blue-600">{{ $stats['completed'] }}</p>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm border border-gray-100">
            <p class="text-xs text-gray-500 mb-1">Total Pendapatan</p>
            <p class="text-xl font-bold text-primary">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Sessions Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-semibold text-gray-800">Semua Sesi</h2>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.consultation-packages.index') }}" class="text-sm text-primary hover:underline">
                    <i class="fas fa-box mr-1"></i> Kelola Paket
                </a>
                <a href="{{ route('admin.consultants.index') }}" class="text-sm text-primary hover:underline">
                    <i class="fas fa-user-tie mr-1"></i> Kelola Konsultan
                </a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Pengguna</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Topik</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Paket</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Status</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Pembayaran</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Tanggal</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($sessions as $s)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-800">{{ $s->user->name }}</p>
                            <p class="text-gray-400 text-xs">{{ $s->user->email }}</p>
                        </td>
                        <td class="px-6 py-4 text-gray-600 max-w-xs truncate">{{ $s->topic }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $s->package?->name ?? '—' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                @if($s->status === 'active') bg-green-100 text-green-700
                                @elseif($s->status === 'waiting') bg-yellow-100 text-yellow-700
                                @elseif($s->status === 'completed') bg-blue-100 text-blue-700
                                @else bg-gray-100 text-gray-500 @endif">
                                {{ ucfirst($s->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                @if($s->payment_status === 'paid') bg-green-100 text-green-700
                                @else bg-gray-100 text-gray-500 @endif">
                                {{ ucfirst($s->payment_status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-400 text-xs">{{ $s->created_at->format('d M Y H:i') }}</td>
                        <td class="px-6 py-4">
                            <a href="{{ route('admin.konsultasi.show', $s) }}" class="text-primary hover:text-primary-light text-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-comments text-3xl mb-3"></i>
                            <p>Belum ada sesi konsultasi.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($sessions->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $sessions->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
