@extends('layouts.tenant')

@section('title', 'Detail Booking - KosKuy')

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Detail Booking</h1>
            <p class="text-gray-600">Booking Code: {{ $booking->booking_code }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Status Card -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-bold text-gray-900">Status Booking</h2>
                        <span
                            class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium
                        {{ $booking->status == 'active'
                            ? 'bg-green-100 text-green-800'
                            : ($booking->status == 'pending'
                                ? 'bg-yellow-100 text-yellow-800'
                                : ($booking->status == 'confirmed'
                                    ? 'bg-lime-100 text-lime-800'
                                    : ($booking->status == 'completed'
                                        ? 'bg-gray-100 text-gray-800'
                                        : ($booking->status == 'paid'
                                            ? 'bg-purple-100 text-purple-800'
                                            : 'bg-red-100 text-red-800')))) }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>

                    <!-- Status Timeline -->
                    <div class="space-y-4">
                        @php
                            $statuses = [
                                'pending' => 'Menunggu Pembayaran',
                                'paid' => 'Pembayaran Diterima',
                                'confirmed' => 'Dikonfirmasi Owner',
                                'active' => 'Aktif',
                                'completed' => 'Selesai',
                                'cancelled' => 'Dibatalkan',
                            ];

                            $currentStatusIndex = array_search($booking->status, array_keys($statuses));
                        @endphp

                        @foreach ($statuses as $status => $label)
                            <div class="flex items-center space-x-3">
                                <div class="flex flex-col items-center">
                                    <div
                                        class="w-8 h-8 rounded-full flex items-center justify-center 
                                {{ $currentStatusIndex >= array_search($status, array_keys($statuses))
                                    ? 'bg-lime-400 text-gray-900'
                                    : 'bg-gray-200 text-gray-400' }}">
                                        {{ $loop->iteration }}
                                    </div>
                                    @if (!$loop->last)
                                        <div
                                            class="w-1 h-8 {{ $currentStatusIndex > array_search($status, array_keys($statuses)) ? 'bg-lime-400' : 'bg-gray-200' }}">
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <div
                                        class="font-medium {{ $currentStatusIndex >= array_search($status, array_keys($statuses)) ? 'text-gray-900' : 'text-gray-400' }}">
                                        {{ $label }}
                                    </div>
                                    @if ($status == 'paid' && $booking->paid_at)
                                        <div class="text-sm text-gray-500">{{ $booking->paid_at->format('d M Y H:i') }}
                                        </div>
                                    @endif
                                    @if ($status == 'confirmed' && $booking->confirmed_by_owner_at)
                                        <div class="text-sm text-gray-500">
                                            {{ $booking->confirmed_by_owner_at->format('d M Y H:i') }}</div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Kos Details -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Detail Kos</h2>
                    <div class="flex items-start space-x-4">
                        @if ($booking->kos->images->count() > 0)
                            <img src="{{ $booking->kos->images->first()->image_url }}" alt="{{ $booking->kos->title }}"
                                class="w-20 h-20 rounded-lg object-cover">
                        @else
                            <div class="w-20 h-20 rounded-lg bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-500 text-xs">No Image</span>
                            </div>
                        @endif
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-900">{{ $booking->kos->title }}</h3>
                            <p class="text-gray-600">{{ $booking->kos->address }}, {{ $booking->kos->city }}</p>
                            <div class="mt-2 flex flex-wrap gap-2">
                                <span
                                    class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded">{{ ucfirst($booking->kos->room_type) }}</span>
                                <span
                                    class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded">{{ $booking->kos->bathroom_type }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Info -->
                @if ($booking->payments->count() > 0)
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h2 class="text-xl font-bold text-gray-900 mb-4">Riwayat Pembayaran</h2>
                        <div class="space-y-4">
                            @foreach ($booking->payments as $payment)
                                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                    <div>
                                        <div class="font-semibold text-gray-900">Rp
                                            {{ number_format($payment->amount, 0, ',', '.') }}</div>
                                        <div class="text-sm text-gray-600">{{ ucfirst($payment->payment_method) }} -
                                            {{ $payment->payment_code }}</div>
                                    </div>
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                            {{ $payment->status == 'success'
                                ? 'bg-green-100 text-green-800'
                                : ($payment->status == 'pending'
                                    ? 'bg-yellow-100 text-yellow-800'
                                    : 'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Booking Summary -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Ringkasan Booking</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tanggal Mulai:</span>
                            <span
                                class="font-semibold">{{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Durasi:</span>
                            <span class="font-semibold">{{ $booking->duration_months }} bulan</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Harga per bulan:</span>
                            <span class="font-semibold">Rp
                                {{ number_format($booking->kos->price_per_month, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Biaya admin:</span>
                            <span class="font-semibold">Rp {{ number_format($booking->admin_fee, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-gray-200 pt-3">
                            <div class="flex justify-between text-lg font-bold text-gray-900">
                                <span>Total:</span>
                                <span>Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <div class="space-y-3">
                        @if ($booking->status == 'pending')
                            <a href="{{ route('tenant.payments.create', $booking) }}"
                                class="w-full bg-lime-400 text-gray-900 py-3 rounded-lg font-semibold hover:bg-lime-500 transition block text-center">
                                Bayar Sekarang
                            </a>
                        @endif

                        @if (in_array($booking->status, ['pending', 'confirmed']))
                            <form method="POST" action="{{ route('tenant.bookings.cancel', $booking) }}"
                                onsubmit="return confirm('Yakin ingin membatalkan booking?')">
                                @csrf
                                <button type="submit"
                                    class="w-full bg-red-600 text-white py-3 rounded-lg font-semibold hover:bg-red-700 transition">
                                    Batalkan Booking
                                </button>
                            </form>
                        @endif

                        @if ($booking->status == 'completed' && !$booking->has_review)
                            <a href="{{ route('tenant.reviews.create', $booking) }}"
                                class="w-full bg-lime-600 text-white py-3 rounded-lg font-semibold hover:bg-lime-700 transition block text-center">
                                Beri Review
                            </a>
                        @endif

                        <a href="{{ route('tenant.bookings.index') }}"
                            class="w-full bg-gray-100 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-200 transition block text-center">
                            Kembali ke List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
