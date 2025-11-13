@extends('layouts.app')

@section('title', 'Kos di ' . $city . ' - KosKuy')

@section('content')
    <div class="pt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-4xl font-bold text-gray-900 mb-2">Kos di {{ $city }}</h1>
                <p class="text-xl text-gray-600">Temukan pilihan kos terbaik di {{ $city }}</p>
            </div>

            <!-- Kos Listings -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($kosListings as $kos)
                    <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 hover:shadow-lg transition">
                        <img src="{{ $kos->images->first()->image_url ?? 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=400&h=250&fit=crop' }}"
                            alt="{{ $kos->title }}" class="h-48 w-full object-cover">
                        <div class="p-6">
                            <div class="flex items-start justify-between mb-3">
                                <h3 class="text-xl font-bold text-gray-900">{{ $kos->title }}</h3>
                                <div class="flex items-center space-x-1">
                                    <span class="text-yellow-400">★</span>
                                    <span
                                        class="text-sm font-semibold">{{ number_format($kos->reviews->avg('rating') ?? 0, 1) }}</span>
                                </div>
                            </div>
                            <p class="text-gray-600 text-sm mb-4">{{ $kos->address }}</p>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span
                                    class="bg-lime-50 text-lime-700 text-xs px-2 py-1 rounded">{{ ucfirst($kos->room_type) }}</span>
                                @foreach ($kos->facilities->take(2) as $facility)
                                    <span
                                        class="bg-lime-50 text-lime-700 text-xs px-2 py-1 rounded">{{ $facility->name }}</span>
                                @endforeach
                            </div>
                            <div class="flex items-center justify-between">
                                <div>
                                    <span class="text-2xl font-bold text-gray-900">Rp
                                        {{ number_format($kos->price_per_month, 0, ',', '.') }}</span>
                                    <span class="text-gray-600">/bulan</span>
                                </div>
                                <a href="{{ route('public.kos.detail', $kos) }}"
                                    class="bg-lime-400 text-gray-900 px-4 py-2 rounded-lg font-semibold hover:bg-lime-500 transition">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <svg class="w-24 h-24 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                            </path>
                        </svg>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Tidak ada kos di {{ $city }}</h3>
                        <p class="text-gray-600 mb-4">Coba cari di kota lain atau lihat semua kos yang tersedia.</p>
                        <a href="{{ route('public.search') }}"
                            class="bg-lime-400 text-gray-900 px-6 py-3 rounded-lg font-semibold hover:bg-lime-500 transition">
                            Cari Kos Lainnya
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if ($kosListings->hasPages())
                <div class="mt-8 flex justify-center">
                    <div class="flex space-x-2">
                        @if ($kosListings->onFirstPage())
                            <span class="px-4 py-2 border border-gray-200 rounded-lg text-gray-400">← Sebelumnya</span>
                        @else
                            <a href="{{ $kosListings->previousPageUrl() }}"
                                class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">←
                                Sebelumnya</a>
                        @endif

                        @foreach ($kosListings->getUrlRange(1, $kosListings->lastPage()) as $page => $url)
                            @if ($page == $kosListings->currentPage())
                                <span
                                    class="px-4 py-2 bg-lime-400 text-gray-900 rounded-lg font-semibold">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}"
                                    class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($kosListings->hasMorePages())
                            <a href="{{ $kosListings->nextPageUrl() }}"
                                class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">Selanjutnya
                                →</a>
                        @else
                            <span class="px-4 py-2 border border-gray-200 rounded-lg text-gray-400">Selanjutnya →</span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
