<?php

namespace App\Http\Controllers;

use App\Models\LaporanHarian;
use App\Models\Gerbang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ActivityLogger;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // 1. Buat Query Dasar dengan Eager Loading Relasi
        $query = LaporanHarian::with(['user', 'gerbang']);

        // 2. Logika Filter Tanggal Dari
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        // 3. Logika Filter Tanggal Sampai
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        // 4. Logika Filter Gerbang
        if ($request->filled('gerbang_id')) {
            $query->where('gerbang_id', $request->gerbang_id);
        }

        // 5. Logika Filter Shift
        if ($request->filled('shift')) {
            $query->where('shift', $request->shift);
        }

        // 6. Ambil hasil data akhir dengan pagination
        $laporans = $query->latest()->paginate(10);
        $gerbangs = Gerbang::all();

        return view('laporans.index', compact('laporans', 'gerbangs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil semua data gerbang untuk dropdown form
        $gerbangs = Gerbang::all();

        // Ambil gerbang_id milik supervisor yang sedang login
        $userGerbangId = Auth::user()->gerbang_id;

        return view('laporans.create', compact('gerbangs', 'userGerbangId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'gerbang_id' => 'required',
            'tanggal' => 'required|date',
            'shift' => 'required|integer|in:1,2,3',

            'gol1_masuk' => 'required|integer|min:0',
            'gol2_masuk' => 'required|integer|min:0',
            'gol3_masuk' => 'required|integer|min:0',
            'gol4_masuk' => 'required|integer|min:0',
            'gol5_masuk' => 'required|integer|min:0',

            'gol1_keluar' => 'required|integer|min:0',
            'gol2_keluar' => 'required|integer|min:0',
            'gol3_keluar' => 'required|integer|min:0',
            'gol4_keluar' => 'required|integer|min:0',
            'gol5_keluar' => 'required|integer|min:0',


        ]);
        $isDuplicate = LaporanHarian::where('gerbang_id', $request->gerbang_id)
            ->where('tanggal', $request->tanggal)
            ->where('shift', $request->shift)
            ->exists();

        if ($isDuplicate) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['shift' => 'Laporan untuk gerbang dan shift ini sudah terisi pada tanggal tersebut.']);
        }

        $totalMasuk =
            $request->gol1_masuk +
            $request->gol2_masuk +
            $request->gol3_masuk +
            $request->gol4_masuk +
            $request->gol5_masuk;

        $totalKeluar =
            $request->gol1_keluar +
            $request->gol2_keluar +
            $request->gol3_keluar +
            $request->gol4_keluar +
            $request->gol5_keluar;

        LaporanHarian::create([
            'user_id' => Auth::id(),
            'gerbang_id' => $request->gerbang_id,
            'tanggal' => $request->tanggal,
            'shift' => $request->shift,

            'gol1_masuk' => $request->gol1_masuk,
            'gol2_masuk' => $request->gol2_masuk,
            'gol3_masuk' => $request->gol3_masuk,
            'gol4_masuk' => $request->gol4_masuk,
            'gol5_masuk' => $request->gol5_masuk,

            'gol1_keluar' => $request->gol1_keluar,
            'gol2_keluar' => $request->gol2_keluar,
            'gol3_keluar' => $request->gol3_keluar,
            'gol4_keluar' => $request->gol4_keluar,
            'gol5_keluar' => $request->gol5_keluar,

            'total_masuk' => $totalMasuk,
            'total_keluar' => $totalKeluar,
            'total_keseluruhan' => $totalMasuk + $totalKeluar,
        ]);

        $gerbang = Gerbang::find($request->gerbang_id);

        ActivityLogger::log(
            'Menambahkan laporan kendaraan Gerbang ' .
            $gerbang->nama_gerbang .
            ' Shift ' .
            $request->shift
        );

        // Jika yang menambah data adalah supervisor, kembalikan ke dashboard supervisor
        if (Auth::user()->role === 'supervisor') {
            return redirect()
                ->route('dashboard.supervisor')
                ->with('success', 'Laporan berhasil disimpan.');
        }

        return redirect()
            ->route('laporans.index')
            ->with('success', 'Laporan berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $laporan = LaporanHarian::findOrFail($id);
        // Pastikan view 'laporans.show' hanya berisi konten modalnya saja (tanpa @extends('layouts.appspv'))
        return view('laporans.show', compact('laporan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $laporan = LaporanHarian::findOrFail($id);
        $gerbangs = Gerbang::all();

        if (request()->ajax()) {
            return view('laporans.edit-modal', compact('laporan', 'gerbangs'));
        }
        return view('laporans.edit', compact('laporan', 'gerbangs'));
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, string $id)
    {
        $laporan = LaporanHarian::findOrFail($id);

        $request->validate([
            'gerbang_id' => 'required',
            'tanggal' => 'required|date',
            'shift' => 'required|integer|in:1,2,3',

            'gol1_masuk' => 'required|integer|min:0',
            'gol2_masuk' => 'required|integer|min:0',
            'gol3_masuk' => 'required|integer|min:0',
            'gol4_masuk' => 'required|integer|min:0',
            'gol5_masuk' => 'required|integer|min:0',

            'gol1_keluar' => 'required|integer|min:0',
            'gol2_keluar' => 'required|integer|min:0',
            'gol3_keluar' => 'required|integer|min:0',
            'gol4_keluar' => 'required|integer|min:0',
            'gol5_keluar' => 'required|integer|min:0',
        ]);

        // Cek duplikat, tapi kecualikan ID laporan yang sedang diubah saat ini ($id)
        $isDuplicate = LaporanHarian::where('gerbang_id', $request->gerbang_id)
            ->where('tanggal', $request->tanggal)
            ->where('shift', $request->shift)
            ->where('id', '!=', $id)
            ->exists();

        if ($isDuplicate) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['shift' => 'Laporan untuk gerbang dan shift ini sudah terisi pada tanggal tersebut.']);
        }

        $totalMasuk =
            $request->gol1_masuk +
            $request->gol2_masuk +
            $request->gol3_masuk +
            $request->gol4_masuk +
            $request->gol5_masuk;

        $totalKeluar =
            $request->gol1_keluar +
            $request->gol2_keluar +
            $request->gol3_keluar +
            $request->gol4_keluar +
            $request->gol5_keluar;

        $laporan->update([
            'gerbang_id' => $request->gerbang_id,
            'tanggal' => $request->tanggal,
            'shift' => $request->shift,

            'gol1_masuk' => $request->gol1_masuk,
            'gol2_masuk' => $request->gol2_masuk,
            'gol3_masuk' => $request->gol3_masuk,
            'gol4_masuk' => $request->gol4_masuk,
            'gol5_masuk' => $request->gol5_masuk,

            'gol1_keluar' => $request->gol1_keluar,
            'gol2_keluar' => $request->gol2_keluar,
            'gol3_keluar' => $request->gol3_keluar,
            'gol4_keluar' => $request->gol4_keluar,
            'gol5_keluar' => $request->gol5_keluar,

            'total_masuk' => $totalMasuk,
            'total_keluar' => $totalKeluar,
            'total_keseluruhan' => $totalMasuk + $totalKeluar,
        ]);

        ActivityLogger::log(
            'Mengubah laporan kendaraan Gerbang ' .
            $laporan->gerbang->nama_gerbang .
            ' Shift ' .
            $laporan->shift
        );

        if (Auth::user()->role === 'supervisor') {
            return redirect()
                ->route('dashboard.supervisor')
                ->with('success', 'Laporan berhasil diperbarui.');
        }

        return redirect()
            ->route('laporans.index')
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource.
     */
    public function destroy(string $id)
    {
        $laporan = LaporanHarian::findOrFail($id);
        $namaGerbang = $laporan->gerbang->nama_gerbang;
        $shift = $laporan->shift;

        $laporan->delete();

        ActivityLogger::log(
            'Menghapus laporan kendaraan Gerbang ' .
            $namaGerbang .
            ' Shift ' .
            $shift
        );

        if (Auth::user()->role === 'supervisor') {
            return redirect()
                ->route('dashboard.supervisor')
                ->with('success', 'Laporan berhasil dihapus.');
        }

        return redirect()
            ->route('laporans.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }
}