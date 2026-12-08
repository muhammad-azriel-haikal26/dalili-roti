<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PesananOnlineDetail extends Model
{
    protected $fillable = [
        'pesanan_online_id',
        'produk_id',
        'nama_produk',
        'harga_satuan',
        'qty',
        'subtotal',
    ];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    public function pesananOnline()
    {
        return $this->belongsTo(PesananOnline::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}