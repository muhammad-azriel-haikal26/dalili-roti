@extends('layouts.kasir')

@section('judul', 'Laporan Roti')

@section('konten')
<div class="konten-kasir">

    {{-- Header --}}
    <div class="mb-4">
        <h1>Laporan Roti</h1>
        <div class="subjudul">
            Laporkan roti rusak atau tidak terjual selama shift.
        </div>
    </div>

    {{-- Pesan sukses --}}
    @if (session('sukses'))
        <div class="kartu mb-4" style="padding: 14px 16px; border-left: 4px solid var(--success);">
            <div class="teks-positif" style="font-weight: 600;">
                {{ session('sukses') }}
            </div>
        </div>
    @endif

    {{-- Form laporan --}}
    <div class="kartu mb-4">
        <div class="mb-4">
            <h3 class="mb-1">Lapor Roti Rusak / Tidak Terjual</h3>
            <div class="subjudul mb-0">
                Catat produk yang rusak, dikembalikan, atau tidak terjual.
            </div>
        </div>

        <form method="POST" action="{{ route('kasir.rusak.store') }}">
            @csrf

            {{-- Produk --}}
            <div class="mb-3">
                <label for="produk_id" class="form-label">
                    Produk
                </label>

                <select
                    id="produk_id"
                    name="produk_id"
                    class="form-select"
                    required
                >
                    <option value="">-- Pilih produk --</option>

                    @foreach ($produks as $produk)
                        <option
                            value="{{ $produk->id }}"
                            {{ old('produk_id') == $produk->id ? 'selected' : '' }}
                        >
                            {{ $produk->nama }}
                            (stok sekarang: {{ $produk->stok_cache }})
                        </option>
                    @endforeach
                </select>

                @error('produk_id')
                    <div class="text-danger mt-1" style="font-size: 13px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Jumlah --}}
            <div class="mb-3">
                <label for="jumlah" class="form-label">
                    Jumlah
                </label>

                <input
                    type="number"
                    id="jumlah"
                    name="jumlah"
                    class="form-control"
                    min="1"
                    value="{{ old('jumlah', 1) }}"
                    required
                >

                @error('jumlah')
                    <div class="text-danger mt-1" style="font-size: 13px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Alasan --}}
            <div class="mb-3">
                <label for="alasan" class="form-label">
                    Alasan
                </label>

                <select
                    id="alasan"
                    name="alasan"
                    class="form-select"
                    required
                >
                    <option value="jatuh" {{ old('alasan') === 'jatuh' ? 'selected' : '' }}>
                        Jatuh
                    </option>

                    <option value="gosong" {{ old('alasan') === 'gosong' ? 'selected' : '' }}>
                        Gosong
                    </option>

                    <option value="dikembalikan" {{ old('alasan') === 'dikembalikan' ? 'selected' : '' }}>
                        Dikembalikan Pelanggan
                    </option>

                    <option value="kadaluwarsa" {{ old('alasan') === 'kadaluwarsa' ? 'selected' : '' }}>
                        Kadaluwarsa
                    </option>

                    <option value="lainnya" {{ old('alasan') === 'lainnya' ? 'selected' : '' }}>
                        Lainnya
                    </option>
                </select>

                @error('alasan')
                    <div class="text-danger mt-1" style="font-size: 13px;">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Catatan --}}
            <div class="mb-4">
                <label for="catatan" class="form-label">
                    Catatan <span class="sub-item">(opsional)</span>
                </label>

                <input
                    type="text"
                    id="catatan"
                    name="catatan"
                    class="form-control"
                    value="{{ old('catatan') }}"
                    placeholder="Contoh: jatuh ke lantai pas dirapikan"
                >
            </div>

            <button type="submit" class="btn-roti">
                Lapor
            </button>
        </form>
    </div>

    {{-- Riwayat laporan --}}
    <div class="kartu">
        <div class="mb-3">
            <h3 class="mb-1">Riwayat Laporan Shift Ini</h3>
            <div class="subjudul mb-0">
                Daftar roti yang dilaporkan selama shift.
            </div>
        </div>

        @if ($riwayat->isEmpty())

            <div class="text-center" style="padding: 30px 10px;">
                <div style="font-weight: 600; margin-bottom: 6px;">
                    Belum ada laporan
                </div>

                <div class="subjudul mb-0">
                    Belum ada roti yang dilaporkan pada shift ini.
                </div>
            </div>

        @else

            <div style="overflow-x: auto;">
                <table class="tabel-kasir">
                    <thead>
                        <tr>
                            <th>Jam</th>
                            <th>Produk</th>
                            <th>Jumlah</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($riwayat as $r)
                            <tr>
                                <td>
                                    {{ $r->waktu->format('H:i') }}
                                </td>

                                <td>
                                    <span style="font-weight: 600;">
                                        {{ $r->produk->nama ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    {{ abs($r->qty) }}
                                </td>

                                <td>
                                    {{ $r->keterangan }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @endif
    </div>

</div>
@endsection