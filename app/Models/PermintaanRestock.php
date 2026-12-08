<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanRestock extends Model
{
    protected $fillable = [
        'produk_id', 'tanggal_operasional', 'stok_saat_notif',
        'status', 'waktu_notif', 'diproses_oleh', 'waktu_selesai',
    ];

    protected $casts = [
        'tanggal_operasional' => 'date',
        'waktu_notif' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function diprosesOleh()
    {
        return $this->belongsTo(Karyawan::class, 'diproses_oleh');
    }
}

