@extends('layouts.app')

@section('title', 'Cash Flow Rencana Bangun Rumah')

@section('content')
<div class="bg-primary py-12 px-4">
    <div class="max-w-7xl mx-auto text-center">
        <h1 class="text-3xl font-bold text-white mb-2"><i class="fas fa-chart-line mr-2 text-accent"></i>Cash Flow Rencana Bangun Rumah</h1>
        <p class="text-green-200">Rencanakan keuangan pembangunan rumah dengan proyeksi dan skenario KPR</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-10" x-data="cashflowApp()" x-init="init()">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Form -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-md p-6 sticky top-20">
                <h2 class="text-base font-bold text-primary mb-4"><i class="fas fa-edit mr-2"></i>Data Keuangan</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Total RAB / Biaya Rumah</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs">Rp</span>
                            <input type="number" x-model="totalRab" class="w-full pl-8 pr-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary" placeholder="500000000">
                        </div>
                        <p class="text-xs text-gray-400 mt-0.5" x-text="fmt(totalRab)"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Uang Muka Tersedia</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs">Rp</span>
                            <input type="number" x-model="uangMuka" class="w-full pl-8 pr-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary" placeholder="100000000">
                        </div>
                        <p class="text-xs text-gray-400 mt-0.5" x-text="fmt(uangMuka)"></p>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Pendapatan Bulanan</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs">Rp</span>
                            <input type="number" x-model="pendapatan" class="w-full pl-8 pr-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary" placeholder="10000000">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Pengeluaran Rutin / Bulan</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs">Rp</span>
                            <input type="number" x-model="pengeluaran" class="w-full pl-8 pr-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary" placeholder="5000000">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Target Bulan Selesai</label>
                        <input type="number" x-model="targetBulan" min="6" max="120" class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary" placeholder="24">
                        <p class="text-xs text-gray-400 mt-0.5">Contoh: 24 (= 2 tahun)</p>
                    </div>

                    <button @click="hitung()" :disabled="isLoading || !totalRab"
                            class="w-full bg-primary text-white py-3 rounded-xl font-semibold hover:bg-primary-light transition disabled:opacity-50 text-sm">
                        <span x-show="!isLoading"><i class="fas fa-chart-line mr-2"></i>Analisis Cash Flow</span>
                        <span x-show="isLoading" x-cloak><i class="fas fa-spinner fa-spin mr-2"></i>Menghitung...</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Results -->
        <div class="lg:col-span-3 space-y-5">
            <!-- Empty State -->
            <div x-show="!hasil" class="bg-cream rounded-2xl p-10 text-center border-2 border-dashed border-secondary">
                <i class="fas fa-chart-area text-secondary text-5xl mb-4"></i>
                <h3 class="text-lg font-semibold text-primary mb-2">Isi Data Keuangan</h3>
                <p class="text-gray-500 text-sm">Lengkapi form di sebelah kiri untuk mendapatkan proyeksi cash flow dan skenario KPR Anda</p>
            </div>

            <div x-show="hasil" x-cloak>
                <!-- Summary Cards -->
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-5">
                    <div class="bg-white rounded-2xl p-4 shadow-md border-l-4 border-primary">
                        <p class="text-xs text-gray-500">Sisa Dana Dibutuhkan</p>
                        <p class="font-bold text-primary" x-text="fmt(hasil?.sisa_dana)"></p>
                    </div>
                    <div class="bg-white rounded-2xl p-4 shadow-md border-l-4 border-orange-400">
                        <p class="text-xs text-gray-500">Cicilan Tanpa KPR / Bulan</p>
                        <p class="font-bold text-orange-600" x-text="fmt(hasil?.cicilan_bulanan)"></p>
                    </div>
                    <div class="bg-white rounded-2xl p-4 shadow-md border-l-4 border-secondary col-span-2 md:col-span-1">
                        <p class="text-xs text-gray-500">Sisa Bersih / Bulan</p>
                        <p class="font-bold text-green-600" x-text="fmt(hasil?.tabungan_bersih)"></p>
                    </div>
                </div>

                <!-- KPR Scenarios -->
                <div class="bg-white rounded-2xl shadow-md overflow-hidden mb-5">
                    <div class="bg-primary px-5 py-3">
                        <h3 class="text-white font-bold"><i class="fas fa-university mr-2 text-accent"></i>Skenario KPR (Bunga 7.5% p.a.)</h3>
                    </div>
                    <div class="p-4">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <template x-for="skenario in hasil?.skenario_kpr" :key="skenario.tenor">
                                <div class="border border-gray-200 rounded-xl p-4 hover:border-primary transition">
                                    <div class="text-center mb-3">
                                        <span class="bg-primary text-white text-sm px-3 py-1 rounded-full font-semibold" x-text="'Tenor ' + skenario.tenor + ' Tahun'"></span>
                                    </div>
                                    <div class="space-y-2 text-sm">
                                        <div class="flex justify-between">
                                            <span class="text-gray-500">Angsuran/Bulan</span>
                                            <span class="font-bold text-primary" x-text="fmt(skenario.angsuran)"></span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-500">Total Bayar</span>
                                            <span class="font-semibold text-gray-700" x-text="fmt(skenario.total_bayar)"></span>
                                        </div>
                                        <div class="flex justify-between border-t pt-2">
                                            <span class="text-gray-500">Total Bunga</span>
                                            <span class="font-semibold text-red-500" x-text="fmt(skenario.total_bunga)"></span>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Chart -->
                <div class="bg-white rounded-2xl shadow-md p-5 mb-5">
                    <h3 class="font-bold text-primary mb-4"><i class="fas fa-chart-area mr-2 text-accent"></i>Proyeksi Saldo Kumulatif (24 Bulan)</h3>
                    <canvas id="cashflowChart" height="100"></canvas>
                </div>

                <!-- Cash Flow Table -->
                <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                    <div class="bg-gray-50 px-5 py-3 border-b flex justify-between items-center">
                        <h3 class="font-bold text-gray-700"><i class="fas fa-table mr-2 text-primary"></i>Tabel Proyeksi Cash Flow (24 Bulan)</h3>
                        <button onclick="window.print()" class="text-primary text-sm hover:underline no-print"><i class="fas fa-print mr-1"></i>Print</button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs">
                            <thead class="bg-primary text-white">
                                <tr>
                                    <th class="px-3 py-3 text-left font-medium">Bulan</th>
                                    <th class="px-3 py-3 text-right font-medium">Pendapatan</th>
                                    <th class="px-3 py-3 text-right font-medium">Pengeluaran</th>
                                    <th class="px-3 py-3 text-right font-medium">Tab. Rumah</th>
                                    <th class="px-3 py-3 text-right font-medium">Saldo Kumulatif</th>
                                    <th class="px-3 py-3 text-center font-medium">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <template x-for="row in hasil?.proyeksi" :key="row.bulan">
                                    <tr :class="row.target_tercapai ? 'bg-green-50' : 'hover:bg-gray-50'">
                                        <td class="px-3 py-2 font-medium text-gray-700" x-text="'Bulan ' + row.bulan"></td>
                                        <td class="px-3 py-2 text-right text-gray-600" x-text="fmtShort(row.pendapatan)"></td>
                                        <td class="px-3 py-2 text-right text-red-600" x-text="fmtShort(row.pengeluaran)"></td>
                                        <td class="px-3 py-2 text-right text-green-600 font-medium" x-text="fmtShort(row.tabungan_rumah)"></td>
                                        <td class="px-3 py-2 text-right font-bold" :class="row.target_tercapai ? 'text-green-700' : 'text-primary'" x-text="fmtShort(row.saldo_kumulatif)"></td>
                                        <td class="px-3 py-2 text-center">
                                            <span x-show="row.target_tercapai" class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full font-medium">Target!</span>
                                            <span x-show="!row.target_tercapai" class="text-gray-400 text-xs">-</span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@push('scripts')
<script>
function cashflowApp() {
    return {
        totalRab: '',
        uangMuka: '',
        pendapatan: '',
        pengeluaran: '',
        targetBulan: 24,
        hasil: null,
        isLoading: false,
        chart: null,

        init() {},

        fmt(amount) {
            if (!amount && amount !== 0) return '-';
            return 'Rp ' + Math.round(parseFloat(amount)).toLocaleString('id-ID');
        },

        fmtShort(amount) {
            if (!amount && amount !== 0) return '-';
            const n = Math.round(parseFloat(amount));
            if (n >= 1000000000) return 'Rp ' + (n / 1000000000).toFixed(1) + ' M';
            if (n >= 1000000) return 'Rp ' + (n / 1000000).toFixed(1) + ' jt';
            return 'Rp ' + n.toLocaleString('id-ID');
        },

        async hitung() {
            if (!this.totalRab) { alert('Masukkan total RAB'); return; }
            this.isLoading = true;
            this.hasil = null;

            const formData = new FormData();
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            formData.append('total_rab', this.totalRab);
            formData.append('uang_muka', this.uangMuka || 0);
            formData.append('pendapatan_bulanan', this.pendapatan || 5000000);
            formData.append('pengeluaran_rutin', this.pengeluaran || 0);
            formData.append('target_bulan', this.targetBulan || 24);

            try {
                const res = await fetch('{{ route('kalkulator.hitung-cashflow') }}', {
                    method: 'POST', body: formData
                });
                const data = await res.json();
                if (data.success) {
                    this.hasil = data;
                    this.$nextTick(() => this.renderChart());
                }
            } catch (e) {
                alert('Terjadi kesalahan. Coba lagi.');
            } finally {
                this.isLoading = false;
            }
        },

        renderChart() {
            const ctx = document.getElementById('cashflowChart');
            if (!ctx || !this.hasil?.proyeksi) return;
            if (this.chart) this.chart.destroy();

            const labels = this.hasil.proyeksi.map(r => 'Bln ' + r.bulan);
            const saldo = this.hasil.proyeksi.map(r => r.saldo_kumulatif);
            const target = Array(labels.length).fill(parseFloat(this.totalRab));

            this.chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [
                        {
                            label: 'Saldo Kumulatif',
                            data: saldo,
                            borderColor: '#2F6B3F',
                            backgroundColor: 'rgba(47,107,63,0.1)',
                            fill: true,
                            tension: 0.4,
                        },
                        {
                            label: 'Target Dana',
                            data: target,
                            borderColor: '#F7C85C',
                            borderDash: [5, 5],
                            borderWidth: 2,
                            pointRadius: 0,
                            fill: false,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { position: 'top' } },
                    scales: {
                        y: {
                            ticks: {
                                callback: v => 'Rp ' + (v / 1000000).toFixed(0) + ' jt'
                            }
                        }
                    }
                }
            });
        }
    };
}
</script>
@endpush
@endsection
