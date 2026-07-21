<?php

namespace App\Http\Controllers;

use App\Models\LaporanHarian;
use App\Models\Gerbang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function manager(Request $request)
    {
        // 1. LOGIKA FILTER TANGGAL (Default: Hari Ini jika filter kosong)
        $tanggalMulai = $request->input('tanggal_mulai', Carbon::today()->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', Carbon::today()->toDateString());

        // Cari tanggal kemarin untuk perbandingan tren card
        $mulai = Carbon::parse($tanggalMulai);
        $selesai = Carbon::parse($tanggalSelesai);

        // Lama rentang hari
        $jumlahHari = $mulai->diffInDays($selesai) + 1;

        // Periode sebelumnya
        $kemarinMulai = $mulai->copy()->subDays($jumlahHari)->toDateString();
        $kemarinSelesai = $selesai->copy()->subDays($jumlahHari)->toDateString();

        // Query data periode terpilih
        $totalKeseluruhanHariIni = LaporanHarian::whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])->sum('total_keseluruhan') ?? 0;
        $totalMasukHariIni = LaporanHarian::whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])->sum('total_masuk') ?? 0;
        $totalKeluarHariIni = LaporanHarian::whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])->sum('total_keluar') ?? 0;

        // Query data periode sebelumnya (untuk tren dinamis)
        $totalKeseluruhanKemarin = LaporanHarian::whereBetween('tanggal', [$kemarinMulai, $kemarinSelesai])->sum('total_keseluruhan') ?? 0;
        $totalMasukKemarin = LaporanHarian::whereBetween('tanggal', [$kemarinMulai, $kemarinSelesai])->sum('total_masuk') ?? 0;
        $totalKeluarKemarin = LaporanHarian::whereBetween('tanggal', [$kemarinMulai, $kemarinSelesai])->sum('total_keluar') ?? 0;

        // Helper hitung tren persentase
        $hitungTren = function ($sekarang, $sebelumnya) {
            if ($sebelumnya == 0) {
                return $sekarang > 0
                    ? ['teks' => '+100% dari periode lalu', 'warna' => 'text-green-600']
                    : ['teks' => 'Stabil', 'warna' => 'text-gray-500'];
            }
            $selisih = (($sekarang - $sebelumnya) / $sebelumnya) * 100;
            $formatAngka = number_format(abs($selisih), 0);

            if ($selisih > 0) {
                return ['teks' => '+' . $formatAngka . '% dari periode lalu', 'warna' => 'text-green-600'];
            } elseif ($selisih < 0) {
                return ['teks' => '-' . $formatAngka . '% dari periode lalu', 'warna' => 'text-red-600'];
            } else {
                return ['teks' => 'Stabil dari periode lalu', 'warna' => 'text-gray-500'];
            }
        };

        $stats = [
            'total_keseluruhan' => $totalKeseluruhanHariIni,
            'total_masuk' => $totalMasukHariIni,
            'total_keluar' => $totalKeluarHariIni,
            'tren_keseluruhan' => $hitungTren($totalKeseluruhanHariIni, $totalKeseluruhanKemarin),
            'tren_masuk' => $hitungTren($totalMasukHariIni, $totalMasukKemarin),
            'tren_keluar' => $hitungTren($totalKeluarHariIni, $totalKeluarKemarin),
        ];

        // 2. DATA GOLONGAN (Sesuai Filter)
        $dataGolongan = LaporanHarian::whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
            ->selectRaw('
                SUM(gol1_masuk + gol1_keluar) as g1, SUM(gol2_masuk + gol2_keluar) as g2,
                SUM(gol3_masuk + gol3_keluar) as g3, SUM(gol4_masuk + gol4_keluar) as g4,
                SUM(gol5_masuk + gol5_keluar) as g5,
                SUM(gol1_masuk) as g1_in, SUM(gol1_keluar) as g1_out,
                SUM(gol2_masuk) as g2_in, SUM(gol2_keluar) as g2_out,
                SUM(gol3_masuk) as g3_in, SUM(gol3_keluar) as g3_out,
                SUM(gol4_masuk) as g4_in, SUM(gol4_keluar) as g4_out,
                SUM(gol5_masuk) as g5_in, SUM(gol5_keluar) as g5_out
            ')->first();

        $golongan = [
            (int) ($dataGolongan->g1 ?? 0),
            (int) ($dataGolongan->g2 ?? 0),
            (int) ($dataGolongan->g3 ?? 0),
            (int) ($dataGolongan->g4 ?? 0),
            (int) ($dataGolongan->g5 ?? 0)
        ];

        $golongan_masuk = [
            (int) ($dataGolongan->g1_in ?? 0),
            (int) ($dataGolongan->g2_in ?? 0),
            (int) ($dataGolongan->g3_in ?? 0),
            (int) ($dataGolongan->g4_in ?? 0),
            (int) ($dataGolongan->g5_in ?? 0)
        ];

        $golongan_keluar = [
            (int) ($dataGolongan->g1_out ?? 0),
            (int) ($dataGolongan->g2_out ?? 0),
            (int) ($dataGolongan->g3_out ?? 0),
            (int) ($dataGolongan->g4_out ?? 0),
            (int) ($dataGolongan->g5_out ?? 0)
        ];

        // 3. TREN MINGGUAN
        $startOfWeek = Carbon::now()->startOfWeek()->toDateString();
        $endOfWeek = Carbon::now()->endOfWeek()->toDateString();
        $dataTrendDB = LaporanHarian::whereBetween('tanggal', [$startOfWeek, $endOfWeek])
            ->selectRaw('WEEKDAY(tanggal) as hari_index, SUM(total_keseluruhan) as total')
            ->groupBy('hari_index')
            ->pluck('total', 'hari_index')->toArray();

        $trend = [];
        for ($i = 0; $i < 7; $i++) {
            $trend[] = (int) ($dataTrendDB[$i] ?? 0);
        }

        // 4. DATA GERBANG & PERSENTASE BEBAN UTILISASI
        $dataGerbang = LaporanHarian::with('gerbang')
            ->whereBetween('tanggal', [$tanggalMulai, $tanggalSelesai])
            ->selectRaw('gerbang_id, SUM(total_keseluruhan) as total')
            ->groupBy('gerbang_id')
            ->get();

        $gerbangLabels = [];
        $gerbangData = [];
        $analisisBeban = [];

        if ($totalKeseluruhanHariIni > 0) {
            foreach ($dataGerbang as $item) {
                $nama = $item->gerbang ? $item->gerbang->nama_gerbang : 'Gerbang ' . $item->gerbang_id;
                $persentase = ($item->total / $totalKeseluruhanHariIni) * 100;

                $gerbangLabels[] = $nama;
                $gerbangData[] = (int) $item->total;
                $analisisBeban[] = [
                    'nama' => $nama,
                    'total' => $item->total,
                    'persentase' => number_format($persentase, 1)
                ];
            }
            usort($analisisBeban, fn($a, $b) => $b['total'] <=> $a['total']);
        }

        // 5. AMBIL 5 LAPORAN TERBARU
        $laporanTerbaru = LaporanHarian::with(['gerbang'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.manager', compact(
            'stats',
            'golongan',
            'golongan_masuk',
            'golongan_keluar',
            'trend',
            'gerbangLabels',
            'gerbangData',
            'analisisBeban',
            'laporanTerbaru',
            'tanggalMulai',
            'tanggalSelesai'
        ));
    }

public function supervisor(Request $request)
    {
        // 1. Query dasar berdasarkan user_id supervisor yang login
        $query = LaporanHarian::where('user_id', Auth::id())->with('gerbang');

        // Ambil daftar gerbang untuk dropdown filter
        $gerbangs = Gerbang::orderBy('nama_gerbang', 'asc')->get();

        // ---- [1] FITUR PENCARIAN (SEARCH / LIVE SEARCH) ----
        if ($request->filled('search')) {
            $searchTerm = trim($request->search);

            $query->where(function ($q) use ($searchTerm) {
                // Cari berdasarkan Nama Gerbang
                $q->whereHas('gerbang', function ($qGerbang) use ($searchTerm) {
                    $qGerbang->where('nama_gerbang', 'LIKE', '%' . $searchTerm . '%');
                })
                // Atau cari berdasarkan kolom shift
                ->orWhere('shift', 'LIKE', '%' . $searchTerm . '%');
            });
        }

        // ---- [2] FILTER TANGGAL ----
        if ($request->filled('filter_tanggal')) {
            $query->whereDate('tanggal', $request->filter_tanggal);
        }

        // ---- [3] FILTER GERBANG TOL ----
        if ($request->filled('filter_gerbang')) {
            $filterGerbang = trim($request->filter_gerbang);
            $query->whereHas('gerbang', function ($q) use ($filterGerbang) {
                $q->where('nama_gerbang', $filterGerbang);
            });
        }

        // ---- [4] FILTER SHIFT (Mode Sapu Jagat) ----
        if ($request->filled('filter_shift')) {
            $shiftInput = trim($request->filter_shift);

            $pilihanAngka = $shiftInput;
            $pilihanTeksLengkap = 'Shift ' . $shiftInput;
            $pilihanNamaTeks = '';

            if ($shiftInput == '1') {
                $pilihanNamaTeks = 'pagi';
            } elseif ($shiftInput == '2') {
                $pilihanNamaTeks = 'siang';
            } elseif ($shiftInput == '3') {
                $pilihanNamaTeks = 'malam';
            }

            $query->where(function ($q) use ($pilihanAngka, $pilihanTeksLengkap, $pilihanNamaTeks) {
                $q->where('shift', $pilihanAngka)
                    ->orWhere('shift', 'LIKE', '%' . $pilihanTeksLengkap . '%')
                    ->orWhere('shift', 'LIKE', '%' . $pilihanNamaTeks . '%');
            });
        }

        // 2. Ambil data hasil query filter
        $laporans = $query->orderBy('tanggal', 'desc')
            ->orderBy('shift', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        // 3. Hitung Statistik Hari Ini
        $totalHariIni = LaporanHarian::where('user_id', Auth::id())
            ->whereDate('tanggal', Carbon::today()->toDateString())
            ->sum('total_keseluruhan') ?? 0;

        $stats = [
            'total_keseluruhan' => $totalHariIni,
            'total_laporan_hari_ini' => $laporans->count()
        ];

        return view('dashboard.supervisor', compact('laporans', 'stats', 'gerbangs'));
    }
}