<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananOnline extends Model
{
    protected $fillable = [
        'kode_pesanan',
        'pelanggan_id',
        'jenis_pengambilan',
        'metode_bayar',
        'status',
        'status_bayar',
        'subtotal',
        'ongkir',
        'total',
        'alamat_pengiriman',
        'referensi_bayar',
        'diproses_oleh',
        'shift_id',
        'waktu_diproses',
        'waktu_selesai',
        'dibatalkan_oleh',
        'alasan_pembatalan',
        'status_sebelum_void',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'ongkir' => 'decimal:2',
        'total' => 'decimal:2',
        'waktu_diproses' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function details()
    {
        return $this->hasMany(PesananOnlineDetail::class);
    }

    public function diprosesOleh()
    {
        return $this->belongsTo(Karyawan::class, 'diproses_oleh');
    }

    public function dibatalkanOleh()
    {
        return $this->belongsTo(Karyawan::class, 'dibatalkan_oleh');
    }

    public function mutasiStoks()
    {
        return $this->hasMany(MutasiStok::class);
    }

        public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function getIsRefundSelesaiAttribute(): bool
    {
        return str_contains($this->alasan_pembatalan ?? '', '[REFUND_SELESAI');
    }

    public function getKeteranganRefundAttribute(): ?string
    {
        if (!$this->is_refund_selesai) {
            return null;
        }

        if (preg_match('/\[REFUND_SELESAI:\s*(.+?)\]/', $this->alasan_pembatalan ?? '', $matches)) {
            return trim($matches[1]);
        }

        return 'Dana telah berhasil dikembalikan oleh Admin toko.';
    }

    public function getAlasanBersihAttribute(): string
    {
        $alasan = $this->alasan_pembatalan ?? '';
        $alasan = preg_replace('/\s*\|\s*\[REFUND_SELESAI:.+?\]/', '', $alasan);
        $alasan = preg_replace('/\[REFUND_SELESAI:.+?\]/', '', $alasan);
        return trim($alasan);
    }
}