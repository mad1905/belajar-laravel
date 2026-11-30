# Sistem Informasi Akademik & Inventaris Laboratorium (Laravel)

Proyek aplikasi web berbasis framework Laravel yang dikembangkan sebagai rangkaian implementasi arsitektur MVC, Autentikasi & Otorisasi Multi-Role, RESTful API, Error Handling & Automated Testing, serta Pelaporan (PDF & Excel/CSV).

## Identitas Pengembang
* **Nama Lengkap:** Ahmad Rio Martin
* **NIM:** 231011401794
* **Kelas:** 05TPLP015
* **Program Studi:** Teknik Informatika

## Fitur Utama Aplikasi
1. **Direktori & Inventaris Laboratorium (`/laboratorium`):** Manajemen ruang lab, filter kesiapan perangkat, dan perhitungan total PC.
2. **Autentikasi & Otorisasi Multi-Role (`/perpus/login` & `/perpus/register`):** Pembatasan hak akses berbasis middleware antara role `pustakawan` dan `anggota`.
3. **RESTful API Katalog Buku (`/api/buku` & `/perpus/katalog-api`):** Endpoint CRUD JSON standar beserta Web Client berbasis Fetch API.
4. **Error Handling & Automated Testing (`/uji-nilai`):** Penanganan exception `try-catch`, pencatatan log, halaman error 404 kustom, dan Feature Testing (`php artisan test`).
5. **Pelaporan & Export Data (`/laboratorium/laporan` & `/laporan`):** Export dokumen PDF resmi (DomPDF), Export CSV ramah Excel (UTF-8 BOM), dan cetak langsung (`@media print`).

## Cara Menjalankan Proyek di Lokal
1. Clone repositori ini: `git clone https://github.com/USERNAME_KAMU/belajar-laravel.git`
2. Masuk ke direktori proyek: `cd belajar-laravel`
3. Instal dependensi PHP: `composer install`
4. Salin file konfigurasi: `cp .env.example .env` lalu jalankan `php artisan key:generate`
5. Atur koneksi database pada file `.env`, lalu jalankan `php artisan migrate`
6. Jalankan server lokal: `php artisan serve`