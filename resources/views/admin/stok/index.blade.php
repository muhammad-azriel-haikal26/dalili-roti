@extends('layouts.admin')

@section('judul', 'Kelola Stok')

@section('konten')

    <div class="konten-header">
        <h1>Kelola Stok Roti</h1>
        <div class="subjudul">Pantau ketersediaan roti di etalase dan lakukan penambahan stok harian.</div>
    </div>

    <!-- Alert Sukses -->
    @if (session('sukses'))
        <div class="kartu" style="padding: 12px 16px; border-left: 4px solid var(--success); margin-bottom: 20px;">
            <div style="color: var(--success); font-weight: 600;">
                {{ session('sukses') }}
            </div>
        </div>
    @endif

    <!-- banner Peringatan Merah jika ada stok yang kurang -->
    @if (!$notifikasi->isEmpty())
        <div class="kartu" style="background: var(--danger-bg); border-color: rgba(174, 68, 57, 0.3); border-left: 4px solid var(--danger); padding: 14px 18px; margin-bottom: 24px;">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div class="d-flex align-items-center">
                    <span class="badge-danger-indicator">!</span>
                    <span style="color: var(--danger); font-weight: 600; font-size: 13.5px;">
                        Perhatian: Ada {{ $notifikasi->count() }} produk yang berada di bawah stok minimum dan butuh restock segera!
                    </span>
                </div>
                <div style="font-size: 12px; color: var(--danger); opacity: 0.85;">
                    Notifikasi otomatis dari kasir
                </div>
            </div>
        </div>
    @endif

    <!-- Bagian 1: Permintaan Restock Otomatis (Perlu Direspon) -->
    @if (!$notifikasi->isEmpty())
        <div class="kartu mb-4" style="border-color: rgba(174, 68, 57, 0.25);">
            <div class="kartu-header">
                <div class="d-flex align-items-center gap-2">
                    <span class="badge-danger-indicator">!</span>
                    <h3 style="color: var(--danger);">Permintaan Restock Perlu Direspon</h3>
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table class="tabel-admin">
                    <thead>
                        <tr>
                            <th>Nama Roti</th>
                            <th>Sisa Saat Notifikasi</th>
                            <th>Waktu Peringatan</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($notifikasi as $n)
                            <tr>
                                <td style="font-weight: 600;">
                                    {{ $n->produk->nama }}
                                </td>
                                <td>
                                    <span class="angka" style="color: var(--danger); font-size: 15px;">
                                        {{ $n->stok_saat_notif }} buah
                                    </span>
                                </td>
                                <td style="color: var(--text-muted); font-size: 13px;">
                                    {{ $n->waktu_notif->format('d M Y, H:i') }}
                                </td>
                                <td style="text-align: right;">
                                    <a href="{{ route('admin.stok.tambah.form', ['produk' => $n->produk_id, 'notifikasi' => $n->id]) }}" class="btn-roti">
                                        + Tambah Stok
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <!-- Bagian 2: Daftar Semua Produk di Etalase -->
    <div class="kartu">
        <div class="kartu-header d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h3 class="mb-0">Kondisi Stok Etalase</h3>
                <div style="font-size: 12.5px; color: var(--text-muted);" id="subjudul-total-stok">
                    Total {{ $produks->count() }} produk terdaftar
                </div>
            </div>
            <div>
                <form method="POST" action="{{ route('admin.stok.restock-otomatis') }}" style="margin: 0;" onsubmit="return confirm('Isi otomatis stok semua produk yang belum penuh hingga kapasitas etalase ?');">
                    @csrf
                    <button type="submit" class="btn-roti" style="font-size: 13px; padding: 7px 16px;">
                         Isi Penuh Etalase
                    </button>
                </form>
            </div>
        </div>

        <!-- filter pencarian -->
        <div class="p-3 mb-3" style="background: var(--bg); border: 1px solid var(--border); border-radius: var(--radius);">
            <div class="row g-2 align-items-center">
                <div class="col-md-5 col-12">
                    <div class="position-relative">
                        <span class="position-absolute top-50 start-0 translate-middle-y ps-3 text-muted" style="pointer-events: none; font-size: 13.5px;">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            id="cari-stok-roti"
                            class="form-control rounded-pill ps-5 pe-4"
                            style="font-size: 13.5px; padding-top: 7px; padding-bottom: 7px; background: #fff;"
                            placeholder="Cari nama roti (cth: Cokelat, Abon)..."
                            oninput="filterTabelStok()"
                        >
                        <button
                            type="button"
                            id="btn-clear-stok"
                            class="btn btn-sm btn-link text-muted position-absolute top-50 end-0 translate-middle-y pe-3 text-decoration-none"
                            style="display: none; font-size: 14px;"
                            onclick="resetCariStok()"
                        >
                            <i class="bi bi-x-circle-fill"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-7 col-12">
                    <div class="d-flex gap-1 overflow-auto pb-1" style="white-space: nowrap;">
                        <button type="button" class="btn btn-sm btn-dark rounded-pill px-3 filter-kat-stok-btn" data-filter="semua" onclick="setFilterKatStok(this, 'semua')">
                            Semua Varian
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 filter-kat-stok-btn" data-filter="menipis" onclick="setFilterKatStok(this, 'menipis')">
                             Perlu Restock ({{ $produks->filter(fn($p) => $p->stok_cache <= $p->stok_minimum)->count() }})
                        </button>
                        @php
                            $daftarKategoriStok = $produks->pluck('kategori.nama')->filter()->unique()->sort();
                        @endphp
                        @foreach ($daftarKategoriStok as $katNama)
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 filter-kat-stok-btn" data-filter="{{ strtolower($katNama) }}" onclick="setFilterKatStok(this, '{{ strtolower($katNama) }}')">
                                {{ $katNama }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div style="overflow-x: auto;">
            <table class="tabel-admin">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Stok Sekarang</th>
                        <th>Kapasitas Etalase</th>
                        <th>Ruang Tersisa</th>
                        <th>Kondisi</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbody-stok-roti">
                    @foreach ($produks as $produk)
                        @php
                            $isKurang = $produk->stok_cache <= $produk->stok_minimum;
                            $isHabis = $produk->stok_cache <= 0;
                            $ruangSisa = max($produk->kapasitas_etalase - $produk->stok_cache, 0);
                        @endphp
                        <tr class="baris-stok-produk"
                            data-nama="{{ strtolower($produk->nama) }}"
                            data-kategori="{{ strtolower($produk->kategori->nama ?? '') }}"
                            data-kondisi="{{ $isKurang ? 'menipis' : 'aman' }}">
                            <td>
                                <div class="d-flex align-items-center">
                                    @if ($isKurang)
                                        <span class="badge-danger-indicator" title="Stok perlu ditambah!">!</span>
                                    @endif
                                    <span style="font-weight: 600;">{{ $produk->nama }}</span>
                                </div>
                            </td>
                            <td style="color: var(--text-muted);">
                                {{ $produk->kategori->nama ?? '-' }}
                            </td>
                            <td>
                                <span class="angka" style="font-size: 15px; color: {{ $isHabis ? 'var(--danger)' : ($isKurang ? 'var(--warning)' : 'var(--text)') }};">
                                    {{ $produk->stok_cache }}
                                </span>
                            </td>
                            <td style="color: var(--text-muted);">
                                {{ $produk->kapasitas_etalase }} buah
                            </td>
                            <td>
                                <span class="angka" style="color: var(--text-muted);">
                                    Muat +{{ $ruangSisa }} lagi
                                </span>
                            </td>
                            <td>
                                @if ($isHabis)
                                    <span class="status status-habis">Habis</span>
                                @elseif ($isKurang)
                                    <span class="status status-menipis">Menipis</span>
                                @else
                                    <span class="status status-aman">Aman</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <a href="{{ route('admin.stok.tambah.form', $produk->id) }}" class="btn-roti-outline" style="padding: 4px 12px; font-size: 12px;">
                                    Input Stok
                                </a>
                            </td>
                        </tr>
                    @endforeach
                    <tr id="row-stok-kosong" style="display: none;">
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="bi bi-search me-1"></i> Tidak ada varian roti yang sesuai dengan filter pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        let filterKatStokTerpilih = 'semua';

        function setFilterKatStok(button, filter) {
            filterKatStokTerpilih = filter;
            document.querySelectorAll('.filter-kat-stok-btn').forEach(btn => {
                btn.classList.remove('btn-dark', 'btn-danger');
                btn.classList.add('btn-outline-secondary');
            });
            if (filter === 'menipis') {
                button.classList.remove('btn-outline-secondary');
                button.classList.add('btn-danger');
            } else {
                button.classList.remove('btn-outline-secondary');
                button.classList.add('btn-dark');
            }
            filterTabelStok();
        }

        function filterTabelStok() {
            const query = (document.getElementById('cari-stok-roti').value || '').trim().toLowerCase();
            const btnClear = document.getElementById('btn-clear-stok');
            if (btnClear) btnClear.style.display = query.length > 0 ? 'block' : 'none';

            const rows = document.querySelectorAll('.baris-stok-produk');
            let countMuncul = 0;

            rows.forEach(row => {
                const nama = row.getAttribute('data-nama') || '';
                const kategori = row.getAttribute('data-kategori') || '';
                const kondisi = row.getAttribute('data-kondisi') || '';

                const cocokQuery = query === '' || nama.includes(query);
                let cocokKategori = true;

                if (filterKatStokTerpilih === 'menipis') {
                    cocokKategori = (kondisi === 'menipis');
                } else if (filterKatStokTerpilih !== 'semua') {
                    cocokKategori = (kategori === filterKatStokTerpilih);
                }

                if (cocokQuery && cocokKategori) {
                    row.style.display = '';
                    countMuncul++;
                } else {
                    row.style.display = 'none';
                }
            });

            const rowKosong = document.getElementById('row-stok-kosong');
            if (rowKosong) {
                rowKosong.style.display = (countMuncul === 0 && rows.length > 0) ? '' : 'none';
            }

            const subjudul = document.getElementById('subjudul-total-stok');
            if (subjudul) {
                subjudul.innerText = `Menampilkan ${countMuncul} dari ${rows.length} produk terdaftar`;
            }
        }

        function resetCariStok() {
            const input = document.getElementById('cari-stok-roti');
            if (input) input.value = '';
            filterTabelStok();
        }
    </script>

@endsection
