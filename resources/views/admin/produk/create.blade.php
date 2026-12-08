@extends('layouts.admin')

@section('judul', 'Tambah Produk')

@section('konten')

    <div class="konten-header">
        <h1>Tambah Produk Baru</h1>
        <div class="subjudul">Masukkan detail roti baru yang akan dijual di etalase toko.</div>
    </div>

    <div class="kartu" style="max-width: 680px;">
        <form method="POST" action="{{ route('admin.produk.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- Nama Produk -->
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Produk <span style="color: var(--danger);">*</span></label>
                <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama') }}" placeholder="Contoh: Roti Abon Pedas" required autofocus>
                @error('nama')
                    <div class="pesan-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="row g-3 mb-3">
                <!-- Kategori -->
                <div class="col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="kategori_id" class="form-label mb-0">Kategori</label>
                        <button type="button" class="btn-roti-outline" style="padding: 1px 8px; font-size: 11px;" data-bs-toggle="modal" data-bs-target="#modalTambahKategoriCepat">
                            + Kategori Baru
                        </button>
                    </div>
                    <select id="kategori_id" name="kategori_id" class="form-select">
                        <option value="">— Tanpa kategori —</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id')
                        <div class="pesan-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Harga Satuan -->
                <div class="col-md-6">
                    <label for="harga" class="form-label">Harga Jual (Rp) <span style="color: var(--danger);">*</span></label>
                    <input type="number" id="harga" name="harga" class="form-control" value="{{ old('harga', 5000) }}" min="0" step="500" required>
                    @error('harga')
                        <div class="pesan-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row g-3 mb-3">
                <!-- Stok Minimum -->
                <div class="col-md-6">
                    <label for="stok_minimum" class="form-label">Ambang Stok Minimum <span style="color: var(--danger);">*</span></label>
                    <input type="number" id="stok_minimum" name="stok_minimum" class="form-control" value="{{ old('stok_minimum', 10) }}" min="0" required>
                    <div class="form-text">Peringatan muncul jika stok sisa di bawah angka ini.</div>
                    @error('stok_minimum')
                        <div class="pesan-error">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Kapasitas Etalase -->
                <div class="col-md-6">
                    <label for="kapasitas_etalase" class="form-label">Kapasitas Maksimal Etalase <span style="color: var(--danger);">*</span></label>
                    <input type="number" id="kapasitas_etalase" name="kapasitas_etalase" class="form-control" value="{{ old('kapasitas_etalase', 30) }}" min="1" required>
                    <div class="form-text">Batas maksimum roti muat dipajang di rak toko.</div>
                    @error('kapasitas_etalase')
                        <div class="pesan-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Stok Awal Masuk -->
            <div class="mb-3">
                <label for="stok_awal" class="form-label">Stok Awal di Etalase</label>
                <input type="number" id="stok_awal" name="stok_awal" class="form-control" value="{{ old('stok_awal', 0) }}" min="0" style="max-width: 200px;" required>
                <div class="form-text">Jika diisi lebih dari 0, otomatis dicatat sebagai mutasi stok awal hari ini.</div>
                @error('stok_awal')
                    <div class="pesan-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Foto Produk -->
            <div class="mb-4">
                <label for="foto" class="form-label">Foto Produk (Opsional)</label>
                <input type="file" id="foto" name="foto" class="form-control" accept="image/*">
                <div class="form-text">Format file JPG atau PNG. Ukuran maksimal 2 MB.</div>
                @error('foto')
                    <div class="pesan-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Tombol Aksi -->
            <div class="d-flex align-items-center gap-2 pt-2" style="border-top: 1px solid var(--border);">
                <button type="submit" class="btn-roti">
                    Simpan Produk
                </button>
                <a href="{{ route('admin.produk.index') }}" class="btn-roti-outline">
                    Batal
                </a>
            </div>
        </form>
    </div>

    <!-- modal tambah cepat kategori -->
    <div class="modal fade" id="modalTambahKategoriCepat" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0">
                <form id="formQuickKategori" onsubmit="simpanKategoriCepat(event)">
                    @csrf
                    <div class="modal-header border-bottom pb-3">
                        <h5 class="modal-title fw-bold" style="font-size: 16px; color: var(--text);">Tambah Kategori Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" id="quick-nama" name="nama" class="form-control" placeholder="Contoh: Roti Sobek, Donat" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Urutan Tampil</label>
                            <input type="number" id="quick-urutan" name="urutan_tampil" class="form-control" value="{{ ($kategoris->max('urutan_tampil') ?? 0) + 1 }}" min="1">
                        </div>
                        <div id="quick-error" class="text-danger small mt-2" style="display: none;"></div>
                    </div>
                    <div class="modal-footer border-top pt-3">
                        <button type="button" class="btn-roti-outline" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btn-quick-simpan" class="btn-roti">Simpan & Pilih</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        async function simpanKategoriCepat(e) {
            e.preventDefault();
            const nama = document.getElementById('quick-nama').value.trim();
            const urutan = document.getElementById('quick-urutan').value;
            const errDiv = document.getElementById('quick-error');
            const btn = document.getElementById('btn-quick-simpan');

            errDiv.style.display = 'none';
            btn.disabled = true;
            btn.innerText = 'Menyimpan...';

            try {
                const res = await fetch('{{ route("admin.kategori.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ nama: nama, urutan_tampil: urutan })
                });

                const data = await res.json();
                btn.disabled = false;
                btn.innerText = 'Simpan & Pilih';

                if (!res.ok) {
                    errDiv.innerText = data.message || 'Gagal menambahkan kategori.';
                    errDiv.style.display = 'block';
                    return;
                }

                // Tambahkan option baru ke select kategori_id dan pilih otomatis
                const selectKategori = document.getElementById('kategori_id');
                const newOption = new Option(data.kategori.nama, data.kategori.id, true, true);
                selectKategori.add(newOption);

                // Reset form & tutup modal
                document.getElementById('formQuickKategori').reset();
                const modal = bootstrap.Modal.getInstance(document.getElementById('modalTambahKategoriCepat'));
                if (modal) modal.hide();
            } catch (err) {
                btn.disabled = false;
                btn.innerText = 'Simpan & Pilih';
                errDiv.innerText = 'Terjadi kesalahan koneksi.';
                errDiv.style.display = 'block';
            }
        }
    </script>

@endsection