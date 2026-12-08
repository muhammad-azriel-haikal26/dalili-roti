@extends('layouts.pelanggan')

@section('judul', 'Tentang Kami')

@section('konten')
<div class="container py-5">

    <!-- HEADER HALAMAN -->
    <div class="text-center mb-5" style="max-width: 700px; margin: 0 auto;">
        <span class="text-uppercase fw-bold text-muted small" style="letter-spacing: 1.5px;">Profil Usaha</span>
        <h1 class="fw-bold mt-2 mb-3" style="color: var(--text-main);">Tentang {{ $toko['nama'] }}</h1>
        <p class="text-muted leading-relaxed">
            Menghadirkan kehangatan dan kelembutan roti segar berkualitas tinggi, 100% Halal, dan selalu ramah di kantong untuk seluruh keluarga.
        </p>
    </div>

    <!-- cerita kami -->
    <div class="row align-items-center g-4 mb-5 pb-3">
        <div class="col-lg-6">
            <div class="pe-lg-4">
                <h3 class="fw-bold mb-3" style="color: var(--text-main);">Cerita & Komitmen Kami</h3>
                <p class="text-muted" style="line-height: 1.8;">
                    <strong>{{ $toko['nama'] }}</strong> lahir dari keinginan sederhana: menyajikan roti dengan tekstur lembut, aroma panggangan yang menggugah selera, dan rasa lezat yang bisa dinikmati siapa saja setiap hari.
                </p>
                <p class="text-muted" style="line-height: 1.8;">
                    Kami percaya bahwa roti berkualitas tidak harus mahal. Dengan konsep harga serba Rp 5.000, kami konsisten memanggang aneka varian roti manis dan gurih segar setiap pagi dari oven kami tanpa tambahan bahan pengawet berbahaya.
                </p>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5" style="background: #fff8ee; border: 1px solid var(--border) !important;">
                <h5 class="fw-bold mb-3" style="color: var(--primary);">Standar Mutu {{ $toko['nama'] }}</h5>
                <ul class="list-unstyled mb-0 d-flex flex-column gap-3 text-muted">
                    <li class="d-flex align-items-start gap-2">
                        <span class="text-success fw-bold">&check;</span>
                        <span>Dipanggang baru setiap pagi hari, tidak menjual stok sisa kemarin.</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <span class="text-success fw-bold">&check;</span>
                        <span>Bahan baku pilihan bersertifikat 100% Halal dan aman dikonsumsi.</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <span class="text-success fw-bold">&check;</span>
                        <span>Dapur dan etalase gerai yang higienis serta tertutup rapi.</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <span class="text-success fw-bold">&check;</span>
                        <span>Harga seragam dan transparan Rp 5.000 untuk semua varian rasa.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- visi misi -->
    <div class="mb-5">
        <div class="text-center mb-4">
            <h3 class="fw-bold" style="color: var(--text-main);">Visi & Misi Usaha</h3>
            <p class="text-muted small">Prinsip utama yang menjadi panduan pelayanan {{ $toko['nama'] }} setiap hari.</p>
        </div>

        <div class="row g-4">
            <!-- visi -->
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-4 p-md-5 bg-white">
                    <span class="badge bg-warning-subtle text-warning-emphasis align-self-start rounded-pill px-3 py-2 mb-3 fw-bold small">
                        Visi Kami
                    </span>
                    <h4 class="fw-bold mb-3 text-dark">Menjadi Toko Roti Pilihan Utama Keluarga</h4>
                    <p class="text-muted mb-0" style="line-height: 1.8;">
                        Menjadi gerai roti lokal terpercaya yang dikenal luas karena kesegaran, kelembutan tekstur roti, kebersihan proses pembuatan, dan keterjangkauan harga di setiap gigitan.
                    </p>
                </div>
            </div>

            <!-- misi -->
            <div class="col-md-6">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-4 p-md-5 bg-white">
                    <span class="badge bg-warning-subtle text-warning-emphasis align-self-start rounded-pill px-3 py-2 mb-3 fw-bold small">
                        Misi Kami
                    </span>
                    <h4 class="fw-bold mb-3 text-dark">Langkah Nyata Melayani Pelanggan</h4>
                    <ol class="text-muted mb-0 ps-3 d-flex flex-column gap-2" style="line-height: 1.7;">
                        <li>Memanggang adonan roti berkualitas tinggi setiap pagi dengan standar kebersihan ketat.</li>
                        <li>Menghadirkan berbagai pilihan varian rasa lezat yang digemari oleh anak-anak hingga dewasa.</li>
                        <li>Mempertahankan harga serba Rp 5.000 yang terjangkau tanpa mengurangi kualitas dan bobot roti.</li>
                        <li>Memberikan kemudahan berbelanja baik langsung di toko maupun pemesanan praktis lewat website.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- ajakan belanja -->
    <div class="card border-0 rounded-4 text-center p-4 p-md-5 text-white mt-5" style="background: #2b1f14;">
        <h3 class="fw-bold mb-2">Ingin Mencicipi Kelezatan {{ $toko['nama'] }}?</h3>
        <p class="text-muted small mb-4 text-light" style="opacity: 0.85;">Pesan online sekarang dan nikmati roti lembut segar yang baru keluar dari oven.</p>
        <div>
            <a href="{{ route('pelanggan.katalog') }}" class="btn-dalili text-decoration-none rounded-pill px-4 py-2">
                Jelajahi Menu Roti
            </a>
        </div>
    </div>

</div>
@endsection
