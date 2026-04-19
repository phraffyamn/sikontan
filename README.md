# SiKontan — Sistem Informasi Konsultasi Pertanahan

Platform konsultasi pertanahan digital untuk wilayah Bogor dan Depok.
Dibangun dengan Laravel + Tailwind CSS + Claude AI.

## Fitur Utama
- Informasi hukum pertanahan Indonesia
- AI Chatbot berbasis Claude & Gemini (khusus subscriber)
- Konsultasi langsung dengan pakar (berbayar per sesi)
- Kalkulator biaya legalitas, RAB bangunan, dan cash flow KPR
- Direktori PPAT & Notaris terverifikasi
- Panel admin, konsultan, dan member area

## Teknologi
- PHP 8.2 / Laravel 12
- Tailwind CSS (CDN) + Alpine.js
- Anthropic Claude API + Google Gemini API
- Midtrans Payment Gateway
- MySQL

## Instalasi Lokal

1. Clone repo:
   ```bash
   git clone https://github.com/phraffyamn/sikontan.git
   cd sikontan
   ```

2. Install dependensi:
   ```bash
   composer install
   ```

3. Salin dan isi konfigurasi:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Isi nilai `.env` — DB, ANTHROPIC_API_KEY, GEMINI_API_KEY

5. Migrasi & seed database:
   ```bash
   php artisan migrate --seed
   php artisan db:seed --class=ConsultationPackageSeeder
   ```

6. Jalankan server lokal:
   ```bash
   php artisan serve
   ```

## Akun Default (setelah seed)
| Role | Email | Password |
|------|-------|----------|
| Admin | admin@sikontan.id | admin123 |
| Konsultan | konsultan@sikontan.id | konsultan123 |

## Lisensi
Hak cipta © 2026 SiKontan. All rights reserved.
