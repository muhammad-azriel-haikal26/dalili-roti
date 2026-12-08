@extends('layouts.kasir')

@section('judul', 'Pemesanan')

@section('konten')
<div x-data="keranjangApp()" class="layout-pemesanan">

    <div class="panel-produk">
        <!-- FILTER PENCARIAN & KATEGORI (SEPERTI DI HALAMAN USER) -->
        <div class="mb-3">
            <div class="row g-2 align-items-center mb-3">
                <div class="col-md-6 col-lg-5">
                    <div class="position-relative">
                        <span class="position-absolute top-50 start-0 translate-middle-y ps-3 text-muted" style="pointer-events: none; font-size: 14px;">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" 
                               x-model="searchQuery" 
                               class="form-control rounded-pill ps-5 pe-4" 
                               style="font-size: 13.5px; border: 1px solid var(--border); padding-top: 8px; padding-bottom: 8px; background: #fff;" 
                               placeholder="Cari nama roti (cth: Cokelat, Keju)...">
                        <button type="button" 
                                class="btn btn-sm btn-link text-muted position-absolute top-50 end-0 translate-middle-y pe-3 text-decoration-none" 
                                style="font-size: 14px;" 
                                x-show="searchQuery.trim().length > 0" 
                                @click="searchQuery = ''">
                            <i class="bi bi-x-circle-fill"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-6 col-lg-7">
                    <div class="d-flex gap-2 overflow-auto pb-1" style="white-space: nowrap;">
                        <button type="button" 
                                class="kategori-pill-kasir" 
                                :class="selectedKategori === 'semua' ? 'aktif' : ''" 
                                @click="selectedKategori = 'semua'">
                            Semua Varian
                        </button>
                        @foreach ($kategoris as $k)
                            <button type="button" 
                                    class="kategori-pill-kasir" 
                                    :class="selectedKategori == {{ $k->id }} ? 'aktif' : ''" 
                                    @click="selectedKategori = {{ $k->id }}">
                                {{ $k->nama }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        @foreach ($kategoris as $kategori)
            <div x-show="kategoriAdaMatch({{ $kategori->id }})" class="mb-4">
                <h2>{{ $kategori->nama }}</h2>
                <div class="grid-produk">
                    @foreach ($kategori->produks as $produk)
                        @php
                            $statusStok = $produk->stok_cache <= 0
                                ? 'habis'
                                : ($produk->stok_cache <= $produk->stok_minimum ? 'menipis' : '');
                        @endphp
                        <div class="produk-kartu {{ $statusStok }}" 
                             x-show="produkCocok({{ $produk->id }}, '{{ strtolower(addslashes($produk->nama)) }}', {{ $kategori->id }})"
                             @click="tambah({{ $produk->id }})">
                            <img src="{{ $produk->foto_url ? asset($produk->foto_url) : 'https://placehold.co/140x100?text=Roti' }}" alt="{{ $produk->nama }}">
                            <div class="nama">{{ $produk->nama }}</div>
                            <div class="harga angka">Rp {{ number_format($produk->harga, 0, ',', '.') }}</div>
                            <span class="status {{ $statusStok === 'habis' ? 'status-habis' : ($statusStok === 'menipis' ? 'status-menipis' : 'status-aman') }}">
                                @if ($statusStok === 'habis')
                                    Stok habis
                                @else
                                    Sisa {{ $produk->stok_cache }}
                                @endif
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <!-- Pesan jika tidak ada hasil pencarian -->
        <div x-show="totalHasilMatch === 0" class="text-center py-5 bg-white rounded-3 border p-4 my-3" style="display: none;">
            <div class="mb-2"><i class="bi bi-search" style="font-size: 32px; color: var(--accent);"></i></div>
            <h5 class="fw-bold text-dark mb-1">Roti Tidak Ditemukan</h5>
            <p class="small text-muted mb-3">Tidak ada varian roti yang cocok dengan pencarian "<span class="fw-semibold text-dark" x-text="searchQuery"></span>".</p>
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3" @click="searchQuery = ''; selectedKategori = 'semua';">
                Reset Pencarian
            </button>
        </div>
    </div>

    <div class="panel-keranjang">

        {{-- tahap 1 : keranjang --}}
        <template x-if="tahap === 'keranjang'">
            <div>
                <h3>Keranjang</h3>

                <template x-if="Object.keys(keranjang).length === 0">
                    <p class="subjudul">Belum ada roti yang dipilih.</p>
                </template>

                <template x-for="(item, produkId) in keranjang" :key="produkId">
                    <div class="baris-item">
                        <div>
                            <div class="nama-item" x-text="item.nama"></div>
                            <div class="sub-item">
                                <span x-text="item.qty"></span> &times; Rp <span x-text="formatRupiah(item.harga)"></span>
                            </div>
                        </div>
                        <div class="kontrol-qty">
                            <button type="button" @click="kurang(produkId)">&minus;</button>
                            <button type="button" @click="tambah(produkId)">+</button>
                        </div>
                    </div>
                </template>

                <div class="total-keranjang">
                    <span class="label">Total</span>
                    <span class="angka">Rp <span x-text="formatRupiah(total)"></span></span>
                </div>

                <button type="button" class="btn-roti w-100" :disabled="Object.keys(keranjang).length === 0"
                        @click="tahap = 'metode'">
                    Lanjut ke pembayaran
                </button>
            </div>
        </template>

        {{-- tahapp 2 : pilih metode --}}
        <template x-if="tahap === 'metode'">
            <div>
                <h3>Metode pembayaran</h3>
                <div class="total-keranjang" style="padding-top:0;">
                    <span class="label">Total</span>
                    <span class="angka">Rp <span x-text="formatRupiah(total)"></span></span>
                </div>

                <div class="metode-grid mb-2">
                    <button type="button" class="btn-roti-outline" @click="tahap = 'cash'; uangDiterima = ''">Cash</button>
                    <!-- [BARU]: Klik QRIS langsung memicu request Midtrans -->
                    <button type="button" class="btn-roti-outline" @click="bukaQrisMidtrans()">QRIS (Midtrans)</button>
                </div>

                <button type="button" class="btn-roti-outline w-100 mt-2" @click="tahap = 'keranjang'">Kembali</button>
            </div>
        </template>

        {{-- cash --}}
        <template x-if="tahap === 'cash'">
            <div>
                <h3>Bayar cash</h3>
                <p class="subjudul mb-2">Total Rp <span x-text="formatRupiah(total)"></span></p>

                <label class="form-label small">Uang diterima</label>
                <input type="number" x-model.number="uangDiterima" placeholder="0" class="form-control mb-2">

                <div class="total-keranjang" style="padding-top:4px;">
                    <span class="label">Kembalian</span>
                    <span class="angka">Rp <span x-text="formatRupiah(Math.max(kembalian, 0))"></span></span>
                </div>
                <template x-if="uangDiterima !== '' && kembalian < 0">
                    <p class="teks-negatif small">Uang diterima kurang.</p>
                </template>

                <button type="button" class="btn-roti w-100 mb-2"
                        :disabled="uangDiterima === '' || kembalian < 0 || loading"
                        @click="selesaikan('cash')">
                    Selesaikan transaksi
                </button>
                <button type="button" class="btn-roti-outline w-100" @click="tahap = 'metode'">Kembali</button>
            </div>
        </template>

        {{-- qris midtrans --accent--}}
        <template x-if="tahap === 'qris'">
            <div>
                <h3>Bayar QRIS</h3>
                <p class="subjudul mb-2">Scan QR Code dengan aplikasi m-Banking / e-Wallet.</p>

                <!-- Loading State saat minta QR -->
                <template x-if="qrLoading">
                    <div class="text-center py-4">
                        <div class="spinner-border text-warning mb-2" role="status"></div>
                        <div style="font-size: 13px; color: var(--text-muted);">Membuat QRIS Midtrans Sandbox...</div>
                    </div>
                </template>

                <!-- Tampilan QR Code Asli Midtrans -->
                <template x-if="!qrLoading && qrisData">
                    <div class="qr-bungkus text-center">
                        <img :src="qrisData.qr_url" alt="QRIS Midtrans" style="width: 180px; height: 180px; border-radius: 6px;">
                        <p class="angka mt-2 mb-1" style="font-size:18px;">Rp <span x-text="formatRupiah(total)"></span></p>
                        <div style="font-size: 11px; color: var(--text-muted);" x-text="qrisData.order_id"></div>

                        <div class="p-2 mt-2" style="background: var(--surface); border: 1px solid var(--border); border-radius: 6px; font-size: 11.5px;">
                            <span class="status status-menipis mb-1">Menunggu Pembayaran...</span>
                            <div style="color: var(--text-muted);">Sistem akan otomatis mendeteksi saat pembeli selesai membayar.</div>
                        </div>
                    </div>
                </template>

                <button type="button" class="btn-roti w-100 mb-2" :disabled="loading || qrLoading" @click="cekManualQris()">
                    Cek Status Pembayaran
                </button>
                <button type="button" class="btn-roti-outline w-100" @click="batalQris()">Batal / Kembali</button>
            </div>
        </template>

        {{-- struk sukses --}}
        <template x-if="tahap === 'sukses'">
            <div class="struk-area">
                <h3>Transaksi berhasil</h3>
                <p class="subjudul mb-1" x-text="struk.no_struk"></p>
                <p class="subjudul" x-text="struk.waktu"></p>
                <hr>
                <template x-for="(item, produkId) in struk.items" :key="produkId">
                    <div class="baris-item">
                        <span x-text="item.nama + ' \u00d7' + item.qty"></span>
                        <span class="angka" x-text="formatRupiah(item.harga * item.qty)"></span>
                    </div>
                </template>
                <hr>
                <div class="baris-item">
                    <strong>Total</strong>
                    <strong class="angka" x-text="formatRupiah(struk.total)"></strong>
                </div>
                <div class="baris-item">
                    <span class="sub-item" x-text="struk.metode_bayar.toUpperCase()"></span>
                </div>
                <template x-if="struk.metode_bayar === 'cash'">
                    <div>
                        <div class="baris-item"><span class="sub-item">Diterima</span><span x-text="formatRupiah(struk.uang_diterima)"></span></div>
                        <div class="baris-item"><span class="sub-item">Kembalian</span><span x-text="formatRupiah(struk.kembalian)"></span></div>
                    </div>
                </template>

                <button type="button" class="btn-roti w-100 mt-3" @click="transaksiBaru()">Transaksi baru</button>
            </div>
        </template>

    </div>
</div>

<script src="{{ asset('js/alpine.min.js') }}" defer></script>
<script>
    function keranjangApp() {
        return {
            tahap: 'keranjang',
            keranjang: @json($keranjang),
            total: {{ collect($keranjang)->sum(fn($item) => $item['harga'] * $item['qty']) }},
            uangDiterima: '',
            loading: false,
            struk: {},

            // Fitur Pencarian & Filter Kategori Real-Time (seperti halaman user)
            searchQuery: '',
            selectedKategori: 'semua',
            produkData: [
                @foreach ($kategoris as $k)
                    @foreach ($k->produks as $p)
                        { id: {{ $p->id }}, nama: '{{ strtolower(addslashes($p->nama)) }}', kategori_id: {{ $k->id }} },
                    @endforeach
                @endforeach
            ],

            produkCocok(id, namaLower, kategoriId) {
                const q = this.searchQuery.toLowerCase().trim();
                const matchKat = this.selectedKategori === 'semua' || this.selectedKategori == kategoriId;
                const matchCari = !q || namaLower.includes(q);
                return matchKat && matchCari;
            },

            kategoriAdaMatch(kategoriId) {
                if (this.selectedKategori !== 'semua' && this.selectedKategori != kategoriId) {
                    return false;
                }
                const q = this.searchQuery.toLowerCase().trim();
                if (!q) return true;
                return this.produkData.some(p => p.kategori_id == kategoriId && p.nama.includes(q));
            },

            get totalHasilMatch() {
                const q = this.searchQuery.toLowerCase().trim();
                return this.produkData.filter(p => {
                    const matchKat = this.selectedKategori === 'semua' || this.selectedKategori == p.kategori_id;
                    const matchCari = !q || p.nama.includes(q);
                    return matchKat && matchCari;
                }).length;
            },

            // State untuk Midtrans QRIS
            qrLoading: false,
            qrisData: null,
            pollInterval: null,

            get kembalian() {
                if (this.uangDiterima === '') return 0;
                return this.uangDiterima - this.total;
            },

            async tambah(produkId) {
                const res = await fetch(`{{ url('/kasir/pemesanan/tambah') }}/${produkId}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                });
                const data = await res.json();

                if (!res.ok) {
                    alert(data.error ?? 'Stok tidak mencukupi.');
                    return;
                }

                this.keranjang = data.keranjang;
                this.total = data.total;
            },

            async kurang(produkId) {
                const res = await fetch(`{{ url('/kasir/pemesanan/kurang') }}/${produkId}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                });
                const data = await res.json();
                this.keranjang = data.keranjang;
                this.total = data.total;
            },

            // minta qris
            async bukaQrisMidtrans() {
                this.tahap = 'qris';
                this.qrLoading = true;
                this.qrisData = null;

                try {
                    const res = await fetch(`{{ url('/kasir/pemesanan/generate-qris') }}`, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    });
                    const data = await res.json();

                    if (!res.ok) {
                        alert(data.message ?? 'Gagal membuat QRIS.');
                        this.tahap = 'metode';
                        this.qrLoading = false;
                        return;
                    }

                    this.qrisData = data;
                    this.qrLoading = false;

                    // Mulai Auto-Polling setiap 3 detik untuk deteksi pembayaran sukses
                    this.mulaiPollingStatus(data.order_id);
                } catch (e) {
                    alert('Terjadi kesalahan koneksi.');
                    this.tahap = 'metode';
                    this.qrLoading = false;
                }
            },

            mulaiPollingStatus(orderId) {
                this.hentikanPolling();
                this.pollInterval = setInterval(async () => {
                    if (this.tahap !== 'qris') {
                        this.hentikanPolling();
                        return;
                    }

                    const res = await fetch(`{{ url('/kasir/pemesanan/cek-qris') }}/${orderId}`);
                    const data = await res.json();

                    // Jika sudah dibayar di Simulator Midtrans
                    if (data.lunas) {
                        this.hentikanPolling();
                        // Otomatis selesaikan checkout dan cetak struk!
                        await this.selesaikan('qris', orderId);
                    }
                }, 3000);
            },

            hentikanPolling() {
                if (this.pollInterval) {
                    clearInterval(this.pollInterval);
                    this.pollInterval = null;
                }
            },

            async cekManualQris() {
                if (!this.qrisData) return;
                const res = await fetch(`{{ url('/kasir/pemesanan/cek-qris') }}/${this.qrisData.order_id}`);
                const data = await res.json();

                if (data.lunas) {
                    this.hentikanPolling();
                    await this.selesaikan('qris', this.qrisData.order_id);
                } else {
                    alert('Pembayaran belum diterima oleh Midtrans. Status: ' + data.status);
                }
            },

            batalQris() {
                this.hentikanPolling();
                this.qrisData = null;
                this.tahap = 'metode';
            },

            async selesaikan(metode, orderId = null) {
                this.loading = true;

                const body = new FormData();
                body.append('metode_bayar', metode);
                if (metode === 'cash') body.append('uang_diterima', this.uangDiterima);
                if (orderId) body.append('referensi_bayar', orderId);

                const res = await fetch(`{{ url('/kasir/pemesanan/checkout') }}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: body,
                });

                this.loading = false;

                if (!res.ok) {
                    const err = await res.json();
                    alert(err.message ?? 'Terjadi kesalahan.');
                    return;
                }

                this.struk = await res.json();
                this.tahap = 'sukses';
            },

            transaksiBaru() {
                location.reload();
            },

            formatRupiah(angka) {
                return new Intl.NumberFormat('id-ID').format(angka);
            },
        };
    }
</script>
@endsection