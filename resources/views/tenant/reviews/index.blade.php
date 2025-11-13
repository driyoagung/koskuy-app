@extends('layouts.tenant')

@section('title', 'Reviews Saya - KosKuy')

@section('content')
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Reviews Saya</h1>
        <p class="text-gray-600">Lihat dan kelola semua review yang telah Anda berikan</p>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
        <div class="bg-white rounded-xl p-4 border border-gray-100">
            <div class="text-2xl font-bold text-gray-900">{{ $reviews->total() }}</div>
            <div class="text-sm text-gray-600">Total Reviews</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100">
            <div class="text-2xl font-bold text-yellow-600">
                {{ number_format($reviews->avg('rating') ?? 0, 1) }}
            </div>
            <div class="text-sm text-gray-600">Rating Rata-rata</div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100">
            <div class="text-2xl font-bold text-lime-600">
                {{ $reviews->where('is_approved', true)->count() }}
            </div>
            <div class="text-sm text-gray-600">Review Disetujui</div>
        </div>
    </div>

    <!-- Reviews List -->
    <div class="space-y-6">
        @forelse($reviews as $review)
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-start space-x-4 flex-1">
                        @if ($review->kos->images->count() > 0)
                            <img src="{{ $review->kos->images->first()->image_url }}" alt="{{ $review->kos->title }}"
                                class="w-16 h-16 rounded-lg object-cover">
                        @else
                            <div class="w-16 h-16 rounded-lg bg-gray-200 flex items-center justify-center">
                                <span class="text-gray-500 text-xs">No Image</span>
                            </div>
                        @endif
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-gray-900">{{ $review->kos->title }}</h3>
                            <p class="text-gray-600">{{ $review->kos->city }}</p>
                            <div class="flex items-center space-x-2 mt-1">
                                <div class="flex text-yellow-400">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                    @endfor
                                </div>
                                <span class="text-sm text-gray-500">{{ $review->created_at->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                    <span
                        class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                {{ $review->is_approved ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                        {{ $review->is_approved ? 'Disetujui' : 'Menunggu' }}
                    </span>
                </div>

                <!-- Review Text -->
                @if ($review->review_text)
                    <div class="mb-4">
                        <p class="text-gray-700 leading-relaxed">{{ $review->review_text }}</p>
                    </div>
                @endif

                <!-- Detailed Ratings -->
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-4">
                    <div class="text-center">
                        <div class="text-sm text-gray-600 mb-1">Kebersihan</div>
                        <div class="flex justify-center text-yellow-400">
                            @for ($i = 1; $i <= 5; $i++)
                                <span>{{ $i <= $review->cleanliness_rating ? '★' : '☆' }}</span>
                            @endfor
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="text-sm text-gray-600 mb-1">Fasilitas</div>
                        <div class="flex justify-center text-yellow-400">
                            @for ($i = 1; $i <= 5; $i++)
                                <span>{{ $i <= $review->facility_rating ? '★' : '☆' }}</span>
                            @endfor
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="text-sm text-gray-600 mb-1">Keamanan</div>
                        <div class="flex justify-center text-yellow-400">
                            @for ($i = 1; $i <= 5; $i++)
                                <span>{{ $i <= $review->security_rating ? '★' : '☆' }}</span>
                            @endfor
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="text-sm text-gray-600 mb-1">Lokasi</div>
                        <div class="flex justify-center text-yellow-400">
                            @for ($i = 1; $i <= 5; $i++)
                                <span>{{ $i <= $review->location_rating ? '★' : '☆' }}</span>
                            @endfor
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="text-sm text-gray-600 mb-1">Pemilik</div>
                        <div class="flex justify-center text-yellow-400">
                            @for ($i = 1; $i <= 5; $i++)
                                <span>{{ $i <= $review->owner_rating ? '★' : '☆' }}</span>
                            @endfor
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                    <a href="{{ route('public.kos.detail', $review->kos) }}"
                        class="text-lime-600 hover:text-lime-700 font-medium text-sm">
                        Lihat Kos
                    </a>
                    <a href="{{ route('tenant.bookings.show', $review->booking_id) }}"
                        class="text-gray-600 hover:text-gray-700 font-medium text-sm">
                        Lihat Booking
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl p-12 text-center">
                <svg class="w-24 h-24 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                    </path>
                </svg>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum ada review</h3>
                <p class="text-gray-600 mb-4">Anda belum memberikan review untuk kos manapun.</p>
                <a href="{{ route('tenant.bookings.index') }}"
                    class="bg-lime-400 text-gray-900 px-6 py-3 rounded-lg font-semibold hover:bg-lime-500 transition">
                    Lihat Bookings
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if ($reviews->hasPages())
        <div class="mt-8">
            {{ $reviews->links() }}
        </div>
    @endif
@endsection
