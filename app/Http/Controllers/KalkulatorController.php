<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KalkulatorController extends Controller
{
    public function biayaLegalitas()
    {
        return view('kalkulator.biaya-legalitas');
    }

    public function hitungBiayaLegalitas(Request $request)
    {
        $request->validate([
            'nilai_transaksi' => 'required|numeric|min:1000000',
        ]);

        $nilaiTransaksi = (float) $request->nilai_transaksi;
        $npoptkp = (float) ($request->npoptkp ?? 80000000);
        $persenPpat = (float) ($request->persen_ppat ?? 0.75);
        $biayaBanamDefault = 750000;
        $biayaCekSertifikat = 50000;

        $results = [];
        $grandTotal = 0;

        if ($request->include_bphtb) {
            $npop = $nilaiTransaksi;
            $bphtb = max(0, 0.05 * ($npop - $npoptkp));
            $results['bphtb'] = [
                'label' => 'Biaya BPHTB (Pembeli)',
                'formula' => '5% × (NPOP - NPOPTKP)',
                'detail' => '5% × (' . $this->formatRupiah($npop) . ' - ' . $this->formatRupiah($npoptkp) . ')',
                'amount' => $bphtb,
            ];
            $grandTotal += $bphtb;
        }

        if ($request->include_pph) {
            $pph = 0.025 * $nilaiTransaksi;
            $results['pph'] = [
                'label' => 'PPh Final Penjual',
                'formula' => '2.5% × Nilai Transaksi',
                'detail' => '2.5% × ' . $this->formatRupiah($nilaiTransaksi),
                'amount' => $pph,
            ];
            $grandTotal += $pph;
        }

        if ($request->include_balik_nama) {
            $balikNama = $biayaBanamDefault;
            $results['balik_nama'] = [
                'label' => 'Biaya Balik Nama Sertifikat',
                'formula' => 'Tarif Tetap BPN',
                'detail' => 'Standar BPN',
                'amount' => $balikNama,
            ];
            $grandTotal += $balikNama;
        }

        if ($request->include_ajb) {
            $ajb = ($persenPpat / 100) * $nilaiTransaksi;
            $results['ajb'] = [
                'label' => 'Biaya AJB (PPAT)',
                'formula' => $persenPpat . '% × Nilai Transaksi',
                'detail' => $persenPpat . '% × ' . $this->formatRupiah($nilaiTransaksi),
                'amount' => $ajb,
            ];
            $grandTotal += $ajb;
        }

        if ($request->include_cek_sertifikat) {
            $results['cek_sertifikat'] = [
                'label' => 'Biaya Cek Sertifikat BPN',
                'formula' => 'Tarif Tetap',
                'detail' => 'Per sertifikat',
                'amount' => $biayaCekSertifikat,
            ];
            $grandTotal += $biayaCekSertifikat;
        }

        if ($request->include_pnbp) {
            $pnbp = $this->hitungPNBP($nilaiTransaksi);
            $results['pnbp'] = [
                'label' => 'Biaya PNBP Pendaftaran',
                'formula' => 'Berdasarkan nilai tanah',
                'detail' => 'Sesuai tabel PNBP BPN',
                'amount' => $pnbp,
            ];
            $grandTotal += $pnbp;
        }

        return response()->json([
            'success' => true,
            'results' => $results,
            'grand_total' => $grandTotal,
            'grand_total_formatted' => $this->formatRupiah($grandTotal),
        ]);
    }

    private function hitungPNBP(float $nilaiTanah): float
    {
        if ($nilaiTanah <= 100000000) return 25000;
        if ($nilaiTanah <= 250000000) return 50000;
        if ($nilaiTanah <= 500000000) return 100000;
        if ($nilaiTanah <= 1000000000) return 200000;
        if ($nilaiTanah <= 2000000000) return 350000;
        return 500000;
    }

    private function formatRupiah(float $amount): string
    {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    public function rab()
    {
        return view('kalkulator.rab');
    }

    public function hitungRAB(Request $request)
    {
        $request->validate([
            'luas_bangunan' => 'required|numeric|min:20|max:10000',
            'jumlah_lantai' => 'required|integer|min:1|max:5',
            'tipe_finishing' => 'required|in:minimalis,standar,mewah',
        ]);

        $luas = (float) $request->luas_bangunan;
        $lantai = (int) $request->jumlah_lantai;
        $finishing = $request->tipe_finishing;

        $multiplier = match($finishing) {
            'minimalis' => 1.0,
            'standar' => 1.35,
            'mewah' => 1.85,
        };

        $baseRates = [
            'persiapan_pondasi' => ['label' => 'Pekerjaan Persiapan & Pondasi', 'unit' => 'm²', 'base' => 450000],
            'struktur' => ['label' => 'Struktur (Kolom, Balok, Sloof)', 'unit' => 'm²', 'base' => 380000],
            'dinding' => ['label' => 'Dinding & Plesteran', 'unit' => 'm²', 'base' => 320000],
            'atap' => ['label' => 'Pekerjaan Atap', 'unit' => 'm²', 'base' => 280000],
            'kusen' => ['label' => 'Kusen, Pintu & Jendela', 'unit' => 'm²', 'base' => 250000],
            'listrik' => ['label' => 'Instalasi Listrik', 'unit' => 'm²', 'base' => 120000],
            'plumbing' => ['label' => 'Instalasi Air (Plumbing)', 'unit' => 'm²', 'base' => 100000],
            'keramik' => ['label' => 'Keramik & Finishing Lantai', 'unit' => 'm²', 'base' => 200000],
            'cat' => ['label' => 'Pengecatan', 'unit' => 'm²', 'base' => 80000],
            'sanitasi' => ['label' => 'Sanitasi (KM/WC)', 'unit' => 'm²', 'base' => 150000],
        ];

        $items = [];
        $subtotal = 0;

        foreach ($baseRates as $key => $rate) {
            $hargaSatuan = round($rate['base'] * $multiplier / 1000) * 1000;
            $volume = $luas * $lantai;
            $total = $hargaSatuan * $volume;
            $items[$key] = [
                'label' => $rate['label'],
                'unit' => $rate['unit'],
                'volume' => $volume,
                'harga_satuan' => $hargaSatuan,
                'total' => $total,
            ];
            $subtotal += $total;
        }

        $overhead = $subtotal * 0.15;
        $grandTotal = $subtotal + $overhead;
        $hargaPerM2 = $grandTotal / $luas;

        $result = [
            'luas' => $luas,
            'lantai' => $lantai,
            'finishing' => $finishing,
            'items' => $items,
            'subtotal' => $subtotal,
            'overhead' => $overhead,
            'grand_total' => $grandTotal,
            'harga_per_m2' => $hargaPerM2,
        ];

        return response()->json([
            'success' => true,
            'result' => $result,
        ]);
    }

    public function cashflow()
    {
        return view('kalkulator.cashflow');
    }

    public function hitungCashflow(Request $request)
    {
        $request->validate([
            'total_rab' => 'required|numeric|min:10000000',
            'uang_muka' => 'required|numeric|min:0',
            'pendapatan_bulanan' => 'required|numeric|min:1000000',
            'pengeluaran_rutin' => 'required|numeric|min:0',
            'target_bulan' => 'required|integer|min:6|max:120',
        ]);

        $totalRab = (float) $request->total_rab;
        $uangMuka = (float) $request->uang_muka;
        $pendapatan = (float) $request->pendapatan_bulanan;
        $pengeluaran = (float) $request->pengeluaran_rutin;
        $targetBulan = (int) $request->target_bulan;

        $sisaDana = $totalRab - $uangMuka;
        $tabunganBersih = $pendapatan - $pengeluaran;
        $cicilanBulanan = $sisaDana / $targetBulan;

        $skenarioKpr = [];
        $tenors = [10, 15, 20];
        $bungaTahunan = 0.075;

        foreach ($tenors as $tenor) {
            $n = $tenor * 12;
            $r = $bungaTahunan / 12;
            $angsuran = $sisaDana * ($r * pow(1 + $r, $n)) / (pow(1 + $r, $n) - 1);
            $skenarioKpr[] = [
                'tenor' => $tenor,
                'angsuran' => $angsuran,
                'total_bayar' => $angsuran * $n,
                'total_bunga' => ($angsuran * $n) - $sisaDana,
            ];
        }

        $proyeksi = [];
        $saldoKumulatif = $uangMuka;
        for ($bulan = 1; $bulan <= min(24, $targetBulan + 6); $bulan++) {
            $tabunganBulanIni = max(0, $tabunganBersih * 0.7);
            $saldoKumulatif += $tabunganBulanIni;
            $proyeksi[] = [
                'bulan' => $bulan,
                'pendapatan' => $pendapatan,
                'pengeluaran' => $pengeluaran,
                'tabungan_rumah' => $tabunganBulanIni,
                'saldo_kumulatif' => $saldoKumulatif,
                'target_tercapai' => $saldoKumulatif >= $totalRab,
            ];
        }

        return response()->json([
            'success' => true,
            'sisa_dana' => $sisaDana,
            'cicilan_bulanan' => $cicilanBulanan,
            'tabungan_bersih' => $tabunganBersih,
            'skenario_kpr' => $skenarioKpr,
            'proyeksi' => $proyeksi,
        ]);
    }
}
