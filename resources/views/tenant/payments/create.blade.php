@extends('layouts.tenant')

@section('title', 'Pembayaran - KosKuy')

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Pembayaran Booking</h1>
            <p class="text-gray-600">Lakukan pembayaran untuk booking {{ $booking->kos->title }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Payment Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Informasi Pembayaran</h2>

                    <form method="POST" action="{{ route('tenant.payments.store', $booking) }}">
                        @csrf

                        <!-- Booking Summary -->
                        <div class="bg-gray-50 rounded-xl p-4 mb-6">
                            <div class="flex items-center space-x-4 mb-4">
                                @if ($booking->kos->images->count() > 0)
                                    <img src="{{ $booking->kos->images->first()->image_url }}"
                                        alt="{{ $booking->kos->title }}" class="w-16 h-16 rounded-lg object-cover">
                                @else
                                    <div class="w-16 h-16 rounded-lg bg-gray-200 flex items-center justify-center">
                                        <span class="text-gray-500 text-xs">No Image</span>
                                    </div>
                                @endif
                                <div>
                                    <h3 class="font-bold text-gray-900">{{ $booking->kos->title }}</h3>
                                    <p class="text-sm text-gray-600">{{ $booking->kos->city }}</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <span class="text-gray-600">Booking Code:</span>
                                    <div class="font-semibold">{{ $booking->booking_code }}</div>
                                </div>
                                <div>
                                    <span class="text-gray-600">Total Amount:</span>
                                    <div class="font-semibold text-lg text-lime-600">Rp
                                        {{ number_format($booking->total_amount, 0, ',', '.') }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Metode Pembayaran *</label>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <label class="relative">
                                    <input type="radio" name="payment_method" value="bank_transfer" class="sr-only"
                                        required>
                                    <div
                                        class="border-2 border-gray-200 rounded-xl p-4 text-center cursor-pointer hover:border-lime-400 payment-method-card">
                                        <div
                                            class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                                            <span class="text-blue-600 font-bold text-sm">BANK</span>
                                        </div>
                                        <div class="font-semibold text-gray-900">Transfer Bank</div>
                                        <div class="text-xs text-gray-600 mt-1">BCA, BNI, Mandiri, dll</div>
                                    </div>
                                </label>

                                <label class="relative">
                                    <input type="radio" name="payment_method" value="credit_card" class="sr-only"
                                        required>
                                    <div
                                        class="border-2 border-gray-200 rounded-xl p-4 text-center cursor-pointer hover:border-lime-400 payment-method-card">
                                        <div
                                            class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                                            <span class="text-purple-600 font-bold text-sm">CC</span>
                                        </div>
                                        <div class="font-semibold text-gray-900">Kartu Kredit</div>
                                        <div class="text-xs text-gray-600 mt-1">Visa, Mastercard</div>
                                    </div>
                                </label>

                                <label class="relative">
                                    <input type="radio" name="payment_method" value="e_wallet" class="sr-only" required>
                                    <div
                                        class="border-2 border-gray-200 rounded-xl p-4 text-center cursor-pointer hover:border-lime-400 payment-method-card">
                                        <div
                                            class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-2">
                                            <span class="text-green-600 font-bold text-sm">E-W</span>
                                        </div>
                                        <div class="font-semibold text-gray-900">E-Wallet</div>
                                        <div class="text-xs text-gray-600 mt-1">Gopay, OVO, Dana</div>
                                    </div>
                                </label>
                            </div>
                            @error('payment_method')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Payment Proof -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Bukti Pembayaran *</label>
                            <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center">
                                <svg class="w-12 h-12 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                    </path>
                                </svg>
                                <p class="text-gray-600 mb-2">Upload bukti pembayaran</p>
                                <p class="text-sm text-gray-500 mb-4">Format: URL screenshot/photo bukti transfer</p>
                                <input type="url" name="payment_proof"
                                    placeholder="https://example.com/bukti-pembayaran.jpg"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400"
                                    required>
                                @error('payment_proof')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Bank Transfer Instructions (shown when bank transfer selected) -->
                        <div id="bankInstructions" class="bg-blue-50 rounded-xl p-4 mb-6 hidden">
                            <h4 class="font-semibold text-blue-900 mb-2">Instruksi Transfer Bank:</h4>
                            <div class="space-y-2 text-sm text-blue-800">
                                <div>1. Lakukan transfer ke rekening berikut:</div>
                                <div class="font-mono bg-white p-2 rounded">BANK BCA - 1234567890 - PT. KosKuy Indonesia
                                </div>
                                <div>2. Jumlah transfer: <strong>Rp
                                        {{ number_format($booking->total_amount, 0, ',', '.') }}</strong></div>
                                <div>3. Upload bukti transfer di form atas</div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex space-x-4">
                            <a href="{{ route('tenant.bookings.show', $booking) }}"
                                class="flex-1 bg-white border border-gray-300 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-50 transition text-center">
                                Kembali
                            </a>
                            <button type="submit"
                                class="flex-1 bg-lime-400 text-gray-900 py-3 rounded-lg font-semibold hover:bg-lime-500 transition">
                                Konfirmasi Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Payment Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl p-6 border border-gray-100 sticky top-24">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Ringkasan Pembayaran</h3>

                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Harga sewa:</span>
                            <span class="font-semibold">Rp
                                {{ number_format($booking->kos->price_per_month * $booking->duration_months, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Biaya admin (10%):</span>
                            <span class="font-semibold">Rp {{ number_format($booking->admin_fee, 0, ',', '.') }}</span>
                        </div>
                        <div class="border-t border-gray-200 pt-2">
                            <div class="flex justify-between text-lg font-bold text-gray-900">
                                <span>Total:</span>
                                <span>Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="bg-yellow-50 rounded-xl p-4">
                        <h4 class="font-semibold text-yellow-900 mb-2">Perhatian:</h4>
                        <ul class="text-sm text-yellow-800 space-y-1">
                            <li>• Pembayaran akan diverifikasi dalam 1x24 jam</li>
                            <li>• Pastikan bukti transfer jelas terbaca</li>
                            <li>• Booking akan dibatalkan otomatis jika tidak dibayar dalam 24 jam</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const paymentMethods = document.querySelectorAll('input[name="payment_method"]');
            const bankInstructions = document.getElementById('bankInstructions');

            paymentMethods.forEach(method => {
                method.addEventListener('change', function() {
                    // Remove active class from all cards
                    document.querySelectorAll('.payment-method-card').forEach(card => {
                        card.classList.remove('border-lime-400', 'bg-lime-50');
                    });

                    // Add active class to selected card
                    if (this.checked) {
                        this.closest('label').querySelector('.payment-method-card').classList.add(
                            'border-lime-400', 'bg-lime-50');
                    }

                    // Show/hide bank instructions
                    if (this.value === 'bank_transfer') {
                        bankInstructions.classList.remove('hidden');
                    } else {
                        bankInstructions.classList.add('hidden');
                    }
                });
            });

            // Trigger change event on page load if any method is selected
            const selectedMethod = document.querySelector('input[name="payment_method"]:checked');
            if (selectedMethod) {
                selectedMethod.dispatchEvent(new Event('change'));
            }
        });
    </script>
@endpush
