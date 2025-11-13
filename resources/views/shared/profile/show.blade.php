@extends('layouts.' . auth()->user()->role)

@section('title', 'Profil Saya')

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
            <!-- Header dengan Gradient -->
            <div class="bg-gradient-to-r from-lime-500 to-lime-600 px-8 py-6">
                <h2 class="text-2xl font-bold text-white">Profil Saya</h2>
                <p class="text-lime-50 text-sm mt-1">Kelola informasi profil Anda</p>
            </div>

            <!-- Profile Content -->
            <div class="p-8">
                <div class="flex items-start gap-8">
                    <!-- Avatar Section -->
                    <div class="flex-shrink-0">
                        <div class="relative">
                            <div
                                class="w-32 h-32 bg-gradient-to-br from-lime-400 to-lime-500 rounded-2xl flex items-center justify-center text-white text-3xl font-bold shadow-lg ring-4 ring-lime-100">
                                {{ strtoupper(substr($user->full_name, 0, 2)) }}
                            </div>
                            <!-- Status Badges -->
                            <div class="absolute -bottom-2 -right-2 flex gap-1">
                                @if ($user->is_verified)
                                    <div class="bg-green-500 p-1.5 rounded-full shadow-md" title="Terverifikasi">
                                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- User Details -->
                    <div class="flex-1">
                        <!-- Name and Role -->
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900">{{ $user->full_name }}</h3>
                                <div class="flex items-center gap-2 mt-2">
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-lime-100 text-lime-700 border border-lime-200">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                            </path>
                                        </svg>
                                        {{ ucfirst($user->role) }}
                                    </span>
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $user->is_verified ? 'bg-green-100 text-green-700 border border-green-200' : 'bg-yellow-100 text-yellow-700 border border-yellow-200' }}">
                                        {{ $user->is_verified ? '✓ Terverifikasi' : '⏳ Belum Terverifikasi' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Info Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                            <!-- Contact Info -->
                            <div class="space-y-4">
                                <div class="flex items-start">
                                    <div
                                        class="flex-shrink-0 w-10 h-10 bg-lime-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-lime-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Email</p>
                                        <p class="text-sm font-medium text-gray-900 mt-0.5">{{ $user->email }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start">
                                    <div
                                        class="flex-shrink-0 w-10 h-10 bg-lime-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-lime-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                            </path>
                                        </svg>
                                    </div>
                                    <div class="ml-3 flex-1">
                                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Telepon</p>
                                        <p class="text-sm font-medium text-gray-900 mt-0.5">{{ $user->phone }}</p>
                                    </div>
                                </div>

                                @if ($user->profile && $user->profile->gender)
                                    <div class="flex items-start">
                                        <div
                                            class="flex-shrink-0 w-10 h-10 bg-lime-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-lime-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                </path>
                                            </svg>
                                        </div>
                                        <div class="ml-3 flex-1">
                                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Jenis
                                                Kelamin</p>
                                            <p class="text-sm font-medium text-gray-900 mt-0.5">
                                                {{ $user->profile->gender == 'male' ? 'Laki-laki' : 'Perempuan' }}
                                            </p>
                                        </div>
                                    </div>
                                @endif

                                @if ($user->profile && $user->profile->date_of_birth)
                                    <div class="flex items-start">
                                        <div
                                            class="flex-shrink-0 w-10 h-10 bg-lime-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-lime-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                </path>
                                            </svg>
                                        </div>
                                        <div class="ml-3 flex-1">
                                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Tanggal
                                                Lahir</p>
                                            <p class="text-sm font-medium text-gray-900 mt-0.5">
                                                {{ \Carbon\Carbon::parse($user->profile->date_of_birth)->format('d F Y') }}
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- Address & Bank Info -->
                            <div class="space-y-4">
                                @if ($user->profile && $user->profile->address)
                                    <div class="flex items-start">
                                        <div
                                            class="flex-shrink-0 w-10 h-10 bg-lime-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-lime-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                                </path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                        </div>
                                        <div class="ml-3 flex-1">
                                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Alamat</p>
                                            <p class="text-sm font-medium text-gray-900 mt-0.5 leading-relaxed">
                                                {{ $user->profile->address }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if ($user->role === 'owner' && $user->profile)
                                    @if ($user->profile->bank_name || $user->profile->bank_account)
                                        <div
                                            class="bg-gradient-to-br from-lime-50 to-green-50 rounded-lg p-4 border border-lime-200">
                                            <div class="flex items-center mb-3">
                                                <svg class="w-5 h-5 text-lime-600 mr-2" fill="none"
                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                                    </path>
                                                </svg>
                                                <p class="text-xs font-semibold text-gray-700 uppercase tracking-wide">
                                                    Informasi Bank</p>
                                            </div>
                                            @if ($user->profile->bank_name)
                                                <div class="mb-2">
                                                    <p class="text-xs text-gray-600">Nama Bank</p>
                                                    <p class="text-sm font-semibold text-gray-900">
                                                        {{ $user->profile->bank_name }}</p>
                                                </div>
                                            @endif
                                            @if ($user->profile->bank_account)
                                                <div>
                                                    <p class="text-xs text-gray-600">No. Rekening</p>
                                                    <p class="text-sm font-semibold text-gray-900 font-mono">
                                                        {{ $user->profile->bank_account }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-8 pt-6 border-t border-gray-100 flex gap-3">
                    <a href="{{ route('profile.edit') }}"
                        class="inline-flex items-center px-6 py-3 bg-lime-500 border border-transparent rounded-lg font-semibold text-white hover:bg-lime-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-lime-500 transition-all shadow-sm hover:shadow-md">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                        Edit Profil
                    </a>

                    <a href="{{ route(auth()->user()->role . '.dashboard') }}"
                        class="inline-flex items-center px-6 py-3 bg-white border border-gray-300 rounded-lg font-semibold text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-lime-500 transition-all">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
