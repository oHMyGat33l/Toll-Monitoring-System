<div class="h-16 bg-white border-b border-gray-200 fixed top-0 right-0 left-0 lg:left-64 z-10">
    <div class="h-full px-4 md:px-6 flex items-center justify-between">
        
        <div class="flex items-center gap-3">
            <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden p-2 hover:bg-gray-100 rounded-lg focus:outline-none">
                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>

            <!-- Penambahan Logo & Wrapper Flex -->
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/jmto.png') }}" alt="Jasa Marga Logo" class="w-9 h-9 object-contain" />
                <div>
                    <h2 class="text-base md:text-lg font-semibold text-gray-800 leading-tight">@yield('page-title', 'Dashboard')</h2>
                    <p class="text-xs text-gray-500 hidden sm:block">Welcome back, {{ auth()->user()->nama ?? auth()->user()->name }}</p>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-2 md:gap-4">
            
            @if(auth()->user()->role == 'manager')
            <div x-data="{ open: false, count: {{ \App\Models\PasswordReset::pending()->count() }} }" class="relative">
                <button @click="open = !open" class="relative p-2 hover:bg-gray-100 rounded-lg focus:outline-none transition-colors">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                    </svg>
                    <span x-show="count > 0" class="absolute top-1 right-1 w-5 h-5 bg-red-500 rounded-full flex items-center justify-center text-xs text-white font-semibold" x-text="count"></span>
                </button>

                <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 z-50" x-cloak>
                    <div class="p-4 border-b border-gray-200">
                        <h3 class="font-semibold text-gray-800">Notifikasi</h3>
                    </div>
                    <div class="max-h-96 overflow-y-auto">
                        @if(\App\Models\PasswordReset::pending()->count() > 0)
                        <a href="{{ route('users.index') }}" class="block p-4 hover:bg-gray-50 border-b border-gray-100">
                            <div class="flex items-start gap-3">
                                <div class="w-2 h-2 bg-red-500 rounded-full mt-2"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-800">Request Reset Password</p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        {{ \App\Models\PasswordReset::pending()->count() }} user meminta reset password
                                    </p>
                                </div>
                            </div>
                        </a>
                        @else
                        <div class="p-8 text-center text-gray-500 text-sm">
                            Tidak ada notifikasi
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="flex items-center gap-2 md:gap-3 px-2 md:px-3 py-1.5 hover:bg-gray-100 rounded-lg focus:outline-none transition-colors">
                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold shadow-sm">
                        {{ substr(auth()->user()->name ?? auth()->user()->nama ?? 'U', 0, 1) }}
                    </div>
                    
                    <div class="text-left hidden md:block">
                        <p class="text-sm font-medium text-gray-800 leading-tight">{{ auth()->user()->name ?? auth()->user()->nama }}</p>
                        <p class="text-xs text-gray-500">{{ ucfirst(auth()->user()->role) }}</p>
                    </div>
                    
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                <div x-show="open" 
                     @click.away="open = false" 
                     class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50 py-1" 
                     x-cloak>
                    
                    <div class="px-4 py-2 border-b border-gray-100 md:hidden bg-gray-50/50">
                        <p class="text-xs font-semibold text-gray-900 truncate">{{ auth()->user()->name ?? auth()->user()->nama }}</p>
                        <p class="text-[10px] text-gray-500">{{ ucfirst(auth()->user()->role) }}</p>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2 font-medium transition-colors">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>