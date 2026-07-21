@extends('layouts.app')

@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas')

@section('content')
{{-- Header Halaman --}}
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-3">
    <div>
        <h2 class="text-xl md:text-2xl font-bold text-gray-800">Log Aktivitas</h2>
        <p class="text-sm text-gray-500 mt-1">Riwayat aktivitas pengguna sistem</p>
    </div>
</div>

{{-- Panel Instant Live Search & Filter (Client-Side) --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">
    <form id="filterForm" onsubmit="return false;" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
        
        <!-- Input Pencarian (4/12) -->
        <div class="md:col-span-4">
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Pencarian</label>
            <div class="relative">
                <input type="text" id="searchInput" placeholder="Cari log, user, deskripsi..." autocomplete="off"
                    class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-300 rounded-lg text-sm text-gray-800 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition-all">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Filter Tanggal (3/12) -->
        <div class="md:col-span-3">
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Filter Tanggal</label>
            <input type="date" id="filterTanggal"
                class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition-all">
        </div>

        <!-- Filter Aktivitas (3/12) -->
        <div class="md:col-span-3">
            <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Filter Aktivitas</label>
            <select id="filterAktivitas"
                class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded-lg text-sm text-gray-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:bg-white transition-all">
                <option value="">Semua Aktivitas</option>
                <option value="CREATE">CREATE</option>
                <option value="UPDATE">UPDATE</option>
                <option value="DELETE">DELETE</option>
                <option value="LOGIN">LOGIN</option>
            </select>
        </div>

        <!-- Tombol Reset Filter (2/12) -->
        <div class="md:col-span-2">
            <button type="button" id="btnReset"
                class="w-full inline-flex items-center justify-center gap-1.5 px-4 py-2 bg-gray-100 border border-gray-300 text-gray-700 text-sm font-semibold rounded-lg hover:bg-gray-200 active:bg-gray-300 transition-colors focus:outline-none focus:ring-2 focus:ring-gray-400">
                Reset Filter
            </button>
        </div>

    </form>
</div>

{{-- Ringkasan Stat --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-gradient-to-br from-green-50 to-white border border-green-200 rounded-xl p-4 shadow-sm hover:shadow transition-all duration-200 flex items-center justify-between">
        <div>
            <p class="text-xs text-green-600 font-bold tracking-wider mb-1">CREATE</p>
            <p class="text-2xl md:text-3xl font-extrabold text-green-950">{{ $totalCreate }}</p>
        </div>
        <div class="p-2 bg-green-100/50 rounded-lg text-green-600 hidden sm:block">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
        </div>
    </div>

    <div class="bg-gradient-to-br from-yellow-50 to-white border border-yellow-200 rounded-xl p-4 shadow-sm hover:shadow transition-all duration-200 flex items-center justify-between">
        <div>
            <p class="text-xs text-yellow-600 font-bold tracking-wider mb-1">UPDATE</p>
            <p class="text-2xl md:text-3xl font-extrabold text-yellow-950">{{ $totalUpdate }}</p>
        </div>
        <div class="p-2 bg-yellow-100/50 rounded-lg text-yellow-600 hidden sm:block">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 1121.212 12H19"></path></svg>
        </div>
    </div>

    <div class="bg-gradient-to-br from-red-50 to-white border border-red-200 rounded-xl p-4 shadow-sm hover:shadow transition-all duration-200 flex items-center justify-between">
        <div>
            <p class="text-xs text-red-600 font-bold tracking-wider mb-1">DELETE</p>
            <p class="text-2xl md:text-3xl font-extrabold text-red-950">{{ $totalDelete }}</p>
        </div>
        <div class="p-2 bg-red-100/50 rounded-lg text-red-600 hidden sm:block">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
        </div>
    </div>

    <div class="bg-gradient-to-br from-purple-50 to-white border border-purple-200 rounded-xl p-4 shadow-sm hover:shadow transition-all duration-200 flex items-center justify-between">
        <div>
            <p class="text-xs text-purple-600 font-bold tracking-wider mb-1">LOGIN</p>
            <p class="text-2xl md:text-3xl font-extrabold text-purple-950">{{ $totalLogin }}</p>
        </div>
        <div class="p-2 bg-purple-100/50 rounded-lg text-purple-600 hidden sm:block">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
        </div>
    </div>
</div>

{{-- Tabel Data --}}
<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-4 md:p-6 border-b border-gray-200">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                </path>
            </svg>
            <h3 class="text-base md:text-lg font-semibold text-gray-800">
                Riwayat Aktivitas ({{ $logs->count() }})
            </h3>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aktivitas</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                </tr>
            </thead>
            <tbody id="logTableBody" class="bg-white divide-y divide-gray-200">
                @forelse($logs as $log)
                    @php
                        // Prioritaskan created_at, jika tidak ada baru gunakan waktu
                        $waktuRaw = $log->created_at ?? ($log->waktu ?? null);
                        $waktuFormatted = $waktuRaw ? \Carbon\Carbon::parse($waktuRaw)->format('d M Y H:i') : '-';
                        $waktuDateAttr = $waktuRaw ? \Carbon\Carbon::parse($waktuRaw)->format('Y-m-d') : '';

                        // Format User & Aktivitas
                        $namaUser = $log->user->nama ?? ($log->user->name ?? 'System');
                        $actText = strtoupper($log->aktivitas ?? '');

                        $badgeColors = [
                            'CREATE' => 'bg-green-100 text-green-800',
                            'INSERT' => 'bg-green-100 text-green-800',
                            'UPDATE' => 'bg-yellow-100 text-yellow-800',
                            'DELETE' => 'bg-red-100 text-red-800',
                            'LOGIN'  => 'bg-purple-100 text-purple-800',
                        ];
                    @endphp

                    <tr class="log-row hover:bg-gray-50/70 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                            {{ $loop->iteration }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 cell-waktu" data-waktu="{{ $waktuDateAttr }}">
                            {{ $waktuFormatted }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 cell-user">
                            {{ $namaUser }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm cell-aktivitas">
                            <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $badgeColors[$actText] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ $actText }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 cell-deskripsi">
                            {{ $log->deskripsi ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                            Tidak ada log aktivitas
                        </td>
                    </tr>
                @endforelse
                
                {{-- Row jika hasil filter / live search kosong --}}
                <tr id="noResultsRow" class="hidden">
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                        Tidak ada log aktivitas yang sesuai dengan filter/pencarian.
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const filterTanggal = document.getElementById('filterTanggal');
    const filterAktivitas = document.getElementById('filterAktivitas');
    const btnReset = document.getElementById('btnReset');
    const tableBody = document.getElementById('logTableBody');
    const rows = tableBody ? tableBody.querySelectorAll('tr.log-row') : [];
    const noResultsRow = document.getElementById('noResultsRow');

    // Live instant filter engine
    function applyFilters() {
        const searchValue = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const aktivitasValue = filterAktivitas ? filterAktivitas.value.toLowerCase().trim() : '';
        const rawDateValue = filterTanggal ? filterTanggal.value : ''; // Format YYYY-MM-DD

        let visibleCount = 0;

        rows.forEach(row => {
            const dateAttr = row.querySelector('.cell-waktu')?.dataset.waktu || '';
            const dateText = row.querySelector('.cell-waktu')?.textContent.trim() || '';
            const aktivitasText = row.querySelector('.cell-aktivitas')?.textContent.trim().toLowerCase() || '';
            const fullRowText = row.textContent.toLowerCase();

            // Evaluasi kondisi filter
            const matchSearch = !searchValue || fullRowText.includes(searchValue);
            const matchDate = !rawDateValue || dateAttr === rawDateValue || dateText.toLowerCase().includes(rawDateValue.toLowerCase());
            
            // Evaluasi filter jenis aktivitas (CREATE , UPDATE, DELETE, LOGIN)
            let matchAktivitas = !aktivitasValue;
            if (aktivitasValue) {
                const actTarget = aktivitasValue.toLowerCase();
                if (actTarget === 'create' || actTarget === 'insert') {
                    matchAktivitas = aktivitasText.includes('create') || aktivitasText.includes('insert');
                } else {
                    matchAktivitas = aktivitasText.includes(actTarget);
                }
            }

            if (matchSearch && matchDate && matchAktivitas) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Tampilkan pesan kosong jika tidak ada data yang cocok
        if (noResultsRow) {
            noResultsRow.classList.toggle('hidden', visibleCount > 0 || rows.length === 0);
        }
    }

    // Event listener langsung saat user mengetik / memilih opsi filter
    if (searchInput) searchInput.addEventListener('input', applyFilters);
    if (filterTanggal) filterTanggal.addEventListener('change', applyFilters);
    if (filterAktivitas) filterAktivitas.addEventListener('change', applyFilters);

    // Tombol Reset Filter
    if (btnReset) {
        btnReset.addEventListener('click', function() {
            if (searchInput) searchInput.value = '';
            if (filterTanggal) filterTanggal.value = '';
            if (filterAktivitas) filterAktivitas.value = '';
            applyFilters();
        });
    }
});
</script>
@endpush