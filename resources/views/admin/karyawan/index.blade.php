@extends('layouts.admin')

@section('judul', 'Pegawai & Kasir')

@section('konten')

    <!-- Header Halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div class="konten-header mb-0">
            <h1>Pegawai & Kasir</h1>
            <div class="subjudul">Kelola akun pengguna, peran, dan hak akses sistem Roti Dalili.</div>
        </div>
        <a href="{{ route('admin.karyawan.create') }}" class="btn-roti">
            + Tambah Karyawan
        </a>
    </div>

    <!-- Alert Notifikasi -->
    @if (session('sukses'))
        <div class="kartu" style="padding: 12px 16px; border-left: 4px solid var(--success); margin-bottom: 20px;">
            <div style="color: var(--success); font-weight: 600;">
                {{ session('sukses') }}
            </div>
        </div>
    @endif

    <!-- Tabel Daftar Karyawan -->
    <div class="kartu">
        <div style="overflow-x: auto;">
            <table class="tabel-admin">
                <thead>
                    <tr>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Peran (Role)</th>
                        <th>Status Akun</th>
                        <th style="text-align: right; width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($karyawans as $k)
                        <tr style="{{ !$k->aktif ? 'opacity: 0.6;' : '' }}">
                            <td>
                                <div style="font-weight: 600;">{{ $k->nama }}</div>
                            </td>
                            <td style="color: var(--text-muted); font-size: 13px;">
                                {{ $k->username }}
                            </td>
                            <td>
                                <span style="font-size: 12px; font-weight: 600; padding: 2px 8px; border-radius: 4px; background: {{ $k->role === 'admin' ? 'rgba(181, 101, 46, 0.15)' : 'var(--bg)' }}; color: {{ $k->role === 'admin' ? 'var(--accent-dark)' : 'var(--text)' }}; text-transform: capitalize;">
                                    {{ $k->role }}
                                </span>
                            </td>
                            <td>
                                @if ($k->aktif)
                                    <span class="status status-aman">Aktif</span>
                                @else
                                    <span class="status status-habis">Nonaktif</span>
                                @endif
                            </td>
                            <td style="text-align: right;">
                                <div class="d-inline-flex gap-1 align-items-center">
                                    <a href="{{ route('admin.karyawan.edit', $k->id) }}" class="btn-roti-outline" style="padding: 4px 10px; font-size: 12px;">
                                        Edit
                                    </a>

                                    @if ($k->id !== Auth::id())
                                        @if ($k->aktif)
                                            <form method="POST" action="{{ route('admin.karyawan.nonaktifkan', $k->id) }}" style="margin: 0;">
                                                @csrf
                                                <button type="submit" class="btn-roti-outline" style="padding: 4px 10px; font-size: 12px; border-color: rgba(174, 68, 57, 0.3); color: var(--danger);" onclick="return confirm('Nonaktifkan akun karyawan ini?')">
                                                    Nonaktifkan
                                                </button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.karyawan.aktifkan', $k->id) }}" style="margin: 0;">
                                                @csrf
                                                <button type="submit" class="btn-roti-outline" style="padding: 4px 10px; font-size: 12px; border-color: rgba(91, 117, 83, 0.3); color: var(--success);">
                                                    Aktifkan
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <span style="font-size: 11.5px; color: var(--text-muted); padding-left: 6px;">(Akun Anda)</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection