@extends('layouts.appspv')

@section('title', 'Dashboard - Toll Monitoring System')

@section('content')
    <div class="min-h-screen bg-gray-50">
        <nav class="bg-white shadow-md border-b border-gray-200">
            <div class="max-w-full px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <img src="{{ asset('images/jmto.png') }}" alt="Jasa Marga Logo" class="w-12 h-12 object-contain" />
                        <div>
                            <h1 class="text-xl font-bold text-gray-900">Toll Monitoring System</h1>
                            <p class="text-sm text-gray-600">Supervisor Dashboard</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-6">
                        <div class="relative">
                            <button onclick="toggleUserDropdown()"
                                class="flex items-center gap-2 focus:outline-none hover:opacity-80 transition-opacity">
                                <div class="text-right flex flex-col">
                                    <span
                                        class="text-sm font-semibold text-gray-900 leading-tight">{{ Auth::user()->nama }}</span>
                                    <span class="text-xs text-gray-500 mt-0.5">{{ ucfirst(Auth::user()->role) }} ▼</span>
                                </div>
                            </button>

                            <div id="userDropdown"
                                class="hidden absolute right-0 mt-3 w-52 bg-white rounded-lg shadow-xl border border-gray-100 py-1 z-50">
                                <button onclick="openPasswordModal()"
                                    class="w-full text-left px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-100 flex items-center gap-2 transition-colors">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                    <span>Ganti Password</span>
                                </button>
                                <div class="border-t border-gray-100"></div>
                                <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                                    @csrf
                                    @if ($errors->any())
                                        <div
                                            class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg text-sm mb-4">
                                            <ul class="list-disc list-inside">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                    <button type="submit"
                                        class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2 transition-colors">
                                        <svg class="w-4 h-4 text-red-500" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        <span class="font-medium">Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <div id="passwordModal"
            class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-xl shadow-2xl border border-gray-100 w-full max-w-md p-6 relative m-4">
                <div class="flex items-center justify-between border-b pb-3 mb-4">
                    <h3 class="text-lg font-bold text-gray-900">Ganti Password</h3>
                    <button onclick="closePasswordModal()"
                        class="text-gray-400 hover:text-gray-600 focus:outline-none">✕</button>
                </div>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg text-sm mb-4">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('change-password') }}" class="space-y-4">
                    @csrf
                    <div class="relative">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password Lama</label>
                        <input type="password" name="old_password" id="old_password"
                            class="w-full px-3 py-2 border rounded-lg pr-10" required>
                        <button type="button" onclick="togglePassword('old_password')"
                            class="absolute right-3 top-9 text-gray-400">👁</button>
                    </div>

                    <div class="relative">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                        <input type="password" name="new_password" id="new_password"
                            class="w-full px-3 py-2 border rounded-lg pr-10" required>
                        <button type="button" onclick="togglePassword('new_password')"
                            class="absolute right-3 top-9 text-gray-400">👁</button>
                    </div>

                    <div class="relative">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                        <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                            class="w-full px-3 py-2 border rounded-lg pr-10" required>
                        <button type="button" onclick="togglePassword('new_password_confirmation')"
                            class="absolute right-3 top-9 text-gray-400">👁</button>
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t pt-4 mt-6">
                        <button type="button" onclick="closePasswordModal()"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg">Batal</button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-semibold bg-blue-600 text-white rounded-lg">Simpan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="max-w-full px-6 py-6">
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800 text-sm">
                    {{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white rounded-xl shadow-md p-6">
                    <p class="text-sm text-gray-600">Total Kendaraan Hari Ini</p>
                    <p class="text-3xl font-bold text-blue-600">{{ number_format($stats['total_keseluruhan']) }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-6">
                    <p class="text-sm text-gray-600">Total Laporan </p>
                    <p class="text-3xl font-bold text-green-600">
                        {{ number_format($stats['total_laporan_hari_ini'] ?? $laporans->count()) }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-6">
                    <a href="{{ route('laporans.create') }}"
                        class="w-full flex items-center justify-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-all shadow-md">
                        Tambah Laporan
                    </a>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Monitoring Laporan</h2>

                <form method="GET" action="{{ route('dashboard.supervisor') }}"
                    class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Filter Tanggal</label>
                        <input type="date" name="filter_tanggal" value="{{ request('filter_tanggal') }}"
                            class="w-full px-3 py-2 border rounded-lg outline-none focus:ring-2 focus:ring-blue-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Filter Gerbang</label>
                        <select name="filter_gerbang"
                            class="w-full px-3 py-2 border rounded-lg outline-none focus:ring-2 focus:ring-blue-600">
                            <option value="">Semua Gerbang</option>
                            <option value="Ciawi Selatan"
                                {{ request('filter_gerbang') == 'Ciawi Selatan' ? 'selected' : '' }}>Ciawi Selatan</option>
                            <option value="Caringin Utama"
                                {{ request('filter_gerbang') == 'Caringin Utama' ? 'selected' : '' }}>Caringin Utama
                            </option>
                            <option value="Caringin" {{ request('filter_gerbang') == 'Caringin' ? 'selected' : '' }}>
                                Caringin</option>
                            <option value="Cigombong" {{ request('filter_gerbang') == 'Cigombong' ? 'selected' : '' }}>
                                Cigombong</option>
                            <option value="Parung Kuda" {{ request('filter_gerbang') == 'Parung Kuda' ? 'selected' : '' }}>
                                Parung Kuda</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Filter Shift</label>
                        <select name="filter_shift"
                            class="w-full px-3 py-2 border rounded-lg outline-none focus:ring-2 focus:ring-blue-600">
                            <option value="">Semua Shift</option>
                            <option value="1" {{ request('filter_shift') == '1' ? 'selected' : '' }}>Shift 1 (Pagi)
                            </option>
                            <option value="2" {{ request('filter_shift') == '2' ? 'selected' : '' }}>Shift 2 (Siang)
                            </option>
                            <option value="3" {{ request('filter_shift') == '3' ? 'selected' : '' }}>Shift 3 (Malam)
                            </option>
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <button type="submit"
                            class="flex-1 px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700">Filter</button>
                        <a href="{{ route('dashboard.supervisor') }}"
                            class="px-4 py-2 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300">Reset</a>
                    </div>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-blue-600 text-white">
                                <th class="px-4 py-3 text-left">Tanggal</th>
                                <th class="px-4 py-3 text-left">Gerbang</th>
                                <th class="px-4 py-3 text-left">Shift</th>
                                <th class="px-4 py-3 text-center">Total Masuk</th>
                                <th class="px-4 py-3 text-center">Total Keluar</th>
                                <th class="px-4 py-3 text-center">Total</th>
                                <th class="px-4 py-3 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($laporans as $laporan)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-3 text-gray-900">
                                        {{ \Carbon\Carbon::parse($laporan->tanggal)->format('d/m/Y') }}</td>
                                    <td class="px-4 py-3 text-gray-900">{{ $laporan->gerbang->nama_gerbang ?? 'N/A' }}
                                    </td>
                                    <td class="px-4 py-3"><span
                                            class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs font-semibold">Shift
                                            {{ $laporan->shift }}</span></td>
                                    <td class="px-4 py-3 text-center text-blue-600 font-semibold">
                                        {{ number_format($laporan->total_masuk) }}</td>
                                    <td class="px-4 py-3 text-center text-green-600 font-semibold">
                                        {{ number_format($laporan->total_keluar) }}</td>
                                    <td class="px-4 py-3 text-center font-bold">
                                        {{ number_format($laporan->total_keseluruhan) }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('laporans.show', $laporan->id) }}"
                                                class="text-green-600 hover:text-green-800" title="Detail">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                            <a href="{{ route('laporans.edit', $laporan->id) }}"
                                                class="text-blue-600 hover:text-blue-800" title="Edit">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-12 text-center text-gray-500">Tidak ada data laporan
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleUserDropdown() {
            document.getElementById('userDropdown').classList.toggle('hidden');
        }

        function openPasswordModal() {
            document.getElementById('userDropdown').classList.add('hidden');
            document.getElementById('passwordModal').classList.remove('hidden');
        }

        function closePasswordModal() {
            document.getElementById('passwordModal').classList.add('hidden');
        }

        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
            } else {
                input.type = "password";
            }
        }
    </script>

    @if ($errors->any())
        <script>
            document.getElementById('passwordModal').classList.remove('hidden');
        </script>
    @endif

@endsection
