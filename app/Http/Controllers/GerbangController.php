<?php

namespace App\Http\Controllers;

use App\Models\Gerbang;
use App\Helpers\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class GerbangController extends Controller
{
    public function index()
    {
        $gerbangs = Gerbang::latest()->get();
        return view('gerbangs.index', compact('gerbangs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_gerbang' => 'required|max:100|unique:gerbang,nama_gerbang',
            'lokasi' => 'required|max:255',
        ]);

        $gerbang = Gerbang::create($validated);

        // Deskripsi lebih formal dan terstruktur
        ActivityLogger::log("Menambahkan gerbang baru : {$gerbang->nama_gerbang} di lokasi {$gerbang->lokasi}");
        

        return back()->with('success', 'Gerbang berhasil ditambahkan.');
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $gerbang = Gerbang::findOrFail($id);
        $validated = $request->validate([
            'nama_gerbang' => 'required|max:100|unique:gerbang,nama_gerbang,' . $gerbang->id,
            'lokasi' => 'required|max:255',
        ]);

        $gerbang->update($validated);

        // Menampilkan perubahan dengan jelas
        ActivityLogger::log("Mengubah data gerbang : {$gerbang->nama_gerbang}");

        return back()->with('success', 'Gerbang berhasil diperbarui.');
    }

        public function destroy(string $id): RedirectResponse
    {
        $gerbang = Gerbang::findOrFail($id);

        // Simpan nama sebelum dihapus
        $nama = $gerbang->nama_gerbang;
        $gerbang->delete();

        // Deskripsi penghapusan yang jelas
        ActivityLogger::log("Menghapus data gerbang : {$nama} dari sistem");

        return back()->with('success', 'Gerbang berhasil dihapus.');
    }
}