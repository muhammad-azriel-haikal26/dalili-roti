# Dalili Roti — Sistem Informasi Penjualan (POS & E-Commerce)

Aplikasi web **Point of Sale (POS)** dan **E-Commerce Pemesanan Online** untuk **Toko Roti Dalili**, dibangun menggunakan **Laravel 12** dan **MySQL** dengan integrasi pembayaran **QRIS Midtrans**, autentikasi **Google OAuth**, serta pelaporan operasional & keuangan terpadu.

---

## 👥 Anggota Kelompok Kerja Praktek (KP)

| No | Nama Lengkap | NPM |
|:--:|:-------------|:----|
| 1 | Muhammad Azriel Haikal | 202433500243 |
| 2 | Baby Hoshi Salma | 20243500235 |
| 3 | Devana Aprilia Azahra | 202433500244 |
| 4 | M. Fathi Agung A.S | 202433500248 |
| 5 | Muhammad Ghifary Hasan S | 202433500283 |

---

## ✨ Fitur Utama Sistem

### 1. Modul Pelanggan (E-Commerce)
- Katalog roti *real-time* berdasarkan ketersediaan stok etalase.
- Keranjang belanja interaktif dan halaman *checkout* (Ambil di Toko / Kurir Toko).
- Pembayaran **QRIS Midtrans (Sandbox)** dengan verifikasi status otomatis.
- Autentikasi **Multi-Guard** & tombol **Masuk dengan Google (Socialite)**.
- Pelacakan status pesanan (*timeline*), pengajuan pembatalan (VOID), serta unduh struk PDF.

### 2. Modul Kasir (Point of Sale)
- Manajemen **Buka Shift** (modal awal kasir) dan **Tutup Shift** (rekonsiliasi kas laci & *Stock Opname* seluruh produk aktif).
- Transaksi penjualan meja (*offline*) mendukung metode **Tunai** dan **QRIS Midtrans**.
- Eksekusi antrean pesanan *online* pelanggan & pencatatan roti rusak (*waste*).
- Cetak struk thermal PDF (`DomPDF`).

### 3. Modul Administrator
- **Buka Toko** harian beserta penyematan memo operasional untuk kasir.
- Pengawasan dan persetujuan pembatalan transaksi QRIS (**Maker-Checker VOID**) serta konfirmasi *Refund*.
- Manajemen Produk, Kategori, Restock Etalase, Karyawan, dan Pengaturan Toko Dinamis.
- **Buku Kas** (saldo kas tunai & rekening), **Laporan Shift**, **Laporan Analitik**, dan **Tutup Toko** (audit *waste* harian).

---

## 🛠️ Teknologi yang Digunakan

- **Backend:** PHP 8.2+, Laravel 12
- **Database:** MySQL / MariaDB
- **Frontend:** Blade Template, Bootstrap 5, Alpine.js
- **Integrasi & Library:** Midtrans API (QRIS), Laravel Socialite (Google OAuth), `barryvdh/laravel-dompdf`

---

## ⚙️ Panduan Instalasi Lokal

1. *Clone* repositori ini:
   ```bash
   git clone <url-repositori-github>
   cd dalili_roti
   ```
2. Pasang dependensi Composer:
   ```bash
   composer install
   ```
3. Salin `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database, Midtrans, dan Google OAuth:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
4. Jalankan migrasi dan *seeder* database:
   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```
5. Jalankan server lokal:
   ```bash
   php artisan serve
   ```

---

## 🔐 Akun Bawaan Seeder (Pengujian)

| Role | Username | Password |
|:-----|:---------|:---------|
| **Admin** | `admin` | `password123` |
| **Kasir** | `kasir1` | `password123` |
| **Pelanggan** | `messi10@gmail.com` | `messigoat` |

*(Untuk akun Pelanggan dapat mendaftar langsung melalui halaman `/register` atau tombol **Masuk dengan Google**).*
