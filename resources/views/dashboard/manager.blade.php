@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    <div class="bg-white p-4 rounded-lg shadow-sm border border-gray-200 mb-6">
        <form action="{{ route('dashboard.manager') }}" method="GET" class="flex flex-col md:flex-row md:items-end gap-4">
            <div class="flex-1">
                <label class="block text-xs font-semibold text-gray-600 mb-1 uppercase">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}"
                    class="w-full bg-gray-50 border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex-1">
                <label class="block text-xs font-semibold text-gray-600 mb-1 uppercase">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}"
                    class="w-full bg-gray-50 border border-gray-300 rounded-md px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <button type="submit"
                    class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-medium text-sm px-5 py-2 rounded-md transition-colors shadow-sm">
                    Filter Data
                </button>
            </div>
            @if ($tanggalMulai != date('Y-m-d') || $tanggalSelesai != date('Y-m-d'))
                <div>
                    <a href="{{ route('dashboard.manager') }}"
                        class="w-full md:w-auto block text-center bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm px-4 py-2 rounded-md transition-colors">
                        Reset
                    </a>
                </div>
            @endif
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:gap-6 mb-4 md:mb-6">
        <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-2">Total Kendaraan</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ number_format($stats['total_keseluruhan']) }}</h3>
                    <p class="text-sm mt-2 {{ $stats['tren_keseluruhan']['warna'] }}">
                        {{ $stats['tren_keseluruhan']['teks'] }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-2">Total Kendaraan Masuk</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ number_format($stats['total_masuk']) }}</h3>
                    <p class="text-sm mt-2 {{ $stats['tren_masuk']['warna'] }}">
                        {{ $stats['tren_masuk']['teks'] }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg p-6 shadow-sm border border-gray-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-2">Total Kendaraan Keluar</p>
                    <h3 class="text-3xl font-bold text-gray-800">{{ number_format($stats['total_keluar']) }}</h3>
                    <p class="text-sm mt-2 {{ $stats['tren_keluar']['warna'] }}">
                        {{ $stats['tren_keluar']['teks'] }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6 mb-4 md:mb-6">
        <div class="bg-white rounded-lg p-4 md:p-6 shadow-sm border border-gray-200">
            <h3 class="text-base md:text-lg font-semibold text-gray-800 mb-4">Kendaraan per Golongan</h3>
            <div class="h-80"><canvas id="vehicleClassChart"></canvas></div>
        </div>
        <div class="bg-white rounded-lg p-4 md:p-6 shadow-sm border border-gray-200">
            <h3 class="text-base md:text-lg font-semibold text-gray-800 mb-4">Tren Kendaraan Mingguan</h3>
            <div class="h-80"><canvas id="trendChart"></canvas></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 md:gap-6 mb-4 md:mb-6">
        <div class="lg:col-span-2 bg-white rounded-lg p-4 md:p-6 shadow-sm border border-gray-200">
            <h3 class="text-base md:text-lg font-semibold text-gray-800 mb-4">Jumlah Kendaraan per Gerbang</h3>
            <div class="h-80"><canvas id="gerbangChart"></canvas></div>
        </div>
        <div class="bg-white rounded-lg p-4 md:p-6 shadow-sm border border-gray-200 flex flex-col justify-between">
            <div>
                <h3 class="text-base md:text-lg font-semibold text-gray-800 mb-2">Beban Distribusi Gerbang</h3>
                <p class="text-xs text-gray-500 mb-4">Persentase kontribusi volume lalu lintas dari total kendaraan
                    terpilih.</p>
                <div class="space-y-3 overflow-y-auto max-h-60 pr-1">
                    @forelse($analisisBeban as $beban)
                        <div>
                            <div class="flex justify-between text-sm mb-1">
                                <span class="font-medium text-gray-700">{{ $beban['nama'] }}</span>
                                <span class="text-gray-600 font-semibold">{{ $beban['persentase'] }}%</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $beban['persentase'] }}%"></div>
                            </div>
                            <span class="text-[11px] text-gray-400">{{ number_format($beban['total']) }} kendaraan</span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400 text-center py-8">Tidak ada data untuk dianalisis.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <div class="px-4 py-4 md:px-6 bg-gray-50 border-b border-gray-200 flex justify-between items-center">
        <div>
            <h3 class="text-base font-semibold text-gray-800">5 Aktivitas Laporan Terbaru</h3>
            <p class="text-xs text-gray-500 mt-0.5">Data masuk khusus hari ini</p>
        </div>
        <span class="text-xs bg-blue-100 text-blue-800 font-medium px-2.5 py-0.5 rounded-full animate-pulse">Realtime Log</span>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-600">
            <thead class="text-xs text-gray-700 uppercase bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3">Tanggal Laporan</th>
                    <th class="px-6 py-3">Nama Gerbang</th>
                    <th class="px-6 py-3 text-center">Shift</th>
                    <th class="px-6 py-3 text-right">Total Masuk</th>
                    <th class="px-6 py-3 text-right">Total Keluar</th>
                    <th class="px-6 py-3 text-right font-bold text-gray-900">Grand Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($laporanTerbaru as $lap)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($lap->tanggal)->translatedFormat('d M Y') }}
                            <span class="text-xs text-gray-400 block">{{ $lap->created_at->format('H:i') }} WIB</span>
                        </td>
                        <td class="px-6 py-4">{{ $lap->gerbang->nama_gerbang ?? 'Gerbang ' . $lap->gerbang_id }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="px-2 py-1 text-xs font-semibold rounded bg-purple-50 text-purple-700 border border-purple-200">
                                {{ $lap->shift }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right text-green-600 font-medium">
                            {{ number_format($lap->total_masuk) }}
                        </td>
                        <td class="px-6 py-4 text-right text-amber-600 font-medium">
                            {{ number_format($lap->total_keluar) }}
                        </td>
                        <td class="px-6 py-4 text-right font-bold text-blue-600">
                            {{ number_format($lap->total_keseluruhan) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <svg class="w-8 h-8 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            Belum ada aktivitas data laporan yang masuk hari ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    @php
        $chartGolongan = $golongan ?? [0, 0, 0, 0, 0];
        $chartGolonganMasuk = $golongan_masuk ?? [0, 0, 0, 0, 0];
        $chartGolonganKeluar = $golongan_keluar ?? [0, 0, 0, 0, 0];
        $chartTrend = $trend ?? [0, 0, 0, 0, 0, 0, 0];
        $chartGerbangLabels = $gerbangLabels ?? [];
        $chartGerbangData = $gerbangData ?? [];
    @endphp

    <script>
        // 1. VEHICLE CLASS CHART
        const vehicleClassCtx = document.getElementById('vehicleClassChart').getContext('2d');
        new Chart(vehicleClassCtx, {
            type: 'bar',
            data: {
                labels: ['Golongan 1', 'Golongan 2', 'Golongan 3', 'Golongan 4', 'Golongan 5'],
                datasets: [{
                        label: 'Total Kendaraan',
                        data: @json($chartGolongan),
                        backgroundColor: '#2563EB'
                    },
                    {
                        label: 'Masuk',
                        data: @json($chartGolonganMasuk),
                        backgroundColor: '#10B981'
                    },
                    {
                        label: 'Keluar',
                        data: @json($chartGolonganKeluar),
                        backgroundColor: '#F59E0B'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // 2. TREND CHART
        const trendCtx = document.getElementById('trendChart').getContext('2d');
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                datasets: [{
                    label: 'Tren Kendaraan',
                    data: @json($chartTrend),
                    borderColor: '#2563EB',
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // 3. GERBANG CHART
        const gerbangCtx = document.getElementById('gerbangChart').getContext('2d');
        new Chart(gerbangCtx, {
            type: 'bar',
            data: {
                labels: @json($chartGerbangLabels),
                datasets: [{
                    label: 'Kendaraan',
                    data: @json($chartGerbangData),
                    backgroundColor: '#2563EB'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endpush
