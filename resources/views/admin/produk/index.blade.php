@extends('layouts.admin')

@section('judul', 'Data Produk & Kategori')

@section('konten')

    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h1 style="font-size: 21px; font-weight: 700; margin: 0 0 4px 0;">Data Produk & Kategori</h1>
            <div class="subjudul" style="color: var(--text-muted); font-size: 13.5px;">
                Kelola daftar roti, kategori produk, harga jual, dan ketersediaan etalase.
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn-roti-outline" data-bs-toggle="modal" data-bs-target="#modalKelolaKategori">
                Kelola Kategori ({{ $kategoris->count() }})
            </button>
            <a href="{{ route('admin.produk.create') }}" class="btn-roti">
                + Tambah Produk
            </a>
        </div>
    </div>

    <!-- Alert Notifikasi Sukses -->
    @if (session('sukses'))
        <div class="kartu" style="padding: 12px 16px; border-left: 4px solid var(--success); margin-bottom: 20px;">
            <div style="color: var(--success); font-weight: 600;">
                {{ session('sukses') }}
            </div>
        </div>
    @endif

    <!-- Alert Notifikasi Error -->
    @if (session('error'))
        <div class="kartu" style="padding: 12px 16px; border-left: 4px solid var(--danger); margin-bottom: 20px;">
            <div style="color: var(--danger); font-weight: 600;">
                {{ session('error') }}
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="kartu" style="padding: 12px 16px; border-left: 4px solid var(--danger); margin-bottom: 20px;">
            <div style="color: var(--danger); font-weight: 600; margin-bottom: 4px;">Terjadi Kesalahan:</div>
            <ul style="margin: 0; padding-left: 18px; color: var(--danger); font-size: 13px;">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Filter Tab Kategori Produk -->
    <div class="d-flex gap-2 overflow-auto pb-2 mb-3">
        <a href="{{ route('admin.produk.index') }}" 
           class="btn-roti-outline" 
           style="padding: 6px 14px; font-size: 13px; text-decoration: none; border-radius: 20px; {{ empty($kategoriTerpilih) ? 'background: var(--accent); color: #fff; border-color: var(--accent);' : '' }}">
            Semua ({{ \App\Models\Produk::count() }})
        </a>
        @foreach ($kategoris as $k)
            <a href="{{ route('admin.produk.index', ['kategori' => $k->id]) }}" 
               class="btn-roti-outline" 
               style="padding: 6px 14px; font-size: 13px; text-decoration: none; border-radius: 20px; {{ (string)$kategoriTerpilih === (string)$k->id ? 'background: var(--accent); color: #fff; border-color: var(--accent);' : '' }}">
                {{ $k->nama }} ({{ $k->produks_count }})
            </a>
        @endforeach
    </div>

    <!-- Tabel Produk -->
    <div class="kartu">
        @if ($produks->isEmpty())
            <div style="color: var(--text-muted); padding: 24px 0; text-align: center;">
                @if ($kategoriTerpilih)
                    Belum ada produk roti pada kategori ini. <a href="{{ route('admin.produk.index') }}">Tampilkan semua kategori</a>.
                @else
                    Belum ada data produk roti. Klik tombol <strong>+ Tambah Produk</strong> di atas untuk menambahkan.
                @endif
            </div>
        @else
            <div style="overflow-x: auto;">
                <table class="tabel-admin">
                    <thead>
                        <tr>
                            <th style="width: 60px;">Foto</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok Etalase</th>
                            <th>Status</th>
                            <th style="text-align: right; width: 160px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produks as $produk)
                            <tr style="{{ !$produk->aktif ? 'opacity: 0.6;' : '' }}">
                                <td>
                                    <img src="{{ $produk->foto_url ? asset($produk->foto_url) : 'https://placehold.co/46?text=Roti' }}"
                                         alt="{{ $produk->nama }}"
                                         width="46" height="46"
                                         style="object-fit: cover; border-radius: 6px; border: 1px solid var(--border); display: block;">
                                </td>
                                <td>
                                    <div style="font-weight: 600;">{{ $produk->nama }}</div>
                                    <div style="font-size: 12px; color: var(--text-muted);">
                                        Min: {{ $produk->stok_minimum }} | Kapasitas: {{ $produk->kapasitas_etalase }}
                                    </div>
                                </td>
                                <td>
                                    @if ($produk->kategori)
                                        <span class="status status-aman" style="font-weight: normal; font-size: 11.5px;">
                                            {{ $produk->kategori->nama }}
                                        </span>
                                    @else
                                        <span style="color: var(--text-muted); font-size: 12px;">—</span>
                                    @endif
                                </td>
                                <td class="angka">
                                    Rp {{ number_format($produk->harga, 0, ',', '.') }}
                                </td>
                                <td>
                                    <span class="angka" style="font-size: 15px; color: {{ $produk->stok_cache <= 0 ? 'var(--danger)' : ($produk->stok_cache <= $produk->stok_minimum ? 'var(--warning)' : 'var(--text)') }};">
                                        {{ $produk->stok_cache }}
                                    </span>
                                </td>
                                <td>
                                    @if ($produk->aktif)
                                        <span class="status status-aman">Aktif</span>
                                    @else
                                        <span class="status status-habis">Nonaktif</span>
                                    @endif
                                </td>
                                <td style="text-align: right;">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.produk.edit', $produk->id) }}" class="btn-roti-outline" style="padding: 4px 10px; font-size: 12px;">
                                            Edit
                                        </a>

                                        @if ($produk->aktif)
                                            <form method="POST" action="{{ route('admin.produk.nonaktifkan', $produk->id) }}" style="margin: 0;">
                                                @csrf
                                                <button type="submit" class="btn-roti-outline" style="padding: 4px 10px; font-size: 12px; border-color: rgba(174, 68, 57, 0.3); color: var(--danger);" onclick="return confirm('Nonaktifkan produk ini?')">
                                                    Nonaktifkan
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.produk.aktifkan', $produk->id) }}" style="margin: 0;">
                                                @csrf
                                                <button type="submit" class="btn-roti-outline" style="padding: 4px 10px; font-size: 12px; border-color: rgba(91, 117, 83, 0.3); color: var(--success);">
                                                    Aktifkan
                                                </button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route('admin.produk.destroy', $produk->id) }}" style="margin: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-roti-outline" style="padding: 4px 8px; font-size: 12px; border-color: rgba(174, 68, 57, 0.3); color: var(--danger);" onclick="return confirm('Hapus produk {{ $produk->nama }} secara permanen?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- kelola kategori -->
    <div class="modal fade" id="modalKelolaKategori" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header border-bottom pb-3">
                    <div>
                        <h5 class="modal-title fw-bold" style="font-size: 17px; color: var(--text);">Kelola Kategori Roti</h5>
                        <div class="small text-muted">Tambah, ubah, atau hapus kategori untuk mengelompokkan varian menu.</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">

                    <!-- Form Tambah Kategori Baru -->
                    <div class="p-3 mb-4 rounded-3" style="background: var(--bg); border: 1px solid var(--border);">
                        <div class="fw-bold mb-2" style="font-size: 13.5px; color: var(--text);">+ Tambah Kategori Baru</div>
                        <form method="POST" action="{{ route('admin.kategori.store') }}">
                            @csrf
                            <div class="row g-2 align-items-end">
                                <div class="col-md-7">
                                    <label class="form-label small" style="margin-bottom: 2px;">Nama Kategori <span class="text-danger">*</span></label>
                                    <input type="text" name="nama" class="form-control" placeholder="Contoh: Roti Sobek, Donat, Bolu" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small" style="margin-bottom: 2px;">Urutan Tampil</label>
                                    <input type="number" name="urutan_tampil" class="form-control" value="{{ ($kategoris->max('urutan_tampil') ?? 0) + 1 }}" min="1">
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn-roti w-100" style="padding: 8px 12px; font-size: 13px;">
                                        Simpan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Tabel Daftar Kategori -->
                    <div class="fw-bold mb-2" style="font-size: 13.5px; color: var(--text);">Daftar Kategori Saat Ini:</div>
                    <div class="table-responsive border rounded-3">
                        <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                            <thead style="background: var(--bg); font-size: 12px; text-transform: uppercase; color: var(--text-muted);">
                                <tr>
                                    <th style="width: 70px;">Urutan</th>
                                    <th>Nama Kategori</th>
                                    <th>Jumlah Produk</th>
                                    <th style="text-align: right; width: 140px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($kategoris as $item)
                                    <tr>
                                        <td class="fw-bold text-muted ps-3">{{ $item->urutan_tampil }}</td>
                                        <td class="fw-bold text-dark">{{ $item->nama }}</td>
                                        <td>
                                            @if ($item->produks_count > 0)
                                                <span class="badge bg-light text-dark border">
                                                    {{ $item->produks_count }} produk roti
                                                </span>
                                            @else
                                                <span class="badge bg-light text-muted border">
                                                    0 produk
                                                </span>
                                            @endif
                                        </td>
                                        <td style="text-align: right;" class="pe-3">
                                            <div class="d-inline-flex gap-1">
                                                <button type="button" 
                                                        class="btn-roti-outline" 
                                                        style="padding: 2px 8px; font-size: 11.5px;"
                                                        onclick="bukaModalEdit({{ $item->id }}, '{{ addslashes($item->nama) }}', {{ $item->urutan_tampil }})">
                                                    Edit
                                                </button>

                                                @if ($item->produks_count > 0)
                                                    <button type="button" 
                                                            class="btn-roti-outline" 
                                                            style="padding: 2px 8px; font-size: 11.5px; opacity: 0.4; cursor: not-allowed;" 
                                                            title="Kategori masih dipakai oleh {{ $item->produks_count }} produk">
                                                        Hapus
                                                    </button>
                                                @else
                                                    <form method="POST" action="{{ route('admin.kategori.destroy', $item->id) }}" style="margin: 0;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="btn-roti-outline" 
                                                                style="padding: 2px 8px; font-size: 11.5px; border-color: rgba(174, 68, 57, 0.3); color: var(--danger);"
                                                                onclick="return confirm('Hapus kategori {{ $item->nama }}?')">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-3 text-muted">Belum ada kategori yang dibuat.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- edit kategori -->
    <div class="modal fade" id="modalEditKategori" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0">
                <form id="formEditKategori" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-bottom pb-3">
                        <h5 class="modal-title fw-bold" style="font-size: 16px; color: var(--text);">Edit Kategori</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small">Nama Kategori <span class="text-danger">*</span></label>
                            <input type="text" id="edit-nama" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Urutan Tampil <span class="text-danger">*</span></label>
                            <input type="number" id="edit-urutan" name="urutan_tampil" class="form-control" min="1" required>
                            <div class="form-text">Urutan lebih kecil akan tampil lebih awal di menu website pelanggan.</div>
                        </div>
                    </div>
                    <div class="modal-footer border-top pt-3">
                        <button type="button" class="btn-roti-outline" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-roti">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function bukaModalEdit(id, nama, urutan) {
            document.getElementById('edit-nama').value = nama;
            document.getElementById('edit-urutan').value = urutan;
            document.getElementById('formEditKategori').action = '/admin/kategori/' + id;

            // Tutup modal kelola jika terbuka, buka modal edit
            const modalKelola = bootstrap.Modal.getInstance(document.getElementById('modalKelolaKategori'));
            if (modalKelola) modalKelola.hide();

            const modalEdit = new bootstrap.Modal(document.getElementById('modalEditKategori'));
            modalEdit.show();
        }
    </script>

@endsection