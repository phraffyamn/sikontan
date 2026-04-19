@extends('layouts.app')

@section('title', 'Kalkulator Biaya Legalitas')

@section('content')
<div class="bg-primary py-12 px-4">
    <div class="max-w-7xl mx-auto text-center">
        <h1 class="text-3xl font-bold text-white mb-2"><i class="fas fa-file-invoice-dollar mr-2 text-accent"></i>Kalkulator Biaya Legalitas</h1>
        <p class="text-green-200">Estimasi biaya BPHTB, PPh, AJB, dan biaya legalitas jual beli tanah</p>
    </div>
</div>

<div class="max-w-6xl mx-auto px-4 py-10" x-data="kalkulatorLegalitas()" x-init="init()">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
        <!-- Form Kalkulator -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-md p-6 sticky top-20">
                <h2 class="text-lg font-bold text-primary mb-5"><i class="fas fa-calculator mr-2"></i>Input Data</h2>

                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nilai Transaksi (Harga Jual Beli)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">Rp</span>
                            <input type="number" x-model="nilaiTransaksi" @input="formatInput()"
                                   class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary"
                                   placeholder="Contoh: 500000000" min="1000000">
                        </div>
                        <p class="text-xs text-gray-400 mt-1" x-text="formatRupiah(nilaiTransaksi)"></p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">NPOPTKP (Nilai Tidak Kena Pajak)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">Rp</span>
                            <input type="number" x-model="npoptkp"
                                   class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Default Rp 80.000.000 (sesuai daerah)</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Persentase AJB PPAT</label>
                        <div class="flex items-center space-x-3">
                            <input type="range" x-model="persenPpat" min="0.5" max="1" step="0.1"
                                   class="flex-1 accent-primary">
                            <span class="bg-primary text-white px-3 py-1 rounded-lg text-sm font-bold w-16 text-center" x-text="persenPpat + '%'"></span>
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Range: 0.5% - 1% dari nilai transaksi</p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Biaya yang Dihitung</label>
                        <div class="space-y-2">
                            <label class="flex items-center space-x-3 p-3 bg-gray-50 rounded-xl hover:bg-cream cursor-pointer">
                                <input type="checkbox" x-model="includeBphtb" class="accent-primary rounded">
                                <div>
                                    <span class="text-sm font-medium text-gray-700">Biaya BPHTB (Pembeli)</span>
                                    <p class="text-xs text-gray-400">5% × (NPOP - NPOPTKP)</p>
                                </div>
                            </label>
                            <label class="flex items-center space-x-3 p-3 bg-gray-50 rounded-xl hover:bg-cream cursor-pointer">
                                <input type="checkbox" x-model="includePph" class="accent-primary rounded">
                                <div>
                                    <span class="text-sm font-medium text-gray-700">PPh Final (Penjual)</span>
                                    <p class="text-xs text-gray-400">2.5% × Nilai Transaksi</p>
                                </div>
                            </label>
                            <label class="flex items-center space-x-3 p-3 bg-gray-50 rounded-xl hover:bg-cream cursor-pointer">
                                <input type="checkbox" x-model="includeBalikNama" class="accent-primary rounded">
                                <div>
                                    <span class="text-sm font-medium text-gray-700">Balik Nama Sertifikat</span>
                                    <p class="text-xs text-gray-400">Biaya tetap BPN ±Rp 750.000</p>
                                </div>
                            </label>
                            <label class="flex items-center space-x-3 p-3 bg-gray-50 rounded-xl hover:bg-cream cursor-pointer">
                                <input type="checkbox" x-model="includeAjb" class="accent-primary rounded">
                                <div>
                                    <span class="text-sm font-medium text-gray-700">Biaya AJB (PPAT)</span>
                                    <p class="text-xs text-gray-400" x-text="persenPpat + '% × Nilai Transaksi'"></p>
                                </div>
                            </label>
                            <label class="flex items-center space-x-3 p-3 bg-gray-50 rounded-xl hover:bg-cream cursor-pointer">
                                <input type="checkbox" x-model="includeCekSertifikat" class="accent-primary rounded">
                                <div>
                                    <span class="text-sm font-medium text-gray-700">Cek Sertifikat BPN</span>
                                    <p class="text-xs text-gray-400">Tarif tetap Rp 50.000</p>
                                </div>
                            </label>
                            <label class="flex items-center space-x-3 p-3 bg-gray-50 rounded-xl hover:bg-cream cursor-pointer">
                                <input type="checkbox" x-model="includePnbp" class="accent-primary rounded">
                                <div>
                                    <span class="text-sm font-medium text-gray-700">PNBP Pendaftaran</span>
                                    <p class="text-xs text-gray-400">Sesuai tabel nilai tanah</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <button @click="hitung()" :disabled="isLoading || !nilaiTransaksi"
                            class="w-full bg-primary text-white py-3 rounded-xl font-semibold hover:bg-primary-light transition disabled:opacity-50">
                        <span x-show="!isLoading"><i class="fas fa-calculator mr-2"></i>Hitung Biaya</span>
                        <span x-show="isLoading" x-cloak><i class="fas fa-spinner fa-spin mr-2"></i>Menghitung...</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Hasil -->
        <div class="lg:col-span-3">
            <!-- Info Card -->
            <div x-show="!hasil" class="bg-cream rounded-2xl p-8 text-center border-2 border-dashed border-secondary mb-6">
                <i class="fas fa-file-invoice-dollar text-secondary text-5xl mb-4"></i>
                <h3 class="text-lg font-semibold text-primary mb-2">Isi Data di Sebelah Kiri</h3>
                <p class="text-gray-500 text-sm">Masukkan nilai transaksi dan pilih biaya yang ingin dihitung, lalu klik "Hitung Biaya"</p>
            </div>

            <!-- Hasil Perhitungan -->
            <div x-show="hasil" x-cloak class="space-y-4">
                <div class="bg-white rounded-2xl shadow-md overflow-hidden" id="hasil-print">
                    <!-- Header Hasil -->
                    <div class="bg-primary px-6 py-4 flex items-center justify-between">
                        <h2 class="text-white font-bold text-lg"><i class="fas fa-receipt mr-2"></i>Rincian Biaya Legalitas</h2>
                        <button onclick="window.print()" class="bg-accent text-primary px-3 py-1.5 rounded-lg text-sm font-medium hover:bg-yellow-400 transition no-print">
                            <i class="fas fa-print mr-1"></i>Print
                        </button>
                    </div>

                    <!-- Nilai Transaksi Info -->
                    <div class="px-6 py-4 bg-cream border-b">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">Nilai Transaksi:</span>
                            <span class="font-bold text-primary" x-text="formatRupiah(nilaiTransaksi)"></span>
                        </div>
                    </div>

                    <!-- Table -->
                    <div class="p-6">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="text-left pb-3 text-gray-500 font-medium">Jenis Biaya</th>
                                    <th class="text-left pb-3 text-gray-500 font-medium hidden md:table-cell">Formula</th>
                                    <th class="text-right pb-3 text-gray-500 font-medium">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <template x-for="(item, key) in hasil" :key="key">
                                    <tr>
                                        <td class="py-3">
                                            <p class="font-medium text-gray-800" x-text="item.label"></p>
                                            <p class="text-xs text-gray-400 md:hidden" x-text="item.detail"></p>
                                        </td>
                                        <td class="py-3 hidden md:table-cell">
                                            <p class="text-gray-600" x-text="item.formula"></p>
                                            <p class="text-xs text-gray-400" x-text="item.detail"></p>
                                        </td>
                                        <td class="py-3 text-right">
                                            <span class="font-semibold text-gray-800" x-text="formatRupiah(item.amount)"></span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                            <tfoot>
                                <tr class="border-t-2 border-primary">
                                    <td colspan="2" class="py-4 font-bold text-primary text-base">TOTAL BIAYA</td>
                                    <td class="py-4 text-right font-bold text-primary text-base" x-text="grandTotalFormatted"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Notes -->
                <div class="bg-yellow-50 border border-yellow-200 rounded-2xl p-5">
                    <h4 class="font-semibold text-yellow-800 mb-2"><i class="fas fa-info-circle mr-2"></i>Catatan Penting</h4>
                    <ul class="text-sm text-yellow-700 space-y-1 list-disc list-inside">
                        <li>Estimasi ini bersifat indikatif dan dapat berbeda dengan biaya aktual</li>
                        <li>BPHTB dibayar oleh PEMBELI, PPh Final dibayar oleh PENJUAL</li>
                        <li>NPOPTKP dapat berbeda setiap daerah, konsultasikan ke kantor BPHTB setempat</li>
                        <li>Biaya PPAT dapat dinegosiasikan, maksimum 1% dari nilai transaksi</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function kalkulatorLegalitas() {
    return {
        nilaiTransaksi: '',
        npoptkp: 80000000,
        persenPpat: 0.75,
        includeBphtb: true,
        includePph: true,
        includeBalikNama: true,
        includeAjb: true,
        includeCekSertifikat: true,
        includePnbp: false,
        hasil: null,
        grandTotalFormatted: '',
        isLoading: false,

        init() {},

        formatRupiah(amount) {
            if (!amount) return 'Rp 0';
            return 'Rp ' + parseFloat(amount).toLocaleString('id-ID', { minimumFractionDigits: 0 });
        },

        async hitung() {
            if (!this.nilaiTransaksi || parseFloat(this.nilaiTransaksi) < 1000000) {
                alert('Masukkan nilai transaksi minimal Rp 1.000.000');
                return;
            }
            this.isLoading = true;
            this.hasil = null;

            const formData = new FormData();
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            formData.append('nilai_transaksi', this.nilaiTransaksi);
            formData.append('npoptkp', this.npoptkp);
            formData.append('persen_ppat', this.persenPpat);
            if (this.includeBphtb) formData.append('include_bphtb', '1');
            if (this.includePph) formData.append('include_pph', '1');
            if (this.includeBalikNama) formData.append('include_balik_nama', '1');
            if (this.includeAjb) formData.append('include_ajb', '1');
            if (this.includeCekSertifikat) formData.append('include_cek_sertifikat', '1');
            if (this.includePnbp) formData.append('include_pnbp', '1');

            try {
                const res = await fetch('{{ route('kalkulator.hitung-biaya-legalitas') }}', {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();
                if (data.success) {
                    this.hasil = data.results;
                    this.grandTotalFormatted = data.grand_total_formatted;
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
