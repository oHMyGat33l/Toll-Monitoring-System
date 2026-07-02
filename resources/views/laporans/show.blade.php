@extends('layouts.appspv')

@section('title', 'Detail Laporan - Toll Monitoring System')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4">
        <div class="mb-6">
            <a href="{{ route('dashboard.supervisor') }}" class="flex items-center gap-2 text-blue-600 hover:text-blue-800 mb-4">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span class="font-medium">Kembali ke Dashboard</span>
            </a>
            <h1 class="text-3xl font-bold text-gray-900">Detail Laporan Kendaraan</h1>
        </div>

        <div class="bg-white rounded-xl shadow-md p-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-sm text-gray-600 mb-1">Tanggal</p>
                    <p class="font-semibold text-gray-900">
                        {{ \Carbon\Carbon::parse($laporan->tanggal)->format('d M Y') }}
                    </p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-sm text-gray-600 mb-1">Gerbang</p>
                    <p class="font-semibold text-gray-900">
                        {{ $laporan->gerbang->nama_gerbang ?? 'Gerbang Tidak Diketahui' }}
                    </p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-sm text-gray-600 mb-1">Shift</p>
                    <p class="font-semibold text-gray-900">
                        @if ($laporan->shift == '1' || strtolower($laporan->shift) == 'pagi')
                            Shift 1 (Pagi)
                        @elseif($laporan->shift == '2' || strtolower($laporan->shift) == 'siang')
                            Shift 2 (Siang)
                        @elseif($laporan->shift == '3' || strtolower($laporan->shift) == 'malam')
                            Shift 3 (Malam)
                        @else
                            {{ $laporan->shift }}
                        @endif
                    </p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-sm text-gray-600 mb-1">Dibuat Oleh</p>
                    <p class="font-semibold text-gray-900">{{ $laporan->user->nama ?? 'Supervisor' }}</p>
                </div>
            </div>

            <div class="mb-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Data per Golongan</h3>
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse">
                        <thead>
                            <tr class="bg-blue-600 text-white">
                                <th class="px-4 py-3 text-left font-semibold rounded-tl-lg">Golongan</th>
                                <th class="px-4 py-3 text-center font-semibold">Jumlah Masuk</th>
                                <th class="px-4 py-3 text-center font-semibold rounded-tr-lg">Jumlah Keluar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for ($i = 1; $i <= 5; $i++)
                                <tr class="border-b border-gray-200">
                                    <td class="px-4 py-3 font-medium text-gray-900">Golongan {{ $i }}</td>
                                    <td class="px-4 py-3 text-center text-blue-600 font-semibold">
                                        {{ number_format($laporan->{'gol' . $i . '_masuk'}) }}
                                    </td>
                                    <td class="px-4 py-3 text-center text-green-600 font-semibold">
                                        {{ number_format($laporan->{'gol' . $i . '_keluar'}) }}
                                    </td>
                                </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-blue-50 border-2 border-blue-300 rounded-lg p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Total Keseluruhan</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white rounded-lg p-4 shadow-sm">
                        <p class="text-sm text-gray-600 mb-1">Total Masuk</p>
                        <p class="text-2xl font-bold text-blue-600">{{ number_format($laporan->total_masuk) }}</p>
                    </div>
                    <div class="bg-white rounded-lg p-4 shadow-sm">
                        <p class="text-sm text-gray-600 mb-1">Total Keluar</p>
                        <p class="text-2xl font-bold text-green-600">{{ number_format($laporan->total_keluar) }}</p>
                    </div>
                    <div class="bg-white rounded-lg p-4 shadow-sm">
                        <p class="text-sm text-gray-600 mb-1">Total Keseluruhan</p>
                        <p class="text-2xl font-bold text-gray-900">{{ number_format($laporan->total_keseluruhan) }}</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-200 pt-4">
                <p class="text-sm text-gray-600">
                    <strong>Dibuat:</strong> {{ $laporan->created_at->format('d M Y H:i') }} |
                    <strong>Terakhir diupdate:</strong> {{ $laporan->updated_at->format('d M Y H:i') }}
                </p>
            </div>

            <div class="flex gap-3 mt-6">
                <a
                    href="{{ route('laporans.edit', $laporan->id) }}"
                    class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all"
                >
                    Edit Laporan
                </a>
                <a
                    href="{{ route('dashboard.supervisor') }}"
                    class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all"
                >
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection