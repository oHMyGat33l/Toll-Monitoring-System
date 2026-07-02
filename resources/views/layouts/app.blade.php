<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Toll Monitoring System')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-gray-50" x-data="{ sidebarOpen: false }">
    @auth
        @include('partials.sidebar')
        @include('partials.navbar')

        <main class="lg:ml-64 mt-16 p-4 md:p-6">
            <div class="max-w-7xl mx-auto">

                {{-- 1. Pesan Sukses --}}
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4" role="alert">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                {{-- 2. Pesan Error Manual (misal: Auth failed) --}}
                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                {{-- 3. Pesan Error Validasi (misal: password kurang dari 6 karakter) --}}
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    @else
        @yield('content')
    @endauth

    @stack('scripts')
</body>

</html>
