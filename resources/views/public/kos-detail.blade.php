@extends('layouts.app')

@section('title', $kos->title . ' - KosKuy')

@section('content')
    <!-- Breadcrumb -->
    <div class="pt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center space-x-2 text-sm text-gray-600">
                <a href="{{ route('home') }}" class="hover:text-lime-500 transition">Beranda</a>
                <span>›</span>
                <a href="{{ route('public.search') }}" class="hover:text-lime-500 transition">Cari Kos</a>
                <span>›</span>
                <a href="{{ route('public.kos.by-city', ['city' => $kos->city]) }}"
                    class="hover:text-lime-500 transition">{{ $kos->city }}</a>
                <span>›</span>
                <span class="text-gray-900 font-medium">{{ $kos->title }}</span>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Gallery -->
                    <div class="bg-white rounded-2xl overflow-hidden">
                        <div class="grid grid-cols-2 gap-2 p-2">
                            <div class="col-span-2 gallery-item overflow-hidden rounded-xl">
                                <img src="{{ $kos->images->first()->image_url ?? 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=800&h=500&fit=crop' }}"
                                    alt="{{ $kos->title }}" class="w-full h-96 object-cover cursor-pointer">
                            </div>
                            @foreach ($kos->images->skip(1)->take(4) as $image)
                                <div class="gallery-item overflow-hidden rounded-xl">
                                    <img src="{{ $image->image_url }}" alt="Kos Image"
                                        class="w-full h-48 object-cover cursor-pointer">
                                </div>
                            @endforeach
                            @if ($kos->images->count() > 5)
                                <div class="gallery-item overflow-hidden rounded-xl relative">
                                    <img src="{{ $kos->images->get(4)->image_url ?? 'https://images.unsplash.com/photo-1540518614846-7eded433c457?w=400&h=250&fit=crop' }}"
                                        alt="More Photos" class="w-full h-48 object-cover cursor-pointer">
                                    <div
                                        class="absolute inset-0 bg-black/60 flex items-center justify-center cursor-pointer hover:bg-black/70 transition">
                                        <span class="text-white font-semibold text-lg">+{{ $kos->images->count() - 5 }}
                                            Foto</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Header Info -->
                    <div class="bg-white rounded-2xl p-8">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $kos->title }}</h1>
                                <p class="text-gray-600 flex items-center text-lg">
                                    <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M10 2a6 6 0 00-6 6c0 4.5 6 10 6 10s6-5.5 6-10a6 6 0 00-6-6z" />
                                    </svg>
                                    {{ $kos->address }}, {{ $kos->city }}
                                </p>
                            </div>
                            <div class="flex items-center bg-lime-50 px-4 py-2 rounded-full">
                                <span class="text-yellow-400 mr-1 text-xl">★</span>
                                <span
                                    class="font-bold text-gray-900 text-lg">{{ number_format($kos->reviews->avg('rating') ?? 0, 1) }}</span>
                                <span class="text-gray-600 ml-1">({{ $kos->reviews->count() }} review)</span>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2 mb-6">
                            <span
                                class="bg-gray-100 text-gray-700 text-sm px-4 py-2 rounded-full font-medium">{{ ucfirst($kos->room_type) }}</span>
                            <span
                                class="bg-lime-50 text-lime-700 text-sm px-4 py-2 rounded-full font-medium">{{ $kos->total_rooms }}
                                kamar tersedia</span>
                        </div>

                        <div class="border-t border-gray-100 pt-6">
                            <h2 class="text-xl font-bold text-gray-900 mb-4">Deskripsi</h2>
                            <p class="text-gray-600 leading-relaxed">
                                {{ $kos->description ?? 'Kos nyaman dengan fasilitas lengkap di lokasi strategis.' }}
                            </p>
                        </div>
                    </div>

                    <!-- Facilities -->
                    <div class="bg-white rounded-2xl p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Fasilitas Kamar</h2>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                            @foreach ($kos->facilities->where('facility_type', 'room') as $facility)
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 bg-lime-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-6 h-6 text-lime-600" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-900">{{ $facility->name }}</div>
                                        <div class="text-sm text-gray-600">{{ $facility->description }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if ($kos->facilities->where('facility_type', 'shared')->count() > 0)
                            <div class="border-t border-gray-100 mt-8 pt-8">
                                <h3 class="text-xl font-bold text-gray-900 mb-6">Fasilitas Bersama</h3>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                    @foreach ($kos->facilities->where('facility_type', 'shared') as $facility)
                                        <div class="flex flex-col items-center text-center p-4 bg-gray-50 rounded-xl">
                                            <div
                                                class="w-10 h-10 bg-lime-400 rounded-full flex items-center justify-center mb-2">
                                                <svg class="w-5 h-5 text-gray-900" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </div>
                                            <span class="text-sm font-medium text-gray-900">{{ $facility->name }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Rules -->
                    @if ($kos->rules->count() > 0)
                        <div class="bg-white rounded-2xl p-8">
                            <h2 class="text-2xl font-bold text-gray-900 mb-6">Peraturan Kos</h2>
                            <div class="space-y-3">
                                @foreach ($kos->rules as $rule)
                                    <div class="flex items-start space-x-3">
                                        <div
                                            class="w-6 h-6 bg-lime-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                            <svg class="w-4 h-4 text-lime-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                        <p class="text-gray-700">{{ $rule->rule_description }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Location Map -->
                    <div class="bg-white rounded-2xl p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Lokasi</h2>
                        <div class="bg-gray-200 rounded-xl h-80 mb-6 flex items-center justify-center">
                            <p class="text-gray-500">Map Placeholder (Google Maps Integration)</p>
                        </div>
                        <div class="space-y-4">
                            <h3 class="font-bold text-gray-900 text-lg">Akses Terdekat:</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="flex items-center space-x-3 p-4 bg-gray-50 rounded-lg">
                                    <svg class="w-5 h-5 text-lime-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z">
                                        </path>
                                    </svg>
                                    <div>
                                        <div class="font-semibold text-gray-900">Kampus Terdekat</div>
                                        <div class="text-sm text-gray-600">Akses mudah ke area pendidikan</div>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3 p-4 bg-gray-50 rounded-lg">
                                    <svg class="w-5 h-5 text-lime-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2 6a2 2 0 012-2h5l2 2h5a2 2 0 012 2v6a2 2 0 01-2 2H4a2 2 0 01-2-2V6z">
                                        </path>
                                    </svg>
                                    <div>
                                        <div class="font-semibold text-gray-900">Minimarket</div>
                                        <div class="text-sm text-gray-600">Tersedia di sekitar lokasi</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Reviews -->
                    <div class="bg-white rounded-2xl p-8">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-2xl font-bold text-gray-900">Review Penghuni</h2>
                            <div class="flex items-center bg-lime-50 px-4 py-2 rounded-full">
                                <span class="text-yellow-400 mr-1 text-xl">★</span>
                                <span
                                    class="font-bold text-gray-900 text-lg">{{ number_format($kos->reviews->avg('rating') ?? 0, 1) }}</span>
                                <span class="text-gray-600 ml-1">({{ $kos->reviews->count() }} review)</span>
                            </div>
                        </div>

                        <!-- Review List -->
                        <div class="space-y-6">
                            @forelse($kos->reviews->take(3) as $review)
                                <div class="pb-6 border-b border-gray-100">
                                    <div class="flex items-start space-x-4">
                                        <div
                                            class="w-12 h-12 bg-lime-100 rounded-full flex items-center justify-center flex-shrink-0">
                                            <span
                                                class="text-lg font-bold text-lime-600">{{ substr($review->tenant->full_name, 0, 2) }}</span>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between mb-2">
                                                <div>
                                                    <div class="font-bold text-gray-900">{{ $review->tenant->full_name }}
                                                    </div>
                                                    <div class="text-sm text-gray-600">
                                                        {{ $review->created_at->format('d M Y') }}</div>
                                                </div>
                                                <div class="flex text-yellow-400">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                                    @endfor
                                                </div>
                                            </div>
                                            <p class="text-gray-700 leading-relaxed">
                                                {{ $review->review_text }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-8">
                                    <p class="text-gray-600">Belum ada review untuk kos ini.</p>
                                </div>
                            @endforelse
                        </div>

                        @if ($kos->reviews->count() > 3)
                            <button
                                class="w-full mt-6 text-lime-500 font-semibold py-3 border border-lime-500 rounded-lg hover:bg-lime-50 transition">
                                Lihat Semua Review
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Sidebar - Booking Card -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl p-6 sticky top-24 border border-gray-100">
                        <div class="mb-6">
                            <div class="flex items-baseline mb-2">
                                <span class="text-4xl font-bold text-gray-900">Rp
                                    {{ number_format($kos->price_per_month, 0, ',', '.') }}</span>
                                <span class="text-gray-600 ml-2">/bulan</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span class="inline-block w-2 h-2 bg-lime-400 rounded-full"></span>
                                <span class="text-sm text-lime-600 font-medium">{{ $kos->available_rooms }} kamar
                                    tersisa</span>
                            </div>
                        </div>

                        <div class="space-y-4 mb-6">
                            <div class="p-4 bg-gray-50 rounded-lg">
                                <div class="text-sm text-gray-600 mb-1">Tipe Kamar</div>
                                <div class="font-semibold text-gray-900">{{ ucfirst($kos->room_type) }}</div>
                            </div>
                            <div class="p-4 bg-gray-50 rounded-lg">
                                <div class="text-sm text-gray-600 mb-1">Kamar Mandi</div>
                                <div class="font-semibold text-gray-900">{{ $kos->bathroom_type }}</div>
                            </div>
                        </div>

                        <div class="space-y-3 mb-6">
                            @auth
                                @if (auth()->user()->role === 'tenant')
                                    <a href="{{ route('tenant.bookings.create', $kos) }}"
                                        class="w-full bg-lime-400 text-gray-900 py-4 rounded-lg font-bold hover:bg-lime-500 transition text-lg block text-center">
                                        Booking Sekarang
                                    </a>
                                @else
                                    <button
                                        class="w-full bg-lime-400 text-gray-900 py-4 rounded-lg font-bold hover:bg-lime-500 transition text-lg">
                                        Booking Sekarang
                                    </button>
                                @endif
                            @else
                                <a href="{{ route('login') }}"
                                    class="w-full bg-lime-400 text-gray-900 py-4 rounded-lg font-bold hover:bg-lime-500 transition text-lg block text-center">
                                    Booking Sekarang
                                </a>
                            @endauth

                            <button
                                class="w-full border-2 border-gray-900 text-gray-900 py-4 rounded-lg font-bold hover:bg-gray-900 hover:text-white transition text-lg">
                                Hubungi Pemilik
                            </button>
                        </div>

                        <div class="pt-6 border-t border-gray-100">
                            <div class="text-center">
                                <div class="text-sm text-gray-600 mb-2">Pemilik Kos</div>
                                <div class="flex items-center justify-center space-x-3">
                                    <div class="w-10 h-10 bg-lime-100 rounded-full flex items-center justify-center">
                                        <span
                                            class="font-bold text-lime-600">{{ substr($kos->owner->full_name, 0, 2) }}</span>
                                    </div>
                                    <div class="text-left">
                                        <div class="font-bold text-gray-900">{{ $kos->owner->full_name }}</div>
                                        <div class="text-xs text-gray-600">Verified Owner</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Similar Kos -->
            @if ($similarKos->count() > 0)
                <section class="mt-16">
                    <h2 class="text-3xl font-bold text-gray-900 mb-8">Kos Serupa di {{ $kos->city }}</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach ($similarKos as $similar)
                            <div
                                class="bg-white rounded-2xl overflow-hidden border border-gray-100 hover:shadow-lg transition">
                                <img src="{{ $similar->images->first()->image_url ?? 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=400&h=250&fit=crop' }}"
                                    alt="{{ $similar->title }}" class="h-48 w-full object-cover">
                                <div class="p-6">
                                    <div class="flex items-start justify-between mb-3">
                                        <h3 class="text-xl font-bold text-gray-900">{{ $similar->title }}</h3>
                                        <div class="flex items-center space-x-1">
                                            <span class="text-yellow-400">★</span>
                                            <span
                                                class="text-sm font-semibold">{{ number_format($similar->reviews->avg('rating') ?? 0, 1) }}</span>
                                        </div>
                                    </div>
                                    <p class="text-gray-600 text-sm mb-4">{{ $similar->city }}</p>
                                    <div class="flex flex-wrap gap-2 mb-4">
                                        <span
                                            class="bg-lime-50 text-lime-700 text-xs px-2 py-1 rounded">{{ ucfirst($similar->room_type) }}</span>
                                        @foreach ($similar->facilities->take(2) as $facility)
                                            <span
                                                class="bg-lime-50 text-lime-700 text-xs px-2 py-1 rounded">{{ $facility->name }}</span>
                                        @endforeach
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <span class="text-2xl font-bold text-gray-900">Rp
                                                {{ number_format($similar->price_per_month, 0, ',', '.') }}</span>
                                            <span class="text-gray-600">/bulan</span>
                                        </div>
                                        <a href="{{ route('public.kos.detail', $similar) }}"
                                            class="bg-lime-400 text-gray-900 px-4 py-2 rounded-lg font-semibold hover:bg-lime-500 transition">
                                            Detail
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
@endsection
