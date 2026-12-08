<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KasTransaksi extends Model
{
    protected $table = 'kas_transaksis';

    protected $fillable = [
        'tanggal', 'tipe', 'sumber','kategori', 'keterangan',
        'nama_barang', 'satuan', 'qty', 'jumlah',
        'bukti_url', 'karyawan_id', 'shift_id',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'qty' => 'decimal:2',
        'jumlah' => 'decimal:2',
    ];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }

    public function shift()
    {
    return $this->belongsTo(Shift::class);
    }
}
