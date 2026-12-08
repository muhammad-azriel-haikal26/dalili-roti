@extends('layouts.pelanggan')

@section('judul', 'Beranda')

@section('konten')

<!-- banner utama -->
<section class="py-5" style="background: linear-gradient(180deg, #fffaf2 0%, var(--bg) 100%); border-bottom: 1px solid var(--border);">
    <div class="container py-4 text-center">
        <!-- Badge Tagline -->
        <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill mb-3 shadow-sm border border-warning-subtle" style="background: #fff3e0; color: #a35d03; font-size: 13.5px; font-weight: 600;">
            <i class="bi bi-patch-check-fill text-warning"></i>
            <span>Dipanggang Segar Setiap Pagi Hari</span>
        </div>

        <!-- Headline Utama -->
        <h1 class="display-5 fw-bold mb-3" style="color: #2b1f14; letter-spacing: -0.5px;">
            Roti Hangat & Lembut Untuk Keluarga Anda
        </h1>

        <!-- Subheadline -->
        <p class="lead text-muted mx-auto mb-4" style="max-width: 660px; font-size: 16.5px; line-height: 1.7;">
            Nikmati kelezatan aroma khas {{ $toko['nama'] }} yang baru keluar dari oven. Dibuat dari bahan pilihan berkualitas, 100% halal, tanpa bahan pengawet buatan, dan harga terjangkau.
        </p>

        <!-- Tombol Aksi (CTA) -->
        <div class="d-flex justify-content-center flex-wrap gap-3">
            <a href="{{ route('pelanggan.katalog') }}" class="btn-dalili btn-lg px-4 py-3 text-decoration-none shadow-sm fs-6 rounded-pill">
                <i class="bi bi-grid"></i> Lihat Menu & Pesan Sekarang
            </a>
            <a href="{{ route('pelanggan.tentang') }}" class="btn btn-outline-dark btn-lg px-4 py-3 text-decoration-none fs-6 rounded-pill">
                <i class="bi bi-info-circle"></i> Tentang Toko Kami
            </a>
        </div>

        <!-- Strip 3 Keunggulan Singkat -->
        <div class="d-flex flex-wrap justify-content-center gap-4 mt-5 pt-4 border-top" style="border-color: var(--border) !important;">
            <div class="d-inline-flex align-items-center gap-2 text-muted">
                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                <span class="small fw-semibold text-dark">100% Halal & Bahan Alami</span>
            </div>
            <div class="d-inline-flex align-items-center gap-2 text-muted">
                <i class="bi bi-truck text-primary fs-5"></i>
                <span class="small fw-semibold text-dark">Bisa COD & Ambil di Toko</span>
            </div>
            <div class="d-inline-flex align-items-center gap-2 text-muted">
                <i class="bi bi-tag-fill text-warning fs-5"></i>
                <span class="small fw-semibold text-dark">Harga Merakyat Serba Rp 5.000</span>
            </div>
        </div>
    </div>
</section>

<!-- halaman alasam pemilihan -->
<section class="py-5">
    <div class="container py-2">
        <div class="text-center mb-5">
            <span class="text-uppercase fw-bold small tracking-wide" style="color: var(--primary); letter-spacing: 1px;">Kualitas Terbaik</span>
            <h2 class="h3 fw-bold mt-1 mb-2" style="color: var(--text-main);">Kenapa Memilih {{ $toko['nama'] }}?</h2>
            <p class="text-muted small mx-auto" style="max-width: 500px;">
                Komitmen kami menjaga kelezatan, kebersihan, dan kepuasan setiap roti yang Anda nikmati.
            </p>
        </div>

        <div class="row g-4">
            <!-- Nilai 1 -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center" style="background: #ffffff; border: 1px solid var(--border) !important;">
                    <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; background: #fff4e5; color: var(--primary);">
                        <i class="bi bi-clock-history fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Dipanggang Fresh Tiap Hari</h5>
                    <p class="small text-muted mb-0" style="line-height: 1.7;">
                        Roti dipanggang fresh setiap pagi dari dapur kami. Kami tidak pernah menjual roti sisa kemarin demi menjamin kelembutan maksimal.
                    </p>
                </div>
            </div>

            <!-- Nilai 2 -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center" style="background: #ffffff; border: 1px solid var(--border) !important;">
                    <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; background: #eef9f1; color: #2e7d32;">
                        <i class="bi bi-shield-check fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Bahan Alami & Tanpa Pengawet</h5>
                    <p class="small text-muted mb-0" style="line-height: 1.7;">
                        Dibuat dari tepung terigu bermutu tinggi dengan isian berlimpah. 100% Halal, higienis, dan aman dikonsumsi seluruh anggota keluarga.
                    </p>
                </div>
            </div>

            <!-- Nilai 3 -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4 text-center" style="background: #ffffff; border: 1px solid var(--border) !important;">
                    <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px; background: #e1f5fe; color: #0288d1;">
                        <i class="bi bi-bag-check fs-3"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Pesan Mudah & Fleksibel</h5>
                    <p class="small text-muted mb-0" style="line-height: 1.7;">
                        Pesan langsung dari ponsel. Bayar praktis via QRIS atau Cash, pilih ambil sendiri di toko tanpa antre atau diantar langsung oleh kurir COD.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- menu roti fav -->
<section class="py-5" style="background: #fff; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
    <div class="container py-2">
        <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
            <div>
                <span class="text-uppercase fw-bold small" style="color: var(--primary); letter-spacing: 1px;">Pilihan Favorit</span>
                <h2 class="h3 fw-bold mb-1" style="color: var(--text-main);">Menu Paling Diminati</h2>
                <p class="text-muted small mb-0">Roti yang paling cepat habis dan selalu dicari pembeli setiap harinya.</p>
            </div>
            <a href="{{ route('pelanggan.katalog') }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-semibold d-inline-flex align-items-center gap-1">
                <span>Lihat Semua Menu</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="row g-4">
            @forelse ($produkTerlaris as $p)
                <div class="col-6 col-md-3">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative" style="border: 1px solid var(--border) !important; transition: transform 0.2s;" onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                        @if ($p->foto_url)
                            <img src="{{ asset($p->foto_url) }}" class="card-img-top" style="height: 160px; object-fit: cover;" alt="{{ $p->nama }}">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height: 160px;">
                                <i class="bi bi-basket fs-1 text-warning opacity-75"></i>
                            </div>
                        @endif

                        <div class="card-body p-3 text-center d-flex flex-column">
                            <span class="badge bg-light text-muted border mx-auto mb-2 small fw-normal">
                                {{ $p->kategori->nama ?? $toko['nama'] }}
                            </span>
                            <h6 class="fw-bold mb-1 text-truncate" title="{{ $p->nama }}">{{ $p->nama }}</h6>
                            <div class="fw-bold fs-5 mb-2 font-monospace" style="color: var(--primary);">
                                Rp {{ number_format($p->harga, 0, ',', '.') }}
                            </div>
                            <div class="small mb-3 mt-auto">
                                @if ($p->stok_cache > 0)
                                    <span class="text-success small fw-semibold"><i class="bi bi-box-seam me-1"></i> Stok: <strong>{{ $p->stok_cache }} pcs</strong></span>
                                @else
                                    <span class="text-muted small"><i class="bi bi-sparkles text-warning me-1"></i> Dipanggang Tiap Pagi</span>
                                @endif
                            </div>
                            <a href="{{ route('pelanggan.katalog', ['cari' => $p->nama]) }}" class="btn btn-sm btn-outline-dark w-100 rounded-pill fw-semibold d-inline-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-cart-plus"></i>
                                <span>Pesan Roti</span>
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted py-5">
                    <i class="bi bi-basket fs-1 d-block mb-2 text-warning"></i>
                    Menu roti sedang dipersiapkan oleh dapur kami.
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- kata pelanggan -->
<section class="py-5">
    <div class="container py-2">
        <div class="text-center mb-5">
            <span class="text-uppercase fw-bold small" style="color: var(--primary); letter-spacing: 1px;">Ulasan Pembeli</span>
            <h2 class="h3 fw-bold mt-1 mb-2">Kata Pelanggan Kami</h2>
            <p class="text-muted small mx-auto" style="max-width: 500px;">
                Cerita nyata dari keluarga dan pelanggan setia yang telah merasakan kelembutan {{ $toko['nama'] }}.
            </p>
        </div>

        <div class="row g-4">
            <!-- Review 1 -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4" style="background: #ffffff; border: 1px solid var(--border) !important;">
                    <div class="mb-3 text-warning">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="small text-muted mb-4 fst-italic" style="line-height: 1.7;">
                        "Rotinya bener-bener empuk sampai ke dalam! Isian cokelatnya lumer banyak dan manisnya pas, anak-anak suka banget buat sarapan sebelum berangkat sekolah."
                    </p>
                    <div class="d-flex align-items-center gap-3 mt-auto pt-3 border-top">
                        <div class="rounded-circle bg-warning-subtle text-dark fw-bold d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-size: 14px;">
                            IR
                        </div>
                        <div>
                            <div class="fw-bold small">Ibu Ratna S.</div>
                            <div class="text-muted" style="font-size: 11.5px;">Pelanggan Setia</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4" style="background: #ffffff; border: 1px solid var(--border) !important;">
                    <div class="mb-3 text-warning">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="small text-muted mb-4 fst-italic" style="line-height: 1.7;">
                        "Sering pesan dalam jumlah banyak buat acara rapat kantor dan arisan warga. Pesan pagi lewat COD diantar tepat waktu dan rotinya masih hangat. Harganya murah tapi kualitas bakery mall."
                    </p>
                    <div class="d-flex align-items-center gap-3 mt-auto pt-3 border-top">
                        <div class="rounded-circle bg-primary-subtle text-dark fw-bold d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-size: 14px;">
                            HW
                        </div>
                        <div>
                            <div class="fw-bold small">Bpk. Hendra W.</div>
                            <div class="text-muted" style="font-size: 11.5px;">Warga Sekitar</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm rounded-4 p-4" style="background: #ffffff; border: 1px solid var(--border) !important;">
                    <div class="mb-3 text-warning">
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <p class="small text-muted mb-4 fst-italic" style="line-height: 1.7;">
                        "Fitur pesan onlinenya sangat memudahkan! Tinggal pilih opsi ambil di toko dan bayar QRIS, pas saya datang rotinya sudah dibungkus rapi sama kasir tanpa perlu antre lama."
                    </p>
                    <div class="d-flex align-items-center gap-3 mt-auto pt-3 border-top">
                        <div class="rounded-circle bg-success-subtle text-dark fw-bold d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-size: 14px;">
                            SA
                        </div>
                        <div>
                            <div class="fw-bold small">Siti Aisyah</div>
                            <div class="text-muted" style="font-size: 11.5px;">Pembeli Pickup</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- banner ajakan -->
<section class="py-4">
    <div class="container">
        <div class="rounded-4 p-5 text-center text-white shadow-sm" style="background: linear-gradient(135deg, #3d2c1d 0%, #20160e 100%);">
            <h2 class="h3 fw-bold mb-2">Ingin Menikmati Roti Hangat Hari Ini?</h2>
            <p class="small text-white-50 mx-auto mb-4" style="max-width: 520px; line-height: 1.7;">
                Pesan sekarang sebelum varian roti kesukaan Anda kehabisan stok di etalase toko. Bisa diambil di toko atau kami antarkan ke rumah Anda.
            </p>
            <a href="{{ route('pelanggan.katalog') }}" class="btn btn-warning btn-lg px-4 py-2 rounded-pill fw-bold text-dark d-inline-flex align-items-center gap-2 shadow">
                <i class="bi bi-bag-check fs-5"></i>
                <span>Pilih & Pesan Roti Sekarang</span>
            </a>
        </div>
    </div>
</section>

@endsection