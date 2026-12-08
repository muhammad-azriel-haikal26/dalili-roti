@extends('layouts.kasir')

@section('judul', 'Transaksi')

@section('konten')

<div class="konten-kasir">

    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h1>Transaksi Shift Ini</h1>
            <div class="subjudul mb-0">
                Daftar transaksi yang tercatat pada shift Anda saat ini.
            </div>
        </div>

        <div class="text-end">
            <!-- Total hanya menghitung transaksi normal -->
            <div class="angka" style="font-size: 18px;">
                Rp {{ number_format($transaksis->where('status', 'normal')->sum('total'), 0, ',', '.') }}
            </div>
            <div class="subjudul mb-0">
                {{ $transaksis->where('status', 'normal')->count() }} transaksi aktif
            </div>
        </div>
    </div>

    @if ($transaksis->isEmpty())
        <div class="kartu text-center" style="padding: 50px 20px;">
            <div style="font-size: 15px; font-weight: 600; margin-bottom: 6px;">
                Belum ada transaksi
            </div>
            <div class="subjudul mb-0">
                Belum ada transaksi yang tercatat pada shift ini.
            </div>
        </div>
    @else
        <div class="kartu">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <div>
                    <h3 class="mb-1">Daftar Transaksi</h3>
                    <div class="subjudul mb-0">
                        Riwayat struk transaksi shift ini.
                    </div>
                </div>

                <span class="status status-aman" id="badge-total-struk">
                    Total {{ $transaksis->count() }} struk
                </span>
            </div>

            <!-- filter pencarian dan metode instan -->
            <div class="row g-2 mb-3 align-items-center">
                <div class="col-md-5 col-12">
                    <div class="position-relative">
                        <span class="position-absolute top-50 start-0 translate-middle-y ps-3 text-muted" style="pointer-events: none; font-size: 13.5px;">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            id="cari-struk"
                            class="form-control rounded-pill ps-5 pe-4"
                            style="font-size: 13.5px; padding-top: 7px; padding-bottom: 7px;"
                            placeholder="Cari No. Struk (cth: TRX-...)..."
                            oninput="filterTransaksi()"
                        >
                        <button
                            type="button"
                            id="btn-clear-struk"
                            class="btn btn-sm btn-link text-muted position-absolute top-50 end-0 translate-middle-y pe-3 text-decoration-none"
                            style="display: none; font-size: 14px;"
                            onclick="resetCariStruk()"
                        >
                            <i class="bi bi-x-circle-fill"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-7 col-12">
                    <div class="d-flex gap-1 overflow-auto pb-1" style="white-space: nowrap;">
                        <button type="button" class="btn btn-sm btn-dark rounded-pill px-3 filter-metode-btn" data-filter="semua" onclick="setFilterMetode(this, 'semua')">
                            Semua ({{ $transaksis->count() }})
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 filter-metode-btn" data-filter="cash" onclick="setFilterMetode(this, 'cash')">
                            CASH ({{ $transaksis->where('metode_bayar', 'cash')->count() }})
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 filter-metode-btn" data-filter="qris" onclick="setFilterMetode(this, 'qris')">
                            QRIS ({{ $transaksis->where('metode_bayar', 'qris')->count() }})
                        </button>
                        @if ($transaksis->whereIn('status', ['dibatalkan', 'menunggu_void'])->count() > 0)
                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 filter-metode-btn" data-filter="void" onclick="setFilterMetode(this, 'void')">
                                VOID ({{ $transaksis->whereIn('status', ['dibatalkan', 'menunggu_void'])->count() }})
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <div style="overflow-x: auto;">
                <table class="tabel-kasir">
                    <thead>
                        <tr>
                            <th>No. Struk</th>
                            <th>Jam</th>
                            <th>Total</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-transaksi">
                        @foreach ($transaksis as $t)
                            <tr class="baris-transaksi"
                                data-struk="{{ strtolower($t->no_struk) }}"
                                data-metode="{{ strtolower($t->metode_bayar) }}"
                                data-status="{{ strtolower($t->status) }}"
                                style="{{ $t->status === 'dibatalkan' ? 'opacity: 0.6; background: rgba(0,0,0,0.01);' : ($t->status === 'menunggu_void' ? 'background: rgba(201, 151, 43, 0.05);' : '') }}">
                                <td>
                                    <span style="font-weight: 600; {{ $t->status === 'dibatalkan' ? 'text-decoration: line-through;' : '' }}">
                                        {{ $t->no_struk }}
                                    </span>
                                </td>
                                <td>
                                    {{ $t->waktu->format('H:i') }}
                                </td>
                                <td>
                                    <span class="angka" style="{{ $t->status === 'dibatalkan' ? 'text-decoration: line-through;' : '' }}">
                                        Rp {{ number_format($t->total, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td>
                                    @if ($t->metode_bayar === 'cash')
                                        <span class="status status-aman">CASH</span>
                                    @else
                                        <span class="status status-menipis">QRIS</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($t->status === 'dibatalkan')
                                        <span class="status status-habis">VOID</span>
                                    @elseif ($t->status === 'menunggu_void')
                                        <span class="status status-menipis">MENUNGGU VOID</span>
                                    @else
                                        <span class="status status-aman">Sukses</span>
                                    @endif
                                </td>
                                <td style="text-align: right;">
                                    <div class="d-inline-flex gap-1 align-items-center">
                                        <a href="{{ route('kasir.transaksi.show', $t->id) }}" class="btn-roti-outline" style="padding: 5px 12px; font-size: 12.5px;" title="Lihat Detail">
                                            Lihat
                                        </a>
                                        <a href="{{ route('kasir.transaksi.pdf', $t->id) }}" class="btn-roti" style="padding: 5px 10px; font-size: 12.5px; display: inline-flex; align-items: center; gap: 4px;" title="Unduh PDF Struk">
                                            <i class="bi bi-file-earmark-pdf-fill"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        <tr id="row-transaksi-kosong" style="display: none;">
                            <td colspan="6" class="text-center py-4 text-muted">
                                <i class="bi bi-search me-1"></i> Tidak ada transaksi yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <script>
            let filterMetodeTerpilih = 'semua';

            function setFilterMetode(button, filter) {
                filterMetodeTerpilih = filter;
                document.querySelectorAll('.filter-metode-btn').forEach(btn => {
                    btn.classList.remove('btn-dark', 'btn-danger');
                    btn.classList.add('btn-outline-secondary');
                });
                if (filter === 'void') {
                    button.classList.remove('btn-outline-secondary');
                    button.classList.add('btn-danger');
                } else {
                    button.classList.remove('btn-outline-secondary');
                    button.classList.add('btn-dark');
                }
                filterTransaksi();
            }

            function filterTransaksi() {
                const query = (document.getElementById('cari-struk').value || '').trim().toLowerCase();
                const btnClear = document.getElementById('btn-clear-struk');
                if (btnClear) btnClear.style.display = query.length > 0 ? 'block' : 'none';

                const rows = document.querySelectorAll('.baris-transaksi');
                let countMuncul = 0;

                rows.forEach(row => {
                    const noStruk = row.getAttribute('data-struk') || '';
                    const metode = row.getAttribute('data-metode') || '';
                    const status = row.getAttribute('data-status') || '';

                    const cocokQuery = query === '' || noStruk.includes(query);
                    let cocokMetode = true;

                    if (filterMetodeTerpilih === 'cash') {
                        cocokMetode = (metode === 'cash');
                    } else if (filterMetodeTerpilih === 'qris') {
                        cocokMetode = (metode === 'qris');
                    } else if (filterMetodeTerpilih === 'void') {
                        cocokMetode = (status === 'dibatalkan' || status === 'menunggu_void');
                    }

                    if (cocokQuery && cocokMetode) {
                        row.style.display = '';
                        countMuncul++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                const rowKosong = document.getElementById('row-transaksi-kosong');
                if (rowKosong) {
                    rowKosong.style.display = (countMuncul === 0 && rows.length > 0) ? '' : 'none';
                }

                const badgeTotal = document.getElementById('badge-total-struk');
                if (badgeTotal) {
                    badgeTotal.innerText = `Menampilkan ${countMuncul} dari ${rows.length} struk`;
                }
            }

            function resetCariStruk() {
                const input = document.getElementById('cari-struk');
                if (input) input.value = '';
                filterTransaksi();
            }
        </script>
    @endif

</div>

@endsection
