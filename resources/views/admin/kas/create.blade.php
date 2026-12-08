@extends('layouts.admin')

@section('judul', 'Catat Transaksi Kas')

@section('konten')

    @if ($prefill)

        <!-- catat dari setoran shift  -->
        <div class="konten-header">
            <h1>Catat Setoran Shift</h1>
            <div class="subjudul">Verifikasi setoran kas dari kasir <strong>{{ $prefill['nama_kasir'] }}</strong> ({{ $prefill['jam'] }}).</div>
        </div>

        <div class="kartu" style="max-width: 620px;">
            <div class="p-3 mb-3" style="background: var(--bg); border: 1px solid var(--border); border-radius: 6px; font-size: 13px;">
                Nilai setoran terisi otomatis berdasarkan rekap penutupan shift kasir. Cocokkan dengan fisik uang tunai di brankas dan saldo QRIS yang masuk.
            </div>

            <form method="POST" action="{{ route('admin.kas.setoran') }}">
                @csrf
                <input type="hidden" name="shift_id" value="{{ $prefill['shift_id'] }}">

                <div class="mb-3">
                    <label for="tanggal" class="form-label">Tanggal Operasional</label>
                    <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', $prefill['tanggal']) }}" class="form-control" required>
                    @error('tanggal') <div class="pesan-error">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan Setoran</label>
                    <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan', $prefill['keterangan']) }}" class="form-control" required>
                    @error('keterangan') <div class="pesan-error">{{ $message }}</div> @enderror
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="jumlah_tunai" class="form-label">Setoran Tunai (Rp)</label>
                        <input type="number" id="jumlah_tunai" name="jumlah_tunai" value="{{ old('jumlah_tunai', $prefill['jumlah_tunai']) }}" class="form-control angka" min="0" required>
                        <div class="form-text">Pendapatan bersih tunai (dikurangi modal awal). Masuk ke brankas.</div>
                        @error('jumlah_tunai') <div class="pesan-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="jumlah_qris" class="form-label">Setoran QRIS (Rp)</label>
                        <input type="number" id="jumlah_qris" name="jumlah_qris" value="{{ old('jumlah_qris', $prefill['jumlah_qris']) }}" class="form-control angka" min="0" required>
                        <div class="form-text">Total transaksi QRIS shift ini. Masuk ke rekening.</div>
                        @error('jumlah_qris') <div class="pesan-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 pt-3" style="border-top: 1px solid var(--border);">
                    <button type="submit" class="btn-roti">
                        Simpan Setoran Kas
                    </button>
                    <a href="{{ route('admin.kas.index') }}" class="btn-roti-outline">
                        Batal
                    </a>
                </div>
            </form>
        </div>

    @else

        
        <!-- catat pemasukkan atau pengeluaran biasa -->
        <div class="konten-header">
            <h1>Catat Transaksi Kas</h1>
            <div class="subjudul">Catat pengeluaran operasional, belanja bahan baku, atau pemasukan modal lainnya.</div>
        </div>

        <div class="kartu" style="max-width: 620px;">
            <form method="POST" action="{{ route('admin.kas.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="tipe" class="form-label">Jenis Transaksi</label>
                        <select id="tipe" name="tipe" class="form-select" required onchange="ubahLabel(this.value)">
                            <option value="keluar" {{ old('tipe', 'keluar') === 'keluar' ? 'selected' : '' }}>Pengeluaran</option>
                            <option value="masuk" {{ old('tipe') === 'masuk' ? 'selected' : '' }}>Pemasukan</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label id="label-sumber" for="sumber" class="form-label">Sumber Kas</label>
                        <select id="sumber" name="sumber" class="form-select" required>
                            <option value="tunai" {{ old('sumber', 'tunai') === 'tunai' ? 'selected' : '' }}>Tunai (Brankas)</option>
                            <option value="rekening" {{ old('sumber') === 'rekening' ? 'selected' : '' }}>Rekening (Bank / QRIS)</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="tanggal" class="form-label">Tanggal Transaksi</label>
                        <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', today()->format('Y-m-d')) }}" class="form-control" required>
                        @error('tanggal') <div class="pesan-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="kategori" class="form-label">Kategori</label>
                        <select id="kategori" name="kategori" class="form-select" required>
                            <option value="bahan_baku" {{ old('kategori') === 'bahan_baku' ? 'selected' : '' }}>Bahan Baku</option>
                            <option value="operasional" {{ old('kategori') === 'operasional' ? 'selected' : '' }}>Operasional (Listrik, Gas, dll)</option>
                            <option value="modal" {{ old('kategori') === 'modal' ? 'selected' : '' }}>Modal Tambahan</option>
                            <option value="penarikan" {{ old('kategori') === 'penarikan' ? 'selected' : '' }}>Penarikan Owner (Prive)</option>
                            <option value="setoran_shift" {{ old('kategori') === 'setoran_shift' ? 'selected' : '' }}>Setoran Kasir Manual</option>
                            <option value="lainnya" {{ old('kategori') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan / Keperluan</label>
                    <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan') }}" class="form-control" placeholder="Contoh: Beli mentega dan tepung terigu 2 karung" required>
                    @error('keterangan') <div class="pesan-error">{{ $message }}</div> @enderror
                </div>

                <div class="p-3 mb-3" style="background: var(--bg); border: 1px solid var(--border); border-radius: 6px;">
                    <div style="font-size: 12.5px; font-weight: 600; color: var(--text-muted); margin-bottom: 8px;">
                        RINCIAN BARANG (OPSIONAL - DIISI JIKA BELANJA BAHAN):
                    </div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label for="nama_barang" class="form-label" style="font-size: 12px;">Nama Barang</label>
                            <input type="text" id="nama_barang" name="nama_barang" value="{{ old('nama_barang') }}" class="form-control" placeholder="Contoh: Tepung Segitiga">
                        </div>
                        <div class="col-md-3">
                            <label for="qty" class="form-label" style="font-size: 12px;">Jumlah (Qty)</label>
                            <input type="number" step="0.01" id="qty" name="qty" value="{{ old('qty') }}" class="form-control" placeholder="0">
                        </div>
                        <div class="col-md-3">
                            <label for="satuan" class="form-label" style="font-size: 12px;">Satuan</label>
                            <input type="text" id="satuan" name="satuan" value="{{ old('satuan') }}" class="form-control" placeholder="kg, sak, pcs">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="jumlah" class="form-label">Nominal (Rp) <span style="color: var(--danger);">*</span></label>
                    <input type="number" id="jumlah" name="jumlah" value="{{ old('jumlah') }}" class="form-control angka" min="1" placeholder="Contoh: 150000" required>
                    @error('jumlah') <div class="pesan-error">{{ $message }}</div> @enderror
                </div>

                <div class="mb-4">
                    <label id="label-bukti" for="bukti" class="form-label">Bukti Foto / Struk Belanja</label>
                    <input type="file" id="bukti" name="bukti" class="form-control" accept="image/*">
                    <div class="form-text">Wajib diunggah untuk pencatatan pengeluaran uang toko.</div>
                    @error('bukti') <div class="pesan-error">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex align-items-center gap-2 pt-3" style="border-top: 1px solid var(--border);">
                    <button type="submit" class="btn-roti">
                        Simpan Transaksi Kas
                    </button>
                    <a href="{{ route('admin.kas.index') }}" class="btn-roti-outline">
                        Batal
                    </a>
                </div>
            </form>
        </div>

        <script>
            function ubahLabel(tipe) {
                document.getElementById('label-bukti').textContent = tipe === 'keluar'
                    ? 'Bukti Foto / Struk Belanja (Wajib untuk Pengeluaran)'
                    : 'Bukti Foto / Nota (Opsional untuk Pemasukan)';

                document.getElementById('label-sumber').textContent = tipe === 'keluar'
                    ? 'Diambil Dari Kas'
                    : 'Masuk Ke Rekening / Kas';
            }
            ubahLabel(document.querySelector('select[name="tipe"]').value);
        </script>

    @endif

@endsection