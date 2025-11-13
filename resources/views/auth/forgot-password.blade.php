@extends('layouts.guest')

@section('title', 'Lupa Password - KosKuy')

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

                <!-- Forgot Password Form -->
                <div class="fade-in">
                    <a href="{{ route('login') }}"
                        class="flex items-center text-gray-600 hover:text-gray-900 mb-6 transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                            </path>
                        </svg>
                        Kembali ke Login
                    </a>

                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Lupa Password?</h1>
                    <p class="text-gray-600 mb-8">Masukkan email Anda dan kami akan mengirimkan link untuk reset password
                    </p>

                    @if (session('status'))
                        <div class="mb-4 bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="flex">
                                <svg class="w-5 h-5 text-green-600 mt-0.5 mr-3 flex-shrink-0" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div class="text-sm text-green-800">
                                    {{ session('status') }}
                                </div>
                            </div>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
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

                        <button type="submit"
                            class="w-full bg-lime-400 text-gray-900 py-3 rounded-lg font-bold hover:bg-lime-500 transition">
                            Kirim Link Reset Password
                        </button>
                    </form>

                    <!-- Info Box -->
                    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex">
                            <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3 flex-shrink-0" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div class="text-sm text-blue-800">
                                <p class="font-semibold mb-1">Catatan:</p>
                                <p>Link reset password akan dikirim ke email Anda. Link tersebut berlaku selama 1 jam.</p>
                            </div>
                        </div>
                    </div>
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
                        <span class="text-sm font-medium text-white">Keamanan Terjamin</span>
                    </div>

                    <h2 class="text-4xl md:text-5xl font-bold text-white mb-6 leading-tight">
                        Jangan Khawatir!
                    </h2>

                    <p class="text-lg text-white/90 mb-8">
                        Kami akan membantu Anda mendapatkan akses kembali ke akun Anda dengan cepat dan aman.
                    </p>
                </div>

                <!-- Security Features -->
                <div class="space-y-4">
                    <div class="flex items-center space-x-3 bg-white/10 backdrop-blur-sm rounded-lg p-4">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <div class="font-semibold text-white">Proses Aman</div>
                            <div class="text-sm text-white/80">Reset password melalui email terverifikasi</div>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 bg-white/10 backdrop-blur-sm rounded-lg p-4">
                        <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="font-semibold text-white">Cepat & Mudah</div>
                            <div class="text-sm text-white/80">Hanya butuh beberapa menit</div>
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
                            <div class="text-sm text-white/80">Dijamin keamanan data Anda</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
