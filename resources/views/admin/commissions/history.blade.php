@extends('layouts.admin')

@section('title', 'Riwayat Komisi - KosKuy')

@section('page-title', 'Riwayat Komisi')
@section('page-description', 'Riwayat komisi yang sudah dibayar')

@section('header-actions')
    <a href="{{ route('admin.commissions.index') }}"
        class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-semibold hover:bg-gray-300 transition">
        Kembali ke Komisi
    </a>
@endsection

@section('content')
    <!-- Commissions Table -->
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Kode Booking</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Penyewa</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Kos</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Komisi</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Persentase</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Tanggal Dibayar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($commissions as $commission)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900">{{ $commission->booking->booking_code }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $commission->booking->tenant->full_name }}</div>
                                <div class="text-sm text-gray-600">{{ $commission->booking->tenant->email }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $commission->booking->kos->title }}</div>
                                <div class="text-sm text-gray-600">{{ $commission->booking->kos->city }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900">Rp
                                    {{ number_format($commission->commission_amount, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-gray-900">{{ $commission->commission_percentage }}%</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $commission->paid_at->format('d M Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak ada riwayat komisi</h3>
                                <p class="text-gray-600">Belum ada komisi yang dibayar.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if ($commissions->hasPages())
        <div class="mt-6 flex justify-between items-center">
            <div class="text-sm text-gray-600">
                Menampilkan {{ $commissions->firstItem() }} - {{ $commissions->lastItem() }} dari
                {{ $commissions->total() }} komisi
            </div>
            <div class="flex space-x-2">
                @if ($commissions->onFirstPage())
                    <span class="px-4 py-2 border border-gray-200 rounded-lg text-gray-400">Previous</span>
                @else
                    <a href="{{ $commissions->previousPageUrl() }}"
                        class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">Previous</a>
                @endif

                @foreach ($commissions->getUrlRange(1, $commissions->lastPage()) as $page => $url)
                    @if ($page == $commissions->currentPage())
                        <span
                            class="px-4 py-2 bg-lime-400 text-gray-900 rounded-lg font-semibold">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}"
                            class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($commissions->hasMorePages())
                    <a href="{{ $commissions->nextPageUrl() }}"
                        class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">Next</a>
                @else
                    <span class="px-4 py-2 border border-gray-200 rounded-lg text-gray-400">Next</span>
                @endif
            </div>
        </div>
    @endif
@endsection
