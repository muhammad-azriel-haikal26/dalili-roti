<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — @yield('judul', 'Dashboard') | {{ $toko['nama'] }}</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

    @php
       
        $adaStokKurang = \App\Models\Produk::where('aktif', true)
            ->whereColumn('stok_cache', '<=', 'stok_minimum')
            ->exists();

        // Cek status rute aktif untuk membuka dropdown secara otomatis
        $menuOperasionalAktif = request()->routeIs('admin.produk.*') || request()->routeIs('admin.stok.*') || request()->routeIs('admin.karyawan.*');
        $menuKeuanganAktif = request()->routeIs('admin.kas.*') || request()->routeIs('admin.laporan.*') || request()->routeIs('admin.analitik.*');
    @endphp

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h1 class="judul-toko">{{ $toko['nama'] }}</h1>
            <div class="sub-role">Panel Administrator</div>
        </div>

        <nav class="sidebar-nav">
            <!-- 1. Dashboard -->
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'aktif' : '' }}">
                Dashboard
            </a>

            
            @php
                $notifAdminVoid = \App\Models\PesananOnline::where('status', 'menunggu_void')->count();
            @endphp
            <!--  bagian online -->
            <a href="{{ route('admin.pemesanan.index') }}" class="{{ request()->routeIs('admin.pemesanan.*') ? 'aktif' : '' }}" style="display: flex; justify-content: space-between; align-items: center;">
                <span class="d-flex align-items-center gap-1">
                    <span>Pemesanan Online</span>
                    <span id="badge-admin-void" class="badge bg-danger rounded-pill px-2 py-1 ms-1" style="font-size: 10px; display: {{ $notifAdminVoid > 0 ? 'inline-block' : 'none' }};">
                        {{ $notifAdminVoid }}
                    </span>
                </span>
                <span class="tag-web">Web</span>
            </a>

            <!-- bagian manajemen operasional -->
            <div class="sidebar-dropdown {{ $menuOperasionalAktif ? 'buka' : '' }}">
                <button type="button" class="dropdown-trigger" onclick="toggleDropdown(this)">
                    <span class="d-flex align-items-center gap-2">
                        <span>Manajemen Operasional</span>
                        @if ($adaStokKurang)
                            <span class="badge-danger-indicator" style="width: 14px; height: 14px; font-size: 9px; margin: 0;" title="Ada stok di bawah batas minimum!">!</span>
                        @endif
                    </span>
                    <span class="panah">▼</span>
                </button>
                <div class="dropdown-isi">
                    <a href="{{ route('admin.produk.index') }}" class="{{ request()->routeIs('admin.produk.*') ? 'aktif' : '' }}">
                        Data Produk
                    </a>
                    <a href="{{ route('admin.stok.index') }}" class="{{ request()->routeIs('admin.stok.*') ? 'aktif' : '' }}" style="display: flex; justify-content: space-between; align-items: center;">
                        <span>Kelola Stok</span>
                        @if ($adaStokKurang)
                            <span class="badge-danger-indicator" style="width: 15px; height: 15px; font-size: 9px; margin: 0;" title="Ada produk yang butuh restock!">!</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.karyawan.index') }}" class="{{ request()->routeIs('admin.karyawan.*') ? 'aktif' : '' }}">
                        Pegawai & Kasir
                    </a>
                </div>
            </div>

            <!-- bagian keuangan -->
            <div class="sidebar-dropdown {{ $menuKeuanganAktif ? 'buka' : '' }}">
                <button type="button" class="dropdown-trigger" onclick="toggleDropdown(this)">
                    <span>Keuangan & Laporan</span>
                    <span class="panah">▼</span>
                </button>
                <div class="dropdown-isi">
                    <a href="{{ route('admin.kas.index') }}" class="{{ request()->routeIs('admin.kas.*') ? 'aktif' : '' }}">
                        Buku Kas
                    </a>
                    <a href="{{ route('admin.laporan.index') }}" class="{{ request()->routeIs('admin.laporan.*') ? 'aktif' : '' }}">
                        Laporan Shift
                    </a>
                    <a href="{{ route('admin.analitik.index') }}" class="{{ request()->routeIs('admin.analitik.*') ? 'aktif' : '' }}">
                        Laporan Analitik
                    </a>
                </div>
            </div>

            
            <div class="sidebar-divider"></div>

            <!-- bagian pengaturan toko -->
            <a href="{{ route('admin.pengaturan.index') }}" class="{{ request()->routeIs('admin.pengaturan.*') ? 'aktif' : '' }}">
                Pengaturan Toko
            </a>

            <!-- bagian tutup toko -->
            <a href="{{ route('admin.tutup-toko.form') }}" class="{{ request()->routeIs('admin.tutup-toko.*') ? 'aktif' : '' }}">
                Tutup Toko
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="nama-user">{{ Auth::user()->nama }}</div>
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </aside>

    <!-- konten utama -->
    <main class="konten-utama">
        @yield('konten')
    </main>

    <!-- TOAST NOTIFIKASI REALTIME ADMIN -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 9999;">
        <div id="toastAdminVoid" class="toast border-0 shadow-lg rounded-3 overflow-hidden" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-danger text-white border-0 py-2">
                <span class="spinner-grow spinner-grow-sm text-warning me-2" role="status"></span>
                <strong class="me-auto text-white">⚠️ Pengajuan VOID Butuh Persetujuan!</strong>
                <small class="text-white-50 fw-bold">Admin Action</small>
                <button type="button" class="btn-close btn-close-white ms-2" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body bg-white p-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="fw-bold font-monospace text-danger fs-6" id="toast-admin-void-kode">PO-xxx</span>
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-1">Menunggu ACC</span>
                </div>
                <div class="text-muted small mb-2">
                    Pemesan: <strong class="text-dark" id="toast-admin-void-pelanggan">-</strong><br>
                    Total Refund: <strong class="text-danger" id="toast-admin-void-total">Rp 0</strong><br>
                    Alasan: <span class="fst-italic text-dark" id="toast-admin-void-alasan">-</span>
                </div>
                <div class="alert alert-warning py-1 px-2 mb-3 small text-dark border-0 rounded-2" style="font-size: 11.5px;">
                    <strong>Perhatian:</strong> Pelanggan mengajukan pembatalan QRIS. Tinjau dan proses ACC/Tolak.
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.dashboard') }}" id="toast-admin-void-btn" class="btn btn-sm btn-danger rounded-pill w-100 fw-bold">
                        Buka & Tinjau Permohonan &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        function toggleDropdown(button) {
            const dropdown = button.closest('.sidebar-dropdown');
            dropdown.classList.toggle('buka');
        }

        // REALTIME AJAX POLLING NOTIFIKASI ADMIN (Permintaan VOID Online & Offline)
        let lastAdminVoidCount = {{ $notifAdminVoid ?? 0 }};
        let lastAdminVoidId = null;

        async function periksaNotifikasiAdmin() {
            try {
                const res = await fetch('{{ route("admin.cek-notifikasi") }}');
                if (!res.ok) return;
                const data = await res.json();

                // 1. Update angka badge di sidebar
                const badge = document.getElementById('badge-admin-void');
                if (badge) {
                    badge.innerText = data.jumlah_void_online;
                    badge.style.display = data.jumlah_void_online > 0 ? 'inline-block' : 'none';
                }

                // 2. Jika ada permohonan VOID Online baru yang butuh ACC
                if (data.void_online_terbaru && data.jumlah_void_online > lastAdminVoidCount) {
                    if (data.void_online_terbaru.id !== lastAdminVoidId) {
                        lastAdminVoidId = data.void_online_terbaru.id;

                        document.getElementById('toast-admin-void-kode').innerText = data.void_online_terbaru.kode_pesanan;
                        document.getElementById('toast-admin-void-pelanggan').innerText = data.void_online_terbaru.nama_pelanggan;
                        document.getElementById('toast-admin-void-total').innerText = 'Rp ' + data.void_online_terbaru.total_format;
                        document.getElementById('toast-admin-void-alasan').innerText = data.void_online_terbaru.alasan;
                        document.getElementById('toast-admin-void-btn').href = data.void_online_terbaru.url_detail;

                        const toastEl = document.getElementById('toastAdminVoid');
                        if (toastEl && window.bootstrap) {
                            const toast = new bootstrap.Toast(toastEl, { delay: 15000 });
                            toast.show();
                        }

                        // Jika sedang di dashboard admin atau halaman pemesanan online, refresh tabel void
                        const path = window.location.pathname;
                        if (path.endsWith('/admin') || path.endsWith('/admin/') || path.includes('/admin/pemesanan') || path.includes('/admin/pesanan-online')) {
                            setTimeout(() => { window.location.reload(); }, 1500);
                        }
                    }
                }

                lastAdminVoidCount = data.jumlah_void_online;
            } catch (e) {
                // Background silent
            }
        }

        setInterval(periksaNotifikasiAdmin, 10000);
    </script>
</body>
</html>