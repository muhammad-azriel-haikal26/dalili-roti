@extends('layouts.pelanggan')

@section('judul', 'Menu Roti')

@section('extra_css')
<style>
    .kategori-pill {
        white-space: nowrap;
        padding: 8px 18px;
        border-radius: 20px;
        font-size: 13.5px;
        font-weight: 600;
        text-decoration: none;
        color: var(--text-main);
        background: #fff;
        border: 1px solid var(--border);
        transition: all 0.2s ease;
    }
    .kategori-pill.aktif, .kategori-pill:hover {
        background: var(--primary);
        color: #fff;
        border-color: var(--primary);
    }

    /* GRID PRODUK RESPONSIF (2 KOLOM DI HP, 4-6 DI DESKTOP) */
    .grid-katalog {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
        gap: 16px;
    }

    @media (max-width: 576px) {
        .grid-katalog {
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
    }

    .kartu-roti {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 12px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
        cursor: pointer;
        user-select: none;
    }

    .kartu-roti:hover {
        border-color: var(--primary);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(194, 120, 3, 0.08);
    }

    .kartu-roti.habis {
        opacity: 0.65;
        cursor: not-allowed;
    }

    .kartu-roti img {
        width: 100%;
        height: 120px;
        object-fit: cover;
        border-radius: 10px;
        margin-bottom: 10px;
        display: block;
    }

    .placeholder-foto-roti {
        width: 100%;
        height: 120px;
        background: #fbf7f0;
        border-radius: 10px;
        margin-bottom: 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--text-muted);
        border: 1px dashed var(--border);
    }

    .kartu-roti .nama-roti {
        font-size: 14px;
        font-weight: 600;
        color: var(--text-main);
        line-height: 1.35;
        margin-bottom: 4px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: 38px;
    }

    .kartu-roti .harga-roti {
        font-size: 14px;
        font-weight: 700;
        color: var(--primary);
        margin-bottom: 10px;
        font-family: monospace;
    }

    .btn-counter {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 1px solid var(--border);
        background: #fff;
        font-weight: bold;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.15s;
    }
    .btn-counter:hover { 
        background: var(--primary-light); 
        border-color: var(--primary); 
    }

    /* FLOATING BOTTOM CART BAR */
    .floating-cart-bar {
        position: fixed;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        width: 90%;
        max-width: 480px;
        background: #2b1f14;
        color: white;
        border-radius: 16px;
        padding: 12px 18px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        display: flex;
        justify-content: space-between;
        align-items: center;
        z-index: 1050;
    }
</style>
@endsection

@section('konten')
<div class="container py-4 pb-5">

    <!-- BANNER TOKO BELUM BUKA / TUTUP -->
    @if (!$isTokoBuka)
        <div class="alert alert-warning border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center gap-3">
            <div>
                <h6 class="fw-bold mb-1 text-dark">
                    {{ ($statusToko ?? 'tutup') === 'belum_buka' ? 'Toko Belum Dibuka' : 'Toko Sedang Tutup' }}
                </h6>
                <p class="small text-muted mb-0">
                    {{ ($statusToko ?? 'tutup') === 'belum_buka' 
                        ? 'Operasional toko hari ini sedang dalam persiapan. Pemesanan online akan dibuka setelah operasional toko dimulai. Anda tetap dapat menjelajahi daftar menu kami.'
                        : 'Pemesanan online sedang dinonaktifkan dan akan dibuka kembali besok pagi saat jam operasional toko. Anda tetap dapat menjelajahi daftar menu kami.' }}
                </p>
            </div>
        </div>
    @endif

    <!-- FILTER PENCARIAN & KATEGORI INSTAN -->
    <div class="row g-3 mb-4 align-items-center">
        <div class="col-md-5">
            <div class="position-relative">
                <span class="position-absolute top-50 start-0 translate-middle-y ps-3 text-muted" style="pointer-events: none; font-size: 14px;">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" 
                       id="input-cari-produk"
                       value="{{ request('cari') }}" 
                       class="form-control rounded-pill ps-5 pe-4" 
                       style="font-size: 14px; border: 1px solid var(--border); padding-top: 9px; padding-bottom: 9px; background: #fff;" 
                       placeholder="Cari menu roti favorit Anda (cth: Cokelat, Keju)..."
                       oninput="filterKatalog()">
                <button type="button" 
                        id="btn-clear-cari"
                        class="btn btn-sm btn-link text-muted position-absolute top-50 end-0 translate-middle-y pe-3 text-decoration-none" 
                        style="display: {{ request('cari') ? 'block' : 'none' }}; font-size: 14px;" 
                        onclick="resetPencarian()">
                    <i class="bi bi-x-circle-fill"></i>
                </button>
            </div>
        </div>
        <div class="col-md-7">
            <div class="d-flex gap-2 overflow-auto pb-1" style="white-space: nowrap;">
                <button type="button" 
                        class="kategori-pill {{ !request('kategori') ? 'aktif' : '' }}" 
                        data-kategori="semua"
                        onclick="pilihKategori(this, 'semua')">
                    Semua Varian
                </button>
                @foreach ($kategoris as $k)
                    <button type="button" 
                            class="kategori-pill {{ request('kategori') == $k->id ? 'aktif' : '' }}" 
                            data-kategori="{{ $k->id }}"
                            onclick="pilihKategori(this, '{{ $k->id }}')">
                        {{ $k->nama }}
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <!-- grid menu roti -->
    <div class="grid-katalog" id="grid-produk-katalog">
        @forelse ($produks as $p)
            @php
                $qtyDiKeranjang = $keranjang[$p->id]['qty'] ?? 0;
                $habis = $p->stok_cache <= 0 || !$isTokoBuka;
            @endphp
            <div class="kartu-roti item-roti {{ $habis ? 'habis' : '' }}" 
                 data-nama="{{ strtolower($p->nama) }}"
                 data-kategori="{{ $p->kategori_id ?? '' }}"
                 @if(!$habis) onclick="klikKartu(event, {{ $p->id }})" @endif>
                
                <div>
                    @if ($p->foto_url)
                        <img src="{{ asset($p->foto_url) }}" alt="{{ $p->nama }}">
                    @else
                        <div class="placeholder-foto-roti">
                            <span class="small fw-semibold">{{ $toko['nama'] }}</span>
                        </div>
                    @endif
                    <div class="nama-roti">{{ $p->nama }}</div>
                    <div class="harga-roti">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                </div>

                <div onclick="event.stopPropagation()">
                    @if ($habis)
                        <span class="badge bg-secondary-subtle text-secondary w-100 py-2 rounded-pill small">
                            {{ !$isTokoBuka ? (($statusToko ?? 'tutup') === 'belum_buka' ? 'Belum Buka' : 'Toko Tutup') : 'Stok Habis' }}
                        </span>
                    @else
                        <div id="btn-container-{{ $p->id }}">
                            @if ($qtyDiKeranjang > 0)
                                <div class="d-flex align-items-center justify-content-between p-1 bg-light rounded-pill border">
                                    <button type="button" class="btn-counter" onclick="kurangItem({{ $p->id }})">-</button>
                                    <span class="fw-bold px-2 small" id="qty-text-{{ $p->id }}">{{ $qtyDiKeranjang }}</span>
                                    <button type="button" class="btn-counter" onclick="tambahItem({{ $p->id }})">+</button>
                                </div>
                            @else
                                <button type="button" class="btn btn-sm btn-outline-warning text-dark w-100 rounded-pill fw-bold" onclick="tambahItem({{ $p->id }})">
                                    + Tambah
                                </button>
                            @endif
                        </div>
                    @endif
                </div>

            </div>
        @empty
            <div class="col-12 text-center py-5 text-muted" style="grid-column: 1 / -1;">
                Menu roti belum tersedia.
            </div>
        @endforelse

        <!-- Pesan jika tidak ada hasil pencarian instan -->
        <div id="pesan-roti-kosong" class="text-center py-5 bg-white rounded-4 border p-4 my-3" style="display: none; grid-column: 1 / -1;">
            <div class="mb-2"><i class="bi bi-search text-muted" style="font-size: 32px; color: var(--primary) !important;"></i></div>
            <h5 class="fw-bold text-dark mb-1">Roti Tidak Ditemukan</h5>
            <p class="small text-muted mb-3">Tidak ada varian roti yang cocok dengan pencarian Anda.</p>
            <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3" onclick="resetPencarian()">
                Reset Pencarian
            </button>
        </div>
    </div>

</div>

<!-- card bar muncul kayak gacoan -->
@php
    $totalItemAwal = collect($keranjang)->sum('qty');
    $totalHargaAwal = collect($keranjang)->sum(fn($i) => $i['harga'] * $i['qty']);
@endphp

<div id="floating-cart" class="floating-cart-bar" style="{{ $totalItemAwal > 0 ? '' : 'display: none !important;' }}">
    <div class="d-flex align-items-center gap-3" data-bs-toggle="modal" data-bs-target="#modalKeranjang" style="cursor: pointer;">
        <span class="badge bg-warning text-dark rounded-pill px-2 py-1 fw-bold fs-6" id="cart-total-item">{{ $totalItemAwal }}</span>
        <div>
            <div class="fw-semibold small">Keranjang Belanja</div>
            <div class="text-warning small font-monospace fw-bold">Rp <span id="cart-total-harga">{{ number_format($totalHargaAwal, 0, ',', '.') }}</span></div>
        </div>
    </div>
    <a href="{{ route('pelanggan.checkout') }}" class="btn-dalili btn-sm text-decoration-none px-3 py-2 rounded-pill">
        Lanjut Pembayaran
    </a>
</div>

<!-- RINGKASAN KERANJANG -->
<div class="modal fade" id="modalKeranjang" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Keranjang Belanja Anda</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div id="cart-items-list" class="list-group list-group-flush">
                    @foreach ($keranjang as $item)
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3" id="modal-item-{{ $item['produk_id'] }}">
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $item['nama'] }}</h6>
                                <small class="text-muted font-monospace">Rp {{ number_format($item['harga'], 0, ',', '.') }} × {{ $item['qty'] }}</small>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-bold font-monospace">Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</span>
                                <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="hapusItem({{ $item['produk_id'] }})" title="Hapus dari keranjang">
                                    ✕
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <div>
                    <small class="text-muted">Total Pembayaran:</small>
                    <div class="fw-bold text-danger fs-5 font-monospace">Rp <span id="modal-total-harga">{{ number_format($totalHargaAwal, 0, ',', '.') }}</span></div>
                </div>
                <a href="{{ route('pelanggan.checkout') }}" class="btn-dalili text-decoration-none px-4 py-2">
                    Lanjut Checkout
                </a>
            </div>
        </div>
    </div>
</div>

@endsection

@section('extra_js')
<script>
    // FILTER PENCARIAN & KATEGORI INSTAN SISI KLIEN
    let kategoriTerpilih = "{{ request('kategori', 'semua') }}";

    function pilihKategori(btn, kategoriId) {
        kategoriTerpilih = kategoriId;
        document.querySelectorAll('.kategori-pill').forEach(el => el.classList.remove('aktif'));
        btn.classList.add('aktif');
        filterKatalog();
    }

    function filterKatalog() {
        const inputCari = document.getElementById('input-cari-produk');
        const btnClear = document.getElementById('btn-clear-cari');
        const query = (inputCari ? inputCari.value : '').toLowerCase().trim();

        if (btnClear) {
            btnClear.style.display = query.length > 0 ? 'block' : 'none';
        }

        const items = document.querySelectorAll('.item-roti');
        let jumlahMuncul = 0;

        items.forEach(item => {
            const nama = item.getAttribute('data-nama') || '';
            const kat = item.getAttribute('data-kategori') || '';

            const cocokKat = (kategoriTerpilih === 'semua' || kat === String(kategoriTerpilih));
            const cocokQuery = (!query || nama.includes(query));

            if (cocokKat && cocokQuery) {
                item.style.display = '';
                jumlahMuncul++;
            } else {
                item.style.display = 'none';
            }
        });

        const pesanKosong = document.getElementById('pesan-roti-kosong');
        if (pesanKosong) {
            pesanKosong.style.display = (jumlahMuncul === 0 && items.length > 0) ? 'block' : 'none';
        }
    }

    function resetPencarian() {
        const inputCari = document.getElementById('input-cari-produk');
        if (inputCari) inputCari.value = '';
        kategoriTerpilih = 'semua';
        document.querySelectorAll('.kategori-pill').forEach((el, idx) => {
            if (idx === 0) el.classList.add('aktif');
            else el.classList.remove('aktif');
        });
        filterKatalog();
    }

    document.addEventListener('DOMContentLoaded', () => {
        filterKatalog();
    });

    // Mencegah spam klik bersamaan (concurrency race-condition)
    const sedangLoading = {};

    // Klik di kartu roti langsung menambah jumlah item
    function klikKartu(event, produkId) {
        tambahItem(produkId);
    }

    async function tambahItem(produkId) {
        if (sedangLoading[produkId]) return;
        sedangLoading[produkId] = true;

        const btnContainer = document.getElementById(`btn-container-${produkId}`);
        if (btnContainer) {
            btnContainer.style.opacity = '0.6';
            btnContainer.style.pointerEvents = 'none';
        }

        try {
            const res = await fetch(`{{ url('/keranjang/tambah') }}/${produkId}`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });

            let data = {};
            try {
                data = await res.json();
            } catch (err) {
                console.warn('Respons bukan format JSON:', err);
            }

            if (!res.ok) {
                alert(data.message ?? 'Gagal menambah roti.');
                return;
            }
            updateUIKeranjang(data, produkId);
        } catch (e) {
            console.error('Error tambahItem:', e);
            alert('Koneksi terganggu. Silakan coba kembali.');
        } finally {
            sedangLoading[produkId] = false;
            if (btnContainer) {
                btnContainer.style.opacity = '1';
                btnContainer.style.pointerEvents = 'auto';
            }
        }
    }

    async function kurangItem(produkId) {
        if (sedangLoading[produkId]) return;
        sedangLoading[produkId] = true;

        const btnContainer = document.getElementById(`btn-container-${produkId}`);
        if (btnContainer) {
            btnContainer.style.opacity = '0.6';
            btnContainer.style.pointerEvents = 'none';
        }

        try {
            const res = await fetch(`{{ url('/keranjang/kurang') }}/${produkId}`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });

            let data = {};
            try {
                data = await res.json();
            } catch (err) {
                console.warn('Respons bukan format JSON:', err);
            }

            if (!res.ok) {
                alert(data.message ?? 'Gagal mengurangi roti.');
                return;
            }
            updateUIKeranjang(data, produkId);
        } catch (e) {
            console.error('Error kurangItem:', e);
            alert('Koneksi terganggu. Silakan coba kembali.');
        } finally {
            sedangLoading[produkId] = false;
            if (btnContainer) {
                btnContainer.style.opacity = '1';
                btnContainer.style.pointerEvents = 'auto';
            }
        }
    }

    async function hapusItem(produkId) {
        if (sedangLoading[produkId]) return;
        sedangLoading[produkId] = true;

        try {
            const res = await fetch(`{{ url('/keranjang/hapus') }}/${produkId}`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });

            let data = {};
            try {
                data = await res.json();
            } catch (err) {
                console.warn('Respons bukan format JSON:', err);
            }

            if (!res.ok) {
                alert(data.message ?? 'Gagal menghapus roti.');
                return;
            }
            updateUIKeranjang(data, produkId);
            const modalItem = document.getElementById(`modal-item-${produkId}`);
            if (modalItem) modalItem.remove();
        } catch (e) {
            console.error('Error hapusItem:', e);
            alert('Koneksi terganggu. Silakan coba kembali.');
        } finally {
            sedangLoading[produkId] = false;
        }
    }

    function updateUIKeranjang(data, produkId) {
        const bar = document.getElementById('floating-cart');
        document.getElementById('cart-total-item').innerText = data.total_item;
        document.getElementById('cart-total-harga').innerText = new Intl.NumberFormat('id-ID').format(data.total_harga);
        document.getElementById('modal-total-harga').innerText = new Intl.NumberFormat('id-ID').format(data.total_harga);

        if (data.total_item > 0) {
            bar.style.display = 'flex';
        } else {
            bar.style.display = 'none';
        }

        const item = data.items.find(i => i.produk_id === produkId);
        const container = document.getElementById(`btn-container-${produkId}`);

        if (container) {
            if (item && item.qty > 0) {
                container.innerHTML = `
                    <div class="d-flex align-items-center justify-content-between p-1 bg-light rounded-pill border">
                        <button type="button" class="btn-counter" onclick="kurangItem(${produkId})">-</button>
                        <span class="fw-bold px-2 small" id="qty-text-${produkId}">${item.qty}</span>
                        <button type="button" class="btn-counter" onclick="tambahItem(${produkId})">+</button>
                    </div>
                `;
            } else {
                container.innerHTML = `
                    <button type="button" class="btn btn-sm btn-outline-warning text-dark w-100 rounded-pill fw-bold" onclick="tambahItem(${produkId})">
                        + Tambah
                    </button>
                `;
            }
        }
    }
</script>
@endsection