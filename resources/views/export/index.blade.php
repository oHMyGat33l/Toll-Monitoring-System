@extends('layouts.app')

@section('title', 'Export Data')
@section('page-title', 'Export Data')

@section('content')
<div class="mb-6">
    <h2 class="text-xl md:text-2xl font-bold text-gray-800">Export Data</h2>
    <p class="text-sm text-gray-500 mt-1">Export laporan kendaraan ke file</p>
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 md:p-8">
    <div class="max-w-2xl mx-auto">
        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-800 mb-2">
                Pilih Rentang Tanggal
            </h3>
            <p class="text-sm text-gray-500">
                Tentukan periode data yang ingin di-export
            </p>
        </div>

        <form action="{{ route('export.download') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Mulai
                    </label>
                    <input
                        type="date"
                        name="tanggal_dari"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none"
                    >
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Tanggal Akhir
                    </label>
                    <input
                        type="date"
                        name="tanggal_sampai"
                        required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none"
                    >
                </div>
            </div>

            <div class="border-t border-gray-200 pt-6">
                <h4 class="font-semibold text-gray-800 mb-4">Pilih Format Export</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <button
                        type="submit"
                        name="format"
                        value="excel"
                        class="flex items-center justify-center gap-3 p-4 border-2 border-gray-300 rounded-lg hover:border-blue-600 hover:bg-blue-50 transition-colors group"
                    >
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-200 transition-colors">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div class="text-left">
                            <p class="font-semibold text-gray-800">Excel</p>
                            <p class="text-xs text-gray-500">Format .xlsx</p>
                        </div>
                    </button>

                    <button
                        type="submit"
                        name="format"
                        value="pdf"
                        class="flex items-center justify-center gap-3 p-4 border-2 border-gray-300 rounded-lg hover:border-blue-600 hover:bg-blue-50 transition-colors group"
                    >
                        <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center group-hover:bg-red-200 transition-colors">
                            <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                        </div>
                        <div class="text-left">
                            <p class="font-semibold text-gray-800">PDF</p>
                            <p class="text-xs text-gray-500">Format .pdf</p>
                        </div>
                    </button>
                </div>
            </div>
        </form>

        <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <p class="text-sm text-blue-800">
                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="font-semibold">Info:</span> Data yang di-export adalah laporan kendaraan dalam rentang tanggal yang dipilih.
            </p>
        </div>
    </div>
</div>
@endsection
