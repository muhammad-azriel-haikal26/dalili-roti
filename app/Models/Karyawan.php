<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Karyawan extends Authenticatable
{
    protected $fillable = [
        'nama', 'username', 'password', 'role', 'aktif',
    ];

    protected $hidden = ['password'];

    public function shifts()
    {
        return $this->hasMany(Shift::class);
    }

    public function transaksis()
    {
       return $this->hasMany(Transaksi::class);
    }
}
