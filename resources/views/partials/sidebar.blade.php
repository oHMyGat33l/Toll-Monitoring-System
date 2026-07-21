<!-- Overlay for mobile -->
<div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden" x-cloak>
</div>

<!-- Sidebar -->
<div class="w-64 bg-white border-r border-gray-200 h-screen fixed left-0 top-0 z-50 transform transition-transform duration-300 ease-in-out"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'">

    <!-- DISESUAIKAN: Menggunakan h-16 dan padding vertikal yang sinkron dengan navbar -->
    <div class="h-16 px-6 border-b border-gray-200 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-blue-600 leading-tight">Toll Monitor</h1>
            <p class="text-xs text-gray-500">Manager Dashboard</p>
        </div>
        <button @click="sidebarOpen = false" class="lg:hidden p-1 hover:bg-gray-100 rounded-lg">
            <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <nav class="p-4">
        <a href="{{ route('dashboard.manager') }}"
            class="w-full flex items-center gap-3 px-4 py-3 rounded-lg mb-2 transition-colors {{ request()->routeIs('dashboard.manager') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                </path>
            </svg>
            <span>Dashboard</span>
        </a>

        @if (auth()->user()->role == 'manager')
            <a href="{{ route('users.index') }}"
                class="w-full flex items-center gap-3 px-4 py-3 rounded-lg mb-2 transition-colors {{ request()->routeIs('users.*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                    </path>
                </svg>
                <span>Data User</span>
            </a>
        @endif

        <a href="{{ route('gerbangs.index') }}"
            class="w-full flex items-center gap-3 px-4 py-3 rounded-lg mb-2 transition-colors {{ request()->routeIs('gerbangs.*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 10h18M3 14h18M4 6h2v12H4zm14 0h2v12h-2z"></path>
            </svg>
            <span>Data Gerbang</span>
        </a>

        <a href="{{ route('laporans.index') }}"
            class="w-full flex items-center gap-3 px-4 py-3 rounded-lg mb-2 transition-colors {{ request()->routeIs('laporans.*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                </path>
            </svg>
            <span>Data Laporan</span>
        </a>

        @if (auth()->user()->role == 'manager')
            <a href="{{ route('logs.index') }}"
                class="w-full flex items-center gap-3 px-4 py-3 rounded-lg mb-2 transition-colors {{ request()->routeIs('logs.*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                    </path>
                </svg>
                <span>Log Aktivitas</span>
            </a>
        @endif

        <a href="{{ route('export.index') }}"
            class="w-full flex items-center gap-3 px-4 py-3 rounded-lg mb-2 transition-colors {{ request()->routeIs('export.*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
            </svg>
            <span>Export Data</span>
        </a>
    </nav>
</div>