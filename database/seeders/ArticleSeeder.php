<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Cara Mengurus Sertifikat Tanah di BPN: Panduan Lengkap 2025',
                'category' => 'Pertanahan',
                'content' => 'Mengurus sertifikat tanah di Badan Pertanahan Nasional (BPN) adalah langkah penting untuk memastikan kepemilikan tanah Anda sah secara hukum. Berikut adalah panduan lengkap proses pengurusan sertifikat tanah di BPN.

Pertama, siapkan dokumen-dokumen yang diperlukan. Dokumen yang dibutuhkan antara lain: KTP, Kartu Keluarga, SPPT PBB, surat tanah asli (girik/letter C/akta jual beli), dan surat kuasa jika dikuasakan.

Kedua, datang ke kantor BPN setempat. Ambil nomor antrian dan isi formulir permohonan yang tersedia di loket. Pastikan semua dokumen yang dibawa sudah lengkap dan dalam kondisi baik.

Ketiga, lakukan pengukuran tanah. Petugas BPN akan datang untuk melakukan pengukuran tanah Anda. Proses ini biasanya memakan waktu beberapa hari kerja tergantung antrian.

Keempat, tunggu proses penerbitan sertifikat. Setelah pengukuran selesai, BPN akan memproses penerbitan sertifikat. Waktu yang dibutuhkan biasanya 14-30 hari kerja untuk program reguler.

Biaya yang perlu disiapkan meliputi biaya pengukuran, biaya pemeriksaan tanah, dan biaya PNBP (Penerimaan Negara Bukan Pajak). Besaran biaya tergantung dari luas tanah dan lokasi.

Program PTSL (Pendaftaran Tanah Sistematis Lengkap) juga tersedia bagi masyarakat yang ingin mendapatkan sertifikat dengan biaya lebih terjangkau. Program ini biasanya dibuka setiap tahun dan dapat diakses melalui kelurahan setempat.',
                'excerpt' => 'Panduan lengkap cara mengurus sertifikat tanah di BPN tahun 2025, mulai dari dokumen yang diperlukan hingga estimasi waktu dan biaya pengurusan.',
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'Perbedaan HM, HGB, dan HGU: Mana yang Tepat untuk Anda?',
                'category' => 'Pertanahan',
                'content' => 'Dalam sistem pertanahan Indonesia, terdapat beberapa jenis hak atas tanah yang diatur dalam Undang-Undang Pokok Agraria (UUPA). Tiga jenis yang paling umum adalah Hak Milik (HM), Hak Guna Bangunan (HGB), dan Hak Guna Usaha (HGU).

Hak Milik (HM) adalah hak tertinggi dan terkuat yang dapat dimiliki atas tanah. Hanya Warga Negara Indonesia (WNI) yang dapat memiliki HM. Hak ini tidak memiliki batas waktu dan dapat diwariskan. Sertifikat HM berwarna hijau.

Hak Guna Bangunan (HGB) adalah hak untuk mendirikan dan mempunyai bangunan di atas tanah yang bukan miliknya sendiri. HGB memiliki jangka waktu maksimal 30 tahun dan dapat diperpanjang 20 tahun. Baik WNI maupun Badan Hukum Indonesia dapat memegang HGB. Sertifikat HGB berwarna biru.

Hak Guna Usaha (HGU) adalah hak untuk mengusahakan tanah yang dikuasai langsung oleh negara untuk usaha pertanian, perikanan, atau peternakan. HGU memiliki jangka waktu 25-35 tahun dan dapat diperpanjang. Hanya Badan Hukum Indonesia yang dapat memegang HGU.

Untuk rumah tinggal, HM adalah pilihan terbaik karena memberikan kepastian hukum jangka panjang. Untuk properti investasi atau bisnis, HGB masih menjadi pilihan yang banyak digunakan di pasar properti Indonesia.',
                'excerpt' => 'Pahami perbedaan Hak Milik, Hak Guna Bangunan, dan Hak Guna Usaha dalam sistem pertanahan Indonesia agar Anda dapat memilih yang tepat.',
                'published_at' => now()->subDays(4),
            ],
            [
                'title' => 'Tips Membeli Properti Aman: Hindari Sengketa Tanah',
                'category' => 'Properti',
                'content' => 'Membeli properti adalah investasi besar yang harus dilakukan dengan hati-hati. Sengketa tanah masih menjadi masalah umum di Indonesia yang dapat merugikan pembeli. Berikut tips aman membeli properti untuk menghindari masalah di kemudian hari.

1. Cek Keaslian Sertifikat di BPN
Sebelum transaksi, minta penjual untuk menunjukkan sertifikat asli dan lakukan pengecekan ke kantor BPN setempat. Biaya cek sertifikat sekitar Rp 50.000-100.000 per sertifikat. Pastikan tidak ada catatan sita, agunan, atau sengketa pada sertifikat tersebut.

2. Gunakan Jasa PPAT/Notaris Terpercaya
Proses jual beli tanah harus dilakukan melalui PPAT yang memiliki wilayah kerja di lokasi tanah berada. PPAT akan memastikan semua dokumen lengkap dan proses hukum terpenuhi.

3. Periksa Pajak Bumi dan Bangunan (PBB)
Minta salinan bukti pembayaran PBB beberapa tahun terakhir. Tunggakan PBB menjadi tanggung jawab pemilik baru jika tidak diselesaikan sebelum transaksi.

4. Survey Langsung ke Lapangan
Kunjungi langsung lokasi properti dan pastikan batas-batas tanah sesuai dengan yang tertera di sertifikat. Perhatikan juga akses jalan, kondisi lingkungan, dan potensi banjir.

5. Hindari Pembelian di Bawah Tangan
Selalu lakukan proses jual beli secara resmi melalui PPAT untuk mendapatkan Akta Jual Beli (AJB) yang sah secara hukum.',
                'excerpt' => 'Lindungi investasi properti Anda dengan mengikuti tips penting ini sebelum melakukan transaksi jual beli tanah dan bangunan.',
                'published_at' => now()->subDays(6),
            ],
            [
                'title' => 'Mengenal KPR Syariah vs KPR Konvensional: Pilihan Terbaik untuk Anda',
                'category' => 'Perbankan',
                'content' => 'KPR (Kredit Pemilikan Rumah) adalah solusi pembiayaan yang paling banyak digunakan masyarakat Indonesia untuk memiliki rumah. Tersedia dua jenis KPR utama: KPR Konvensional dan KPR Syariah.

KPR Konvensional menggunakan sistem bunga (interest) yang dihitung berdasarkan sisa pokok pinjaman. Bunga dapat berupa fixed (tetap) di awal periode kemudian floating (mengambang) mengikuti suku bunga pasar. Kelebihan KPR konvensional adalah proses yang lebih mudah dan pilihan bank yang lebih banyak.

KPR Syariah menggunakan akad yang sesuai prinsip Islam tanpa bunga (riba). Ada beberapa akad yang umum digunakan: Murabahah (jual beli dengan margin keuntungan yang disepakati), Musyarakah Mutanaqishah (kepemilikan bersama yang berkurang), dan Ijarah Muntahiya Bittamlik (sewa yang berakhir dengan kepemilikan).

Keunggulan KPR Syariah: cicilan tetap (flat) selama tenor, tidak ada denda keterlambatan yang memberatkan, dan terlindungi dari fluktuasi suku bunga. Kelemahannya: total pembayaran bisa lebih mahal dibanding KPR konvensional jika suku bunga turun.

Untuk 2025, rata-rata suku bunga KPR konvensional berkisar 7-11% per tahun, sedangkan margin KPR syariah berkisar 8-12% per tahun. Pilihan terbaik bergantung pada preferensi dan kebutuhan finansial masing-masing.',
                'excerpt' => 'Bandingkan KPR Syariah dan KPR Konvensional dari sisi bunga, akad, kelebihan dan kekurangan untuk membantu keputusan pemilihan rumah Anda.',
                'published_at' => now()->subDays(8),
            ],
            [
                'title' => 'Memahami Proses AJB dan BPHTB dalam Transaksi Jual Beli Tanah',
                'category' => 'Hukum',
                'content' => 'Proses jual beli tanah di Indonesia melibatkan beberapa tahapan hukum yang penting untuk dipahami, terutama Akta Jual Beli (AJB) dan Bea Perolehan Hak atas Tanah dan Bangunan (BPHTB).

Akta Jual Beli (AJB) adalah dokumen legal yang dibuat oleh PPAT sebagai bukti perpindahan hak atas tanah dari penjual kepada pembeli. Tanpa AJB, proses balik nama sertifikat tidak dapat dilakukan.

Syarat pembuatan AJB:
- Sertifikat tanah asli
- KTP penjual dan pembeli
- Bukti pelunasan PBB terakhir
- Bukti pembayaran BPHTB
- Surat nikah (jika sudah menikah)
- NPWP penjual dan pembeli

BPHTB (Bea Perolehan Hak atas Tanah dan Bangunan) adalah pajak yang harus dibayar pembeli saat memperoleh hak atas tanah. Formula: BPHTB = 5% × (NPOP - NPOPTKP). NPOP adalah nilai transaksi, NPOPTKP adalah nilai tidak kena pajak yang biasanya Rp 60-80 juta tergantung daerah.

PPh Final Penjual juga harus dibayar oleh pihak penjual sebesar 2,5% dari nilai transaksi. Pembayaran PPh dilakukan sebelum AJB ditandatangani.

Setelah AJB selesai, pembeli dapat mengurus balik nama sertifikat ke BPN dengan membawa AJB asli dan dokumen pendukung lainnya.',
                'excerpt' => 'Panduan lengkap memahami proses Akta Jual Beli (AJB) dan cara menghitung BPHTB dalam transaksi jual beli tanah di Indonesia.',
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Investasi Tanah vs Investasi Rumah: Mana Lebih Menguntungkan?',
                'category' => 'Properti',
                'content' => 'Pertanyaan klasik dalam investasi properti: lebih baik beli tanah atau rumah? Keduanya memiliki keunggulan dan risiko masing-masing yang perlu dipertimbangkan dengan cermat.

Investasi Tanah
Keunggulan: Apresiasi nilai yang tinggi terutama di lokasi strategis, biaya perawatan minimal, fleksibel untuk dikembangkan sesuai kebutuhan, tidak ada risiko kerusakan bangunan.
Risiko: Tidak menghasilkan passive income langsung, butuh modal besar, risiko sengketa kepemilikan, perlu biaya tambahan jika ingin mengembangkan.

Investasi Rumah
Keunggulan: Menghasilkan passive income dari sewa, lebih mudah dijual/dikreditkan, nilai properti meningkat seiring lokasi berkembang.
Risiko: Biaya perawatan dan renovasi, risiko kerusakan dan penyusutan bangunan, membutuhkan manajemen penyewa.

Dari data historis 10 tahun terakhir di kawasan Bogor dan Depok, tanah kosong di lokasi strategis mengalami kenaikan rata-rata 15-25% per tahun, sementara rumah tapak mengalami kenaikan 10-20% per tahun dengan tambahan yield sewa 3-5% per tahun.

Strategi terbaik adalah menyesuaikan dengan tujuan investasi dan kemampuan finansial. Untuk jangka panjang dengan modal terbatas, tanah bisa menjadi pilihan yang lebih baik. Untuk passive income jangka menengah, rumah sewa menjadi pilihan menarik.',
                'excerpt' => 'Analisis mendalam perbandingan investasi tanah vs rumah dari sisi return, risiko, dan strategi terbaik untuk investor properti pemula.',
                'published_at' => now()->subDays(12),
            ],
            [
                'title' => 'PTSL 2025: Program Sertifikat Gratis untuk Masyarakat Indonesia',
                'category' => 'Pertanahan',
                'content' => 'Program Pendaftaran Tanah Sistematis Lengkap (PTSL) kembali hadir di tahun 2025. Program pemerintah ini memungkinkan masyarakat mendapatkan sertifikat tanah secara gratis atau dengan biaya sangat terjangkau.

Apa itu PTSL?
PTSL adalah program pemerintah yang bertujuan mendaftarkan seluruh bidang tanah di Indonesia yang belum bersertifikat. Program ini dilaksanakan oleh BPN (Badan Pertanahan Nasional) bekerja sama dengan pemerintah daerah.

Siapa yang Berhak?
Program PTSL ditujukan bagi warga yang memiliki tanah belum bersertifikat, khususnya masyarakat berpenghasilan rendah dan tidak mampu. Tanah tersebut harus sudah dikuasai dan digunakan secara fisik.

Dokumen yang Diperlukan:
- KTP dan Kartu Keluarga
- Surat keterangan dari kelurahan/desa
- Bukti penguasaan tanah (girik, letter C, atau surat keterangan lainnya)
- Surat pernyataan tidak sengketa
- SPPT PBB terbaru

Biaya PTSL:
Biaya sertifikasi dalam PTSL nol rupiah. Namun terdapat biaya operasional yang ditanggung peserta program sesuai Surat Keputusan Bersama 3 Menteri, yakni Rp 150.000-450.000 tergantung zona wilayah.

Cara Mendaftar:
1. Cek ketersediaan program di kelurahan/desa setempat
2. Daftarkan nama dan data tanah ke kelurahan
3. Ikuti sosialisasi dan pengukuran yang dijadwalkan
4. Lengkapi dokumen yang diminta petugas BPN',
                'excerpt' => 'Semua yang perlu Anda ketahui tentang Program PTSL 2025: syarat, biaya, cara daftar, dan wilayah pelaksanaan untuk mendapatkan sertifikat tanah gratis.',
                'published_at' => now()->subDays(14),
            ],
            [
                'title' => 'Sengketa Tanah: Langkah Hukum dan Cara Penyelesaiannya',
                'category' => 'Hukum',
                'content' => 'Sengketa tanah adalah salah satu masalah hukum yang paling sering terjadi di Indonesia. Penyebabnya beragam, mulai dari ketidakjelasan batas tanah, tumpang tindih kepemilikan, hingga warisan yang tidak dibagi dengan baik.

Jenis-Jenis Sengketa Tanah:
1. Sengketa penguasaan fisik: Terjadi saat seseorang menguasai tanah milik orang lain
2. Sengketa kepemilikan: Terjadi saat ada dua pihak yang mengklaim kepemilikan atas tanah yang sama
3. Sengketa warisan: Terjadi saat ahli waris tidak sepakat dalam pembagian tanah warisan
4. Sengketa batas: Terjadi saat batas tanah tidak jelas antara dua pemilik yang berdampingan

Langkah Penyelesaian Sengketa:

Tahap 1 - Mediasi
Upayakan penyelesaian damai melalui mediasi dengan melibatkan pihak ketiga seperti RT/RW, kelurahan, atau mediator profesional. Ini adalah cara tercepat dan termurah.

Tahap 2 - Pengaduan ke BPN
Jika mediasi gagal, ajukan pengaduan ke kantor BPN setempat. BPN dapat melakukan mediasi dan memeriksa dokumen kepemilikan yang ada.

Tahap 3 - Jalur Hukum
Sebagai upaya terakhir, ajukan gugatan ke Pengadilan Negeri setempat. Proses ini membutuhkan waktu lama dan biaya yang tidak sedikit.

Tips Preventif:
- Selalu simpan dokumen tanah dengan baik
- Pasang patok batas tanah yang jelas
- Segera sertifikatkan tanah yang belum bersertifikat
- Lakukan pembaruan data di BPN setelah setiap transaksi',
                'excerpt' => 'Panduan komprehensif mengenali jenis sengketa tanah, langkah penyelesaian dari mediasi hingga jalur pengadilan, dan tips preventif.',
                'published_at' => now()->subDays(16),
            ],
        ];

        foreach ($articles as $article) {
            DB::table('articles')->insert(array_merge($article, [
                'slug' => Str::slug($article['title']),
                'author_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
