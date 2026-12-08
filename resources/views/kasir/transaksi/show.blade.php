@extends('layouts.kasir')

@section('judul', 'Detail Transaksi')

@section('konten')
<div class="konten-kasir">

    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h1>Detail Transaksi</h1>
            <div class="subjudul mb-0">
                Rincian transaksi {{ $transaksi->no_struk }}
            </div>
        </div>

        <a href="{{ route('kasir.transaksi.index') }}" class="btn-roti-outline" style="padding: 7px 14px; font-size: 13px;">
            &larr; Kembali
        </a>
    </div>

    <!-- Alert Sukses / Error -->
    @if (session('sukses'))
        <div class="kartu mb-4" style="padding: 12px 16px; border-left: 4px solid var(--success);">
            <div style="color: var(--success); font-weight: 600;">
                {{ session('sukses') }}
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="kartu mb-4" style="padding: 12px 16px; border-left: 4px solid var(--danger); background: var(--danger-bg);">
            <div style="color: var(--danger); font-weight: 600;">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- STATUS 1: JIKA TRANSAKSI MENUNGGU APPROVAL ADMIN -->
    @if ($transaksi->status === 'menunggu_void')
        <div class="kartu mb-4" style="background: var(--warning-bg); border-left: 5px solid var(--warning); padding: 16px 20px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <span class="status status-menipis" style="font-size: 12px; margin-bottom: 6px;">MENUNGGU PERSETUJUAN ADMIN</span>
                    <div style="font-size: 13.5px; color: var(--text); margin-top: 4px;">
                        Pengajuan pembatalan QRIS sedang ditinjau oleh Admin di sistem admin.
                    </div>
                    <div style="font-size: 12.5px; color: var(--text-muted); margin-top: 2px;">
                        Alasan pengajuan: <em>"{{ $transaksi->alasan_pembatalan }}"</em>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- STATUS 2: JIKA TRANSAKSI SUDAH DIBATALKAN (VOID) -->
    @if ($transaksi->status === 'dibatalkan')
        <div class="kartu mb-4" style="background: var(--danger-bg); border-left: 5px solid var(--danger); padding: 16px 20px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <span class="status status-habis" style="font-size: 12px; margin-bottom: 6px;">TRANSAKSI DIBATALKAN (VOID)</span>
                    <div style="font-size: 13.5px; color: var(--danger); margin-top: 4px;">
                        Dibatalkan oleh: <strong>{{ $transaksi->dibatalkanOleh->nama ?? 'Admin' }}</strong>
                    </div>
                    <div style="font-size: 13px; color: var(--text);">
                        Keterangan: <em>"{{ $transaksi->alasan_pembatalan }}"</em>
                    </div>
                </div>
                <div style="font-size: 12px; color: var(--text-muted);">
                    Roti telah dikembalikan ke stok etalase.
                </div>
            </div>
        </div>
    @endif

    <!-- Kartu Informasi Transaksi -->
    <div class="kartu mb-4">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div>
                <div style="font-size: 18px; font-weight: 700; color: var(--text);">
                    {{ $transaksi->no_struk }}
                </div>
                <div class="subjudul mb-0">
                    {{ $transaksi->waktu->format('d M Y, H:i') }}
                </div>
            </div>

            <div class="d-flex gap-2">
                @if($transaksi->metode_bayar === 'cash')
                    <span class="status status-aman">CASH</span>
                @else
                    <span class="status status-menipis">QRIS</span>
                @endif

                @if ($transaksi->status === 'menunggu_void')
                    <span class="status status-menipis">MENUNGGU ACC</span>
                @elseif ($transaksi->status === 'dibatalkan')
                    <span class="status status-habis">VOID</span>
                @endif
            </div>
        </div>

        <!-- Tabel Detail Produk -->
        <div style="overflow-x: auto;">
            <table class="tabel-kasir">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th style="text-align: right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transaksi->detail as $item)
                        <tr>
                            <td>
                                <span style="font-weight: 600;">{{ $item->nama_produk }}</span>
                            </td>
                            <td>
                                {{ $item->qty }}
                            </td>
                            <td style="text-align: right;">
                                <span class="angka">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Total Transaksi -->
        <div style="border-top: 1px solid var(--border); margin-top: 16px; padding-top: 14px;">
            <div class="baris-item" style="border: none; padding: 0;">
                <span style="font-weight: 700; font-size: 15px;">Total Transaksi</span>
                <span class="angka" style="font-size: 19px; color: {{ $transaksi->status === 'dibatalkan' ? 'var(--text-muted)' : 'var(--text)' }};">
                    Rp {{ number_format($transaksi->total, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

    <!-- Informasi Pembayaran -->
    <div class="kartu mb-4">
        <h3 class="mb-3">Informasi Pembayaran</h3>

        <div class="baris-item">
            <span class="sub-item">Metode Pembayaran</span>
            <span style="font-weight: 600;">{{ strtoupper($transaksi->metode_bayar) }}</span>
        </div>

        @if ($transaksi->metode_bayar === 'cash' && $transaksi->uang_diterima !== null)
            <div class="baris-item">
                <span class="sub-item">Uang Diterima</span>
                <span class="angka">Rp {{ number_format($transaksi->uang_diterima, 0, ',', '.') }}</span>
            </div>
            <div class="baris-item">
                <span class="sub-item">Kembalian</span>
                <span class="angka" style="color: var(--success);">
                    Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}
                </span>
            </div>
        @endif
    </div>

    <!-- Baris Tombol Aksi Bawah -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 pb-3">
        <div>
            @if ($transaksi->status === 'normal')
                @if ($transaksi->metode_bayar === 'cash')
                    <!-- Tombol Void Cash (Solid Merah Jelas) -->
                    <button type="button" class="btn btn-danger px-4 py-2 fw-bold rounded-3 shadow-sm" style="background: #dc3545; border-color: #dc3545; color: #ffffff; display: inline-flex; align-items: center; gap: 8px;" data-bs-toggle="modal" data-bs-target="#modalVoidCash">
                        <i class="bi bi-x-circle-fill"></i>
                        <span>Batalkan Transaksi (VOID)</span>
                    </button>
                @else
                    <!-- Tombol Ajukan Void QRIS ke Admin (Solid Amber Jelas) -->
                    <button type="button" class="btn btn-warning px-4 py-2 fw-bold rounded-3 shadow-sm" style="background: #d97706; border-color: #d97706; color: #ffffff; display: inline-flex; align-items: center; gap: 8px;" data-bs-toggle="modal" data-bs-target="#modalAjukanVoidQris">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <span>Ajukan Pembatalan ke Admin (QRIS)</span>
                    </button>
                @endif
            @endif
        </div>

        <div>
            <a href="{{ route('kasir.transaksi.pdf', $transaksi->id) }}" class="btn-roti shadow-sm" style="display: inline-flex; align-items: center; gap: 8px;">
                <i class="bi bi-file-earmark-pdf-fill"></i>
                <span>Unduh PDF Struk</span>
            </a>
        </div>
    </div>

</div>


<!-- void cash (sendiri) -->
@if ($transaksi->status === 'normal' && $transaksi->metode_bayar === 'cash')
<div class="modal fade" id="modalVoidCash" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: var(--radius); border: 1px solid var(--border);">
            <form method="POST" action="{{ route('kasir.transaksi.void-cash', $transaksi->id) }}">
                @csrf
                <div class="modal-header" style="border-bottom: 1px solid var(--border);">
                    <h5 class="modal-title" style="font-size: 16px; font-weight: 700; color: var(--danger);">
                        Batalkan Transaksi Cash (VOID)
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p style="font-size: 13.5px; margin-bottom: 14px;">
                        Batalkan transaksi <strong>{{ $transaksi->no_struk }}</strong> (Rp {{ number_format($transaksi->total, 0, ',', '.') }}).
                    </p>
                    <div class="p-3 mb-3" style="background: var(--bg); border: 1px solid var(--border); border-radius: 6px; font-size: 12.5px;">
                        Kembalikan uang tunai <strong>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</strong> langsung ke pembeli dari laci. Seluruh roti akan otomatis dikembalikan ke stok rak.
                    </div>
                    <div class="mb-3">
                        <label for="alasan_cash" class="form-label" style="font-size: 13px; font-weight: 600;">Alasan Pembatalan <span style="color: var(--danger);">*</span></label>
                        <input type="text" id="alasan_cash" name="alasan" class="form-control" placeholder="Contoh: Pembeli batal beli / salah input" required>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid var(--border);">
                    <button type="button" class="btn-roti-outline" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn-roti" style="background: var(--danger); border-color: var(--danger);">
                        Konfirmasi VOID
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif


<!-- ajukan void qris ke admin  -->
@if ($transaksi->status === 'normal' && $transaksi->metode_bayar === 'qris')
<div class="modal fade" id="modalAjukanVoidQris" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: var(--radius); border: 1px solid var(--border);">
            <form method="POST" action="{{ route('kasir.transaksi.ajukan-void', $transaksi->id) }}">
                @csrf
                <div class="modal-header" style="border-bottom: 1px solid var(--border);">
                    <h5 class="modal-title" style="font-size: 16px; font-weight: 700; color: var(--accent-dark);">
                        Ajukan Pembatalan QRIS ke Admin
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p style="font-size: 13.5px; margin-bottom: 12px;">
                        Transaksi QRIS <strong>{{ $transaksi->no_struk }}</strong> (Rp {{ number_format($transaksi->total, 0, ',', '.') }}) telah tercatat masuk ke rekening toko.
                    </p>
                    <div class="p-3 mb-3" style="background: var(--warning-bg); border-left: 3px solid var(--warning); border-radius: 4px; font-size: 12.5px;">
                        Pengajuan ini akan dikirim ke panel Admin. Admin akan memeriksa mutasi rekening merchant sebelum menyetujui (ACC) pembatalan.
                    </div>
                    <div class="mb-3">
                        <label for="alasan_ajukan" class="form-label" style="font-size: 13px; font-weight: 600;">Alasan Pengajuan <span style="color: var(--danger);">*</span></label>
                        <input type="text" id="alasan_ajukan" name="alasan" class="form-control" placeholder="Contoh: Salah nominal transaksi QRIS / Pembeli komplain" required>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid var(--border);">
                    <button type="button" class="btn-roti-outline" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn-roti">
                        Kirim Pengajuan ke Admin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection