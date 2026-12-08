@extends('layouts.pelanggan')

@section('judul', 'Pesanan ' . $pesanan->kode_pesanan)

@section('konten')
<div class="container py-4" style="max-width: 750px;">

    <a href="{{ route('pelanggan.pesanan.index') }}" class="text-decoration-none text-muted small mb-3 d-inline-block">
        &larr; Kembali ke Daftar Pesanan
    </a>

    <!-- alert -->
    @if (session('sukses'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div class="fw-semibold">{{ session('sukses') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4" role="alert">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-octagon-fill fs-5"></i>
                <div class="fw-semibold">{{ session('error') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm border-0 mb-4" role="alert">
            <ul class="mb-0 small ps-3">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- timline dan status pesanan -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <span class="text-muted small d-block">Kode Pesanan</span>
                <div class="d-flex align-items-center gap-2">
                    <h5 class="fw-bold mb-0 font-monospace" style="color: var(--primary);">{{ $pesanan->kode_pesanan }}</h5>
                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-2 py-0 text-muted shadow-sm" style="font-size: 11px; height: 26px; display: inline-flex; align-items: center; gap: 4px;" onclick="salinKodePesanan('{{ $pesanan->kode_pesanan }}', this)" title="Salin Kode Pesanan">
                        <i class="bi bi-clipboard"></i> <span class="label-salin">Salin</span>
                    </button>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @if ($pesanan->status !== 'dibatalkan')
                    <a href="{{ route('pelanggan.pesanan.pdf', $pesanan->id) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3 fw-semibold shadow-sm d-inline-flex align-items-center gap-1" style="background: #ffffff;">
                        <i class="bi bi-file-earmark-pdf-fill" style="color: #dc3545;"></i> Unduh Struk (PDF)
                    </a>
                @endif
                <button onclick="location.reload()" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    Perbarui Status
                </button>
                @if (in_array($pesanan->status, ['menunggu', 'diproses']))
                    <button type="button" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold shadow-sm" style="background: #dc3545; border-color: #dc3545; color: #ffffff;" data-bs-toggle="modal" data-bs-target="#modalBatalPelanggan">
                        <i class="bi bi-x-circle-fill me-1"></i> {{ $pesanan->status === 'menunggu' ? 'Batalkan Pesanan' : 'Ajukan Pembatalan' }}
                    </button>
                @endif
            </div>
        </div>

        @if ($pesanan->status === 'menunggu_void')
            <div class="alert alert-warning mb-0 rounded-3 p-3">
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="fs-5"></span>
                    <div class="fw-bold fs-6 text-dark">Pengajuan Pembatalan Sedang Ditinjau Toko</div>
                </div>
                <div class="small mt-1 text-dark">
                    Toko sedang meninjau permohonan pembatalan untuk pesanan ini. Harap menunggu konfirmasi dari Admin toko.
                </div>
                @if ($pesanan->alasan_pembatalan)
                    <div class="small mt-2 p-2 bg-white rounded border border-warning-subtle text-dark">
                        <strong>Keterangan:</strong> {{ $pesanan->alasan_pembatalan }}
                    </div>
                @endif
            </div>
        @elseif ($pesanan->status === 'dibatalkan')
            @if ($pesanan->is_refund_selesai)
                <div class="alert alert-success mb-0 rounded-4 p-4 border-0 shadow-sm" style="background-color: #ecfdf5; border-left: 5px solid #10b981 !important;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-check-circle-fill fs-4 text-success"></i>
                        <h6 class="fw-bold fs-5 text-success mb-0">Pengembalian Dana (Refund) Berhasil</h6>
                    </div>
                    <div class="text-dark small mb-3">
                        Dana pesanan sebesar <strong class="fs-6 text-dark font-monospace">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong> telah berhasil dikembalikan ke rekening/e-wallet Anda. Terima kasih atas pengertian dan kerjasamanya!
                    </div>
                    @if ($pesanan->keterangan_refund)
                        <div class="small p-3 bg-white rounded-3 border border-success-subtle text-dark mb-2">
                            <strong class="text-success d-block mb-1"><i class="bi bi-info-circle me-1"></i> Informasi Pengembalian Toko:</strong>
                            {{ $pesanan->keterangan_refund }}
                        </div>
                    @endif
                    @if ($pesanan->alasan_bersih)
                        <div class="small text-muted mt-2">
                            <strong>Alasan Pembatalan:</strong> {{ $pesanan->alasan_bersih }}
                        </div>
                    @endif
                </div>
            @else
                @php
                    $pesanWaRefund = "Halo Admin {$toko['nama']}, saya ingin konfirmasi pengembalian dana (refund) untuk pesanan saya {$pesanan->kode_pesanan} sebesar Rp " . number_format($pesanan->total, 0, ',', '.') . ". Mohon info prosesnya. Terima kasih!";
                    $urlWaRefund = "https://wa.me/{$toko['no_wa_admin']}?text=" . urlencode($pesanWaRefund);
                @endphp
                <div class="alert alert-danger mb-0 rounded-3 p-3">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="fs-5">⚠️</span>
                        <div class="fw-bold fs-6 text-danger">Pesanan Dibatalkan</div>
                    </div>
                    <div class="small mt-1 text-dark">
                        Pesanan dibatalkan. Pengembalian dana (refund) sebesar <strong>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong> akan diproses oleh admin/toko. Silakan hubungi WhatsApp toko kami untuk konfirmasi rekening/e-wallet pengembalian dana Anda.
                    </div>
                    @if ($pesanan->alasan_bersih)
                        <div class="small mt-2 p-2 bg-white rounded border border-danger-subtle text-dark">
                            <strong>Alasan Pembatalan:</strong> {{ $pesanan->alasan_bersih }}
                        </div>
                    @endif
                    <div class="mt-3">
                        <a href="{{ $urlWaRefund }}" target="_blank" class="btn btn-sm btn-success rounded-pill px-3 py-2 fw-semibold text-white d-inline-flex align-items-center gap-2">
                            <i class="bi bi-whatsapp"></i> Hubungi WhatsApp Toko untuk Refund
                        </a>
                    </div>
                </div>
            @endif
        @else
            <!-- STEPPER 4 LANGKAH -->
            @php
                $step1 = in_array($pesanan->status, ['menunggu', 'diproses', 'siap_diambil', 'dikirim', 'selesai']);
                $step2 = in_array($pesanan->status, ['diproses', 'siap_diambil', 'dikirim', 'selesai']);
                $step3 = in_array($pesanan->status, ['siap_diambil', 'dikirim', 'selesai']);
                $step4 = $pesanan->status === 'selesai';
                $isCod = $pesanan->jenis_pengambilan === 'cod';
            @endphp

            <div class="d-flex justify-content-between position-relative text-center mb-4" style="gap: 8px;">
                <div style="flex: 1;">
                    <div class="rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center text-white fw-bold {{ $step1 ? 'bg-success' : 'bg-secondary' }}" style="width: 36px; height: 36px; font-size: 14px;">1</div>
                    <small class="fw-semibold d-block text-secondary" style="font-size: 12px;">Menunggu</small>
                </div>
                <div style="flex: 1;">
                    <div class="rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center text-white fw-bold {{ $step2 ? 'bg-success' : 'bg-secondary' }}" style="width: 36px; height: 36px; font-size: 14px;">2</div>
                    <small class="fw-semibold d-block text-secondary" style="font-size: 12px;">Disiapkan</small>
                </div>
                <div style="flex: 1;">
                    <div class="rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center text-white fw-bold {{ $step3 ? 'bg-success' : 'bg-secondary' }}" style="width: 36px; height: 36px; font-size: 14px;">3</div>
                    <small class="fw-semibold d-block text-secondary" style="font-size: 12px;">
                        {{ $isCod ? 'Diantar Kurir' : 'Siap Diambil' }}
                    </small>
                </div>
                <div style="flex: 1;">
                    <div class="rounded-circle mx-auto mb-2 d-flex align-items-center justify-content-center text-white fw-bold {{ $step4 ? 'bg-success' : 'bg-secondary' }}" style="width: 36px; height: 36px; font-size: 14px;">4</div>
                    <small class="fw-semibold d-block text-secondary" style="font-size: 12px;">Selesai</small>
                </div>
            </div>

            <!-- kotak status realtime -->
            @if ($pesanan->status === 'menunggu')
                <div class="alert alert-warning border-0 rounded-3 p-3 mb-0">
                    <div class="fw-bold text-dark">Pesanan Menunggu Konfirmasi Kasir</div>
                    <div class="small text-muted mt-1">Kasir toko sedang memeriksa antrean pesanan dan ketersediaan stok roti Anda. Halaman ini akan memperbarui status secara otomatis.</div>
                </div>
            @elseif ($pesanan->status === 'diproses')
                <div class="alert alert-primary border-0 rounded-3 p-3 mb-0">
                    <div class="fw-bold">Roti Sedang Disiapkan & Dikemas</div>
                    <div class="small mt-1">Staf kasir sedang mengambil roti dari rak etalase dan mengemasnya secara higienis untuk Anda.</div>
                </div>
            @elseif ($pesanan->status === 'siap_diambil')
                <div class="alert alert-success border-0 rounded-3 p-3 mb-0" style="background-color: #edf7ed;">
                    <div class="fw-bold text-success fs-6">Roti Sudah Siap Diambil di Gerai!</div>
                    <div class="small text-dark mt-1">
                        Roti pesanan Anda sudah selesai dikemas dan siap diambil di meja kasir <strong>{{ $toko['nama'] }}</strong>.
                    </div>
                    <div class="small fw-semibold mt-2 text-dark">
                        Tunjukkan Kode Pesanan <span class="badge bg-success font-monospace px-2 py-1">{{ $pesanan->kode_pesanan }}</span> kepada staf kasir kami.
                    </div>
                </div>
            @elseif ($pesanan->status === 'dikirim')
                <div class="alert alert-info border-0 rounded-3 p-3 mb-0" style="background-color: #e8f4fd;">
                    <div class="fw-bold text-primary fs-6">Roti Sedang Dalam Perjalanan Diantar Kurir</div>
                    <div class="small text-dark mt-1">
                        Kurir toko sedang menuju ke alamat pengiriman: <strong>{{ $pesanan->alamat_pengiriman ?? $pesanan->pelanggan->alamat }}</strong>.
                    </div>
                    <div class="small text-success fw-semibold mt-2">
                        Pembayaran QRIS telah terverifikasi lunas. Anda tinggal menerima roti saat kurir tiba di alamat Anda.
                    </div>
                </div>
            @elseif ($pesanan->status === 'selesai')
                <div class="alert alert-success border-0 rounded-3 p-3 mb-0">
                    <div class="fw-bold">Pesanan Telah Selesai Diterima</div>
                    <div class="small mt-1">Roti telah diserahkan dan transaksi selesai. Terima kasih telah berbelanja di {{ $toko['nama'] }}, selamat menikmati kelezatannya!</div>
                </div>
            @endif

        @endif
    </div>

    @if (!in_array($pesanan->status, ['selesai', 'dibatalkan']))
        <script>
            // Refresh otomatis setiap 15 detik selama pesanan aktif (tidak reload jika modal pembatalan terbuka)
            setTimeout(function() {
                const modal = document.getElementById('modalBatalPelanggan');
                if (!modal || !modal.classList.contains('show')) {
                    location.reload();
                }
            }, 15000);
        </script>
    @endif

    <!-- detail informasi dan metode -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 p-3 p-md-4">
        <h6 class="fw-bold mb-3">Informasi Pengambilan</h6>
        <div class="row g-3 small">
            <div class="col-6">
                <span class="text-muted d-block">Metode Pengambilan:</span>
                <span class="fw-semibold">{{ $pesanan->jenis_pengambilan === 'cod' ? 'Diantar Kurir ke Rumah' : 'Ambil Mandiri di Toko' }}</span>
            </div>
            <div class="col-6">
                <span class="text-muted d-block">Metode Pembayaran:</span>
                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">QRIS (Lunas Digital)</span>
            </div>
            @if ($pesanan->jenis_pengambilan === 'cod' && $pesanan->alamat_pengiriman)
                <div class="col-12 pt-2 border-top">
                    <span class="text-muted d-block">Alamat Pengantaran:</span>
                    <span class="fw-semibold">{{ $pesanan->alamat_pengiriman }}</span>
                </div>
            @endif
        </div>
    </div>

    <!-- struk rinncian roti -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3 fw-bold">Rincian Roti</div>
        <div class="card-body p-0">
            <ul class="list-group list-group-flush">
                @foreach ($pesanan->details as $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <div>
                            <h6 class="mb-0 fw-bold">{{ $item->nama_produk }}</h6>
                            <small class="text-muted font-monospace">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }} &times; {{ $item->qty }}</small>
                        </div>
                        <span class="fw-bold font-monospace">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="card-footer bg-light p-3">
            <div class="d-flex justify-content-between mb-1 small text-muted">
                <span>Subtotal:</span>
                <span class="font-monospace">Rp {{ number_format($pesanan->subtotal, 0, ',', '.') }}</span>
            </div>
            @if ($pesanan->ongkir > 0)
                <div class="d-flex justify-content-between mb-1 small text-muted">
                    <span>Biaya Ongkir:</span>
                    <span class="font-monospace">Rp {{ number_format($pesanan->ongkir, 0, ',', '.') }}</span>
                </div>
            @endif
            <div class="d-flex justify-content-between fw-bold fs-5 mt-2 pt-2 border-top">
                <span>Total:</span>
                <span class="text-danger font-monospace">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

</div>

<!-- ajukan pembatalan void -->
@if (in_array($pesanan->status, ['menunggu', 'diproses']))
    <div class="modal fade" id="modalBatalPelanggan" tabindex="-1" aria-labelledby="modalBatalPelangganLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger d-flex align-items-center gap-2" id="modalBatalPelangganLabel">
                        <i class="bi bi-exclamation-triangle-fill"></i> {{ $pesanan->status === 'menunggu' ? 'Batalkan Pesanan' : 'Ajukan Pembatalan' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('pelanggan.pesanan.batal', $pesanan->id) }}" method="POST">
                    @csrf
                    <div class="modal-body py-3">
                        <div class="alert alert-warning border-0 rounded-3 small mb-3">
                            <div class="fw-semibold mb-1">Informasi Pengembalian Dana:</div>
                            Pembayaran pesanan online dilakukan via QRIS. Jika permohonan pembatalan disetujui oleh Admin toko, dana Anda sebesar <strong>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong> akan dikembalikan melalui transfer rekening / e-wallet setelah Anda mengonfirmasi pihak kasir/admin toko.
                        </div>

                        <div class="mb-3">
                            <label for="alasan_pembatalan" class="form-label fw-semibold small">
                                Alasan Pembatalan <span class="text-danger">*</span>
                            </label>
                            <textarea 
                                name="alasan_pembatalan" 
                                id="alasan_pembatalan" 
                                class="form-control rounded-3" 
                                rows="3" 
                                placeholder="Tuliskan alasan pembatalan (misal: ingin ganti varian roti, salah alamat, dll.)"
                                required
                                maxlength="255"></textarea>
                            <div class="form-text small">Maksimal 255 karakter. Alasan ini akan ditinjau oleh Admin sebelum memberikan persetujuan.</div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Kembali</button>
                        <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold">
                            Ya, Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif

<script>
    function salinKodePesanan(kode, btn) {
        if (!navigator.clipboard) {
            // Fallback untuk browser lawas
            const temp = document.createElement('input');
            temp.value = kode;
            document.body.appendChild(temp);
            temp.select();
            document.execCommand('copy');
            document.body.removeChild(temp);
            updateBtnTersalin(btn);
            return;
        }

        navigator.clipboard.writeText(kode).then(() => {
            updateBtnTersalin(btn);
        }).catch(err => {
            console.error('Gagal menyalin:', err);
        });
    }

    function updateBtnTersalin(btn) {
        const icon = btn.querySelector('i');
        const label = btn.querySelector('.label-salin');
        if (icon) icon.className = 'bi bi-check2 text-success';
        if (label) {
            label.innerText = 'Tersalin!';
            label.classList.add('text-success', 'fw-bold');
        }
        setTimeout(() => {
            if (icon) icon.className = 'bi bi-clipboard';
            if (label) {
                label.innerText = 'Salin';
                label.classList.remove('text-success', 'fw-bold');
            }
        }, 2000);
    }
</script>
@endsection