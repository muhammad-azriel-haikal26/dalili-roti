<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Kasir\ShiftController;
use App\Http\Controllers\Kasir\PemesananController;
use App\Http\Controllers\Kasir\TransaksiController;
use App\Http\Controllers\Kasir\LaporanController as KasirLaporanController;
use App\Http\Controllers\Kasir\RusakController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\StokController;
use App\Http\Controllers\Admin\KaryawanController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\TutupTokoController;
use App\Http\Controllers\Admin\KasController;
use App\Http\Controllers\Admin\VoidTransaksiController; 
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Pelanggan\RegisterController; 
use App\Http\Controllers\Pelanggan\ProfilController as PelangganProfilController;
use App\Http\Controllers\Kasir\PesananOnlineController as KasirPesananOnlineController;
use App\Http\Controllers\Admin\PesananOnlineController as AdminPesananOnlineController;
use App\Http\Controllers\Pelanggan\PemesananController as PelangganPemesananController;
use App\Http\Controllers\Admin\AnalitikController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Auth\GoogleAuthController;


// 1. RUTE PUBLIK & E-COMMERCE PELANGGAN
Route::get('/', [PelangganPemesananController::class, 'welcome'])->name('welcome');
Route::get('/katalog', [PelangganPemesananController::class, 'katalog'])->name('pelanggan.katalog');
Route::get('/tentang-kami', function () { return view('pelanggan.tentang'); })->name('pelanggan.tentang');
Route::get('/kontak', function () { return view('pelanggan.kontak'); })->name('pelanggan.kontak');

// Aksi Keranjang Belanja Interaktif (AJAX)
Route::post('/keranjang/tambah/{produk}', [PelangganPemesananController::class, 'tambahKeranjang'])->name('keranjang.tambah');
Route::post('/keranjang/kurang/{produk}', [PelangganPemesananController::class, 'kurangKeranjang'])->name('keranjang.kurang');
Route::post('/keranjang/hapus/{produk}', [PelangganPemesananController::class, 'hapusKeranjang'])->name('keranjang.hapus');


// 2. RUTE AUTENTIKASI DENGAN THROTTLE (ANTI BRUTE-FORCE)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:5,1');

// Autentikasi Google OAuth (Socialite)
Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');


// 3. RUTE KHUSUS PELANGGAN LOGIN (GUARD: PELANGGAN)
Route::middleware(['auth:pelanggan'])->group(function () {
    // Checkout & Pembayaran
    Route::get('/checkout', [PelangganPemesananController::class, 'checkout'])->name('pelanggan.checkout');
    Route::post('/checkout', [PelangganPemesananController::class, 'prosesCheckout'])->name('pelanggan.checkout.proses');

    Route::post('/checkout/qris', [PelangganPemesananController::class, 'generateQris'])->name('pelanggan.checkout.qris');
    Route::get('/checkout/cek-qris/{orderId}', [PelangganPemesananController::class, 'cekStatusQris'])->name('pelanggan.checkout.cek-qris');

    // Riwayat & Timeline Pesanan Saya (Anti-IDOR)
    Route::prefix('pesanan-saya')->name('pelanggan.pesanan.')->group(function () {
        Route::get('/', [PelangganPemesananController::class, 'pesananIndex'])->name('index');
        Route::get('/{pesanan}', [PelangganPemesananController::class, 'pesananShow'])->name('show');
        Route::get('/{pesanan}/pdf', [PelangganPemesananController::class, 'pesananPdf'])->name('pdf');
        Route::post('/{pesanan}/batal', [PelangganPemesananController::class, 'ajukanBatal'])->name('batal');
    });

    // Pengaturan Akun & Profil Pelanggan
    Route::get('/profil', [PelangganProfilController::class, 'index'])->name('pelanggan.profil');
    Route::put('/profil', [PelangganProfilController::class, 'update'])->name('pelanggan.profil.update');
    Route::put('/profil/password', [PelangganProfilController::class, 'updatePassword'])->name('pelanggan.profil.password');
});


// 4. GRUP KASIR (Role: Kasir)
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {

    Route::get('/buka-shift', [ShiftController::class, 'create'])->name('shift.create');
    Route::post('/buka-shift', [ShiftController::class, 'store'])->name('shift.store');

    Route::middleware('shift.active')->group(function () {

        Route::get('/', [PemesananController::class, 'index'])->name('index');

        // Pemesanan Kasir Meja (Offline)
        Route::prefix('pemesanan')->name('pemesanan.')->group(function () {
            Route::get('/', [PemesananController::class, 'index'])->name('index');
            Route::post('/tambah/{produk}', [PemesananController::class, 'tambah'])->name('tambah');
            Route::post('/kurang/{produk}', [PemesananController::class, 'kurang'])->name('kurang');
            Route::post('/hapus/{produk}', [PemesananController::class, 'hapus'])->name('hapus');
            Route::post('/checkout', [PemesananController::class, 'checkout'])->name('checkout');

            Route::post('/generate-qris', [PemesananController::class, 'generateQris'])->name('generate-qris');
            Route::get('/cek-qris/{orderId}', [PemesananController::class, 'cekStatusQris'])->name('cek-qris');
        });

        // Pesanan Online Sisi Kasir (Eksekusi Antrean)
        Route::prefix('pesanan-online')->name('pesanan-online.')->group(function () {
            Route::get('/', [KasirPesananOnlineController::class, 'index'])->name('index');
            Route::get('/cek-baru', [KasirPesananOnlineController::class, 'cekBaru'])->name('cek-baru');
            Route::get('/{pesanan}', [KasirPesananOnlineController::class, 'show'])->name('show');
            Route::get('/{pesanan}/pdf', [KasirPesananOnlineController::class, 'pdf'])->name('pdf');
            Route::post('/{pesanan}/proses', [KasirPesananOnlineController::class, 'proses'])->name('proses');
            Route::post('/{pesanan}/siap', [KasirPesananOnlineController::class, 'siap'])->name('siap');
            Route::post('/{pesanan}/selesai', [KasirPesananOnlineController::class, 'selesai'])->name('selesai');
            Route::post('/{pesanan}/batalkan', [KasirPesananOnlineController::class, 'batalkan'])->name('batalkan');
        });

        // Riwayat Transaksi Kasir Meja (Offline)
        Route::prefix('transaksi')->name('transaksi.')->group(function () {
            Route::get('/', [TransaksiController::class, 'index'])->name('index');
            Route::get('/{transaksi}', [TransaksiController::class, 'show'])->name('show');
            Route::get('/{transaksi}/pdf', [TransaksiController::class, 'pdf'])->name('pdf');
            Route::post('/{transaksi}/void-cash', [TransaksiController::class, 'voidCash'])->name('void-cash');
            Route::post('/{transaksi}/ajukan-void', [TransaksiController::class, 'ajukanVoid'])->name('ajukan-void');
        });

        Route::get('/laporan-shift', [KasirLaporanController::class, 'index'])->name('laporan.index');
        Route::get('/tutup-shift', [ShiftController::class, 'tutupForm'])->name('shift.tutup.form');
        Route::post('/tutup-shift', [ShiftController::class, 'tutupStore'])->name('shift.tutup.store');

        Route::prefix('rusak')->name('rusak.')->group(function () {
            Route::get('/', [RusakController::class, 'index'])->name('index');
            Route::post('/', [RusakController::class, 'store'])->name('store');
        });
    });
});


// 5. GRUP ADMIN (Role: Admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/cek-notifikasi', [DashboardController::class, 'cekNotifikasi'])->name('cek-notifikasi');
    Route::post('/buka-toko', [DashboardController::class, 'bukaToko'])->name('buka-toko.store');

    // Monitoring Pesanan Online Sisi Admin
    Route::prefix('pemesanan')->name('pemesanan.')->group(function () {
        Route::get('/', [AdminPesananOnlineController::class, 'index'])->name('index');
        Route::get('/{pesanan}', [AdminPesananOnlineController::class, 'show'])->name('show');
        Route::get('/{pesanan}/pdf', [AdminPesananOnlineController::class, 'pdf'])->name('pdf');
        Route::post('/{pesanan}/batalkan', [AdminPesananOnlineController::class, 'batalkan'])->name('batalkan');
        Route::post('/{pesanan}/konfirmasi-refund', [AdminPesananOnlineController::class, 'konfirmasiRefund'])->name('konfirmasi-refund');
    });
    // Alias route agar tidak error jika dipanggil via pesanan-online
    Route::get('/pesanan-online', [AdminPesananOnlineController::class, 'index'])->name('pesanan-online.index');
    Route::get('/pesanan-online/{pesanan}', [AdminPesananOnlineController::class, 'show'])->name('pesanan-online.show');
    Route::get('/pesanan-online/{pesanan}/pdf', [AdminPesananOnlineController::class, 'pdf'])->name('pesanan-online.pdf');

    Route::prefix('produk')->name('produk.')->group(function () {
        Route::get('/', [ProdukController::class, 'index'])->name('index');
        Route::get('/tambah', [ProdukController::class, 'create'])->name('create');
        Route::post('/', [ProdukController::class, 'store'])->name('store');
        Route::get('/{produk}/edit', [ProdukController::class, 'edit'])->name('edit');
        Route::put('/{produk}', [ProdukController::class, 'update'])->name('update');
        Route::delete('/{produk}', [ProdukController::class, 'destroy'])->name('destroy');
        Route::post('/{produk}/nonaktifkan', [ProdukController::class, 'nonaktifkan'])->name('nonaktifkan');
        Route::post('/{produk}/aktifkan', [ProdukController::class, 'aktifkan'])->name('aktifkan');
    });

    Route::prefix('kategori')->name('kategori.')->group(function () {
        Route::post('/', [KategoriController::class, 'store'])->name('store');
        Route::put('/{kategori}', [KategoriController::class, 'update'])->name('update');
        Route::delete('/{kategori}', [KategoriController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('stok')->name('stok.')->group(function () {
        Route::get('/', [StokController::class, 'index'])->name('index');
        Route::post('/restock-otomatis', [StokController::class, 'restockOtomatis'])->name('restock-otomatis');
        Route::get('/{produk}/tambah', [StokController::class, 'tambahForm'])->name('tambah.form');
        Route::post('/{produk}/tambah', [StokController::class, 'tambahStore'])->name('tambah.store');
    });

    Route::prefix('kasir')->name('karyawan.')->group(function () {
        Route::get('/', [KaryawanController::class, 'index'])->name('index');
        Route::get('/tambah', [KaryawanController::class, 'create'])->name('create');
        Route::post('/', [KaryawanController::class, 'store'])->name('store');
        Route::get('/{karyawan}/edit', [KaryawanController::class, 'edit'])->name('edit');
        Route::put('/{karyawan}', [KaryawanController::class, 'update'])->name('update');
        Route::post('/{karyawan}/nonaktifkan', [KaryawanController::class, 'nonaktifkan'])->name('nonaktifkan');
        Route::post('/{karyawan}/aktifkan', [KaryawanController::class, 'aktifkan'])->name('aktifkan');
    });

    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/{shift}', [AdminLaporanController::class, 'show'])->name('laporan.show');
    Route::get('/laporan/{shift}/pdf', [AdminLaporanController::class, 'pdf'])->name('laporan.pdf');

    // Analitik & Business Intelligence
    Route::get('/analitik', [AnalitikController::class, 'index'])->name('analitik.index');

    // Pengaturan Toko Dinamis (Read & Update)
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

    Route::get('/tutup-toko', [TutupTokoController::class, 'form'])->name('tutup-toko.form');
    Route::get('/tutup-toko/detail', [TutupTokoController::class, 'show'])->name('tutup-toko.show');
    Route::post('/tutup-toko', [TutupTokoController::class, 'store'])->name('tutup-toko.store');

    Route::prefix('kas')->name('kas.')->group(function () {
        Route::get('/', [KasController::class, 'index'])->name('index');
        Route::get('/harian', [KasController::class, 'harian'])->name('harian');
        Route::get('/catat', [KasController::class, 'create'])->name('create');
        Route::post('/', [KasController::class, 'store'])->name('store');
        Route::post('/setoran', [KasController::class, 'storeSetoran'])->name('setoran');
    });

    Route::post('/void/{transaksi}/setujui', [VoidTransaksiController::class, 'setujui'])->name('void.setujui');
    Route::post('/void/{transaksi}/tolak', [VoidTransaksiController::class, 'tolak'])->name('void.tolak');

    Route::post('/void-online/{pesanan}/setujui', [VoidTransaksiController::class, 'setujuiOnline'])->name('void-online.setujui');
    Route::post('/void-online/{pesanan}/tolak', [VoidTransaksiController::class, 'tolakOnline'])->name('void-online.tolak');
});

// Fallback penyajian file storage publik untuk shared hosting tanpa dukungan symlink (storage:link)
Route::get('/storage/{path}', function (string $path) {
    $basePath = realpath(storage_path('app/public'));
    $fullPath = realpath(storage_path('app/public/' . $path));

    if (!$basePath || !$fullPath || !str_starts_with($fullPath, $basePath . DIRECTORY_SEPARATOR) || !is_file($fullPath)) {
        abort(404);
    }

    return response()->file($fullPath);
})->where('path', '.*');