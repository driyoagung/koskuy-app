@extends('layouts.admin')

@section('title', 'Detail Booking - KosKuy')

@section('page-title', 'Detail Booking')
@section('page-description', 'Informasi lengkap transaksi booking')

@section('header-actions')
    <a href="{{ route('admin.bookings.index') }}"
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
                        <p class="text-gray-900 font-semibold">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                        </p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Admin Fee</label>
                        <p class="text-gray-900">Rp {{ number_format($booking->admin_fee, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Owner Amount</label>
                        <p class="text-gray-900">Rp {{ number_format($booking->owner_amount, 0, ',', '.') }}</p>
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
                            <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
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
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kode
                                            Pembayaran</label>
                                        <p class="text-gray-900 font-mono">{{ $payment->payment_code ?? '-' }}</p>
                                    </div>
                                    <div class="md:col-span-2">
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
                </div>
            </div>

            <!-- Update Status Booking -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h4 class="font-semibold text-gray-900 mb-4">Update Status Booking</h4>
                <form method="POST" action="{{ route('admin.bookings.update-status', $booking) }}" class="space-y-3">
                    @csrf
                    @method('PUT')
                    <select name="status"
                        class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400 focus:border-transparent bg-gray-50 text-gray-900">
                        <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed
                        </option>
                        <option value="paid" {{ $booking->status == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="active" {{ $booking->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed
                        </option>
                        <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled
                        </option>
                    </select>
                    <button type="submit"
                        class="w-full bg-lime-400 text-gray-900 py-2.5 rounded-lg font-semibold hover:bg-lime-500 transition shadow-sm">
                        Update Status
                    </button>
                </form>
            </div>

            <!-- Update Payment -->
            @if ($booking->payments->count() > 0)
                @foreach ($booking->payments as $payment)
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h4 class="font-semibold text-gray-900 mb-4">Update Pembayaran</h4>
                        <form method="POST" action="{{ route('admin.payments.update', $payment) }}" class="space-y-3">
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Metode Pembayaran</label>
                                <select name="payment_method" required
                                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400 focus:border-transparent bg-gray-50 text-gray-900">
                                    <option value="bank_transfer"
                                        {{ $payment->payment_method == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer
                                    </option>
                                    <option value="e_wallet"
                                        {{ $payment->payment_method == 'e_wallet' ? 'selected' : '' }}>E-Wallet</option>
                                    <option value="credit_card"
                                        {{ $payment->payment_method == 'credit_card' ? 'selected' : '' }}>Credit Card
                                    </option>
                                    <option value="cash" {{ $payment->payment_method == 'cash' ? 'selected' : '' }}>Cash
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Status Pembayaran</label>
                                <select name="status" required
                                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400 focus:border-transparent bg-gray-50 text-gray-900">
                                    <option value="pending" {{ $payment->status == 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="success" {{ $payment->status == 'success' ? 'selected' : '' }}>Success
                                    </option>
                                    <option value="failed" {{ $payment->status == 'failed' ? 'selected' : '' }}>Failed
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Amount</label>
                                <input type="number" name="amount" value="{{ $payment->amount }}" required
                                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400 focus:border-transparent bg-gray-50 text-gray-900"
                                    placeholder="Masukkan jumlah">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Kode Pembayaran</label>
                                <input type="text" name="payment_code" value="{{ $payment->payment_code }}"
                                    class="w-full px-4 py-2.5 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400 focus:border-transparent bg-gray-50 text-gray-900"
                                    placeholder="Opsional">
                            </div>

                            <button type="submit"
                                class="w-full bg-lime-400 text-gray-900 py-2.5 rounded-lg font-semibold hover:bg-lime-500 transition shadow-sm">
                                Update Payment
                            </button>
                        </form>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
@endsection
