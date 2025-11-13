@extends('layouts.app')

@section('title', 'KosKuy - Temukan Kos Impianmu')

@section('content')
    <!-- Hero Section -->
    <section class="pt-24 pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Left Content -->
                <div class="fade-in">
                    <div class="inline-flex items-center space-x-2 bg-lime-50 px-4 py-2 rounded-full mb-6">
                        <span class="w-2 h-2 bg-lime-400 rounded-full animate-pulse"></span>
                        <span class="text-sm font-medium text-gray-700">Platform Pencari Kos Terpercaya</span>
                    </div>

                    <h1 class="text-5xl md:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                        Temukan Kos<br />
                        <span class="text-lime-500">Impianmu</span> dengan Mudah
                    </h1>

                    <p class="text-xl text-gray-600 mb-10">
                        Ribuan pilihan kos nyaman dan terpercaya di seluruh Indonesia. Cari, bandingkan, dan booking dalam
                        hitungan menit.
                    </p>

                    <!-- Search Box -->
                    <div class="bg-white rounded-2xl shadow-xl p-6">
                        <form action="{{ route('public.search') }}" method="GET">
                            <div class="grid grid-cols-1 gap-4">
                                <div class="flex flex-col">
                                    <label class="text-sm font-medium text-gray-700 mb-2">Lokasi</label>
                                    <input type="text" name="city" placeholder="Cari kota atau area..."
                                        class="px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div class="flex flex-col">
                                        <label class="text-sm font-medium text-gray-700 mb-2">Tipe Kos</label>
                                        <select name="room_type"
                                            class="px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                                            <option value="">Semua Tipe</option>
                                            <option value="putra">Kos Putra</option>
                                            <option value="putri">Kos Putri</option>
                                            <option value="campur">Kos Campur</option>
                                        </select>
                                    </div>

                                    <div class="flex flex-col">
                                        <label class="text-sm font-medium text-gray-700 mb-2">Budget</label>
                                        <select name="max_price"
                                            class="px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                                            <option value="">Semua Harga</option>
                                            <option value="500000">
                                                < 500rb</option>
                                            <option value="1000000">500rb - 1jt</option>
                                            <option value="2000000">1jt - 2jt</option>
                                            <option value="2000001">> 2jt</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full mt-6 bg-lime-400 text-gray-900 px-8 py-4 rounded-lg font-semibold hover:bg-lime-500 transition text-lg">
                                Cari Kos Sekarang
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Right Image -->
                <div class="hidden lg:block">
                    <div class="relative">
                        <div class="absolute -top-6 -right-6 w-full h-full bg-lime-100 rounded-3xl"></div>
                        <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&h=700&fit=crop"
                            alt="Modern Kos Room" class="relative rounded-3xl shadow-2xl w-full h-[600px] object-cover">
                        <div class="absolute bottom-8 left-8 right-8 bg-white/90 backdrop-blur-sm rounded-2xl p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="text-2xl font-bold text-gray-900">{{ $stats['total_kos'] ?? '2500+' }}</div>
                                    <div class="text-gray-600">Kos Terverifikasi</div>
                                </div>
                                <div class="w-12 h-12 bg-lime-400 rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-gray-900" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold text-gray-900 mb-2">{{ $stats['total_kos'] ?? '5000+' }}</div>
                    <div class="text-gray-600">Kos Tersedia</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-gray-900 mb-2">{{ $stats['total_cities'] ?? '50+' }}</div>
                    <div class="text-gray-600">Kota</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-gray-900 mb-2">{{ $stats['total_users'] ?? '10k+' }}</div>
                    <div class="text-gray-600">Pengguna Aktif</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-gray-900 mb-2">{{ number_format($stats['avg_rating'] ?? 4.8, 1) }}
                    </div>
                    <div class="text-gray-600">Rating</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Kenapa Pilih KosKuy?</h2>
                <p class="text-xl text-gray-600">Kemudahan dan kenyamanan dalam satu platform</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl border border-gray-100 card-hover">
                    <div class="w-14 h-14 bg-lime-100 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Pencarian Mudah</h3>
                    <p class="text-gray-600">Filter canggih untuk menemukan kos sesuai kebutuhan dan budget Anda dengan
                        cepat.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl border border-gray-100 card-hover">
                    <div class="w-14 h-14 bg-lime-100 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Terpercaya & Aman</h3>
                    <p class="text-gray-600">Semua listing telah diverifikasi untuk menjamin keamanan dan kenyamanan Anda.
                    </p>
                </div>

                <div class="bg-white p-8 rounded-2xl border border-gray-100 card-hover">
                    <div class="w-14 h-14 bg-lime-100 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-7 h-7 text-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Booking Instan</h3>
                    <p class="text-gray-600">Proses booking cepat dan mudah tanpa ribet. Konfirmasi langsung dari pemilik
                        kos.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Listings -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-12">
                <div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-2">Kos Populer</h2>
                    <p class="text-gray-600">Pilihan favorit dari ribuan pencari kos</p>
                </div>
                <a href="{{ route('public.search') }}"
                    class="text-lime-500 font-semibold hover:text-lime-600 transition">Lihat Semua →</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($popularKos as $kos)
                    <div class="bg-white rounded-2xl overflow-hidden card-hover border border-gray-100">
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
                            <p class="text-gray-600 text-sm mb-4">{{ $kos->city }} • {{ $kos->address }}</p>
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
                        <p class="text-gray-600">Belum ada kos populer</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Cities Section -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Kos di Berbagai Kota</h2>
                <p class="text-xl text-gray-600">Temukan kos di kota favoritmu</p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach ($popularCities as $city)
                    <a href="{{ route('public.kos.by-city', ['city' => $city->city]) }}"
                        class="relative rounded-2xl overflow-hidden h-64 card-hover cursor-pointer group">
                        <img src="https://images.unsplash.com/photo-1555881400-74d7acaacd8b?w=400&h=300&fit=crop"
                            alt="{{ $city->city }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                        <div class="absolute bottom-6 left-6 text-white">
                            <h3 class="text-2xl font-bold mb-1">{{ $city->city }}</h3>
                            <p class="text-sm opacity-90">{{ $city->kos_count }} kos</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Cara Kerjanya</h2>
                <p class="text-xl text-gray-600">Tiga langkah mudah untuk menemukan kos impianmu</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 bg-lime-400 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-3xl font-bold text-gray-900">1</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Cari & Filter</h3>
                    <p class="text-gray-600 text-lg">
                        Gunakan filter canggih untuk menemukan kos sesuai lokasi, harga, dan fasilitas yang kamu butuhkan
                    </p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-lime-400 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-3xl font-bold text-gray-900">2</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Lihat Detail</h3>
                    <p class="text-gray-600 text-lg">
                        Jelajahi foto, fasilitas, review dari penghuni sebelumnya, dan lokasi kos secara lengkap
                    </p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-lime-400 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-3xl font-bold text-gray-900">3</span>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">Booking Langsung</h3>
                    <p class="text-gray-600 text-lg">
                        Hubungi pemilik kos atau booking langsung melalui platform. Mudah, cepat, dan aman!
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Apa Kata Mereka?</h2>
                <p class="text-xl text-gray-600">Pengalaman nyata dari pengguna KosKuy</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @forelse($recentReviews as $review)
                    <div class="bg-white p-8 rounded-2xl border border-gray-100">
                        <div class="flex items-center mb-4">
                            <div class="flex text-yellow-400">
                                @for ($i = 1; $i <= 5; $i++)
                                    <span>{{ $i <= $review->rating ? '★' : '☆' }}</span>
                                @endfor
                            </div>
                        </div>
                        <p class="text-gray-600 mb-6 text-lg">
                            "{{ Str::limit($review->review_text, 120) }}"
                        </p>
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-lime-100 rounded-full flex items-center justify-center mr-4">
                                <span
                                    class="text-lg font-bold text-lime-600">{{ substr($review->tenant->full_name, 0, 2) }}</span>
                            </div>
                            <div>
                                <div class="font-bold text-gray-900">{{ $review->tenant->full_name }}</div>
                                <div class="text-sm text-gray-600">Penghuni {{ $review->kos->title }}</div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <p class="text-gray-600">Belum ada review</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-gray-900 rounded-3xl p-12 md:p-16 text-center relative overflow-hidden">
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-0 left-0 w-64 h-64 bg-lime-400 rounded-full blur-3xl"></div>
                    <div class="absolute bottom-0 right-0 w-64 h-64 bg-lime-400 rounded-full blur-3xl"></div>
                </div>
                <div class="relative z-10">
                    <h2 class="text-4xl md:text-5xl font-bold text-white mb-6">
                        Siap Temukan Kos Impianmu?
                    </h2>
                    <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
                        Bergabunglah dengan ribuan pencari kos yang sudah menemukan tempat tinggal ideal mereka
                    </p>
                    @auth
                        <a href="{{ route('public.search') }}"
                            class="bg-lime-400 text-gray-900 px-8 py-4 rounded-lg font-semibold hover:bg-lime-500 transition text-lg">
                            Cari Kos Sekarang
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                            class="bg-lime-400 text-gray-900 px-8 py-4 rounded-lg font-semibold hover:bg-lime-500 transition text-lg">
                            Mulai Sekarang Gratis
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
@endsection
