@extends('layouts.tenant')

@section('title', 'Beri Review - KosKuy')

@section('content')
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Beri Review</h1>
            <p class="text-gray-600">Bagikan pengalaman Anda menginap di {{ $booking->kos->title }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Review Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Review Kos</h2>

                    <form method="POST" action="{{ route('tenant.reviews.store', $booking) }}">
                        @csrf

                        <!-- Kos Info -->
                        <div class="bg-gray-50 rounded-xl p-4 mb-6">
                            <div class="flex items-center space-x-4">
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
                                    <p class="text-sm text-gray-500">Booking: {{ $booking->booking_code }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Overall Rating -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-3">Rating Keseluruhan *</label>
                            <div class="flex items-center space-x-1" id="overall-rating">
                                @for ($i = 1; $i <= 5; $i++)
                                    <button type="button" class="text-3xl rating-star transition"
                                        data-rating="{{ $i }}"
                                        onclick="setRating({{ $i }})">☆</button>
                                @endfor
                            </div>
                            <input type="hidden" name="rating" id="rating-input" required>
                            @error('rating')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Detailed Ratings -->
                        <div class="space-y-6 mb-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Kebersihan</label>
                                <div class="flex items-center space-x-1" id="cleanliness-rating">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <button type="button" class="text-xl rating-star transition"
                                            data-rating="{{ $i }}"
                                            onclick="setDetailedRating('cleanliness', {{ $i }})">☆</button>
                                    @endfor
                                </div>
                                <input type="hidden" name="cleanliness_rating" id="cleanliness-input" required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Fasilitas</label>
                                <div class="flex items-center space-x-1" id="facility-rating">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <button type="button" class="text-xl rating-star transition"
                                            data-rating="{{ $i }}"
                                            onclick="setDetailedRating('facility', {{ $i }})">☆</button>
                                    @endfor
                                </div>
                                <input type="hidden" name="facility_rating" id="facility-input" required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Keamanan</label>
                                <div class="flex items-center space-x-1" id="security-rating">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <button type="button" class="text-xl rating-star transition"
                                            data-rating="{{ $i }}"
                                            onclick="setDetailedRating('security', {{ $i }})">☆</button>
                                    @endfor
                                </div>
                                <input type="hidden" name="security_rating" id="security-input" required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Lokasi</label>
                                <div class="flex items-center space-x-1" id="location-rating">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <button type="button" class="text-xl rating-star transition"
                                            data-rating="{{ $i }}"
                                            onclick="setDetailedRating('location', {{ $i }})">☆</button>
                                    @endfor
                                </div>
                                <input type="hidden" name="location_rating" id="location-input" required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Pemilik</label>
                                <div class="flex items-center space-x-1" id="owner-rating">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <button type="button" class="text-xl rating-star transition"
                                            data-rating="{{ $i }}"
                                            onclick="setDetailedRating('owner', {{ $i }})">☆</button>
                                    @endfor
                                </div>
                                <input type="hidden" name="owner_rating" id="owner-input" required>
                            </div>
                        </div>

                        <!-- Review Text -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Ulasan (Opsional)</label>
                            <textarea name="review_text" rows="4" placeholder="Bagikan pengalaman Anda menginap di kos ini..."
                                class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400"></textarea>
                            @error('review_text')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex space-x-4">
                            <a href="{{ route('tenant.bookings.show', $booking) }}"
                                class="flex-1 bg-white border border-gray-300 text-gray-700 py-3 rounded-lg font-semibold hover:bg-gray-50 transition text-center">
                                Kembali
                            </a>
                            <button type="submit"
                                class="flex-1 bg-lime-400 text-gray-900 py-3 rounded-lg font-semibold hover:bg-lime-500 transition">
                                Kirim Review
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Guidelines -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl p-6 border border-gray-100 sticky top-24">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Panduan Review</h3>

                    <div class="space-y-4 text-sm text-gray-600">
                        <div class="flex items-start space-x-2">
                            <div
                                class="w-5 h-5 bg-lime-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="text-lime-600 text-xs">✓</span>
                            </div>
                            <p>Berikan penilaian yang jujur berdasarkan pengalaman nyata</p>
                        </div>
                        <div class="flex items-start space-x-2">
                            <div
                                class="w-5 h-5 bg-lime-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="text-lime-600 text-xs">✓</span>
                            </div>
                            <p>Fokus pada aspek kebersihan, fasilitas, keamanan, lokasi, dan pelayanan pemilik</p>
                        </div>
                        <div class="flex items-start space-x-2">
                            <div
                                class="w-5 h-5 bg-lime-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="text-lime-600 text-xs">✓</span>
                            </div>
                            <p>Gunakan bahasa yang sopan dan konstruktif</p>
                        </div>
                        <div class="flex items-start space-x-2">
                            <div
                                class="w-5 h-5 bg-lime-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <span class="text-lime-600 text-xs">✓</span>
                            </div>
                            <p>Review akan membantu calon penghuni lainnya</p>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <h4 class="font-semibold text-gray-900 mb-2">Rating Guide:</h4>
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center space-x-2">
                                <span class="text-yellow-400">★</span>
                                <span>Sangat Buruk</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="text-yellow-400">★★</span>
                                <span>Buruk</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="text-yellow-400">★★★</span>
                                <span>Cukup</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="text-yellow-400">★★★★</span>
                                <span>Baik</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="text-yellow-400">★★★★★</span>
                                <span>Sangat Baik</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let currentRatings = {
            overall: 0,
            cleanliness: 0,
            facility: 0,
            security: 0,
            location: 0,
            owner: 0
        };

        function setRating(rating) {
            currentRatings.overall = rating;
            document.getElementById('rating-input').value = rating;

            // Update stars display
            const stars = document.querySelectorAll('#overall-rating .rating-star');
            stars.forEach((star, index) => {
                if (index < rating) {
                    star.textContent = '★';
                    star.classList.add('text-yellow-400');
                } else {
                    star.textContent = '☆';
                    star.classList.remove('text-yellow-400');
                }
            });
        }

        function setDetailedRating(type, rating) {
            currentRatings[type] = rating;
            document.getElementById(`${type}-input`).value = rating;

            // Update stars display
            const stars = document.querySelectorAll(`#${type}-rating .rating-star`);
            stars.forEach((star, index) => {
                if (index < rating) {
                    star.textContent = '★';
                    star.classList.add('text-yellow-400');
                } else {
                    star.textContent = '☆';
                    star.classList.remove('text-yellow-400');
                }
            });
        }

        // Initialize all ratings to 0
        document.addEventListener('DOMContentLoaded', function() {
            setRating(0);
            setDetailedRating('cleanliness', 0);
            setDetailedRating('facility', 0);
            setDetailedRating('security', 0);
            setDetailedRating('location', 0);
            setDetailedRating('owner', 0);
        });
    </script>
@endpush
