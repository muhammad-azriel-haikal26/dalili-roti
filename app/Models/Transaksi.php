<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'no_struk', 'shift_id', 'karyawan_id', 'waktu', 'tanggal_operasional',
        'total', 'uang_diterima', 'kembalian', 'metode_bayar', 'status_bayar', 'referensi_bayar',
        'waktu_konfirmasi', 'status', 'dibatalkan_oleh', 'alasan_pembatalan',
    ];

    protected $casts = [
        'waktu' => 'datetime',
        'tanggal_operasional' => 'date',
        'waktu_konfirmasi' => 'datetime',
        'total' => 'decimal:2',
        'uang_diterima' => 'decimal:2',
        'kembalian' => 'decimal:2',
    ];

    public function shift()
    {
        return $this->belongsTo(Shift::class);
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    
    public function dibatalkanOleh()
    {
        return $this->belongsTo(Karyawan::class, 'dibatalkan_oleh');
    }

    public function detail()
    {
        return $this->hasMany(TransaksiDetail::class);
    }
}