@extends('layouts.app')

@section('title', 'Beri Ulasan - SiKontan')

@section('content')
<div class="bg-cream min-h-screen py-16 px-4">
    <div class="max-w-lg mx-auto">
        <div class="bg-white rounded-2xl shadow-lg p-8 text-center">
            <i class="fas fa-star text-accent text-5xl mb-4"></i>
            <h1 class="text-2xl font-bold text-primary mb-2">Bagaimana Sesi Anda?</h1>
            <p class="text-gray-500 mb-8">Berikan penilaian untuk membantu kami meningkatkan kualitas layanan.</p>

            <form method="POST" action="{{ route('konsultasi.rate', $session) }}" x-data="{ rating: 0 }">
                @csrf

                <!-- Star Rating -->
                <div class="flex justify-center space-x-2 mb-6">
                    @for($i = 1; $i <= 5; $i++)
                    <label class="cursor-pointer text-4xl transition-transform hover:scale-110">
                        <input type="radio" name="rating" value="{{ $i }}" x-model="rating" class="hidden">
                        <span :class="rating >= {{ $i }} ? 'text-yellow-400' : 'text-gray-300'">★</span>
                    </label>
                    @endfor
                </div>
                <p class="text-sm text-gray-500 mb-4"
                   x-text="['', 'Sangat Buruk', 'Kurang Baik', 'Cukup Baik', 'Baik', 'Sangat Baik'][rating] || 'Pilih bintang'">
                    Pilih bintang
                </p>

                <div class="mb-6 text-left">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Ulasan (opsional)</label>
                    <textarea name="review" rows="4"
                              class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary text-sm resize-none"
                              placeholder="Ceritakan pengalaman Anda...">{{ old('review') }}</textarea>
                </div>

                <div class="flex space-x-3">
                    <button type="submit" :disabled="rating === 0"
                            class="flex-1 bg-primary text-white py-3 rounded-xl font-semibold hover:bg-primary-light transition disabled:opacity-50">
                        <i class="fas fa-paper-plane mr-2"></i> Kirim Ulasan
                    </button>
                    <a href="{{ route('konsultasi.index') }}"
                       class="flex-1 border-2 border-gray-200 text-gray-500 py-3 rounded-xl font-semibold hover:bg-gray-50 transition text-center">
                        Lewati
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
