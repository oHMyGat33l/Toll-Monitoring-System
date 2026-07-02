@extends('layouts.app')

@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas')

@section('content')
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-6 gap-3">
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-gray-800">Log Aktivitas</h2>
            <p class="text-sm text-gray-500 mt-1">Riwayat aktivitas pengguna sistem</p>
        </div>
        
        <div class="flex gap-2">
            <button onclick="openModal('filterModal')"
                class="flex items-center gap-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors shadow-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                    </path>
                </svg>
                Filter
            </button>
            
            <button type="button" id="btnResetFilter"
                class="flex items-center bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition-colors shadow-sm font-medium">
                Reset
            </button>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-gradient-to-br from-green-50 to-white border border-green-200 rounded-xl p-4 shadow-sm hover:shadow transition-all duration-200 flex items-center justify-between">
            <div>
                <p class="text-xs text-green-600 font-bold tracking-wider mb-1">CREATE / INSERT</p>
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

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-4 md:p-6 border-b border-gray-200">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                    </path>
                </svg>
                <h3 class="text-base md:text-lg font-semibold text-gray-800">
                    Riwayat Aktivitas ({{ $logs->total() }})
                </h3>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Waktu</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aktivitas</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($logs as $log)
                        <tr class="hover:bg-gray-50/70 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $log->waktu->format('d M Y H:i') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ $log->user->nama ?? 'System' }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @php
                                    $badgeColors = [
                                        'CREATE' => 'bg-green-100 text-green-800',
                                        'INSERT' => 'bg-green-100 text-green-800',
                                        'UPDATE' => 'bg-yellow-100 text-yellow-800',
                                        'DELETE' => 'bg-red-100 text-red-800',
                                        'LOGIN'  => 'bg-purple-100 text-purple-800',
                                    ];
                                    $actText = strtoupper($log->aktivitas);
                                @endphp
                                <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $badgeColors[$actText] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ $actText }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $log->deskripsi }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                Tidak ada log aktivitas
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

    <div id="filterModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-xl w-full max-w-3xl shadow-xl overflow-hidden transform transition-all">
            <div class="flex items-center justify-between p-5 border-b border-gray-100 bg-gray-50/50">
                <div class="flex items-center gap-2 text-gray-800">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>
                    </svg>
                    <h3 class="text-lg font-bold">Filter Log Aktivitas</h3>
                </div>
                <button onclick="closeModal('filterModal')" class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            
            <form action="{{ route('logs.index') }}" method="GET" class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Tanggal Dari</label>
                        <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 outline-none text-sm transition-all text-gray-700">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Tanggal Sampai</label>
                        <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 outline-none text-sm transition-all text-gray-700">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Jenis Aktivitas</label>
                        <select name="aktivitas"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 outline-none text-sm transition-all text-gray-700 bg-white">
                            <option value="">Semua Aktivitas</option>
                            <option value="CREATE" {{ request('aktivitas') == 'CREATE' ? 'selected' : '' }}>CREATE / INSERT</option>
                            <option value="UPDATE" {{ request('aktivitas') == 'UPDATE' ? 'selected' : '' }}>UPDATE</option>
                            <option value="DELETE" {{ request('aktivitas') == 'DELETE' ? 'selected' : '' }}>DELETE</option>
                            <option value="LOGIN" {{ request('aktivitas') == 'LOGIN' ? 'selected' : '' }}>LOGIN</option>
                        </select>
                    </div>  
                </div>
                
                <div class="flex items-center justify-end gap-3 mt-8 pt-4 border-t border-gray-100">
                    <button type="button" onclick="closeModal('filterModal')"
                        class="px-5 py-2 text-sm font-medium text-gray-600 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-5 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors shadow-sm shadow-blue-500/10">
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
            document.getElementById(id).classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }

        // --- Logika Reset Filter Melalui Halaman URL Utama ---
        document.getElementById('btnResetFilter').addEventListener('click', function() {
            window.location.href = "{{ route('logs.index') }}";
        });
    </script>
@endpush