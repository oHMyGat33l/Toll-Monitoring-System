<?php

namespace App\Helpers;

use App\Models\LogActivity;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    // Tambahkan ?string atau berikan nilai default null
    public static function log(string $aktivitas, ?string $deskripsi = null)
    {
        LogActivity::create([
            'user_id' => Auth::id(),
            'aktivitas' => $aktivitas,
            // Jika deskripsi null, gunakan aktivitas sebagai cadangan
            'deskripsi' => $deskripsi
        ]);
    }
}