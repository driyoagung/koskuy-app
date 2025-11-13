@extends('layouts.tenant')

@section('title', 'Dashboard - KosKuy')

@section('content')
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Dashboard Penyewa</h1>
        <p class="text-gray-600">Kelola kos yang sedang Anda sewa dan pantau aktivitas terbaru</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Total Bookings</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_bookings'] }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Bookings Aktif</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['active_bookings'] }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Pending Bookings</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['pending_bookings'] }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Total Pengeluaran</p>
                    <p class="text-2xl font-bold text-gray-900">Rp {{ number_format($stats['total_spent'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Kos yang Sedang Disewa -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Kos yang Sedang Disewa</h2>

            @if ($currentBooking)
                <div class="bg-gradient-to-r from-lime-50 to-lime-100 rounded-xl p-6 mb-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @if ($currentBooking->kos->images->count() > 0)
                            <img src="{{ $currentBooking->kos->images->first()->image_url }}"
                                alt="{{ $currentBooking->kos->title }}"
                                class="rounded-lg object-cover w-full h-48 md:h-full">
                        @else
                            <div class="rounded-lg bg-gray-200 w-full h-48 md:h-full flex items-center justify-center">
                                <span class="text-gray-500">No Image</span>
                            </div>
                        @endif

                        <div class="md:col-span-2">
                            <div class="flex justify-between items-start mb-3">
                                <div>
                                    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $currentBooking->kos->title }}</h3>
                                    <p class="text-gray-700 flex items-center mb-2">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M10 2a6 6 0 00-6 6c0 4.5 6 10 6 10s6-5.5 6-10a6 6 0 00-6-6z" />
                                        </svg>
                                        {{ $currentBooking->kos->address }}, {{ $currentBooking->kos->city }}
                                    </p>
                                    <p class="text-gray-700 mb-3">Booking Code: {{ $currentBooking->booking_code }}</p>
                                </div>
                                <span
                                    class="bg-lime-400 text-gray-900 px-3 py-1 rounded-full text-sm font-semibold">Aktif</span>
                            </div>

                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div class="bg-white rounded-lg p-3">
                                    <div class="text-sm text-gray-600 mb-1">Mulai Sewa</div>
                                    <div class="font-bold text-gray-900">
                                        {{ \Carbon\Carbon::parse($currentBooking->start_date)->format('d M Y') }}</div>
                                </div>
                                <div class="bg-white rounded-lg p-3">
                                    <div class="text-sm text-gray-600 mb-1">Durasi</div>
                                    <div class="font-bold text-gray-900">{{ $currentBooking->duration_months }} Bulan</div>
                                </div>
                            </div>

                            <div class="bg-white rounded-lg p-4">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-gray-700">Biaya Sewa per Bulan</span>
                                    <span class="text-2xl font-bold text-gray-900">Rp
                                        {{ number_format($currentBooking->kos->price_per_month, 0, ',', '.') }}</span>
                                </div>
                                <a href="{{ route('tenant.bookings.show', $currentBooking) }}"
                                    class="block w-full bg-gray-900 text-white py-3 rounded-lg font-semibold hover:bg-gray-800 transition text-center">
                                    Lihat Detail Booking
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="text-center py-8">
                    <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                        </path>
                    </svg>
                    <p class="text-gray-600 mb-4">Anda belum memiliki kos yang aktif</p>
                    <a href="{{ route('public.search') }}"
                        class="bg-lime-400 text-gray-900 px-6 py-3 rounded-lg font-semibold hover:bg-lime-500 transition">
                        Cari Kos Sekarang
                    </a>
                </div>
            @endif
        </div>

        <!-- Bookings Terbaru -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-900">Bookings Terbaru</h2>
                <a href="{{ route('tenant.bookings.index') }}"
                    class="text-lime-600 font-semibold text-sm hover:text-lime-700">
                    Lihat Semua →
                </a>
            </div>

            <div class="space-y-4">
                @forelse($recentBookings as $booking)
                    <div class="border border-gray-200 rounded-xl p-4 hover:border-lime-400 transition">
                        <div class="flex items-start space-x-4">
                            @if ($booking->kos->images->count() > 0)
                                <img src="{{ $booking->kos->images->first()->image_url }}"
                                    alt="{{ $booking->kos->title }}" class="w-20 h-20 rounded-lg object-cover">
                            @else
                                <div class="w-20 h-20 rounded-lg bg-gray-200 flex items-center justify-center">
                                    <span class="text-gray-500 text-xs">No Image</span>
                                </div>
                            @endif
                            <div class="flex-1">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <h3 class="font-bold text-gray-900">{{ $booking->kos->title }}</h3>
                                        <p class="text-sm text-gray-600">{{ $booking->kos->city }} •
                                            {{ $booking->booking_code }}</p>
                                    </div>
                                    <span
                                        class="px-3 py-1 rounded-full text-xs font-semibold 
                                {{ $booking->status == 'active'
                                    ? 'bg-green-100 text-green-800'
                                    : ($booking->status == 'pending'
                                        ? 'bg-yellow-100 text-yellow-800'
                                        : ($booking->status == 'confirmed'
                                            ? 'bg-blue-100 text-blue-800'
                                            : ($booking->status == 'completed'
                                                ? 'bg-gray-100 text-gray-800'
                                                : 'bg-red-100 text-red-800'))) }}">
                                        {{ ucfirst($booking->status) }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-lg font-bold text-gray-900">Rp
                                            {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                                        <span class="text-sm text-gray-600">total</span>
                                    </div>
                                    <a href="{{ route('tenant.bookings.show', $booking) }}"
                                        class="text-lime-600 font-semibold text-sm hover:text-lime-700">
                                        Lihat Detail →
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                        <p class="text-gray-600">Belum ada bookings</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-2xl p-6 border border-gray-100 mt-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">Aksi Cepat</h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('tenant.search.index') }}"
                class="bg-white border-2 border-gray-200 p-4 rounded-xl hover:border-lime-400 hover:bg-lime-50 transition text-center">
                <div class="w-12 h-12 bg-lime-100 rounded-full flex items-center justify-center mx-auto mb-2">
                    <svg class="w-6 h-6 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <div class="text-sm font-semibold text-gray-900">Cari Kos</div>
            </a>

            <a href="{{ route('tenant.bookings.index') }}"
                class="bg-white border-2 border-gray-200 p-4 rounded-xl hover:border-lime-400 hover:bg-lime-50 transition text-center">
                <div class="w-12 h-12 bg-lime-100 rounded-full flex items-center justify-center mx-auto mb-2">
                    <svg class="w-6 h-6 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>
                <div class="text-sm font-semibold text-gray-900">Bookings</div>
            </a>

            <a href="{{ route('tenant.payments.index') }}"
                class="bg-white border-2 border-gray-200 p-4 rounded-xl hover:border-lime-400 hover:bg-lime-50 transition text-center">
                <div class="w-12 h-12 bg-lime-100 rounded-full flex items-center justify-center mx-auto mb-2">
                    <svg class="w-6 h-6 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
                <div class="text-sm font-semibold text-gray-900">Pembayaran</div>
            </a>

            <a href="{{ route('profile.show') }}"
                class="bg-white border-2 border-gray-200 p-4 rounded-xl hover:border-lime-400 hover:bg-lime-50 transition text-center">
                <div class="w-12 h-12 bg-lime-100 rounded-full flex items-center justify-center mx-auto mb-2">
                    <svg class="w-6 h-6 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div class="text-sm font-semibold text-gray-900">Profil</div>
            </a>
        </div>
    </div>
@endsection
