@extends('layouts.pelanggan')

@section('judul', 'Kontak Kami')

@section('konten')
<div class="container py-5">

    <!-- HEADER HALAMAN -->
    <div class="text-center mb-5" style="max-width: 700px; margin: 0 auto;">
        <span class="text-uppercase fw-bold text-muted small" style="letter-spacing: 1.5px;">Bantuan & Layanan</span>
        <h1 class="fw-bold mt-2 mb-3" style="color: var(--text-main);">Hubungi {{ $toko['nama'] }}</h1>
        <p class="text-muted leading-relaxed">
            Punya pertanyaan mengenai varian roti, ketersediaan stok, atau ingin memesan dalam jumlah banyak untuk acara? Kami siap membantu Anda.
        </p>
    </div>

    <div class="row g-4 mb-5">
        <!-- informasi toko dan lokasi -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-4 h-100 bg-white">
                <h5 class="fw-bold mb-4" style="color: var(--text-main);">Informasi Gerai</h5>

                <div class="mb-4">
                    <span class="text-muted small d-block">Alamat Toko</span>
                    <strong class="d-block text-dark mt-1">{{ $toko['alamat'] }}</strong>

                </div>

                <div class="mb-4">
                    <span class="text-muted small d-block">Jam Operasional</span>
                    <strong class="d-block text-dark mt-1">Setiap Hari: 07.00 – 21.00 WIB</strong>
                    <span class="small text-muted">Roti fresh dari oven pertama keluar pukul 06.30 WIB.</span>
                </div>

                <div class="mb-4">
                    <span class="text-muted small d-block">Kontak Cepat Kasir</span>
                    <strong class="d-block text-dark mt-1">+{{ $toko['no_wa_kasir'] }}</strong>
                    <span class="small text-muted">Melayani panggilan telepon & pesan WhatsApp.</span>
                </div>

                <div class="mb-4">
                    <span class="text-muted small d-block">Alamat Email</span>
                    <strong class="d-block text-dark mt-1">halo@rotidalili.com</strong>
                </div>

                <div class="pt-3 border-top mt-auto">
                    <a href="https://wa.me/{{ $toko['no_wa_kasir'] }}" target="_blank" class="btn btn-success rounded-pill w-100 py-2 fw-semibold text-white">
                        Chat WhatsApp Kasir
                    </a>
                </div>
            </div>
        </div>

        <!-- form kirim pesan -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <h5 class="fw-bold mb-2" style="color: var(--text-main);">Kirim Pesan atau Pertanyaan</h5>
                <p class="text-muted small mb-4">Isi formulir di bawah ini untuk menghubungi tim kasir kami secara langsung.</p>

                <form onsubmit="kirimPesanWa(event)">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Lengkap</label>
                            <input type="text" id="kontak-nama" class="form-control rounded-3" placeholder="Nama Anda" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor WhatsApp</label>
                            <input type="tel" id="kontak-nohp" class="form-control rounded-3" placeholder="08xxxxxxxxxx" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Keperluan / Kategori</label>
                            <select id="kontak-subjek" class="form-select rounded-3">
                                <option value="Pemesanan Acara / Jumlah Banyak">Pemesanan Acara / Jumlah Banyak</option>
                                <option value="Pertanyaan Stok & Menu">Pertanyaan Stok & Menu Roti</option>
                                <option value="Kritik & Saran Layanan">Kritik & Saran Layanan</option>
                                <option value="Pertanyaan Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Isi Pesan</label>
                            <textarea id="kontak-pesan" rows="4" class="form-control rounded-3" placeholder="Tuliskan pertanyaan atau kebutuhan pesanan Anda..." required></textarea>
                        </div>
                        <div class="col-12 mt-4">
                            <button type="submit" class="btn-dalili rounded-pill px-4 py-2 w-100 justify-content-center">
                                Kirim Pesan via WhatsApp
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- peta lokasi -->
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-5 bg-white">
        <h5 class="fw-bold mb-3" style="color: var(--text-main);">Lokasi Gerai Toko</h5>
        <div class="ratio ratio-21x9 rounded-3 overflow-hidden border">
            <iframe 
                src="https://maps.google.com/maps?q={{ urlencode($toko['alamat']) }}&t=&z=16&ie=UTF8&iwloc=&output=embed" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy">
            </iframe>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
            <span class="small text-muted">
                <i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $toko['nama'] }} — {{ $toko['alamat'] }}
            </span>
            <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($toko['alamat']) }}" target="_blank" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                Buka di Google Maps &rarr;
            </a>
        </div>
    </div>

    <!-- faq -->
    <div class="mt-5">
        <div class="text-center mb-4">
            <h3 class="fw-bold" style="color: var(--text-main);">Pertanyaan yang Sering Diajukan</h3>
            <p class="text-muted small">Jawaban cepat untuk hal-hal yang sering ditanyakan oleh pelanggan.</p>
        </div>

        <div class="accordion accordion-flush bg-white rounded-4 shadow-sm p-3" id="faqAccordion">
            <div class="accordion-item border-0 border-bottom py-2">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-semibold text-dark bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                        Apakah melayani pesanan dalam jumlah banyak untuk acara rapat atau arisan?
                    </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-muted small pt-0" style="line-height: 1.7;">
                        Ya, kami melayani pesanan dus atau jumlah besar. Disarankan untuk menghubungi kami minimal H-1 sebelum acara agar adonan dapat dipersiapkan dan dipanggang segar di pagi hari acara Anda.
                    </div>
                </div>
            </div>

            <div class="accordion-item border-0 border-bottom py-2">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-semibold text-dark bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                        Berapa lama daya tahan {{ $toko['nama'] }} di suhu ruangan?
                    </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-muted small pt-0" style="line-height: 1.7;">
                        Karena diproduksi tanpa bahan pengawet buatan, roti kami memiliki kualitas rasa terbaik dalam 3 hingga 4 hari sejak tanggal pembelian bila disimpan di tempat yang sejuk dan kedap udara.
                    </div>
                </div>
            </div>

            <div class="accordion-item border-0 py-2">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed fw-semibold text-dark bg-transparent" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                        Bagaimana sistem pengantaran COD ke rumah?
                    </button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body text-muted small pt-0" style="line-height: 1.7;">
                        Pesanan COD akan diantar langsung oleh staf kurir toko ke alamat Anda. Anda dapat membayar tunai pas kepada kurir saat pesanan roti tiba di depan rumah Anda.
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
    function kirimPesanWa(e) {
        e.preventDefault();
        const nama = document.getElementById('kontak-nama').value.trim();
        const nohp = document.getElementById('kontak-nohp').value.trim();
        const subjek = document.getElementById('kontak-subjek').value;
        const pesan = document.getElementById('kontak-pesan').value.trim();

        const teks = `Halo Kasir {{ addslashes($toko['nama']) }},\n\nNama: ${nama}\nNo HP: ${nohp}\nKategori: ${subjek}\n\nPesan:\n${pesan}`;
        const urlWa = `https://wa.me/{{ $toko['no_wa_kasir'] }}?text=${encodeURIComponent(teks)}`;
        window.open(urlWa, '_blank');
    }
</script>
@endsection
