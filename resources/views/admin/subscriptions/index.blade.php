@extends('layouts.admin')

@section('title', 'Kelola Subscriber')
@section('page-title', 'Kelola Subscriber')

@section('content')
<div class="space-y-6">

    <!-- All Users with Subscription Status -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h2 class="font-semibold text-gray-800">Semua Pengguna</h2>
            <span class="text-sm text-gray-500">{{ $requests->total() }} total</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Pengguna</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Status Request</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Subscriber</th>
                        <th class="text-left px-6 py-3 text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($requests as $req)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-800">{{ $req->user->name }}</div>
                            <div class="text-gray-400 text-xs">{{ $req->user->email }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($req->status === 'pending')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                    <i class="fas fa-clock mr-1"></i> Pending
                                </span>
                            @elseif($req->status === 'approved')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-check mr-1"></i> Disetujui
                                </span>
                            @elseif($req->status === 'rejected')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-times mr-1"></i> Ditolak
                                </span>
                            @endif
                            @if($req->notes)
                                <p class="text-gray-400 text-xs mt-1 max-w-xs truncate">{{ $req->notes }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-gray-500 text-xs">
                            {{ $req->created_at->format('d M Y H:i') }}
                        </td>
                        <td class="px-6 py-4">
                            @if($req->user->is_subscribed)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-crown mr-1"></i> Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-500">
                                    Tidak aktif
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                @if($req->status === 'pending')
                                    <form method="POST" action="{{ route('admin.subscriptions.approve', $req->user) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-green-500 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-green-600 transition">
                                            <i class="fas fa-check mr-1"></i> Approve
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.subscriptions.reject', $req->user) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-red-500 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-red-600 transition">
                                            <i class="fas fa-times mr-1"></i> Tolak
                                        </button>
                                    </form>
                                @elseif($req->user->is_subscribed)
                                    <form method="POST" action="{{ route('admin.subscriptions.revoke', $req->user) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-gray-500 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-gray-600 transition"
                                                onclick="return confirm('Cabut akses subscriber {{ $req->user->name }}?')">
                                            <i class="fas fa-ban mr-1"></i> Cabut
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.subscriptions.approve', $req->user) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-blue-500 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-blue-600 transition">
                                            <i class="fas fa-crown mr-1"></i> Aktifkan
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                            <i class="fas fa-inbox text-3xl mb-3"></i>
                            <p>Belum ada permintaan berlangganan.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($requests->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">
            {{ $requests->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
