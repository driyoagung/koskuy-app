@extends('layouts.guest')

@section('title', 'Login - KosKuy')

@section('content')
    <div class="min-h-screen flex">
        <!-- Left Side - Form Section -->
        <div class="flex-1 flex items-center justify-center p-8">
            <div class="w-full max-w-md">
                <!-- Logo -->
                <div class="flex items-center space-x-2 mb-8">
                    <div class="w-10 h-10 bg-lime-400 rounded-lg flex items-center justify-center">
                        <span class="text-gray-900 font-bold text-2xl">K</span>
                    </div>
                    <span class="text-2xl font-bold text-gray-900">KosKuy</span>
                </div>

                <!-- Login Form -->
                <div class="fade-in">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Selamat Datang Kembali!</h1>
                    <p class="text-gray-600 mb-8">Masuk untuk melanjutkan pencarian kos impianmu</p>

                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
                                class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400 transition @error('email') border-red-500 @enderror"
                                required>
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                            <div class="relative">
                                <input type="password" id="password" name="password" placeholder="Masukkan password"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400 transition @error('password') border-red-500 @enderror"
                                    required>
                                <button type="button" onclick="togglePassword('password')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-between">
                            <label class="flex items-center">
                                <input type="checkbox" name="remember"
                                    class="w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400">
                                <span class="ml-2 text-sm text-gray-700">Ingat saya</span>
                            </label>
                            {{-- <a href="{{ route('password.request') }}"
                                class="text-sm text-lime-600 hover:text-lime-700 font-semibold">
                                Lupa Password?
                            </a> --}}
                        </div>

                        <button type="submit"
                            class="w-full bg-lime-400 text-gray-900 py-3 rounded-lg font-bold hover:bg-lime-500 transition">
                            Masuk
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="flex items-center my-6">
                        <div class="flex-1 border-t border-gray-200"></div>
                        <span class="px-4 text-sm text-gray-500">atau</span>
                        <div class="flex-1 border-t border-gray-200"></div>
                    </div>

                    <p class="text-center text-sm text-gray-600 mt-8">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="text-lime-600 hover:text-lime-700 font-semibold">
                            Daftar Sekarang
                        </a>
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Side - Image Section -->
        <div
            class="hidden lg:flex flex-1 bg-gradient-to-br from-lime-400 to-lime-500 p-12 items-center justify-center relative overflow-hidden">
            <div class="hero-pattern absolute inset-0 opacity-10"></div>

            <div class="relative z-10 max-w-lg">
                <div class="mb-8">
                    <div
                        class="inline-flex items-center space-x-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full mb-6">
                        <span class="w-2 h-2 bg-white rounded-full animate-pulse"></span>
                        <span class="text-sm font-medium text-white">Platform Terpercaya</span>
                    </div>

                    <h2 class="text-4xl md:text-5xl font-bold text-white mb-6 leading-tight">
                        Temukan Kos Impianmu dengan Mudah
                    </h2>

                    <p class="text-lg text-white/90 mb-8">
                        Ribuan pilihan kos nyaman dan terpercaya di seluruh Indonesia. Proses mudah, aman, dan cepat.
                    </p>
                </div>

                <!-- Features -->
                <div class="space-y-4">
                    <div class="flex items-center space-x-3 bg-white/10 backdrop-blur-sm rounded-lg p-4">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <div class="font-semibold text-white">Kos Terverifikasi</div>
                            <div class="text-sm text-white/80">Semua kos telah melalui proses verifikasi</div>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 bg-white/10 backdrop-blur-sm rounded-lg p-4">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="font-semibold text-white">Booking Cepat</div>
                            <div class="text-sm text-white/80">Proses booking dalam hitungan menit</div>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 bg-white/10 backdrop-blur-sm rounded-lg p-4">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <div class="font-semibold text-white">Transaksi Aman</div>
                            <div class="text-sm text-white/80">Pembayaran dijamin aman dan terpercaya</div>
                        </div>
                    </div>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-6 mt-10 pt-10 border-t border-white/20">
                    <div>
                        <div class="text-3xl font-bold text-white mb-1">5000+</div>
                        <div class="text-sm text-white/80">Kos Tersedia</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-white mb-1">50+</div>
                        <div class="text-sm text-white/80">Kota</div>
                    </div>
                    <div>
                        <div class="text-3xl font-bold text-white mb-1">10k+</div>
                        <div class="text-sm text-white/80">Pengguna</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
            } else {
                input.type = 'password';
            }
        }
    </script>
@endsection
