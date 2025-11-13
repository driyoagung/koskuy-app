@extends('layouts.owner')

@section('title', 'Reviews - KosKuy')

@section('page-title', 'Reviews')
@section('page-description', 'Ulasan dari penyewa kos Anda')

@section('content')
    <!-- Stats Summary -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <div class="text-center">
                <div class="text-3xl font-bold text-gray-900 mb-2">{{ number_format($averageRating, 1) }}/5</div>
                <div class="flex items-center justify-center mb-2">
                    @for ($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= floor($averageRating) ? 'text-yellow-400' : ($i <= $averageRating ? 'text-yellow-300' : 'text-gray-300') }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                </div>
                <div class="text-gray-600">Rating Rata-rata</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <div class="text-center">
                <div class="text-3xl font-bold text-gray-900 mb-2">{{ $reviews->total() }}</div>
                <div class="text-gray-600">Total Reviews</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <div class="text-center">
                <div class="text-3xl font-bold text-gray-900 mb-2">
                    {{ $reviews->where('rating', '>=', 4)->count() }}
                </div>
                <div class="text-gray-600">Reviews Positif</div>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <div class="text-center">
                <div class="text-3xl font-bold text-gray-900 mb-2">
                    {{ $reviews->where('rating', '<=', 2)->count() }}
                </div>
                <div class="text-gray-600">Reviews Negatif</div>
            </div>
        </div>
    </div>

    <!-- Rating Distribution -->
    <div class="bg-white rounded-2xl p-6 mb-6 border border-gray-100">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Distribusi Rating</h3>
        <div class="space-y-3">
            @for($i = 5; $i >= 1; $i--)
                @php
                    $count = $reviews->where('rating', $i)->count();
                    $percentage = $reviews->total() > 0 ? ($count / $reviews->total()) * 100 : 0;
                @endphp
                <div class="flex items-center space-x-3">
                    <div class="flex items-center w-16">
                        <span class="text-sm text-gray-600 w-4">{{ $i }}</span>
                        <svg class="w-4 h-4 text-yellow-400 ml-1" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                    <div class="flex-1 bg-gray-200 rounded-full h-2">
                        <div class="bg-yellow-400 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                    </div>
                    <div class="w-12 text-right">
                        <span class="text-sm text-gray-600">{{ $count }}</span>
                    </div>
                </div>
            @endfor
        </div>
    </div>

    <!-- Reviews List -->
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Penyewa</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Kos</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Rating</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Review</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Tanggal</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($reviews as $review)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-lime-100 rounded-full flex items-center justify-center">
                                        <span
                                            class="text-lime-600 font-bold text-sm">{{ substr($review->tenant->full_name, 0, 2) }}</span>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-900">{{ $review->tenant->full_name }}</div>
                                        <div class="text-sm text-gray-600">{{ $review->tenant->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $review->kos->title }}</div>
                                <div class="text-sm text-gray-600">{{ $review->kos->city }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                    <span class="ml-2 text-sm font-semibold text-gray-900">{{ $review->rating }}/5</span>
                                </div>
                                <div class="text-xs text-gray-500 mt-1">
                                    Kebersihan: {{ $review->cleanliness_rating }}/5 • 
                                    Fasilitas: {{ $review->facility_rating }}/5
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <p class="text-gray-900 text-sm">{{ Str::limit($review->review_text, 100) }}</p>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $review->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4">
                                @if ($review->is_approved)
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                                        Approved
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800">
                                        Pending
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                                    </path>
                                </svg>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum ada review</h3>
                                <p class="text-gray-600">Penyewa belum memberikan review untuk kos Anda.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if ($reviews->hasPages())
        <div class="mt-6 flex justify-between items-center">
            <div class="text-sm text-gray-600">
                Menampilkan {{ $reviews->firstItem() }} - {{ $reviews->lastItem() }} dari {{ $reviews->total() }}
                review
            </div>
            <div class="flex space-x-2">
                @if ($reviews->onFirstPage())
                    <span class="px-4 py-2 border border-gray-200 rounded-lg text-gray-400">Previous</span>
                @else
                    <a href="{{ $reviews->previousPageUrl() }}"
                        class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">Previous</a>
                @endif

                @foreach ($reviews->getUrlRange(1, $reviews->lastPage()) as $page => $url)
                    @if ($page == $reviews->currentPage())
                        <span
                            class="px-4 py-2 bg-lime-400 text-gray-900 rounded-lg font-semibold">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}"
                            class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($reviews->hasMorePages())
                    <a href="{{ $reviews->nextPageUrl() }}"
                        class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">Next</a>
                @else
                    <span class="px-4 py-2 border border-gray-200 rounded-lg text-gray-400">Next</span>
                @endif
            </div>
        </div>
    @endif
@endsection