@extends('layouts.guest')

@section('title', 'Daftar - KosKuy')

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

                <!-- Register Form -->
                <div class="fade-in">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Buat Akun Baru</h1>
                    <p class="text-gray-600 mb-8">Daftar untuk mulai mencari kos impianmu</p>

                    <form method="POST" action="{{ route('register') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" name="full_name" value="{{ old('full_name') }}"
                                placeholder="Masukkan nama lengkap"
                                class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400 transition @error('full_name') border-red-500 @enderror"
                                required>
                            @error('full_name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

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
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor HP</label>
                            <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx"
                                class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400 transition @error('phone') border-red-500 @enderror"
                                required>
                            @error('phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                            <div class="relative">
                                <input type="password" id="password" name="password" placeholder="Minimal 8 karakter"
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
                            <div class="mt-2 space-y-1">
                                <div class="flex items-center text-xs text-gray-600">
                                    <div class="w-1.5 h-1.5 bg-gray-300 rounded-full mr-2"></div>
                                    Minimal 8 karakter
                                </div>
                                <div class="flex items-center text-xs text-gray-600">
                                    <div class="w-1.5 h-1.5 bg-gray-300 rounded-full mr-2"></div>
                                    Kombinasi huruf dan angka
                                </div>
                            </div>
                            @error('password')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Konfirmasi Password</label>
                            <div class="relative">
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    placeholder="Masukkan ulang password"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400 transition"
                                    required>
                                <button type="button" onclick="togglePassword('password_confirmation')"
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
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Daftar Sebagai</label>
                            <div class="grid grid-cols-2 gap-4">
                                <label
                                    class="relative flex items-center justify-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-lime-400 transition">
                                    <input type="radio" name="role" value="tenant" class="sr-only peer"
                                        {{ old('role') == 'tenant' ? 'checked' : 'checked' }}>
                                    <div class="text-center peer-checked:text-lime-600">
                                        <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                            </path>
                                        </svg>
                                        <div class="font-semibold text-sm">Penyewa</div>
                                    </div>
                                    <div
                                        class="absolute inset-0 border-2 border-lime-400 rounded-lg opacity-0 peer-checked:opacity-100 transition">
                                    </div>
                                </label>

                                <label
                                    class="relative flex items-center justify-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-lime-400 transition">
                                    <input type="radio" name="role" value="owner" class="sr-only peer"
                                        {{ old('role') == 'owner' ? 'checked' : '' }}>
                                    <div class="text-center peer-checked:text-lime-600">
                                        <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                                            </path>
                                        </svg>
                                        <div class="font-semibold text-sm">Pemilik Kos</div>
                                    </div>
                                    <div
                                        class="absolute inset-0 border-2 border-lime-400 rounded-lg opacity-0 peer-checked:opacity-100 transition">
                                    </div>
                                </label>
                            </div>
                            @error('role')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <label class="flex items-start">
                            <input type="checkbox" name="terms"
                                class="w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400 mt-1" required>
                            <span class="ml-2 text-sm text-gray-700">
                                Saya setuju dengan <a href="{{ route('terms') }}"
                                    class="text-lime-600 hover:text-lime-700 font-semibold">Syarat & Ketentuan</a> dan <a
                                    href="{{ route('privacy') }}"
                                    class="text-lime-600 hover:text-lime-700 font-semibold">Kebijakan Privasi</a>
                            </span>
                        </label>
                        @error('terms')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror

                        <button type="submit"
                            class="w-full bg-lime-400 text-gray-900 py-3 rounded-lg font-bold hover:bg-lime-500 transition">
                            Daftar
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="flex items-center my-6">
                        <div class="flex-1 border-t border-gray-200"></div>
                        <span class="px-4 text-sm text-gray-500">atau</span>
                        <div class="flex-1 border-t border-gray-200"></div>
                    </div>

                    <p class="text-center text-sm text-gray-600 mt-8">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="text-lime-600 hover:text-lime-700 font-semibold">
                            Masuk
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
                        Mulai Perjalanan Kos Impianmu
                    </h2>

                    <p class="text-lg text-white/90 mb-8">
                        Bergabung dengan ribuan pencari kos yang sudah menemukan tempat tinggal ideal mereka.
                    </p>
                </div>

                <!-- Features -->
                <div class="space-y-4">
                    <div class="flex items-center space-x-3 bg-white/10 backdrop-blur-sm rounded-lg p-4">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="font-semibold text-white">Pencarian Mudah</div>
                            <div class="text-sm text-white/80">Filter canggih untuk kos sesuai kebutuhan</div>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 bg-white/10 backdrop-blur-sm rounded-lg p-4">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <div class="font-semibold text-white">Terpercaya</div>
                            <div class="text-sm text-white/80">Semua kos melalui proses verifikasi ketat</div>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 bg-white/10 backdrop-blur-sm rounded-lg p-4">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <div class="font-semibold text-white">Support 24/7</div>
                            <div class="text-sm text-white/80">Tim support siap membantu kapan saja</div>
                        </div>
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
