@extends('layouts.kasir')

@section('judul', 'Tutup Shift')

@section('konten')
<div class="konten-kasir">

    {{-- Header halaman --}}
    <div class="mb-4">
        <h1>Tutup Shift</h1>
        <div class="subjudul">
            Shift dimulai {{ $shift->jam_mulai->format('H:i') }}
            · Modal awal Rp {{ number_format($shift->modal_awal, 0, ',', '.') }}
        </div>
    </div>

    @if (isset($pesananBelumSelesaiCount) && $pesananBelumSelesaiCount > 0)
        <div class="alert alert-warning d-flex align-items-center mb-4" role="alert">
            <div style="font-size: 13.5px;">
                <strong>Perhatian:</strong> Terdapat <strong>{{ $pesananBelumSelesaiCount }}</strong> pesanan online yang masih aktif/belum diselesaikan. Pastikan pesanan yang sudah diserahkan ke pelanggan atau kurir telah ditandai <em>Selesai</em> di menu Pesanan Online agar penjualannya tercatat pada shift ini.
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('kasir.shift.tutup.store') }}">
        @csrf

        {{-- Hitung Kas --}}
        <div class="kartu mb-4">
            <div class="mb-4">
                <h3 class="mb-1">Hitung Kas</h3>
                <div class="subjudul mb-0">
                    Pastikan kas fisik sesuai dengan uang yang seharusnya berada di laci.
                </div>
            </div>

            <div class="baris-item">
                <div>
                    <div style="font-weight:600;">Seharusnya di laci</div>
                    <div class="sub-item">
                        Modal awal + penjualan cash
                    </div>
                </div>

                <div class="angka">
                    Rp {{ number_format($kasSeharusnya, 0, ',', '.') }}
                </div>
            </div>

            <div class="mt-4">
                <label for="kas_fisik" class="form-label">
                    Kas fisik dihitung sekarang
                </label>

                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input
                        type="number"
                        id="kas_fisik"
                        name="kas_fisik"
                        class="form-control"
                        required
                        min="0"
                        placeholder="Masukkan jumlah kas fisik"
                    >
                </div>
            </div>
        </div>


        {{-- Hitung Stok Fisik --}}
        <div class="kartu mb-4">
            <div class="mb-4">
                <h3 class="mb-1">Hitung Stok Fisik</h3>
                <div class="subjudul mb-0">
                    Masukkan jumlah stok fisik setiap produk yang tersisa.
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table class="tabel-kasir">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Stok Sistem</th>
                            <th>Stok Fisik</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($produks as $produk)
                            <tr>
                                <td>
                                    <span style="font-weight:600;">
                                        {{ $produk->nama }}
                                    </span>
                                </td>

                                <td>
                                    {{ $produk->stok_cache }}
                                </td>

                                <td>
                                    <input
                                        type="number"
                                        name="stok_fisik[{{ $produk->id }}]"
                                        class="form-control"
                                        value="{{ max(0, $produk->stok_cache) }}"
                                        required
                                        min="0"
                                        style="width:100px;"
                                    >
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>


        {{-- Catatan --}}
        <div class="kartu mb-4">
            <div class="mb-3">
                <h3 class="mb-1">Catatan</h3>
                <div class="subjudul mb-0">
                    Tambahkan catatan jika terdapat selisih atau informasi lainnya.
                </div>
            </div>

            <label for="catatan" class="form-label">
                Catatan <span class="sub-item">(opsional)</span>
            </label>

            <textarea
                id="catatan"
                name="catatan"
                class="form-control"
                rows="3"
                placeholder="Contoh: terdapat selisih kas atau stok..."
            ></textarea>
        </div>


        {{-- Tombol --}}
        <div class="d-flex justify-content-end">
            <button type="submit" class="btn-roti">
                Tutup Shift
            </button>
        </div>

    </form>

</div>
@endsection

