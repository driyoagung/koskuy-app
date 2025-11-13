@extends('layouts.tenant')

@section('title', 'Pembayaran - KosKuy')

@section('content')
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Riwayat Pembayaran</h1>
        <p class="text-gray-600">Kelola semua pembayaran booking Anda</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl p-4 border border-gray-100">
            <div class="text-2xl font-bold text-gray-900">{{ $payments->total() }}</div>
            <div class="text-sm text-gray-600">Total Pembayaran</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100">
            <div class="text-2xl font-bold text-green-600">
                {{ $payments->where('status', 'success')->count() }}
            </div>
            <div class="text-sm text-gray-600">Berhasil</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100">
            <div class="text-2xl font-bold text-yellow-600">
                {{ $payments->where('status', 'pending')->count() }}
            </div>
            <div class="text-sm text-gray-600">Pending</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100">
            <div class="text-2xl font-bold text-red-600">
                {{ $payments->where('status', 'failed')->count() }}
            </div>
            <div class="text-sm text-gray-600">Gagal</div>
        </div>
    </div>

    <!-- Payments Table -->
    <div class="bg-white rounded-2xl overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Kos</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Kode Bayar</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Metode</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Jumlah</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($payments as $payment)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    @if ($payment->booking->kos->images->count() > 0)
                                        <img src="{{ $payment->booking->kos->images->first()->image_url }}"
                                            alt="{{ $payment->booking->kos->title }}"
                                            class="w-12 h-12 rounded-lg object-cover">
                                    @else
                                        <div class="w-12 h-12 rounded-lg bg-gray-200 flex items-center justify-center">
                                            <span class="text-gray-500 text-xs">No Image</span>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-semibold text-gray-900">{{ $payment->booking->kos->title }}</div>
                                        <div class="text-sm text-gray-600">{{ $payment->booking->kos->city }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-mono text-gray-900">{{ $payment->payment_code }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 capitalize">{{ $payment->payment_method }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold text-gray-900">Rp
                                    {{ number_format($payment->amount, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                            {{ $payment->status == 'success'
                                ? 'bg-green-100 text-green-800'
                                : ($payment->status == 'pending'
                                    ? 'bg-yellow-100 text-yellow-800'
                                    : 'bg-red-100 text-red-800') }}">
                                    {{ $payment->status == 'success' ? 'Berhasil' : ($payment->status == 'pending' ? 'Pending' : 'Gagal') }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">{{ $payment->created_at->format('d M Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $payment->created_at->format('H:i') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <a href="{{ route('tenant.bookings.show', $payment->booking) }}"
                                    class="text-lime-600 hover:text-lime-700 font-medium text-sm">
                                    Detail Booking
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg>
                                <p class="text-gray-600 mb-4">Belum ada riwayat pembayaran</p>
                                <a href="{{ route('tenant.bookings.index') }}"
                                    class="bg-lime-400 text-gray-900 px-6 py-2 rounded-lg font-semibold hover:bg-lime-500 transition">
                                    Lihat Bookings
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($payments->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
@endsection
