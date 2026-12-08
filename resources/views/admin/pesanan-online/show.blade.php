@extends('layouts.admin')

@section('judul', 'Detail ' . $pesanan->kode_pesanan)

@section('konten')
@if (session('sukses'))
    <div class="alert alert-success alert-dismissible fade show mb-4">
        {{ session('sukses') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="konten-header d-flex justify-content-between align-items-center">
    <div>
        <a href="{{ route('admin.pemesanan.index') }}" class="text-decoration-none text-muted mb-2 d-inline-block">← Kembali ke Daftar</a>
        <h1>{{ $pesanan->kode_pesanan }}</h1>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <a href="{{ route('admin.pemesanan.pdf', $pesanan->id) }}" class="btn-roti shadow-sm" style="display: inline-flex; align-items: center; gap: 8px; text-decoration: none; padding: 7px 14px; font-size: 13px;">
            <i class="bi bi-file-earmark-pdf-fill"></i>
            <span>Unduh PDF Struk</span>
        </a>
        <span class="badge fs-6 {{ $pesanan->status === 'selesai' ? 'bg-success' : ($pesanan->status === 'dibatalkan' ? 'bg-danger' : ($pesanan->status === 'menunggu_void' ? 'bg-warning text-dark' : (in_array($pesanan->status, ['siap_diambil', 'dikirim']) ? 'bg-info text-dark' : 'bg-primary'))) }}">
            {{ $pesanan->status === 'menunggu_void' ? 'MENUNGGU VOID (PERLU ACC)' : strtoupper(str_replace('_', ' ', $pesanan->status)) }}
        </span>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="kartu h-100">
            <h3 class="mb-3">Informasi Pemesan</h3>
            <p class="mb-1"><strong>Nama:</strong> {{ $pesanan->pelanggan->nama }}</p>
            <p class="mb-1"><strong>Email:</strong> {{ $pesanan->pelanggan->email }}</p>
            <p class="mb-1"><strong>No HP:</strong> {{ $pesanan->pelanggan->no_hp }}</p>
            <p class="mb-1"><strong>Pengambilan:</strong> {{ $pesanan->jenis_pengambilan === 'cod' ? 'Diantar Kurir ke Rumah' : 'Ambil di Toko' }}</p>
            <p class="mb-0"><strong>Alamat Pengantaran:</strong> {{ $pesanan->alamat_pengiriman ?? '-' }}</p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="kartu h-100">
            <h3 class="mb-3">Audit Operasional Toko</h3>
            <p class="mb-1"><strong>Metode Bayar:</strong> {{ strtoupper($pesanan->metode_bayar) }} ({{ $pesanan->status_bayar }})</p>
            <p class="mb-1"><strong>Diproses Oleh:</strong> {{ $pesanan->diprosesOleh->nama ?? 'Belum diproses' }}</p>
            <p class="mb-1"><strong>Shift:</strong> {{ $pesanan->shift ? 'Shift ' . $pesanan->shift->jam_mulai->format('H:i') : '-' }}</p>
            <p class="mb-1"><strong>Waktu Diproses:</strong> {{ $pesanan->waktu_diproses ? $pesanan->waktu_diproses->format('d/m/Y H:i') : '-' }}</p>
            <p class="mb-0"><strong>Waktu Selesai:</strong> {{ $pesanan->waktu_selesai ? $pesanan->waktu_selesai->format('d/m/Y H:i') : '-' }}</p>
            @if ($pesanan->status === 'menunggu_void')
                <div class="alert alert-warning mt-3 mb-0 p-3" style="border-left: 4px solid #ea580c;">
                    <div class="fw-bold mb-1" style="color: #9a3412;">Permintaan Pembatalan (VOID) dari {{ $pesanan->dibatalkanOleh->nama ?? 'Kasir' }}:</div>
                    <div class="fst-italic mb-3">"{{ $pesanan->alasan_pembatalan }}"</div>
                    <div class="d-flex gap-2">
                        <form method="POST" action="{{ route('admin.void-online.setujui', $pesanan->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-success fw-bold" onclick="return confirm('Setujui pembatalan ini? Roti akan dikembalikan ke etalase dan Anda harus me-refund dana pelanggan.')">
                                ✓ Setujui (ACC Void & Refund)
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.void-online.tolak', $pesanan->id) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Tolak permohonan pembatalan ini?')">
                                ✕ Tolak Permohonan
                            </button>
                        </form>
                    </div>
                </div>
            @elseif ($pesanan->dibatalkanOleh || $pesanan->status === 'dibatalkan')
                <div class="alert alert-danger mt-3 py-2 mb-2">
                    <strong>Dibatalkan:</strong> "{{ $pesanan->alasan_bersih }}"
                </div>
                @if ($pesanan->is_refund_selesai)
                    <div class="alert alert-success mt-2 p-3 mb-0" style="border-left: 4px solid #10b981;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-success fs-5"></i>
                            <div>
                                <div class="fw-bold text-success">Pengembalian Dana (Refund) Telah Selesai</div>
                                <div class="small text-muted">{{ $pesanan->keterangan_refund }}</div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning mt-2 p-3 mb-0" style="border-left: 4px solid #f59e0b;">
                        <div class="fw-bold text-dark"><i class="bi bi-hourglass-split"></i> Pengembalian Dana (Refund) Menunggu Konfirmasi</div>
                        <div class="small text-muted mt-1">
                            Total refund: <strong>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong>. Hubungi pelanggan via WhatsApp, lalu klik konfirmasi jika dana sudah ditransfer kembali.
                        </div>
                        <div class="mt-2">
                            <button type="button" class="btn btn-sm btn-success fw-bold" data-bs-toggle="modal" data-bs-target="#modalKonfirmasiRefund">
                                <i class="bi bi-cash-coin me-1"></i> Tandai Dana Sudah Dikembalikan
                            </button>
                        </div>
                    </div>
                @endif
            @endif

            @if (!in_array($pesanan->status, ['selesai', 'dibatalkan', 'menunggu_void']))
                <div class="mt-3 pt-3 border-top">
                    <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#modalBatalAdmin">
                        ✕ Batalkan Pesanan & Refund
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

<div class="kartu">
    <h3 class="mb-3">Item yang Dipesan</h3>
    <table class="table align-middle">
        <thead>
            <tr>
                <th>Nama Roti</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Harga Satuan</th>
                <th class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pesanan->details as $item)
                <tr>
                    <td class="fw-bold">{{ $item->nama_produk }}</td>
                    <td class="text-center">{{ $item->qty }}</td>
                    <td class="text-end angka">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                    <td class="text-end angka fw-bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot class="table-light">
            <tr>
                <td colspan="3" class="text-end">Subtotal:</td>
                <td class="text-end angka">Rp {{ number_format($pesanan->subtotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td colspan="3" class="text-end">Ongkir Kurir (Flat):</td>
                <td class="text-end angka">Rp {{ number_format($pesanan->ongkir, 0, ',', '.') }}</td>
            </tr>
            <tr class="fs-5 fw-bold">
                <td colspan="3" class="text-end">Total Pembayaran:</td>
                <td class="text-end angka" style="color: var(--primary, #c27803);">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
</div>

@if (!in_array($pesanan->status, ['selesai', 'dibatalkan', 'menunggu_void']))
<div class="modal fade" id="modalBatalAdmin" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.pemesanan.batalkan', $pesanan->id) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Batalkan Pesanan Online {{ $pesanan->kode_pesanan }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small">
                        Sebagai Admin, membatalkan pesanan ini akan langsung mengembalikan seluruh stok roti ke etalase toko. Pastikan Anda segera mentransfer refund dana sebesar <strong>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong> ke pelanggan.
                    </p>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Alasan Pembatalan *</label>
                        <textarea name="alasan_pembatalan" class="form-control" rows="3" placeholder="Contoh: Permintaan pembeli / Masalah bahan baku" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-danger">Konfirmasi Batalkan & Refund</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@if ($pesanan->status === 'dibatalkan' && !$pesanan->is_refund_selesai)
<div class="modal fade" id="modalKonfirmasiRefund" tabindex="-1" aria-labelledby="modalKonfirmasiRefundLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="{{ route('admin.pemesanan.konfirmasi-refund', $pesanan->id) }}">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-success d-flex align-items-center gap-2" id="modalKonfirmasiRefundLabel">
                        <i class="bi bi-check-circle-fill"></i> Konfirmasi Pengembalian Dana
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="alert alert-success border-0 rounded-3 small mb-3" style="background-color: #ecfdf5;">
                        Pastikan Anda telah mentransfer dana refund sebesar <strong>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong> kepada pelanggan <strong>{{ $pesanan->pelanggan->nama }}</strong> ({{ $pesanan->pelanggan->no_hp }}).
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Catatan Pembayaran / No Rekening (Opsional)</label>
                        <input type="text" name="catatan_refund" class="form-control rounded-3" placeholder="Contoh: Transfer BCA a.n. Messi / GoPay 0812xxx" maxlength="255">
                        <div class="form-text small">Catatan ini akan tampil di layar pelanggan dan sistem sebagai bukti transaksi refund.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold">
                        ✓ Ya, Dana Sudah Dikembalikan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection