<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Kasir') | {{ $toko['nama'] }}</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/kasir.css') }}">
</head>
<body>

    <nav class="nav-kasir d-flex justify-content-between align-items-center">
        <div>
            <div class="toko-nama">{{ $toko['nama'] }}</div>
            <div class="info-shift">{{ Auth::user()->nama }}, shift dimulai pukul {{ $shift->jam_mulai->format('H.i') }}</div>
        </div>

        <div class="d-flex align-items-center">
            <a href="{{ route('kasir.pemesanan.index') }}"
               class="nav-link {{ request()->routeIs('kasir.pemesanan.*') || request()->routeIs('kasir.index') ? 'aktif' : '' }}">
                Pemesanan
            </a>
            <a href="{{ route('kasir.transaksi.index') }}"
               class="nav-link {{ request()->routeIs('kasir.transaksi.*') ? 'aktif' : '' }}">
                Transaksi
            </a>

            @php
                $notifOnline = \App\Models\PesananOnline::whereIn('status', ['menunggu', 'menunggu_void'])->count();
                $notifVoid = \App\Models\PesananOnline::where('status', 'menunggu_void')->count();
            @endphp
            <a href="{{ route('kasir.pesanan-online.index') }}"
               class="nav-link {{ request()->routeIs('kasir.pesanan-online.*') ? 'aktif' : '' }}" style="position: relative;">
                Pesanan Online
                <span id="badge-pesanan-online" style="background: var(--danger, #dc3545); color: white; border-radius: 10px; padding: 2px 7px; font-size: 11px; font-weight: bold; margin-left: 4px; display: {{ $notifOnline > 0 ? 'inline-block' : 'none' }};">
                    {{ $notifOnline }}
                </span>
            </a>

            <a href="{{ route('kasir.laporan.index') }}"
               class="nav-link {{ request()->routeIs('kasir.laporan.*') ? 'aktif' : '' }}">
                Laporan Shift
            </a>
            <a href="{{ route('kasir.rusak.index') }}"
               class="nav-link {{ request()->routeIs('kasir.rusak.*') ? 'aktif' : '' }}">
                Laporan Roti
            </a>
            <a href="{{ route('kasir.shift.tutup.form') }}"
               class="nav-link {{ request()->routeIs('kasir.shift.tutup.*') ? 'aktif' : '' }}" style="margin-right:20px;">
                Tutup Shift
            </a>

            <form method="POST" action="{{ route('logout') }}" class="mb-0">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <main>
        @yield('konten')
    </main>

    <!-- TOAST NOTIFIKASI REALTIME PESANAN ONLINE (OPSI A: VISUAL POP-UP) -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
        <!-- TOAST PESANAN BARU -->
        <div id="toastPesananBaru" class="toast border-0 shadow-lg rounded-3 overflow-hidden mb-2" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-warning text-dark border-0 py-2">
                <span class="spinner-grow spinner-grow-sm text-danger me-2" role="status"></span>
                <strong class="me-auto text-dark">🔔 Pesanan Online Baru Masuk!</strong>
                <small class="text-dark fw-bold">Baru saja</small>
                <button type="button" class="btn-close ms-2" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body bg-white p-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="fw-bold font-monospace text-dark fs-6" id="toast-kode-pesanan">PO-xxx</span>
                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2 py-1" id="toast-jenis-pengambilan">Ambil di Toko</span>
                </div>
                <div class="text-muted small mb-3">
                    Pemesan: <strong class="text-dark" id="toast-nama-pelanggan">-</strong><br>
                    Total Belanja: <strong class="text-danger" id="toast-total-belanja">Rp 0</strong>
                </div>
                <div class="d-flex gap-2">
                    <a href="#" id="toast-btn-detail" class="btn btn-sm btn-dark rounded-pill w-100 fw-bold">
                        Buka & Siapkan Roti &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- TOAST PERINGATAN PEMBATALAN (VOID) OLEH PELANGGAN -->
        <div id="toastPesananVoid" class="toast border-0 shadow-lg rounded-3 overflow-hidden" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-danger text-white border-0 py-2">
                <span class="spinner-grow spinner-grow-sm text-warning me-2" role="status"></span>
                <strong class="me-auto text-white">⚠️ Pengajuan Pembatalan (VOID)!</strong>
                <small class="text-white-50 fw-bold">Perhatian</small>
                <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body bg-white p-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="fw-bold font-monospace text-danger fs-6" id="toast-void-kode">PO-xxx</span>
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-1">Menunggu Void</span>
                </div>
                <div class="text-muted small mb-2">
                    Pemesan: <strong class="text-dark" id="toast-void-pelanggan">-</strong><br>
                    Alasan: <span class="fst-italic text-dark" id="toast-void-alasan">-</span>
                </div>
                <div class="alert alert-warning py-1 px-2 mb-3 small text-dark border-0 rounded-2" style="font-size: 11.5px;">
                    <strong>Peringatan Kasir:</strong> Jangan kemas/serahkan roti ini ke kurir atau pelanggan. Tunggu keputusan Admin.
                </div>
                <div class="d-flex gap-2">
                    <a href="#" id="toast-void-btn-detail" class="btn btn-sm btn-outline-danger rounded-pill w-100 fw-bold">
                        Buka Detail Pesanan &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // REALTIME AJAX POLLING PESANAN ONLINE & PEMBATALAN VOID KASIR (Setiap 10 Detik)
        let lastPesananId = null;
        let lastVoidId = null;
        let lastJumlahMenunggu = {{ $notifOnline ?? 0 }};
        let lastJumlahVoid = {{ $notifVoid ?? 0 }};

        async function periksaPesananOnline() {
            try {
                const res = await fetch('{{ route("kasir.pesanan-online.cek-baru") }}');
                if (!res.ok) return;
                const data = await res.json();

                // 1. Update angka badge merah di navbar secara instan
                const totalNotif = (data.jumlah_menunggu || 0) + (data.jumlah_menunggu_void || 0);
                const badge = document.getElementById('badge-pesanan-online');
                if (badge) {
                    badge.innerText = totalNotif;
                    badge.style.display = totalNotif > 0 ? 'inline-block' : 'none';
                }

                // 2. Jika ada pesanan baru yang menunggu (jumlah bertambah)
                if (data.terbaru && data.jumlah_menunggu > lastJumlahMenunggu) {
                    if (data.terbaru.id !== lastPesananId) {
                        lastPesananId = data.terbaru.id;

                        document.getElementById('toast-kode-pesanan').innerText = data.terbaru.kode_pesanan;
                        document.getElementById('toast-nama-pelanggan').innerText = data.terbaru.nama_pelanggan;
                        document.getElementById('toast-total-belanja').innerText = 'Rp ' + data.terbaru.total_format;
                        document.getElementById('toast-jenis-pengambilan').innerText = data.terbaru.jenis_pengambilan;
                        document.getElementById('toast-btn-detail').href = data.terbaru.url_detail;

                        const toastEl = document.getElementById('toastPesananBaru');
                        if (toastEl && window.bootstrap) {
                            const toast = new bootstrap.Toast(toastEl, { delay: 10000 });
                            toast.show();
                        }

                        const path = window.location.pathname;
                        if (path.endsWith('/kasir/pesanan-online') || path.endsWith('/kasir/pesanan-online/')) {
                            setTimeout(() => { window.location.reload(); }, 1500);
                        }
                    }
                }

                // 3. JIKA ADA PENGAJUAN VOID BARU (REALTIME POP-UP)
                if (data.void_terbaru && data.jumlah_menunggu_void > lastJumlahVoid) {
                    if (data.void_terbaru.id !== lastVoidId) {
                        lastVoidId = data.void_terbaru.id;

                        document.getElementById('toast-void-kode').innerText = data.void_terbaru.kode_pesanan;
                        document.getElementById('toast-void-pelanggan').innerText = data.void_terbaru.nama_pelanggan;
                        document.getElementById('toast-void-alasan').innerText = data.void_terbaru.alasan;
                        document.getElementById('toast-void-btn-detail').href = data.void_terbaru.url_detail;

                        const toastVoidEl = document.getElementById('toastPesananVoid');
                        if (toastVoidEl && window.bootstrap) {
                            const toastVoid = new bootstrap.Toast(toastVoidEl, { delay: 12000 });
                            toastVoid.show();
                        }

                        const path = window.location.pathname;
                        if (path.endsWith('/kasir/pesanan-online') || path.endsWith('/kasir/pesanan-online/')) {
                            setTimeout(() => { window.location.reload(); }, 1500);
                        }
                    }
                }

                lastJumlahMenunggu = data.jumlah_menunggu || 0;
                lastJumlahVoid = data.jumlah_menunggu_void || 0;
            } catch (e) {
                // Background polling silent error
            }
        }

        // Jalankan polling otomatis tiap 10 detik
        setInterval(periksaPesananOnline, 10000);
    </script>
</body>
</html>