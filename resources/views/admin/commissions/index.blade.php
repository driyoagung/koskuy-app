@extends('layouts.admin')

@section('title', 'Kelola Komisi - KosKuy')

@section('page-title', 'Kelola Komisi')
@section('page-description', 'Kelola komisi dari transaksi booking')

@section('content')
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-2xl font-bold text-gray-900">Rp {{ number_format($totalCommission, 0, ',', '.') }}</div>
                    <div class="text-gray-600">Total Komisi</div>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-2xl font-bold text-gray-900">Rp {{ number_format($pendingCommission, 0, ',', '.') }}
                    </div>
                    <div class="text-gray-600">Komisi Pending</div>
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
                    <div class="text-2xl font-bold text-gray-900">Rp {{ number_format($paidCommission, 0, ',', '.') }}</div>
                    <div class="text-gray-600">Komisi Dibayar</div>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl p-6 mb-6 border border-gray-100">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <select name="status"
                class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
            </select>

            <button type="submit"
                class="bg-lime-400 text-gray-900 px-6 py-2 rounded-lg font-semibold hover:bg-lime-500 transition">
                Filter
            </button>
            <a href="{{ route('admin.commissions.history') }}"
                class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-semibold hover:bg-gray-300 transition text-center">
                Riwayat Dibayar
            </a>
        </form>
    </div>

    <!-- Commissions Table -->
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">
                            <input type="checkbox" id="selectAll"
                                class="w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400">
                        </th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Kode Booking</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Penyewa</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Kos</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Komisi</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Persentase</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Status</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Tanggal</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-gray-900">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($commissions as $commission)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <input type="checkbox" name="commission_ids[]" value="{{ $commission->id }}"
                                    class="commission-checkbox w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400">
                            </td>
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
                            <td class="px-6 py-4">
                                @if ($commission->status == 'pending')
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800">
                                        Pending
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                                        Paid
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $commission->calculated_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    @if ($commission->status == 'pending')
                                        <form method="POST"
                                            action="{{ route('admin.commissions.mark-paid', $commission) }}"
                                            class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1 bg-lime-100 text-lime-700 rounded-lg text-sm font-semibold hover:bg-lime-200 transition">
                                                Tandai Dibayar
                                            </button>
                                        </form>
                                    @else
                                        <span
                                            class="text-sm text-gray-500">{{ $commission->paid_at->format('d M Y') }}</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                    </path>
                                </svg>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak ada komisi</h3>
                                <p class="text-gray-600">Belum ada komisi yang tercatat.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bulk Actions -->
    @if ($commissions->count() > 0)
        <div class="mt-6 flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <form method="POST" action="{{ route('admin.commissions.mark-multiple-paid') }}" id="bulkPayForm">
                    @csrf
                    <input type="hidden" name="commission_ids" id="bulkCommissionIds">
                    <button type="submit" id="bulkPayButton"
                        class="bg-lime-400 text-gray-900 px-6 py-2 rounded-lg font-semibold hover:bg-lime-500 transition opacity-50 cursor-not-allowed">
                        Tandai yang Dipilih sebagai Dibayar
                    </button>
                </form>
            </div>

            <!-- Pagination -->
            @if ($commissions->hasPages())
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
            @endif
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const selectAll = document.getElementById('selectAll');
            const checkboxes = document.querySelectorAll('.commission-checkbox');
            const bulkPayButton = document.getElementById('bulkPayButton');
            const bulkCommissionIds = document.getElementById('bulkCommissionIds');

            // Select all functionality
            selectAll.addEventListener('change', function() {
                checkboxes.forEach(checkbox => {
                    checkbox.checked = selectAll.checked;
                });
                updateBulkPayButton();
            });

            // Individual checkbox functionality
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    updateBulkPayButton();
                    // Update select all checkbox
                    const allChecked = Array.from(checkboxes).every(cb => cb.checked);
                    const someChecked = Array.from(checkboxes).some(cb => cb.checked);
                    selectAll.checked = allChecked;
                    selectAll.indeterminate = someChecked && !allChecked;
                });
            });

            // Update bulk pay button state
            function updateBulkPayButton() {
                const checkedBoxes = Array.from(checkboxes).filter(cb => cb.checked);
                const hasPending = checkedBoxes.some(cb => {
                    const row = cb.closest('tr');
                    return row.querySelector('span').textContent.includes('Pending');
                });

                if (checkedBoxes.length > 0 && hasPending) {
                    bulkPayButton.disabled = false;
                    bulkPayButton.classList.remove('opacity-50', 'cursor-not-allowed');
                    bulkPayButton.classList.add('cursor-pointer');

                    // Update hidden input with selected IDs
                    const selectedIds = checkedBoxes.map(cb => cb.value);
                    bulkCommissionIds.value = JSON.stringify(selectedIds);
                } else {
                    bulkPayButton.disabled = true;
                    bulkPayButton.classList.add('opacity-50', 'cursor-not-allowed');
                    bulkPayButton.classList.remove('cursor-pointer');
                    bulkCommissionIds.value = '';
                }
            }

            // Bulk pay form submission
            document.getElementById('bulkPayForm').addEventListener('submit', function(e) {
                if (!bulkCommissionIds.value) {
                    e.preventDefault();
                    alert('Pilih setidaknya satu komisi yang akan ditandai sebagai dibayar.');
                }
            });
        });
    </script>
@endpush
