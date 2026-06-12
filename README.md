# CafeMind — Sistem Pendukung Keputusan Rekomendasi Kafe Terbaik (Hybrid AHP-SAW)

<p align="center">
  <img src="public/images/github_banner.png" alt="CafeMind Banner" width="100%" style="border-radius: 12px; margin-bottom: 20px;">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/API-Geoapify-green?style=for-the-badge" alt="Geoapify API">
  <img src="https://img.shields.io/badge/ExcelJS-Professional_Report-blue?style=for-the-badge" alt="ExcelJS">
</p>

---

## 📌 Tentang Project

**CafeMind** adalah sebuah aplikasi web **Sistem Pendukung Keputusan (SPK)** premium yang dirancang untuk membantu pengguna menemukan kafe terbaik di sekitar mereka berdasarkan kriteria preferensi pribadi. Aplikasi ini menggunakan metode pengambilan keputusan hibrida **AHP (Analytic Hierarchy Process)** dan **SAW (Simple Additive Weighting)** untuk menghasilkan rekomendasi peringkat kafe yang akurat, personal, dan objektif.

Dengan integrasi **Geolocation API** serta sistem sistem estimasi jarak darat yang terkalibrasi, CafeMind mampu mendeteksi lokasi real-time pengguna dan memetakan kafe terdekat secara instan lengkap dengan detail harga Google Maps dan navigasi terintegrasi.

---

## 🚀 Fitur Utama

- **Preferensi Kriteria Dinamis**: Pengguna dapat menyaring kafe berdasarkan rating minimum, jarak jangkauan maksimal, serta menyesuaikan tingkat kepentingan untuk kriteria utama (Harga, Fasilitas, Jarak, dan Suasana).
- **Pembobotan Dinamis AHP (Analytic Hierarchy Process)**: Menghitung bobot prioritas kriteria secara dinamis secara real-time berdasarkan matriks perbandingan tingkat kepentingan yang dipilih pengguna.
- **Normalisasi & Perancangan SAW (Simple Additive Weighting)**: Melakukan normalisasi matriks keputusan (menggolongkan Harga & Jarak sebagai *Cost*, serta Fasilitas & Suasana sebagai *Benefit*) untuk menghitung persentase kecocokan (*match score*) akhir.
- **Integrasi Peta Koordinat Presisi**: Setiap kartu kafe terhubung langsung ke titik koordinat asli Google Maps (`lat, lon`) lewat satu klik untuk menghindari kesalahan penelusuran alamat.
- **Data Harga Akurat dari Google Maps**: Menampilkan kisaran harga riil per orang yang disesuaikan dengan statistik laporan Google Maps (contoh: *Kafe Tenda* seharga `Rp 25.000–50.000`).
- **Kalibrasi Jarak Rute Darat**: Jarak garis lurus (udara/Haversine) dikalibrasi secara otomatis menggunakan *Circuity Factor (1.35x)* agar selaras dengan jarak rute berkendara riil di Google Maps.
- **Deduplikasi Cerdas**: Rantai toko atau cabang waralaba dengan nama yang sama (seperti *Bean Spot*, *Kopi Kenangan*, dll.) secara otomatis disaring sehingga hanya cabang terbaik/terdekat dengan skor tertinggi yang direkomendasikan.
- **Ekspor Laporan AHP-SAW (.xlsx)**: Pengguna dapat mengunduh laporan perhitungan ilmiah langkah-demi-langkah (matriks bobot AHP, matriks awal, normalisasi SAW, dan skor akhir) dalam format lembar kerja Excel profesional yang di-generate langsung di sisi klien menggunakan **ExcelJS**.

---

## 📐 Metodologi Pendukung Keputusan

### 1. Pembobotan Kriteria (AHP)
Aplikasi menerima input tingkat kepentingan pengguna untuk masing-masing kriteria (skala 1 - 5) dan mengonversinya menjadi bobot persentase dinamis dengan rumus:
$$W_j = \frac{I_j}{\sum_{k=1}^{n} I_k}$$
Di mana:
- $W_j$ = Bobot kriteria $j$
- $I_j$ = Nilai kepentingan kriteria $j$

### 2. Normalisasi Matriks Keputusan (SAW)
Setiap kriteria dikelompokkan berdasarkan sifatnya:
- **Kriteria Keuntungan (Benefit)**: Fasilitas & Suasana (semakin tinggi nilainya semakin baik)
  $$R_{ij} = \frac{x_{ij}}{\max_i(x_{ij})}$$
- **Kriteria Biaya (Cost)**: Harga & Jarak (semakin rendah nilainya semakin baik)
  $$R_{ij} = \frac{\min_i(x_{ij})}{x_{ij}}$$

### 3. Perhitungan Skor Akhir
Skor preferensi akhir ($V_i$) untuk setiap alternatif kafe dihitung menggunakan bobot kriteria AHP yang dikalikan dengan matriks ternormalisasi SAW:
$$V_i = \sum_{j=1}^{n} W_j \cdot R_{ij}$$

---

## 🛠️ Stack Teknologi

- **Backend**: Laravel 11.x (PHP 8.2+)
- **Frontend**: Blade Templating, Vanilla JavaScript, Tailwind CSS (Vite & CDN Fallback)
- **API Maps**: Geoapify Places API (OpenStreetMap Datasource)
- **Library Ekspor**: ExcelJS

---

## ⚙️ Panduan Instalasi & Menjalankan Aplikasi

Ikuti langkah-langkah di bawah ini untuk menjalankan project secara lokal di komputer Anda:

### 1. Clone Repositori
```bash
git clone https://github.com/username/kafespk.git
cd kafespk
```

### 2. Instalasi Dependensi PHP (Composer)
```bash
composer install
```

### 3. Instalasi Dependensi Frontend & Compile Assets (npm)
```bash
npm install
npm run build
```

### 4. Konfigurasi Environment File
Salin file `.env.example` menjadi `.env`:
```bash
cp .env.example .env
```
Buka file `.env` dan generates key aplikasi:
```bash
php artisan key:generate
```

### 5. Konfigurasi API Key Geoapify
Dapatkan API Key gratis di [Geoapify](https://myprojects.geoapify.com/) dan masukkan ke file `.env` Anda:
```env
GEOAPIFY_API_KEY=masukkan_api_key_anda_di_sini
```

### 6. Jalankan Aplikasi
Jalankan server lokal Laravel:
```bash
php artisan serve
```
Buka peramban (browser) Anda dan akses alamat `http://127.0.0.1:8000`.

---

## 📄 Lisensi

Project ini dilisensikan di bawah lisensi MIT. Silakan gunakan dan kembangkan lebih lanjut!
