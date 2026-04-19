@extends('layouts.admin')

@section('title', 'Detail Konsultasi')
@section('page-title', 'Detail Konsultasi')

@section('content')
<div class="max-w-3xl space-y-5">
    <!-- Back -->
    <a href="{{ route('admin.consultations.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-primary">
        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar
    </a>

    <!-- Inquiry Detail -->
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <div class="flex items-start justify-between mb-5">
            <div>
                <h2 class="text-lg font-bold text-gray-800">{{ $consultation->subject }}</h2>
                <p class="text-sm text-gray-400 mt-1">Dikirim {{ $consultation->created_at->format('d F Y, H:i') }} WIB</p>
            </div>
            <span class="text-xs px-3 py-1.5 rounded-full {{ $consultation->status == 'pending' ? 'bg-orange-100 text-orange-700' : 'bg-green-100 text-green-700' }} font-medium">
                {{ $consultation->status == 'pending' ? 'Belum Dibalas' : 'Sudah Dibalas' }}
            </span>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-5 bg-gray-50 rounded-xl p-4">
            <div>
                <p class="text-xs text-gray-500 mb-1">Nama</p>
                <p class="font-semibold text-gray-800">{{ $consultation->name }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 mb-1">Email</p>
                <a href="mailto:{{ $consultation->email }}" class="font-semibold text-primary hover:underline text-sm">{{ $consultation->email }}</a>
            </div>
            @if($consultation->phone)
            <div>
                <p class="text-xs text-gray-500 mb-1">Telepon</p>
                <a href="tel:{{ $consultation->phone }}" class="font-semibold text-gray-800 text-sm">{{ $consultation->phone }}</a>
            </div>
            @endif
        </div>

        <div>
            <p class="text-xs text-gray-500 mb-2 font-medium uppercase tracking-wide">Pesan</p>
            <div class="bg-cream rounded-xl p-5 text-gray-700 leading-relaxed">
                {!! nl2br(e($consultation->message)) !!}
            </div>
        </div>
    </div>

    <!-- Admin Reply -->
    @if($consultation->admin_reply)
    <div class="bg-green-50 border border-green-200 rounded-2xl p-5">
        <div class="flex items-center gap-2 mb-3">
            <i class="fas fa-reply text-green-600"></i>
            <h3 class="font-semibold text-green-800">Balasan Admin</h3>
            <span class="text-xs text-green-600 ml-auto">{{ $consultation->replied_at?->format('d M Y H:i') }}</span>
        </div>
        <div class="text-green-700 leading-relaxed">
            {!! nl2br(e($consultation->admin_reply)) !!}
        </div>
    </div>
    @endif

    <!-- Reply Form -->
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h3 class="font-bold text-gray-700 mb-4">
            <i class="fas fa-pen-alt mr-2 text-primary"></i>
            {{ $consultation->admin_reply ? 'Perbarui Balasan' : 'Balas Konsultasi' }}
        </h3>
        <form method="POST" action="{{ route('admin.consultations.reply', $consultation) }}" x-data="{ loading: false }" @submit="loading = true">
            @csrf
            <textarea name="admin_reply" rows="6" required
                      class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary resize-none"
                      placeholder="Tulis balasan konsultasi Anda...">{{ old('admin_reply', $consultation->admin_reply) }}</textarea>
            @error('admin_reply')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
            <div class="flex justify-between mt-4">
                <a href="{{ route('admin.consultations.index') }}" class="bg-gray-100 text-gray-600 px-5 py-2.5 rounded-xl text-sm font-medium hover:bg-gray-200 transition">
                    Kembali
                </a>
                <button type="submit" :disabled="loading" class="bg-primary text-white px-8 py-2.5 rounded-xl font-semibold hover:bg-green-700 transition disabled:opacity-70 text-sm">
                    <span x-show="!loading"><i class="fas fa-paper-plane mr-2"></i>Kirim Balasan</span>
                    <span x-show="loading" x-cloak><i class="fas fa-spinner fa-spin mr-2"></i>Mengirim...</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
