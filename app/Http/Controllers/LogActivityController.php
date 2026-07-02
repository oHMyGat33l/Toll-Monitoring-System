<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LogActivity;

class LogActivityController extends Controller
{
    public function index(Request $request)
    {
        // 1. Hitung total statistik secara independen dari seluruh database
        $totalCreate = LogActivity::where('aktivitas', 'like', '%Menambahkan%')->count();
        $totalUpdate = LogActivity::where('aktivitas', 'like', '%mengubah%')->count();
        $totalDelete = LogActivity::where('aktivitas', 'like', '%menghapus%')->count();
        $totalLogin = LogActivity::where(function ($q) {
            $q->whereRaw('LOWER(aktivitas) LIKE ?', ['%login%'])
                ->orWhereRaw('LOWER(aktivitas) LIKE ?', ['%sign%'])
                ->orWhereRaw('LOWER(aktivitas) LIKE ?', ['%auth%']);
        })->count();

        // 2. Mulai query dasar untuk data tabel
        $query = LogActivity::with('user');

        // 3. Filter berdasarkan "Tanggal Dari"
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('created_at', '>=', $request->tanggal_dari);
        }

        // 4. Filter berdasarkan "Tanggal Sampai"
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('created_at', '<=', $request->tanggal_sampai);
        }

        // 5. Filter berdasarkan "Jenis Aktivitas"
        if ($request->filled('aktivitas')) {
            $aktivitas = strtolower($request->aktivitas);

            if ($aktivitas === 'create') {
                $query->whereRaw('LOWER(aktivitas) = ? OR LOWER(aktivitas) = ?', ['create', 'insert']);
            } elseif ($aktivitas === 'login') {
                $query->where(function ($q) {
                    $q->whereRaw('LOWER(aktivitas) LIKE ?', ['%login%'])
                        ->orWhereRaw('LOWER(aktivitas) LIKE ?', ['%sign%'])
                        ->orWhereRaw('LOWER(aktivitas) LIKE ?', ['%auth%']);
                });
            } else {
                $query->whereRaw('LOWER(aktivitas) = ?', [$aktivitas]);
            }
        }

        // 6. FIX: Filter berdasarkan "Pencarian Teks" (Deskripsi atau Nama User)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                // Cari di kolom deskripsi log terlebih dahulu
                $q->where('deskripsi', 'like', '%' . $search . '%')
                    // Cari di relasi tabel user (mencoba kolom 'nama' ATAU 'name')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('nama', 'like', '%' . $search . '%')
                            ->orWhere('name', 'like', '%' . $search . '%');
                    });
            });
        }

        // 7. Ambil dengan pagination (15 data per halaman) & kunci parameter filter di URL
        $logs = $query->latest('created_at')->paginate(15)->appends($request->query());

        // 8. Kirim semua data ke view
        return view('logs.index', compact('logs', 'totalCreate', 'totalUpdate', 'totalDelete', 'totalLogin'));
    }
}