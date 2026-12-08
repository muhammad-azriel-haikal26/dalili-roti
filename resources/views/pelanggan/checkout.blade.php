@extends('layouts.pelanggan')

@section('judul', 'Checkout Pembayaran')

@section('konten')
<div class="container py-4" style="max-width: 700px;">

    <a href="{{ route('pelanggan.katalog') }}" class="text-decoration-none text-muted small mb-3 d-inline-block">
        &larr; Kembali Belanja Roti
    </a>
    <h1 class="h3 fw-bold mb-4" style="color: var(--text-main);">Checkout Pembayaran</h1>

    <!-- ringaksan roti -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3 fw-bold">1. Rincian Belanjaan</div>
        <div class="card-body p-0">
            <ul class="list-group list-group-flush">
                @foreach ($keranjang as $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                        <div>
                            <h6 class="mb-0 fw-bold">{{ $item['nama'] }}</h6>
                            <small class="text-muted font-monospace">Rp {{ number_format($item['harga'], 0, ',', '.') }} &times; {{ $item['qty'] }}</small>
                        </div>
                        <span class="fw-bold font-monospace">Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    <!-- metode pengambilan -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3 fw-bold">2. Metode Pengambilan</div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="p-3 border rounded-3 w-100 d-block cursor-pointer bg-light" id="box-ambil">
                        <input type="radio" name="jenis_pengambilan" value="ambil_sendiri" checked onchange="ubahPengambilan('ambil_sendiri')">
                        <strong class="d-block mt-1">Ambil di Toko</strong>
                        <small class="text-muted d-block">Ambil mandiri (Bebas Ongkir)</small>
                    </label>
                </div>
                <div class="col-6">
                    <label class="p-3 border rounded-3 w-100 d-block cursor-pointer" id="box-cod">
                        <input type="radio" name="jenis_pengambilan" value="cod" onchange="ubahPengambilan('cod')">
                        <strong class="d-block mt-1">Diantar Kurir</strong>
                        <small class="text-muted d-block">+ Ongkir Rp {{ number_format($ongkirFlat, 0, ',', '.') }}</small>
                    </label>
                </div>
            </div>

            <!-- info lokasi jika diambil di toko -->
            <div id="info-ambil-toko" class="p-3 bg-light rounded-3 border small text-muted mb-3">
                <div class="fw-bold text-dark mb-1">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> Lokasi Pengambilan di Gerai Toko:
                </div>
                <span>{{ $toko['alamat'] }}</span>
            </div>

            <!-- no hp dan alamat -->
            <div class="mb-3">
                <label class="form-label small fw-bold">Nomor WhatsApp Aktif <span class="text-danger">*</span></label>
                <input type="text" id="no_hp" class="form-control" value="{{ $pelanggan->no_hp }}" placeholder="08xxxxxxxxxx" required>
                <div class="form-text">Digunakan kasir/kurir untuk mengonfirmasi status roti Anda.</div>
            </div>

            <div id="form-alamat" style="display: none;">
                <label class="form-label small fw-bold">Alamat Pengantaran Lengkap <span class="text-danger">*</span></label>
                <textarea id="alamat_pengiriman" class="form-control" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, atau patokan">{{ $pelanggan->alamat }}</textarea>
                <div class="form-text">Pastikan alamat jelas agar kurir toko dapat mengantar tepat waktu.</div>
            </div>
        </div>
    </div>

    <!-- metode pembayaran qris -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white py-3 fw-bold">3. Metode Pembayaran</div>
        <div class="card-body">
            <div class="p-3 border rounded-3 bg-light d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <strong class="d-block text-dark fs-6">QRIS Digital (Midtrans)</strong>
                    <small class="text-muted d-block mt-1">
                        Dapat di-scan dengan seluruh aplikasi m-Banking (BCA, Mandiri, BRI, BNI) dan E-Wallet (GoPay, OVO, ShopeePay, Dana).
                    </small>
                </div>
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill small fw-bold">
                    Bayar Lunas Otomatis
                </span>
            </div>
        </div>
    </div>

    <!-- total biaya dan tombol aksi -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Subtotal Belanja:</span>
                <span class="fw-bold font-monospace">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Biaya Pengantaran Kurir:</span>
                <span class="fw-bold font-monospace" id="teks-ongkir">Rp 0</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <span class="fs-5 fw-bold">Total Pembayaran:</span>
                <span class="fs-4 fw-bold text-danger font-monospace" id="teks-total">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>

            <button type="button" class="btn-dalili btn-lg w-100 py-3 fw-bold justify-content-center" id="btn-submit" onclick="konfirmasiPesanan()">
                Lanjut Bayar via QRIS
            </button>
        </div>
    </div>

</div>

<!-- TAMPILAN QRIS MIDTRANS -->
<div class="modal fade" id="modalQris" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered text-center">
        <div class="modal-content rounded-4 p-4 border-0 shadow">
            <h5 class="fw-bold mb-1">Scan QRIS Untuk Membayar</h5>
            <p class="text-muted small mb-3">Buka aplikasi m-Banking atau E-Wallet (GoPay, OVO, ShopeePay, Dana, dll)</p>

            <div class="my-2 p-3 bg-light rounded-4 d-inline-block mx-auto border">
                <img id="gambar-qris" src="" class="img-fluid" style="max-height: 240px;" alt="QRIS Midtrans">
            </div>

            <div class="fs-5 fw-bold text-danger font-monospace my-2" id="qris-nominal"></div>
            <div class="spinner-border text-warning spinner-border-sm mx-auto mb-2" role="status"></div>
            <p class="small text-muted mb-4" id="qris-status-teks">Menunggu pembayaran Anda terdeteksi...</p>

            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-4" onclick="batalQris()">Batal</button>
        </div>
    </div>
</div>

@endsection

@section('extra_js')
<script>
    const subtotalAsli = {{ $subtotal }};
    const ongkirTarif = {{ $ongkirFlat }};
    let jenisPengambilan = 'ambil_sendiri';
    const metodeBayar = 'qris';
    let pollingInterval = null;

    function ubahPengambilan(jenis) {
        jenisPengambilan = jenis;
        const boxAmbil = document.getElementById('box-ambil');
        const boxCod = document.getElementById('box-cod');
        const formAlamat = document.getElementById('form-alamat');
        const infoAmbilToko = document.getElementById('info-ambil-toko');
        const teksOngkir = document.getElementById('teks-ongkir');
        const teksTotal = document.getElementById('teks-total');

        if (jenis === 'cod') {
            boxCod.classList.add('bg-light');
            boxAmbil.classList.remove('bg-light');
            formAlamat.style.display = 'block';
            if (infoAmbilToko) infoAmbilToko.style.display = 'none';
            teksOngkir.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(ongkirTarif);
            teksTotal.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotalAsli + ongkirTarif);
        } else {
            boxAmbil.classList.add('bg-light');
            boxCod.classList.remove('bg-light');
            formAlamat.style.display = 'none';
            if (infoAmbilToko) infoAmbilToko.style.display = 'block';
            teksOngkir.innerText = 'Rp 0';
            teksTotal.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(subtotalAsli);
        }
    }

    let currentQrisData = null;

    async function konfirmasiPesanan() {
        const noHp = document.getElementById('no_hp').value.trim();
        const alamat = document.getElementById('alamat_pengiriman').value.trim();

        if (!noHp) {
            alert('Nomor WhatsApp wajib diisi.');
            return;
        }

        if (jenisPengambilan === 'cod' && !alamat) {
            alert('Alamat pengantaran wajib diisi.');
            return;
        }

        const btn = document.getElementById('btn-submit');
        btn.disabled = true;
        btn.innerText = 'Meminta Kode QRIS...';

        try {
            const res = await fetch('{{ route("pelanggan.checkout.qris") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' },
                body: JSON.stringify({ jenis_pengambilan: jenisPengambilan })
            });

            let data = {};
            try {
                data = await res.json();
            } catch (err) {
                console.error('Gagal parse JSON:', err);
            }

            btn.disabled = false;
            btn.innerText = 'Lanjut Bayar via QRIS';

            if (!res.ok) {
                alert(data.message ?? 'Gagal membuat QRIS.');
                return;
            }

            currentQrisData = data;

            // Tampilkan Modal QRIS & Mulai Polling otomatis
            document.getElementById('gambar-qris').src = data.qr_url;
            document.getElementById('qris-nominal').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(data.gross_amount);



            const modal = new bootstrap.Modal(document.getElementById('modalQris'));
            modal.show();

            mulaiPollingQris(data.order_id);
        } catch (e) {
            btn.disabled = false;
            btn.innerText = 'Lanjut Bayar via QRIS';
            console.error('Error konfirmasiPesanan:', e);
            alert('Koneksi terganggu. Silakan coba kembali.');
        }
    }

    function mulaiPollingQris(orderId) {
        if (pollingInterval) clearInterval(pollingInterval);
        pollingInterval = setInterval(async () => {
            try {
                const res = await fetch(`{{ url('/checkout/cek-qris') }}/${orderId}`);
                const data = await res.json();

                if (data.lunas) {
                    clearInterval(pollingInterval);
                    document.getElementById('qris-status-teks').innerText = '✓ Pembayaran Berhasil Terverifikasi! Menyimpan pesanan...';
                    kirimPesananFinal(orderId, false);
                }
            } catch (e) {
                console.error('Error polling QRIS:', e);
            }
        }, 3000);
    }

    async function kirimPesananFinal(orderId, isSimulasi = false) {
        const payload = {
            jenis_pengambilan: jenisPengambilan,
            metode_bayar: 'qris',
            no_hp: document.getElementById('no_hp').value.trim(),
            alamat_pengiriman: document.getElementById('alamat_pengiriman').value.trim(),
            referensi_bayar: orderId,
            simulasi_sandbox: isSimulasi
        };

        try {
            const res = await fetch('{{ route("pelanggan.checkout.proses") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });

            let data = {};
            try {
                data = await res.json();
            } catch (err) {
                console.error('Gagal parse JSON proses pesanan:', err);
            }

            if (!res.ok) {
                alert(data.message ?? 'Terjadi kesalahan saat menyimpan pesanan.');
                const btn = document.getElementById('btn-submit');
                btn.disabled = false;
                btn.innerText = 'Lanjut Bayar via QRIS';
                return;
            }

            // Redirect ke halaman detail pesanan
            window.location.href = data.redirect_url;
        } catch (e) {
            console.error('Error kirimPesananFinal:', e);
            alert('Gagal menyelesaikan pesanan.');
        }
    }

    function batalQris() {
        if (pollingInterval) clearInterval(pollingInterval);
        bootstrap.Modal.getInstance(document.getElementById('modalQris')).hide();
    }
</script>
@endsection