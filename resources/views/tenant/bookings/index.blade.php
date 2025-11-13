@extends('layouts.tenant')

@section('title', 'Bookings Saya - KosKuy')

@section('content')
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Bookings Saya</h1>
        <p class="text-gray-600">Kelola semua booking kos Anda</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl p-4 border border-gray-100">
            <div class="text-2xl font-bold text-gray-900">{{ $bookings->total() }}</div>
            <div class="text-sm text-gray-600">Total Bookings</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100">
            <div class="text-2xl font-bold text-green-600">
                {{ $bookings->where('status', 'active')->count() }}
            </div>
            <div class="text-sm text-gray-600">Aktif</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100">
            <div class="text-2xl font-bold text-yellow-600">
                {{ $bookings->whereIn('status', ['pending', 'confirmed'])->count() }}
            </div>
            <div class="text-sm text-gray-600">Pending</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100">
            <div class="text-2xl font-bold text-blue-600">
                {{ $bookings->where('status', 'completed')->count() }}
            </div>
            <div class="text-sm text-gray-600">Selesai</div>
        </div>
    </div>

    <!-- Bookings Table -->
    <div class="bg-white rounded-2xl overflow-hidden border border-gray-100">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Kos</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal Mulai</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Durasi</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Total</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Status</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($bookings as $booking)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    @if ($booking->kos->images->count() > 0)
                                        <img src="{{ $booking->kos->images->first()->image_url }}"
                                            alt="{{ $booking->kos->title }}" class="w-12 h-12 rounded-lg object-cover">
                                    @else
                                        <div class="w-12 h-12 rounded-lg bg-gray-200 flex items-center justify-center">
                                            <span class="text-gray-500 text-xs">No Image</span>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-semibold text-gray-900">{{ $booking->kos->title }}</div>
                                        <div class="text-sm text-gray-600">{{ $booking->kos->city }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">
                                    {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">{{ $booking->duration_months }} bulan</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold text-gray-900">Rp
                                    {{ number_format($booking->total_amount, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                            {{ $booking->status == 'active'
                                ? 'bg-green-100 text-green-800'
                                : ($booking->status == 'pending'
                                    ? 'bg-yellow-100 text-yellow-800'
                                    : ($booking->status == 'confirmed'
                                        ? 'bg-blue-100 text-blue-800'
                                        : ($booking->status == 'completed'
                                            ? 'bg-gray-100 text-gray-800'
                                            : ($booking->status == 'paid'
                                                ? 'bg-purple-100 text-purple-800'
                                                : 'bg-red-100 text-red-800')))) }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('tenant.bookings.show', $booking) }}"
                                        class="text-lime-600 hover:text-lime-700 font-medium text-sm">
                                        Detail
                                    </a>
                                    @if (in_array($booking->status, ['pending', 'confirmed']))
                                        <form method="POST" action="{{ route('tenant.bookings.cancel', $booking) }}"
                                            onsubmit="return confirm('Yakin ingin membatalkan booking?')">
                                            @csrf
                                            <button type="submit"
                                                class="text-red-600 hover:text-red-700 font-medium text-sm">
                                                Batalkan
                                            </button>
                                        </form>
                                    @endif
                                    @if ($booking->status == 'pending')
                                        <a href="{{ route('tenant.payments.create', $booking) }}"
                                            class="bg-lime-400 text-gray-900 px-3 py-1 rounded text-sm font-medium hover:bg-lime-500 transition">
                                            Bayar
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                                <p class="text-gray-600 mb-4">Belum ada bookings</p>
                                <a href="{{ route('tenant.search.index') }}"
                                    class="bg-lime-400 text-gray-900 px-6 py-2 rounded-lg font-semibold hover:bg-lime-500 transition">
                                    Cari Kos
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($bookings->hasPages())
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
@endsection
