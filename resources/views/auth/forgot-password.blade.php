@extends('layouts.app')

@section('title', 'Lupa Password - Toll Monitoring System')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-blue-100">
    <!-- Background Illustration -->
    <div class="absolute inset-0 overflow-hidden opacity-10">
        <svg class="w-full h-full" viewBox="0 0 1200 800" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 400 Q300 380 600 400 T1200 400" stroke="#2563EB" stroke-width="60" stroke-dasharray="100 50" opacity="0.3"/>
            <path d="M0 500 Q300 480 600 500 T1200 500" stroke="#2563EB" stroke-width="60" stroke-dasharray="100 50" opacity="0.3"/>
            <rect x="500" y="200" width="200" height="400" fill="#2563EB" opacity="0.2"/>
            <rect x="520" y="220" width="160" height="20" fill="#2563EB" opacity="0.4"/>
            <rect x="540" y="250" width="120" height="300" fill="white" opacity="0.1"/>
            <rect x="200" y="380" width="80" height="50" rx="5" fill="#2563EB" opacity="0.3"/>
            <rect x="900" y="480" width="80" height="50" rx="5" fill="#2563EB" opacity="0.3"/>
        </svg>
    </div>

    @if(session('success'))
    <!-- Success Card -->
    <div class="relative w-full max-w-md mx-4 bg-white rounded-2xl shadow-2xl p-8 md:p-10 text-center">
        <!-- Logo -->
        <div class="flex justify-center mb-6">
            <img
                src="{{ asset('images/jmto.png') }}"
                alt="Jasa Marga Logo"
                class="w-20 h-20 md:w-24 md:h-24 object-contain"
            />
        </div>

        <div class="flex justify-center mb-6">
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center">
                <svg class="w-12 h-12 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
        </div>

        <h2 class="text-2xl font-bold text-gray-900 mb-3">
            Permintaan Terkirim!
        </h2>

        <p class="text-gray-600 mb-8">
            {{ session('success') }}
        </p>

        <a href="{{ route('login') }}" class="w-full inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg shadow-md hover:shadow-lg transition-all duration-200">
            Kembali ke Login
        </a>
    </div>
    @else
    <!-- Forgot Password Card -->
    <div class="relative w-full max-w-md mx-4 bg-white rounded-2xl shadow-2xl p-8 md:p-10">
        <!-- Back Button -->
        <a href="{{ route('login') }}" class="flex items-center gap-2 text-gray-600 hover:text-gray-900 mb-6 transition-colors">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            <span class="text-sm font-medium">Kembali</span>
        </a>

        <!-- Logo -->
        <div class="flex justify-center mb-6">
            <img
                src="{{ asset('images/jmto.png') }}"
                alt="Jasa Marga Logo"
                class="w-20 h-20 md:w-24 md:h-24 object-contain"
            />
        </div>

        <!-- Title -->
        <h1 class="text-2xl md:text-3xl font-bold text-center text-gray-900 mb-2">
            Toll Monitoring System
        </h1>
        <p class="text-lg font-semibold text-center text-gray-700 mb-2">
            Lupa Password
        </p>

        <!-- Subtitle -->
        <p class="text-center text-gray-600 mb-8">
            Masukkan username Anda untuk mengajukan reset password
        </p>

        <!-- Error Message -->
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                <p class="text-sm text-red-800">{{ $errors->first() }}</p>
            </div>
        @endif

        <!-- Form -->
        <form method="POST" action="{{ route('forgot-password') }}" class="space-y-5">
            @csrf

            <!-- Username Input -->
            <div>
                <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                    Username
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <input
                        id="username"
                        type="text"
                        name="username"
                        value="{{ old('username') }}"
                        required
                        class="block w-full pl-10 pr-3 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-transparent outline-none transition-all"
                        placeholder="Masukkan username"
                    />
                </div>
            </div>

            <!-- Submit Button -->
            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg shadow-md hover:shadow-lg transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2"
            >
                Ajukan Reset Password
            </button>
        </form>

        <!-- Info -->
        <div class="mt-6 p-4 bg-blue-50 rounded-lg">
            <p class="text-sm text-blue-800">
                <strong>Catatan:</strong> Permintaan reset password akan diproses oleh Manager. Anda akan dihubungi setelah permintaan disetujui.
            </p>
        </div>
    </div>
    @endif
</div>
@endsection
