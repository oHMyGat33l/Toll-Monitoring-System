<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gerbang extends Model
{
    // KUNCI UTAMA: Beritahu Laravel kalau nama tabelnya 'gerbang' (bukan gerbangs)
    protected $table = 'gerbang';

    protected $fillable = [
        'nama_gerbang',
        'lokasi'
    ];

    public function laporanHarian()
    {
        return $this->hasMany(LaporanHarian::class, 'gerbang_id');
    }
}