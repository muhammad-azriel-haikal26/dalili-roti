<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $fillable = ['nama', 'urutan_tampil'];

    public function produks()
    {
        return $this->hasMany(Produk::class);
    }
}
