<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpnameDetail extends Model
{
    protected $fillable = ['opname_id', 'produk_id', 'stok_sistem', 'stok_fisik', 'selisih'];

    public function opname()
    {
        return $this->belongsTo(Opname::class);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}
