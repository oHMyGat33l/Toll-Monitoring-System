@extends('layouts.appspv')

@section('title', 'Tambah Laporan - Toll Monitoring System')

@push('styles')
<!-- Tom Select CSS -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
@endpush

@section('content')
    <div class="min-h-screen bg-gray-50 py-8">
        <div class="max-w-4xl mx-auto px-4">
            <div class="mb-6">
                <a href="{{ route('dashboard.supervisor') }}"
                    class="flex items-center gap-2 text-blue-600 hover:text-blue-800 mb-4">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span class="font-medium">Kembali ke Dashboard</span>
                </a>
                <h1 class="text-3xl font-bold text-gray-900">Tambah Laporan Kendaraan</h1>
            </div>

            <div class="bg-white rounded-xl shadow-md p-8">
                <form method="POST" action="{{ route('laporans.store') }}">
                    @csrf

                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                            <strong>Gagal menyimpan data!</strong> Periksa kembali inputan Anda:
                            <ul class="list-disc list-inside mt-2 text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Gerbang Tol <span class="text-red-600">*</span>
                            </label>
                            <select name="gerbang_id" id="select-gerbang" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none">
                                <option value="">Pilih Gerbang</option>
                                @foreach ($gerbangs as $gerbang)
                                    <option value="{{ $gerbang->id }}"
                                        {{ old('gerbang_id', $userGerbangId ?? '') == $gerbang->id ? 'selected' : '' }}>
                                        {{ $gerbang->nama_gerbang }}
                                    </option>
                                @endforeach
                            </select>
                            @error('gerbang_id')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Shift <span class="text-red-600">*</span>
                            </label>
                            <select name="shift" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none">
                                <option value="">Pilih Shift</option>
                                <option value="1" {{ old('shift') == '1' ? 'selected' : '' }}>Shift 1</option>
                                <option value="2" {{ old('shift') == '2' ? 'selected' : '' }}>Shift 2</option>
                                <option value="3" {{ old('shift') == '3' ? 'selected' : '' }}>Shift 3</option>
                            </select>
                            @error('shift')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Tanggal <span class="text-red-600">*</span>
                            </label>
                            <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none" />
                            @error('tanggal')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Data Kendaraan per Golongan</h3>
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
                                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                                            <td class="px-4 py-3 font-medium text-gray-900">Golongan {{ $i }}
                                            </td>
                                            <td class="px-4 py-3">
                                                <input type="number" id="gol{{ $i }}_masuk"
                                                    name="gol{{ $i }}_masuk"
                                                    value="{{ old('gol' . $i . '_masuk') }}" min="0" required
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none" />
                                            </td>
                                            <td class="px-4 py-3">
                                                <input type="number" id="gol{{ $i }}_keluar"
                                                    name="gol{{ $i }}_keluar"
                                                    value="{{ old('gol' . $i . '_keluar') }}" min="0" required
                                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none" />
                                            </td>
                                        </tr>
                                    @endfor
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                        <p class="text-sm text-blue-800">
                            <strong>Catatan:</strong> Total akan dihitung otomatis oleh sistem setelah data disimpan.
                        </p>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit"
                            class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all">
                            Simpan Laporan
                        </button>
                        <a href="{{ route('dashboard.supervisor') }}"
                            class="px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-semibold rounded-lg shadow-md hover:shadow-lg transition-all">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<!-- Tom Select JS -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Inisialisasi Tom Select agar dropdown gerbang bisa diketik & dicari
        new TomSelect("#select-gerbang", {
            create: false,
            sortField: {
                field: "text",
                direction: "asc"
            },
            placeholder: "Pilih gerbang"
        });

        // Mencegah Double Click / Double Submission pada Form
        const form = document.querySelector('form');
        if (form) {
            form.addEventListener('submit', function() {
                const btn = this.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.innerText = 'Menyimpan...';
                    btn.classList.add('opacity-50', 'cursor-not-allowed');
                }
            });
        }
    });
</script>
@endpush