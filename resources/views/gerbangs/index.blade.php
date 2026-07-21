@extends('layouts.app')

@section('title', 'Data Gerbang')
@section('page-title', 'Data Gerbang')

@section('content')
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-3">
    <div>
        <h2 class="text-xl md:text-2xl font-bold text-gray-800">Data Gerbang</h2>
        <p class="text-sm text-gray-500 mt-1">Kelola data gerbang tol</p>
    </div>
    @if(auth()->user()->isManager())
    <button onclick="openModal('createModal')" class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Tambah Gerbang
    </button>
    @endif
</div>

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <!-- Header Tabel + Input Search -->
    <div class="p-4 md:p-6 border-b border-gray-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <h3 class="text-base md:text-lg font-semibold text-gray-800">Daftar Gerbang</h3>
        
        <!-- Input Pencarian -->
        <div class="relative w-full sm:w-64">
            <input type="text" id="searchInput" placeholder="Cari nama gerbang, lokasi..."
                class="w-full pl-9 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 outline-none transition-all">
            <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Gerbang</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lokasi</th>
                    @if(auth()->user()->isManager())
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody id="gerbangsTableBody" class="bg-white divide-y divide-gray-200">
                @foreach($gerbangs as $gerbang)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $loop->iteration }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $gerbang->nama_gerbang }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $gerbang->lokasi }}</td>
                    @if(auth()->user()->isManager())
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <button onclick="openEditModal({{ $gerbang->id }}, '{{ $gerbang->nama_gerbang }}', '{{ $gerbang->lokasi }}')" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>
                            <form action="{{ route('gerbangs.destroy', $gerbang) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 text-red-600 hover:bg-red-50 rounded-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                    @endif
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Create Modal -->
<div id="createModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg w-full max-w-md">
        <div class="flex items-center justify-between p-6 border-b">
            <h3 class="text-lg font-semibold">Tambah Gerbang</h3>
            <button onclick="closeModal('createModal')" class="p-1 hover:bg-gray-100 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        </div>
        <form action="{{ route('gerbangs.store') }}" method="POST" class="p-6">
            @csrf
            <div class="space-y-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Nama Gerbang</label><input type="text" name="nama_gerbang" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 outline-none" placeholder=""></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Lokasi</label><input type="text" name="lokasi" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 outline-none" placeholder=""></div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeModal('createModal')" class="flex-1 px-4 py-2 border rounded-lg hover:bg-gray-50">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg w-full max-w-md">
        <div class="flex items-center justify-between p-6 border-b">
            <h3 class="text-lg font-semibold">Edit Gerbang</h3>
            <button onclick="closeModal('editModal')" class="p-1 hover:bg-gray-100 rounded-lg"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
        </div>
        <form id="editForm" method="POST" class="p-6">
            @csrf
            @method('PUT')
            <div class="space-y-4">
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Nama Gerbang</label><input type="text" name="nama_gerbang" id="editNama" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 outline-none"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Lokasi</label><input type="text" name="lokasi" id="editLokasi" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-600 outline-none"></div>
            </div>
            <div class="flex gap-3 mt-6">
                <button type="button" onclick="closeModal('editModal')" class="flex-1 px-4 py-2 border rounded-lg hover:bg-gray-50">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
function closeModal(id) { document.getElementById(id).classList.add('hidden'); }
function openEditModal(id, nama_gerbang, lokasi) {
    document.getElementById('editForm').action = `/gerbangs/${id}`;
    document.getElementById('editNama').value = nama_gerbang;
    document.getElementById('editLokasi').value = lokasi;
    openModal('editModal');
}

// Script Live Search Table Gerbang
const searchInput = document.getElementById('searchInput');
const gerbangsTableBody = document.getElementById('gerbangsTableBody');

if (searchInput && gerbangsTableBody) {
    searchInput.addEventListener('input', function() {
        const keyword = this.value.toLowerCase().trim();
        const rows = gerbangsTableBody.querySelectorAll('tr');

        rows.forEach(row => {
            const nama = row.cells[1]?.textContent.toLowerCase() || '';
            const lokasi = row.cells[2]?.textContent.toLowerCase() || '';

            if (nama.includes(keyword) || lokasi.includes(keyword)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
}

// Script Tambahan untuk Mencegah Double Submit pada Tombol Simpan/Update Gerbang
document.querySelectorAll('#createModal form, #editForm').forEach(form => {
    form.addEventListener('submit', function() {
        const btn = this.querySelector('button[type="submit"]');
        if (btn) {
            btn.disabled = true;
            btn.classList.add('opacity-50', 'cursor-not-allowed');
            
            const currentText = btn.innerText.trim();
            if (currentText === 'Simpan') {
                btn.innerText = 'Menyimpan...';
            } else if (currentText === 'Update') {
                btn.innerText = 'Mengupdate...';
            }
        }
    });
});
</script>
@endpush