@extends('layouts.tenant')

@section('title', 'Booking Kos - KosKuy')

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Booking Kos</h1>
            <p class="text-gray-600">Lengkapi data booking untuk {{ $kos->title }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Booking Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Data Booking</h2>

                    <form method="POST" action="{{ route('tenant.bookings.store', $kos) }}">
                        @csrf

                        <!-- Kos Info -->
                        <div class="bg-gray-50 rounded-xl p-4 mb-6">
                            <div class="flex items-center space-x-4">
                                @if ($kos->images->count() > 0)
                                    <img src="{{ $kos->images->first()->image_url }}" alt="{{ $kos->title }}"
                                        class="w-16 h-16 rounded-lg object-cover">
                                @else
                                    <div class="w-16 h-16 rounded-lg bg-gray-200 flex items-center justify-center">
                                        <span class="text-gray-500 text-xs">No Image</span>
                                    </div>
                                @endif
                                <div>
                                    <h3 class="font-bold text-gray-900">{{ $kos->title }}</h3>
                                    <p class="text-sm text-gray-600">{{ $kos->city }}</p>
                                    <p class="text-lg font-bold text-lime-600">Rp
                                        {{ number_format($kos->price_per_month, 0, ',', '.') }}/bulan</p>
                                </div>
                            </div>
                        </div>

                        <!-- Start Date -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Mulai Sewa *</label>
                            <input type="date" name="start_date" min="{{ \Carbon\Carbon::tomorrow()->format('Y-m-d') }}"
                                class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400"
                                required>
                            @error('start_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Duration -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Durasi Sewa (bulan) *</label>
                            <select name="duration_months"
                                class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400"
                                required>
                                <option value="">Pilih Durasi</option>
                                @for ($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}">{{ $i }} bulan</option>
                                @endfor
                            </select>
                            @error('duration_months')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Price Calculation -->
                        <div class="bg-lime-50 rounded-xl p-4 mb-6">
                            <h3 class="font-bold text-gray-900 mb-3">Rincian Biaya</h3>
                            <div class="space-y-2">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Harga per bulan:</span>
                                    <span class="font-semibold">Rp
                                        {{ number_format($kos->price_per_month, 0, ',', '.') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Durasi:</span>
                                    <span id="duration-display" class="font-semibold">-</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Biaya admin (10%):</span>
                                    <span id="admin-fee" class="font-semibold">-</span>
                                </div>
                                <div class="border-t border-gray-200 pt-2">
                                    <div class="flex justify-between text-lg font-bold text-gray-900">
                                        <span>Total:</span>
                                        <span id="total-amount">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex space-x-4">
                            <a href="{{ route('public.kos.detail', $kos) }}"
                                class="flex-1 bg-white border border-gray-300 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-50 transition text-center">
                                Kembali
                            </a>
                            <button type="submit"
                                class="flex-1 bg-lime-400 text-gray-900 py-3 rounded-lg font-semibold hover:bg-lime-500 transition">
                                Lanjutkan Booking
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Kos Details Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl p-6 border border-gray-100 sticky top-24">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Detail Kos</h3>

                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Tipe Kos:</span>
                            <span class="font-semibold">{{ ucfirst($kos->room_type) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Kamar Mandi:</span>
                            <span class="font-semibold">{{ $kos->bathroom_type }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Ukuran Kamar:</span>
                            <span class="font-semibold">{{ $kos->room_size }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Kamar Tersedia:</span>
                            <span class="font-semibold text-lime-600">{{ $kos->available_rooms }}</span>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <h4 class="font-semibold text-gray-900 mb-3">Fasilitas Utama</h4>
                        <div class="space-y-2">
                            @foreach ($kos->facilities->take(5) as $facility)
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-lime-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-sm text-gray-700">{{ $facility->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const pricePerMonth = {{ $kos->price_per_month }};
            const durationSelect = document.querySelector('select[name="duration_months"]');
            const durationDisplay = document.getElementById('duration-display');
            const adminFee = document.getElementById('admin-fee');
            const totalAmount = document.getElementById('total-amount');

            function calculateTotal() {
                const duration = parseInt(durationSelect.value) || 0;
                const subtotal = pricePerMonth * duration;
                const adminFeeAmount = subtotal * 0.10; // 10% admin fee
                const total = subtotal + adminFeeAmount;

                durationDisplay.textContent = duration + ' bulan';
                adminFee.textContent = 'Rp ' + adminFeeAmount.toLocaleString('id-ID');
                totalAmount.textContent = 'Rp ' + total.toLocaleString('id-ID');
            }

            durationSelect.addEventListener('change', calculateTotal);

            // Initial calculation
            calculateTotal();
        });
    </script>
@endpush
