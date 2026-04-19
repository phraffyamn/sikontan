@extends('layouts.admin')

@section('title', 'Detail Sesi')
@section('page-title', 'Detail Sesi Konsultasi')

@section('content')
<div class="max-w-3xl space-y-6">

    <div>
        <a href="{{ route('admin.konsultasi.index') }}" class="text-gray-400 hover:text-gray-600 text-sm">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="font-semibold text-gray-800 mb-4">Informasi Sesi</h2>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><p class="text-gray-500">Pengguna</p><p class="font-medium">{{ $session->user->name }}</p></div>
            <div><p class="text-gray-500">Email</p><p class="font-medium">{{ $session->user->email }}</p></div>
            <div><p class="text-gray-500">Konsultan</p><p class="font-medium">{{ $session->consultant?->user->name ?? '—' }}</p></div>
            <div><p class="text-gray-500">Paket</p><p class="font-medium">{{ $session->package?->name ?? '—' }}</p></div>
            <div><p class="text-gray-500">Topik</p><p class="font-medium">{{ $session->topic }}</p></div>
            <div><p class="text-gray-500">Status</p><p class="font-medium capitalize">{{ $session->status }}</p></div>
            <div><p class="text-gray-500">Pembayaran</p><p class="font-medium capitalize">{{ $session->payment_status }}</p></div>
            <div><p class="text-gray-500">Nominal</p><p class="font-medium">Rp {{ number_format($session->price_paid, 0, ',', '.') }}</p></div>
            <div><p class="text-gray-500">Mulai</p><p class="font-medium">{{ $session->started_at?->format('d M Y H:i') ?? '—' }}</p></div>
            <div><p class="text-gray-500">Selesai</p><p class="font-medium">{{ $session->ended_at?->format('d M Y H:i') ?? '—' }}</p></div>
            <div><p class="text-gray-500">Rating</p><p class="font-medium">{{ $session->rating ? str_repeat('★', $session->rating) : '—' }}</p></div>
            <div><p class="text-gray-500">Ulasan</p><p class="font-medium">{{ $session->review ?? '—' }}</p></div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h2 class="font-semibold text-gray-800 mb-4">Transkrip Chat ({{ $session->messages->count() }} pesan)</h2>
        <div class="space-y-3 max-h-96 overflow-y-auto">
            @forelse($session->messages as $msg)
            <div class="flex {{ $msg->sender_type === 'consultant' ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-xs px-4 py-2 rounded-xl text-sm {{ $msg->sender_type === 'consultant' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-800' }}">
                    <p class="text-xs font-semibold mb-1 opacity-70">{{ $msg->user->name }}</p>
                    <p>{{ $msg->message }}</p>
                    <p class="text-xs mt-1 opacity-60">{{ $msg->created_at->format('H:i') }}</p>
                </div>
            </div>
            @empty
            <p class="text-gray-400 text-sm text-center py-4">Tidak ada pesan</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
