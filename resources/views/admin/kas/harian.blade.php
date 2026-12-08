@extends('layouts.admin')

@section('judul', 'Kas Harian')

@section('konten')

    <!-- Header & Navigasi Tanggal -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div class="konten-header mb-0">
            <h1>Kas Harian</h1>
            <div class="subjudul">Rekonsiliasi saldo dan pergerakan kas per hari.</div>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="{{ route('admin.kas.harian', ['tanggal' => $tanggal->copy()->subDay()->format('Y-m-d')]) }}" class="btn-roti-outline">
                Kemarin
            </a>

            <form method="GET" action="{{ route('admin.kas.harian') }}" class="m-0">
                <input type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}" max="{{ today()->format('Y-m-d') }}" class="form-control" style="padding: 6px 10px; font-size: 13px;" onchange="this.form.submit()">
            </form>

            @unless ($tanggal->isToday())
                <a href="{{ route('admin.kas.harian') }}" class="btn-roti-outline">
                    Hari Ini
                </a>
            @endunless

            <a href="{{ route('admin.kas.index') }}" class="btn-roti">
                Lihat Rekap Bulanan
            </a>
        </div>
    </div>

    <!-- Tanggal Terpilih -->
    <div style="font-weight: 700; font-size: 16px; margin-bottom: 16px; color: var(--text);">
        {{ $tanggal->translatedFormat('l, d F Y') }}
    </div>

    <div class="row g-4" style="max-width: 900px;">
        <!-- Kartu 1: Arus Kas Hari Ini -->
        <div class="col-md-6">
            <div class="kartu h-100">
                <div class="kartu-header">
                    <h3>Pergerakan Kas Hari Ini</h3>
                </div>

                <div class="d-flex justify-content-between py-2" style="border-bottom: 1px solid var(--border);">
                    <span style="color: var(--text-muted);">Saldo Awal</span>
                    <strong class="angka">Rp {{ number_format($saldoAwal, 0, ',', '.') }}</strong>
                </div>

                <!-- Kas Masuk -->
                <div class="py-2" style="border-bottom: 1px solid var(--border);">
                    <div class="d-flex justify-content-between" style="color: var(--success); font-weight: 600;">
                        <span>Kas Masuk</span>
                        <span class="angka">+ Rp {{ number_format($masukHariIni, 0, ',', '.') }}</span>
                    </div>

                    @foreach ($transaksiHariIni->where('tipe', 'masuk') as $t)
                        <div class="d-flex justify-content-between align-items-center mt-1" style="font-size: 12.5px; color: var(--text-muted); padding-left: 10px;">
                            <span>{{ $t->keterangan }} ({{ $t->sumber }})</span>
                            <span class="angka">Rp {{ number_format($t->jumlah, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Kas Keluar -->
                <div class="py-2" style="border-bottom: 1px solid var(--border);">
                    <div class="d-flex justify-content-between" style="color: var(--danger); font-weight: 600;">
                        <span>Kas Keluar</span>
                        <span class="angka">− Rp {{ number_format($keluarHariIni, 0, ',', '.') }}</span>
                    </div>

                    @foreach ($transaksiHariIni->where('tipe', 'keluar') as $t)
                        <div class="d-flex justify-content-between align-items-center mt-1" style="font-size: 12.5px; color: var(--text-muted); padding-left: 10px;">
                            <span>
                                {{ $t->keterangan }} ({{ $t->sumber }})
                                @if ($t->bukti_url)
                                    <a href="{{ $t->bukti_url }}" target="_blank" style="color: var(--accent);">(bukti)</a>
                                @endif
                            </span>
                            <span class="angka">Rp {{ number_format($t->jumlah, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Saldo Akhir -->
                <div class="d-flex justify-content-between pt-3" style="font-size: 16px;">
                    <span style="font-weight: 700;">Saldo Akhir</span>
                    <strong class="angka" style="color: {{ $saldoAkhir < 0 ? 'var(--danger)' : 'var(--accent)' }};">
                        Rp {{ number_format($saldoAkhir, 0, ',', '.') }}
                    </strong>
                </div>
            </div>
        </div>

        <!-- Kartu 2: Rincian per Sumber Kas -->
        <div class="col-md-6">
            <div class="kartu h-100">
                <div class="kartu-header">
                    <h3>Rincian per Sumber</h3>
                </div>

                <div style="overflow-x: auto;">
                    <table class="tabel-admin">
                        <thead>
                            <tr>
                                <th>Sumber</th>
                                <th style="text-align: right;">Awal</th>
                                <th style="text-align: right;">Masuk</th>
                                <th style="text-align: right;">Keluar</th>
                                <th style="text-align: right;">Akhir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach (['tunai' => 'Tunai (Brankas)', 'rekening' => 'Rekening'] as $kunci => $label)
                                <tr>
                                    <td style="font-weight: 600; font-size: 13px;">{{ $label }}</td>
                                    <td class="angka" style="text-align: right;">
                                        {{ number_format($perSumber[$kunci]['awal'], 0, ',', '.') }}
                                    </td>
                                    <td class="angka" style="text-align: right; color: var(--success);">
                                        {{ number_format($perSumber[$kunci]['masuk'], 0, ',', '.') }}
                                    </td>
                                    <td class="angka" style="text-align: right; color: var(--danger);">
                                        {{ number_format($perSumber[$kunci]['keluar'], 0, ',', '.') }}
                                    </td>
                                    <td class="angka" style="text-align: right; font-weight: 700;">
                                        {{ number_format($perSumber[$kunci]['akhir'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-3 mt-3" style="background: var(--bg); border: 1px solid var(--border); border-radius: 6px; font-size: 12px; color: var(--text-muted);">
                    Cocokkan fisik uang di brankas dengan angka <strong>Akhir Tunai</strong>. Cocokkan mutasi rekening bank merchant dengan <strong>Akhir Rekening</strong>.
                </div>
            </div>
        </div>
    </div>

    @if ($transaksiHariIni->isEmpty())
        <div class="mt-3" style="font-size: 13px; color: var(--text-muted);">
            Tidak ada mutasi kas yang dicatat pada tanggal ini.
        </div>
    @endif

@endsection