<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanHarian extends Model
{
    protected $table = 'laporan_harian';

    protected $fillable = [
        'user_id',
        'gerbang_id',
        'tanggal',
        'shift',

        'gol1_masuk',
        'gol1_keluar',

        'gol2_masuk',
        'gol2_keluar',

        'gol3_masuk',
        'gol3_keluar',

        'gol4_masuk',
        'gol4_keluar',

        'gol5_masuk',
        'gol5_keluar',

        'total_masuk',
        'total_keluar',
        'total_keseluruhan'
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];
    

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function gerbang()
    {
        return $this->belongsTo(Gerbang::class, 'gerbang_id');
        // Sesuaikan 'gerbang_id' dengan nama kolom foreign key di tabel laporan Anda
    }
}