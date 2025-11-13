@extends('layouts.owner')

@section('title', 'Detail Booking - KosKuy')

@section('page-title', 'Detail Booking')
@section('page-description', 'Informasi lengkap booking')

@section('header-actions')
    <a href="{{ route('owner.bookings.index') }}"
        class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-semibold hover:bg-gray-300 transition">
        Kembali
    </a>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Booking Info -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Booking</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Booking</label>
                        <p class="text-gray-900 font-mono">{{ $booking->booking_code }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                        @if ($booking->status == 'pending')
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800">
                                Pending
                            </span>
                        @elseif($booking->status == 'confirmed')
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800">
                                Confirmed
                            </span>
                        @elseif($booking->status == 'paid')
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                                Paid
                            </span>
                        @elseif($booking->status == 'active')
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-lime-100 text-lime-800">
                                Active
                            </span>
                        @elseif($booking->status == 'completed')
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-gray-100 text-gray-800">
                                Completed
                            </span>
                        @else
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800">
                                Cancelled
                            </span>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Mulai</label>
                        <p class="text-gray-900">{{ $booking->start_date->format('d F Y') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Durasi</label>
                        <p class="text-gray-900">{{ $booking->duration_months }} bulan</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Total Amount</label>
                        <p class="text-gray-900 font-semibold">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Admin Fee</label>
                        <p class="text-gray-900">Rp {{ number_format($booking->admin_fee, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pendapatan Anda</label>
                        <p class="text-gray-900 font-semibold text-green-600">Rp {{ number_format($booking->owner_amount, 0, ',', '.') }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Catatan</label>
                        <p class="text-gray-900">{{ $booking->notes ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Payment Info -->
            @if ($booking->payments->count() > 0)
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Pembayaran</h3>
                    <div class="space-y-4">
                        @foreach ($booking->payments as $payment)
                            <div class="p-4 bg-gray-50 rounded-lg">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Metode
                                            Pembayaran</label>
                                        <p class="text-gray-900 capitalize">
                                            {{ str_replace('_', ' ', $payment->payment_method) }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                                        @if ($payment->status == 'success')
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                                                Success
                                            </span>
                                        @elseif($payment->status == 'pending')
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800">
                                                Pending
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800">
                                                Failed
                                            </span>
                                        @endif
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Amount</label>
                                        <p class="text-gray-900">Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Bayar</label>
                                        <p class="text-gray-900">
                                            {{ $payment->paid_at ? $payment->paid_at->format('d F Y H:i') : '-' }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- User Info -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h4 class="font-semibold text-gray-900 mb-4">Informasi Penyewa</h4>
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-12 h-12 bg-lime-100 rounded-full flex items-center justify-center">
                        <span class="text-lime-600 font-bold">{{ substr($booking->tenant->full_name, 0, 2) }}</span>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">{{ $booking->tenant->full_name }}</div>
                        <div class="text-sm text-gray-600">{{ $booking->tenant->email }}</div>
                    </div>
                </div>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Telepon:</span>
                        <span class="text-gray-900">{{ $booking->tenant->phone ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Kos Info -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h4 class="font-semibold text-gray-900 mb-4">Informasi Kos</h4>
                <div class="space-y-3">
                    <div>
                        <div class="font-semibold text-gray-900">{{ $booking->kos->title }}</div>
                        <div class="text-sm text-gray-600">{{ $booking->kos->city }}</div>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Harga/bulan:</span>
                        <span class="text-gray-900">Rp
                            {{ number_format($booking->kos->price_per_month, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Tipe:</span>
                        <span class="text-gray-900 capitalize">{{ $booking->kos->room_type }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Kamar Mandi:</span>
                        <span class="text-gray-900 capitalize">{{ $booking->kos->bathroom_type }}</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h4 class="font-semibold text-gray-900 mb-4">Actions</h4>
                <div class="space-y-3">
                    @if($booking->status == 'pending')
                        <form method="POST" action="{{ route('owner.bookings.confirm', $booking) }}">
                            @csrf
                            <button type="submit"
                                class="w-full bg-green-600 text-white py-2 rounded-lg font-semibold hover:bg-green-700 transition">
                                Konfirmasi Booking
                            </button>
                        </form>
                        <form method="POST" action="{{ route('owner.bookings.cancel', $booking) }}">
                            @csrf
                            <button type="submit" onclick="return confirm('Apakah Anda yakin ingin membatalkan booking ini?')"
                                class="w-full bg-red-600 text-white py-2 rounded-lg font-semibold hover:bg-red-700 transition">
                                Batalkan Booking
                            </button>
                        </form>
                    @endif

                    @if($booking->status == 'confirmed')
                        <form method="POST" action="{{ route('owner.bookings.mark-active', $booking) }}">
                            @csrf
                            <button type="submit"
                                class="w-full bg-lime-600 text-white py-2 rounded-lg font-semibold hover:bg-lime-700 transition">
                                Tandai sebagai Active
                            </button>
                        </form>
                    @endif

                    @if($booking->status == 'active')
                        <form method="POST" action="{{ route('owner.bookings.mark-completed', $booking) }}">
                            @csrf
                            <button type="submit"
                                class="w-full bg-gray-600 text-white py-2 rounded-lg font-semibold hover:bg-gray-700 transition">
                                Tandai sebagai Selesai
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection