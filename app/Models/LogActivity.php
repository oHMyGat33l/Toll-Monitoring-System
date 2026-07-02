<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogActivity extends Model
{
    protected $table = 'log_activity';

    protected $fillable = [
        'user_id',
        'aktivitas',
        'deskripsi'
    ];

    /**
     * AMBIL JENIS AKTIVITAS (Contoh output: "DELETE")
     * Mengambil kata pertama saja dari kolom aktivitas untuk dijadikan badge pendek
     */
    public function getAktivitasAttribute($value)
    {
        // Mengambil kata pertama sebelum spasi (misal "Menghapus" atau "Menambahkan")
        $kataPertama = strtoupper(explode(' ', $value)[0]);

        // Opsional: Jika Anda ingin mengubah bahasa Indonesia ke standar badge Anda
        $kamus = [
            'MENAMBAHKAN' => 'CREATE',
            'MENGUBAH' => 'UPDATE',
            'MENGHAPUS' => 'DELETE',
            'MASUK' => 'LOGIN'
        ];

        return $kamus[$kataPertama] ?? $kataPertama;
    }

    /**
     * AMBIL DESKRIPSI LENGKAP (Contoh output: "Menghapus laporan kendaraan...")
     * Tetap menampilkan kalimat asli secara utuh di kolom deskripsi
     */
    public function getDeskripsiAttribute()
    {
        return $this->getRawOriginal('aktivitas');
    }

    /**
     * ALIAS WAKTU
     */
    public function getWaktuAttribute()
    {
        return $this->created_at;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}