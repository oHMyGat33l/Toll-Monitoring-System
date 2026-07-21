<?php

namespace App\Http\Controllers;

use App\Models\LaporanHarian;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Pastikan library DomPDF sudah terinstall

class ExportController extends Controller
{
    public function index()
    {
        return view('export.index');
    }

    public function download(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'tanggal_dari' => 'required|date',
            'tanggal_sampai' => 'required|date|after_or_equal:tanggal_dari',
            'format' => 'required|in:excel,pdf'
        ], [
            'tanggal_dari.required' => 'Tanggal dari wajib diisi.',
            'tanggal_sampai.required' => 'Tanggal sampai wajib diisi.',
            'tanggal_sampai.after_or_equal' => 'Tanggal sampai tidak boleh kurang dari tanggal dari.',
            'format.required' => 'Format export wajib dipilih.'
        ]);

        // 2. Query data sesuai rentang tanggal
        $laporans = LaporanHarian::with(['user', 'gerbang'])
            ->whereBetween('tanggal', [
                $request->tanggal_dari,
                $request->tanggal_sampai
            ])
            ->orderBy('tanggal', 'asc')
            ->get();

        // 3. TAMBAHAN: Cek jika data kosong, batalkan export & kirim pesan error
        if ($laporans->isEmpty()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Export gagal! Tidak ada data laporan pada rentang tanggal yang dipilih.');
        }

        // 4. FORMAT EXCEL (CSV)
        if ($request->format == 'excel') {

            $filename = 'laporan_kendaraan_' . $request->tanggal_dari . '_sd_' . $request->tanggal_sampai . '.csv';

            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=$filename",
                'Pragma' => 'no-cache',
                'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
                'Expires' => '0'
            ];

            $callback = function () use ($laporans) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM UTF-8

                fputcsv($file, [
                    'Tanggal',
                    'Gerbang',
                    'Shift',
                    'Gol 1 Masuk',
                    'Gol 2 Masuk',
                    'Gol 3 Masuk',
                    'Gol 4 Masuk',
                    'Gol 5 Masuk',
                    'Gol 1 Keluar',
                    'Gol 2 Keluar',
                    'Gol 3 Keluar',
                    'Gol 4 Keluar',
                    'Gol 5 Keluar',
                    'Total Masuk',
                    'Total Keluar',
                    'Total Keseluruhan'
                ]);

                foreach ($laporans as $laporan) {
                    fputcsv($file, [
                        date('Y-m-d', strtotime($laporan->tanggal)),
                        $laporan->gerbang->nama_gerbang ?? 'N/A',
                        $laporan->shift,
                        $laporan->gol1_masuk,
                        $laporan->gol2_masuk,
                        $laporan->gol3_masuk,
                        $laporan->gol4_masuk,
                        $laporan->gol5_masuk,
                        $laporan->gol1_keluar,
                        $laporan->gol2_keluar,
                        $laporan->gol3_keluar,
                        $laporan->gol4_keluar,
                        $laporan->gol5_keluar,
                        $laporan->total_masuk,
                        $laporan->total_keluar,
                        $laporan->total_keseluruhan
                    ]);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        // 5. FORMAT PDF
        if ($request->format == 'pdf') {
            $pdfFilename = 'laporan_kendaraan_' . $request->tanggal_dari . '_sd_' . $request->tanggal_sampai . '.pdf';

            // Render view blade ke dalam format PDF
            $pdf = Pdf::loadView('export.pdf', compact('laporans'))
                ->setPaper('a4', 'landscape'); // Set landscape agar tabel golongan muat lebar

            // Memicu browser untuk langsung download file pdf
            return $pdf->download($pdfFilename);
        }

        return redirect()->back()->with('error', 'Format tidak dikenali');
    }
}