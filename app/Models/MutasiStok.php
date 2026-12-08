<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MutasiStok extends Model
{
    protected $fillable = [
        'produk_id', 'tanggal_operasional', 'waktu', 'tipe', 'qty',
        'karyawan_id', 'shift_id', 'transaksi_id', 
        'pesanan_online_id',
        'opname_id', 'keterangan',
    ];

    protected $casts = [
        'tanggal_operasional' => 'date',
        'waktu' => 'datetime',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    // ini untuk relasi ke pesanan online
    public function pesananOnline()
    {
        return $this->belongsTo(PesananOnline::class);
    }
}