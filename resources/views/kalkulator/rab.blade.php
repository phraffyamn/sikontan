@extends('layouts.app')

@section('title', 'Kalkulator RAB Bangunan')

@section('content')
<div class="bg-primary py-12 px-4">
    <div class="max-w-7xl mx-auto text-center">
        <h1 class="text-3xl font-bold text-white mb-2"><i class="fas fa-hard-hat mr-2 text-accent"></i>Kalkulator RAB Pembangunan Rumah</h1>
        <p class="text-green-200">Estimasi rencana anggaran biaya berdasarkan harga material 2025 di Bogor & Depok</p>
    </div>
</div>

<div class="max-w-6xl mx-auto px-4 py-10" x-data="kalkulatorRAB()" x-init="init()">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
        <!-- Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-md p-6 sticky top-20">
                <h2 class="text-lg font-bold text-primary mb-5"><i class="fas fa-calculator mr-2"></i>Data Bangunan</h2>
                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Luas Bangunan (m²)</label>
                        <input type="number" x-model="luas" min="20" max="10000"
                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary"
                               placeholder="Contoh: 100">
                        <p class="text-xs text-gray-400 mt-1">Minimum 20 m², maksimum 10.000 m²</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Lantai</label>
                        <div class="grid grid-cols-5 gap-2">
                            <template x-for="n in [1,2,3,4,5]">
                                <button type="button"
                                        @click="lantai = n"
                                        :class="lantai == n ? 'bg-primary text-white border-primary' : 'bg-white text-gray-600 border-gray-200 hover:border-primary hover:text-primary'"
                                        class="py-3 rounded-xl border-2 font-semibold transition" x-text="n"></button>
                            </template>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Tipe Finishing</label>
                        <div class="space-y-3">
                            <template x-for="(f, idx) in finishingOptions" :key="f.value">
                                <label :class="finishing == f.value ? 'border-primary bg-cream' : 'border-gray-200 hover:border-primary'"
                                       class="flex items-start space-x-3 p-4 border-2 rounded-xl cursor-pointer transition">
                                    <input type="radio" x-model="finishing" :value="f.value" class="accent-primary mt-0.5">
                                    <div>
                                        <p class="font-semibold text-gray-800" x-text="f.label"></p>
                                        <p class="text-xs text-gray-500" x-text="f.desc"></p>
                                        <p class="text-xs text-primary font-medium mt-1" x-text="f.range"></p>
                                    </div>
                                </label>
                            </template>
                        </div>
                    </div>

                    <button @click="hitung()" :disabled="isLoading || !luas || luas < 20"
                            class="w-full bg-primary text-white py-3 rounded-xl font-semibold hover:bg-primary-light transition disabled:opacity-50">
                        <span x-show="!isLoading"><i class="fas fa-calculator mr-2"></i>Hitung RAB</span>
                        <span x-show="isLoading" x-cloak><i class="fas fa-spinner fa-spin mr-2"></i>Menghitung...</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Hasil RAB -->
        <div class="lg:col-span-3">
            <div x-show="!hasil" class="bg-cream rounded-2xl p-8 text-center border-2 border-dashed border-secondary">
                <i class="fas fa-home text-secondary text-5xl mb-4"></i>
                <h3 class="text-lg font-semibold text-primary mb-2">Isi Data Bangunan</h3>
                <p class="text-gray-500 text-sm">Masukkan luas, jumlah lantai, dan tipe finishing lalu klik "Hitung RAB"</p>
            </div>

            <div x-show="hasil" x-cloak id="rab-print">
                <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-4">
                    <div class="bg-primary px-6 py-4 flex items-center justify-between">
                        <h2 class="text-white font-bold text-lg"><i class="fas fa-list-alt mr-2"></i>Rencana Anggaran Biaya</h2>
                        <button onclick="window.print()" class="bg-accent text-primary px-3 py-1.5 rounded-lg text-sm font-medium no-print">
                            <i class="fas fa-print mr-1"></i>Print
                        </button>
                    </div>

                    <!-- Summary -->
                    <div class="bg-cream px-6 py-4 border-b grid grid-cols-3 gap-4">
                        <div class="text-center">
                            <p class="text-xs text-gray-500">Luas Bangunan</p>
                            <p class="font-bold text-primary" x-text="(hasil?.luas || 0) + ' m²'"></p>
                        </div>
                        <div class="text-center border-x border-gray-200">
                            <p class="text-xs text-gray-500">Jumlah Lantai</p>
                            <p class="font-bold text-primary" x-text="(hasil?.lantai || 0) + ' Lantai'"></p>
                        </div>
                        <div class="text-center">
                            <p class="text-xs text-gray-500">Tipe Finishing</p>
                            <p class="font-bold text-primary capitalize" x-text="hasil?.finishing"></p>
                        </div>
                    </div>

                    <div class="p-4 overflow-x-auto">
                        <table class="w-full text-sm min-w-max">
                            <thead>
                                <tr class="bg-gray-50 text-gray-500 text-xs uppercase">
                                    <th class="text-left px-3 py-3 rounded-l-lg font-medium">Pekerjaan</th>
                                    <th class="text-center px-3 py-3 font-medium">Volume</th>
                                    <th class="text-right px-3 py-3 font-medium">Harga Satuan</th>
                                    <th class="text-right px-3 py-3 rounded-r-lg font-medium">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <template x-for="(item, key) in hasil?.items" :key="key">
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-3 py-3 font-medium text-gray-800" x-text="item.label"></td>
                                        <td class="px-3 py-3 text-center text-gray-600" x-text="item.volume.toLocaleString('id-ID') + ' ' + item.unit"></td>
                                        <td class="px-3 py-3 text-right text-gray-600" x-text="'Rp ' + item.harga_satuan.toLocaleString('id-ID')"></td>
                                        <td class="px-3 py-3 text-right font-semibold text-gray-800" x-text="'Rp ' + item.total.toLocaleString('id-ID')"></td>
                                    </tr>
                                </template>
                            </tbody>
                            <tfoot>
                                <tr class="bg-gray-50">
                                    <td colspan="3" class="px-3 py-3 font-semibold text-gray-700">Subtotal Pekerjaan</td>
                                    <td class="px-3 py-3 text-right font-semibold text-gray-800" x-text="'Rp ' + Math.round(hasil?.subtotal || 0).toLocaleString('id-ID')"></td>
                                </tr>
                                <tr class="bg-orange-50">
                                    <td colspan="3" class="px-3 py-3 font-semibold text-orange-700">Overhead & Profit Kontraktor (15%)</td>
                                    <td class="px-3 py-3 text-right font-semibold text-orange-700" x-text="'Rp ' + Math.round(hasil?.overhead || 0).toLocaleString('id-ID')"></td>
                                </tr>
                                <tr class="bg-primary">
                                    <td colspan="3" class="px-3 py-4 font-bold text-white text-base">TOTAL RAB</td>
                                    <td class="px-3 py-4 text-right font-bold text-white text-base" x-text="'Rp ' + Math.round(hasil?.grand_total || 0).toLocaleString('id-ID')"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Price per m2 -->
                    <div class="px-6 py-4 bg-cream border-t">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-gray-700">Harga Per m² (Efektif)</span>
                            <span class="font-bold text-primary text-lg" x-text="'Rp ' + Math.round(hasil?.harga_per_m2 || 0).toLocaleString('id-ID') + ' / m²'"></span>
                        </div>
                    </div>
                </div>

                <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-5">
                    <h4 class="font-semibold text-yellow-800 mb-2"><i class="fas fa-info-circle mr-2"></i>Disclaimer</h4>
                    <p class="text-sm text-yellow-700">Estimasi RAB ini didasarkan pada rata-rata harga material dan upah tukang di wilayah Bogor & Depok tahun 2025. Harga aktual dapat berbeda tergantung spesifikasi bahan, lokasi, dan kondisi pasar. Gunakan sebagai acuan awal dan konsultasikan dengan kontraktor profesional.</p>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function kalkulatorRAB() {
    return {
        luas: '',
        lantai: 1,
        finishing: 'standar',
        hasil: null,
        isLoading: false,
        finishingOptions: [
            { value: 'minimalis', label: 'Minimalis', desc: 'Bahan standar, tampilan fungsional sederhana', range: 'Estimasi Rp 3,5 - 5 juta / m²' },
            { value: 'standar', label: 'Standar / Semi Mewah', desc: 'Kualitas menengah, tampilan rapi dan modern', range: 'Estimasi Rp 5 - 7,5 juta / m²' },
            { value: 'mewah', label: 'Mewah / Premium', desc: 'Material premium, arsitektur modern detail tinggi', range: 'Estimasi Rp 8 - 12 juta / m²' },
        ],

        init() {},

        async hitung() {
            if (!this.luas || parseFloat(this.luas) < 20) {
                alert('Luas bangunan minimal 20 m²');
                return;
            }
            this.isLoading = true;
            this.hasil = null;

            const formData = new FormData();
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            formData.append('luas_bangunan', this.luas);
            formData.append('jumlah_lantai', this.lantai);
            formData.append('tipe_finishing', this.finishing);

            try {
                const res = await fetch('{{ route('kalkulator.hitung-rab') }}', {
                    method: 'POST', body: formData
                });
                const data = await res.json();
                if (data.success) {
                    this.hasil = data.result;
                    this.$nextTick(() => {
                        document.getElementById('rab-print')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    });
                }
            } catch (e) {
                alert('Terjadi kesalahan. Silakan coba lagi.');
            } finally {
                this.isLoading = false;
            }
        }
    };
}
</script>
@endpush
@endsection
