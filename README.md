# ChiliHub — Sistem Kemitraan Cabai Rawit C-41 (Tahap Pilot)

Platform web transparansi rantai pasok agribisnis untuk menghubungkan petani cabai rawit C-41 di Bondowoso dengan pedagang pasar dan grosir.

## Fitur Utama (Fase 1 Pilot)
- **Website Publik:** Papan harga beli harian, grafik tren 7 hari, riwayat harga 30 hari, simulasi rumus harga transparan, serta formulir minat kemitraan terhubung WhatsApp.
- **Portal Petani (Mobile-First):** Login ringan dengan Nomor HP & PIN 6 digit, resi setoran digital + kirim WhatsApp, pantauan kuota 300 kg/musim, serta pelacakan transparansi penjualan (**Dijual ke Mana**).
- **Dasbor Admin & Staf Lapangan:** Kalkulator harga beli otomatis dengan batas bawah (*harga dasar*), pencatatan setoran, alokasi penjualan otomatis berbasis **FIFO**, manajemen piutang 7 hari, dan ekspor laporan CSV.

## Cara Menjalankan Proyek di Komputer Lokal

1. **Clone repositori ini:**
   ```bash
   git clone [https://github.com/e42240950-RafifDwiPradipta/chili_hub.git](https://github.com/e42240950-RafifDwiPradipta/chili_hub.git)
   cd chili_hub
   ```

2. **Install dependensi PHP & JavaScript:**
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Siapkan konfigurasi environment & database:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *(Secara default menggunakan SQLite yang otomatis dibuat saat migrasi, atau ubah konfigurasi `DB_*` di `.env` jika menggunakan MySQL).*

4. **Jalankan migrasi & isi data contoh (Seeder):**
   ```bash
   php artisan migrate --seed
   ```

5. **Jalankan server lokal:**
   ```bash
   php artisan serve
   ```
   Buka di browser: `http://127.0.0.1:8000`

## Akun Demo Pengujian (PIN: `123456`)
- **Admin ChiliHub:** `081111111111`
- **Staf Lapangan:** `082222222222`
- **Petani Mitra (Pak Slamet):** `083333333333`
