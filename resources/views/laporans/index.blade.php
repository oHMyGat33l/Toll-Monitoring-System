@extends('layouts.app')

@section('title', 'Data Laporan')
@section('page-title', 'Data Laporan')

@section('content')
{{-- Header Halaman --}}
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-3">
    <div>
        <h2 class="text-xl md:text-2xl font-bold text-gray-800">Data Laporan</h2>
        <p class="text-sm text-gray-500 mt-1">Daftar laporan kendaraan masuk dan keluar</p>
    </div>
    
    <div class="flex items-center gap-2 self-end sm:self-auto">
        {{-- Tombol Reset Cepat (Hanya muncul jika sedang ada filter yang aktif) --}}
        @if(request()->anyFilled(['tanggal_dari', 'tanggal_sampai', 'gerbang_id', 'shift']))
            <a href="{{ route('laporans.index') }}" class="text-xs text-red-600 hover:text-red-700 bg-red-50 px-3 py-2 rounded-lg border border-red-200 transition-colors shadow-sm">
                Clear Filter ✕
            </a>
        @endif
        
        {{-- Tombol Utama Pemicu Modal Filter --}}
        <button
            onclick="openModal('filterModal')"
            class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors shadow-sm"
        >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
            </svg>
            <span class="text-sm font-medium">Filter</span>
        </button>
    </div>
</div>

{{-- Tabel Data --}}
<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gerbang</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Shift</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Masuk</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Keluar</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Keseluruhan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User Input</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($laporans as $laporan)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ \Carbon\Carbon::parse($laporan->tanggal)->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ $laporan->gerbang->nama_gerbang ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                            {{ $laporan->shift }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ number_format($laporan->total_masuk) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ number_format($laporan->total_keluar) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                        {{ number_format($laporan->total_keseluruhan) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                        {{ $laporan->user->nama ?? '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <div class="flex gap-2">
                            <button
                                onclick="openDetailModal({{ $laporan->id }}, {{ json_encode($laporan) }})"
                                class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                title="Lihat Detail"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </button>
                            @if(auth()->user()->isManager())
                            <form action="{{ route('laporans.destroy', $laporan) }}" method="POST" onsubmit="return confirm('Yakin hapus laporan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors" title="Hapus">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                        Tidak ada data laporan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($laporans->hasPages())
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $laporans->links() }}
    </div>
    @endif
</div>

{{-- Detail Modal --}}
<div id="detailModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4 animate-fade-in">
    <div class="bg-white rounded-lg w-full max-w-2xl max-h-[90vh] overflow-y-auto shadow-xl">
        <div class="flex items-center justify-between p-6 border-b border-gray-200 sticky top-0 bg-white">
            <h3 class="text-lg font-semibold text-gray-800">
                Detail Laporan - <span id="detailGerbang"></span>
            </h3>
            <button onclick="closeModal('detailModal')" class="p-1 hover:bg-gray-100 rounded-lg">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-sm text-gray-500">Tanggal</p>
                    <p class="font-semibold text-gray-800" id="detailTanggal"></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Shift</p>
                    <p class="font-semibold text-gray-800" id="detailShift"></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">User Input</p>
                    <p class="font-semibold text-gray-800" id="detailUser"></p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Keseluruhan</p>
                    <p class="font-semibold text-gray-800" id="detailTotal"></p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                        <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                        Kendaraan Masuk (<span id="totalMasuk"></span>)
                    </h4>
                    <div class="space-y-2">
                        @for ($i = 1; $i <= 5; $i++)
                        <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                            <span class="text-sm font-medium text-gray-700">Golongan {{ $i }}</span>
                            <span class="font-semibold text-gray-900" id="masukGol{{ $i }}"></span>
                        </div>
                        @endfor
                    </div>
                </div>

                <div>
                    <h4 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                        <span class="w-3 h-3 bg-orange-500 rounded-full"></span>
                        Kendaraan Keluar (<span id="totalKeluar"></span>)
                    </h4>
                    <div class="space-y-2">
                        @for ($i = 1; $i <= 5; $i++)
                        <div class="flex justify-between items-center p-3 bg-orange-50 rounded-lg">
                            <span class="text-sm font-medium text-gray-700">Golongan {{ $i }}</span>
                            <span class="font-semibold text-gray-900" id="keluarGol{{ $i }}"></span>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Filter Modal --}}
<div id="filterModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4 animate-fade-in">
    <div class="bg-white rounded-xl w-full max-w-xl shadow-2xl overflow-hidden transform transition-all">
        <div class="flex items-center justify-between p-5 border-b border-gray-100">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                </svg>
                <h3 class="text-lg font-bold text-gray-800">Saring Data Laporan</h3>
            </div>
            <button onclick="closeModal('filterModal')" class="p-1.5 hover:bg-gray-100 text-gray-500 rounded-lg transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
        
        <form action="{{ route('laporans.index') }}" method="GET" class="p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-2">Tanggal Dari</label>
                    <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm transition-all bg-gray-50 focus:bg-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-2">Tanggal Sampai</label>
                    <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm transition-all bg-gray-50 focus:bg-white">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-2">Pilih Gerbang</label>
                    <select name="gerbang_id" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm transition-all bg-gray-50 focus:bg-white">
                        <option value="">Semua Gerbang</option>
                        @foreach($gerbangs as $gerbang)
                        <option value="{{ $gerbang->id }}" {{ request('gerbang_id') == $gerbang->id ? 'selected' : '' }}>{{ $gerbang->nama_gerbang }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-gray-600 mb-2">Pilih Shift</label>
                    <select name="shift" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none text-sm transition-all bg-gray-50 focus:bg-white">
                        <option value="">Semua Shift</option>
                        <option value="Pagi" {{ request('shift') == 'Pagi' ? 'selected' : '' }}>Pagi</option>
                        <option value="Siang" {{ request('shift') == 'Siang' ? 'selected' : '' }}>Siang</option>
                        <option value="Malam" {{ request('shift') == 'Malam' ? 'selected' : '' }}>Malam</option>
                    </select>
                </div>
            </div>
            
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <button type="button" onclick="closeModal('filterModal')" class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 shadow-sm transition-colors">
                    Terapkan Filter
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openModal(id) {
    const modal = document.getElementById(id);
    if(modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
}

function closeModal(id) {
    const modal = document.getElementById(id);
    if(modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}

function openDetailModal(id, laporan) {
    document.getElementById('detailGerbang').textContent = laporan.gerbang?.nama_gerbang || 'Tidak Diketahui';
    
    let tgl = 'Tidak Diketahui';
    if(laporan.tanggal) {
        tgl = new Date(laporan.tanggal).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
    }
    document.getElementById('detailTanggal').textContent = tgl;
    document.getElementById('detailShift').textContent = laporan.shift || '-';
    document.getElementById('detailUser').textContent = laporan.user?.nama || 'System';
    document.getElementById('detailTotal').textContent = (laporan.total_keseluruhan || 0).toLocaleString('id-ID');

    // PENYESUAIAN KEY VARIABEL MASUK (Disamakan dengan Controller)
    document.getElementById('totalMasuk').textContent = (laporan.total_masuk || 0).toLocaleString('id-ID');
    document.getElementById('masukGol1').textContent = (laporan.gol1_masuk || 0).toLocaleString('id-ID');
    document.getElementById('masukGol2').textContent = (laporan.gol2_masuk || 0).toLocaleString('id-ID');
    document.getElementById('masukGol3').textContent = (laporan.gol3_masuk || 0).toLocaleString('id-ID');
    document.getElementById('masukGol4').textContent = (laporan.gol4_masuk || 0).toLocaleString('id-ID');
    document.getElementById('masukGol5').textContent = (laporan.gol5_masuk || 0).toLocaleString('id-ID');

    // PENYESUAIAN KEY VARIABEL KELUAR (Disamakan dengan Controller)
    document.getElementById('totalKeluar').textContent = (laporan.total_keluar || 0).toLocaleString('id-ID');
    document.getElementById('keluarGol1').textContent = (laporan.gol1_keluar || 0).toLocaleString('id-ID');
    document.getElementById('keluarGol2').textContent = (laporan.gol2_keluar || 0).toLocaleString('id-ID');
    document.getElementById('keluarGol3').textContent = (laporan.gol3_keluar || 0).toLocaleString('id-ID');
    document.getElementById('keluarGol4').textContent = (laporan.gol4_keluar || 0).toLocaleString('id-ID');
    document.getElementById('keluarGol5').textContent = (laporan.gol5_keluar || 0).toLocaleString('id-ID');

    openModal('detailModal');
}
</script>
@endpush