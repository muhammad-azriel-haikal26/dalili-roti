<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul', $toko['nama']) — Toko Roti Lembut & Segar</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <!-- Bootstrap Icons Official CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary: #c27803;
            --primary-hover: #9e6002;
            --primary-light: #fff8ee;
            --bg: #fdfaf6;
            --card-bg: #ffffff;
            --border: #f0e6d6;
            --text-main: #3d2c1d;
            --text-muted: #7d6b59;
        }
        * { box-sizing: border-box; }
        body {
            background-color: var(--bg);
            color: var(--text-main);
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-dalili {
            background: #ffffff;
            border-bottom: 1px solid var(--border);
            padding: 12px 0;
            box-shadow: 0 2px 12px rgba(61, 44, 29, 0.04);
        }
        .navbar-brand-dalili {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary) !important;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            letter-spacing: -0.3px;
        }
        .nav-link-dalili {
            color: var(--text-main);
            text-decoration: none;
            font-weight: 600;
            font-size: 14.5px;
            padding: 8px 14px;
            border-radius: 8px;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .nav-link-dalili:hover, .nav-link-dalili.aktif {
            background: var(--primary-light);
            color: var(--primary);
        }
        .btn-dalili {
            background: var(--primary);
            color: white !important;
            font-weight: 600;
            border-radius: 8px;
            padding: 8px 18px;
            border: none;
            transition: background 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-dalili:hover { background: var(--primary-hover); }
        .konten-utama { flex: 1; }

        /* PAGINATION DALILI */
        .pagination {
            gap: 4px;
        }
        .pagination .page-item .page-link {
            color: var(--text-main);
            border-radius: 8px;
            border: 1px solid var(--border);
            padding: 6px 14px;
            font-weight: 500;
            background: #fff;
            transition: all 0.2s ease;
        }
        .pagination .page-item.active .page-link {
            background-color: var(--primary);
            border-color: var(--primary);
            color: #ffffff;
            font-weight: 600;
        }
        .pagination .page-item .page-link:hover {
            background-color: var(--primary-light);
            color: var(--primary);
            border-color: var(--primary);
        }
        .pagination .page-item.disabled .page-link {
            color: #b0a396;
            background: #faf6f0;
            border-color: var(--border);
        }
        .pagination svg {
            width: 1rem !important;
            height: 1rem !important;
            vertical-align: middle;
        }
        
        /* FOOTER SEDERHANA, LEGA & ELEGAN */
        .footer-dalili {
            background: #2b1f14;
            color: #d1c2b4;
            padding: 50px 0 30px;
            margin-top: 90px; /* Jarak lega dan terpisah jelas dari konten halaman */
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.04);
        }
        .footer-dalili .text-muted {
            color: #c4b5a5 !important;
        }
        .footer-dalili a {
            color: #f0a83e;
            text-decoration: none;
            transition: color 0.2s;
        }
        .footer-dalili a:hover {
            color: #ffd28f;
            text-decoration: underline;
        }
    </style>
    @yield('extra_css')
</head>
<body>

    <!-- navbar pelanggan -->
    <nav class="navbar navbar-expand-lg navbar-dalili sticky-top">
        <div class="container">
            <a class="navbar-brand-dalili" href="{{ route('welcome') }}">
                <i class="bi bi-shop fs-4 text-warning"></i>
                <span>{{ $toko['nama'] }}</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1">
                    <li class="nav-item">
                        <a class="nav-link-dalili {{ request()->routeIs('welcome') ? 'aktif' : '' }}" href="{{ route('welcome') }}">
                            Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-dalili {{ request()->routeIs('pelanggan.katalog') ? 'aktif' : '' }}" href="{{ route('pelanggan.katalog') }}">
                            Menu Roti
                        </a>
                    </li>
                    @if (Auth::guard('pelanggan')->check())
                        <li class="nav-item">
                            <a class="nav-link-dalili {{ request()->routeIs('pelanggan.pesanan.*') ? 'aktif' : '' }}" href="{{ route('pelanggan.pesanan.index') }}">
                                Pesanan Saya
                            </a>
                        </li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link-dalili {{ request()->routeIs('pelanggan.tentang') ? 'aktif' : '' }}" href="{{ route('pelanggan.tentang') }}">
                            Tentang Kami
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link-dalili {{ request()->routeIs('pelanggan.kontak') ? 'aktif' : '' }}" href="{{ route('pelanggan.kontak') }}">
                            Kontak
                        </a>
                    </li>
                </ul>

                <!-- MENU AKUN PELANGGAN (RESPONSIF MOBILE & DESKTOP) -->
                @if (Auth::guard('pelanggan')->check())
                    <!-- 1. TAMPILAN DESKTOP (>= 992px): DROPDOWN ELEGAN -->
                    <div class="dropdown d-none d-lg-block">
                        <button class="btn btn-sm btn-outline-dark dropdown-toggle d-inline-flex align-items-center gap-2 rounded-pill px-3 py-1" type="button" data-bs-toggle="dropdown">
                            <span class="fw-bold">{{ Auth::guard('pelanggan')->user()->nama }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2">
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('pelanggan.profil') }}">
                                    <i class="bi bi-person me-2"></i> Profil Saya
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>

                    <!-- 2. TAMPILAN MOBILE (< 992px): KARTU AKUN RESPONSIF (TIDAK AKAN KEPOTONG) -->
                    <div class="d-lg-none mt-3 pt-3 border-top w-100">
                        <div class="p-3 rounded-3 mb-2" style="background: #FAF5EE; border: 1px solid var(--border);">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-dark text-white d-flex align-items-center justify-content-center fw-bold" style="width: 36px; height: 36px; font-size: 14px; flex-shrink: 0;">
                                    {{ strtoupper(substr(Auth::guard('pelanggan')->user()->nama, 0, 1)) }}
                                </div>
                                <div class="overflow-hidden">
                                    <div class="fw-bold text-dark text-truncate" style="font-size: 14px;">{{ Auth::guard('pelanggan')->user()->nama }}</div>
                                    <div class="text-muted small text-truncate" style="font-size: 11.5px;">{{ Auth::guard('pelanggan')->user()->email }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('pelanggan.profil') }}" class="btn btn-sm btn-outline-dark rounded-pill flex-fill py-2 text-center d-flex align-items-center justify-content-center gap-1 fw-semibold">
                                <i class="bi bi-person"></i> Profil Saya
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="m-0 flex-fill">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill w-100 py-2 d-flex align-items-center justify-content-center gap-1 fw-semibold">
                                    <i class="bi bi-box-arrow-right"></i> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <!-- TAMPILAN BELUM LOGIN -->
                    <div class="d-none d-lg-flex align-items-center gap-2">
                        <a href="{{ route('login') }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn-dalili btn-sm text-decoration-none rounded-pill px-3">
                            Daftar
                        </a>
                    </div>
                    <div class="d-flex d-lg-none gap-2 mt-3 pt-3 border-top w-100">
                        <a href="{{ route('login') }}" class="btn btn-outline-dark rounded-pill flex-fill py-2 text-center fw-semibold">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-dalili rounded-pill flex-fill py-2 text-center text-decoration-none fw-semibold">Daftar</a>
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <!-- kontem -->
    <main class="konten-utama">
        @yield('konten')
    </main>

    <!-- footer -->
    <footer class="footer-dalili">
        <div class="container text-center">
            <div class="d-inline-flex align-items-center gap-2 mb-3">
                <i class="bi bi-shop fs-3 text-warning"></i>
                <span class="text-white fw-bold fs-4">{{ $toko['nama'] }}</span>
            </div>
            <p class="small mb-3 mx-auto" style="max-width: 640px; line-height: 1.8; color: #d1c2b4;">
                Menyajikan aneka roti lembut, gurih, dan higienis yang dipanggang fresh setiap pagi hari. 100% Halal, tanpa pengawet berbahaya, dengan harga serba terjangkau Rp 5.000-an untuk santapan keluarga Anda.
            </p>
            <div class="small d-inline-block px-3 py-1 rounded-pill mb-4" style="background: rgba(255, 255, 255, 0.08); color: #e6dbcf; border: 1px solid rgba(255, 255, 255, 0.12);">
                <i class="bi bi-clock-fill me-1 text-warning"></i> <strong class="text-white">Buka Setiap Hari:</strong> 07.00 – 21.00 WIB
            </div>

            <div class="pt-3 border-top small" style="border-color: rgba(255, 255, 255, 0.15) !important; color: #b8a898;">
                © {{ date('Y') }} {{ $toko['nama'] }}. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    @yield('extra_js')
</body>
</html>