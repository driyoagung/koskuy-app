@extends('layouts.admin')

@section('title', 'Kelola Kos - KosKuy')

@section('page-title', 'Kelola Kos')
@section('page-description', 'Kelola semua data kos yang terdaftar')

@section('header-actions')
    <button
        class="bg-lime-400 text-gray-900 px-6 py-2 rounded-lg font-semibold hover:bg-lime-500 transition flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        <span>Tambah Kos</span>
    </button>
@endsection

@section('content')
    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl p-6 mb-6 border border-gray-100">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kos..."
                class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">

            <select name="city"
                class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                <option value="">Semua Kota</option>
                <option value="Jakarta" {{ request('city') == 'Jakarta' ? 'selected' : '' }}>Jakarta</option>
                <option value="Bandung" {{ request('city') == 'Bandung' ? 'selected' : '' }}>Bandung</option>
                <option value="Yogyakarta" {{ request('city') == 'Yogyakarta' ? 'selected' : '' }}>Yogyakarta</option>
                <option value="Surabaya" {{ request('city') == 'Surabaya' ? 'selected' : '' }}>Surabaya</option>
            </select>

            <select name="room_type"
                class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                <option value="">Semua Tipe</option>
                <option value="putra" {{ request('room_type') == 'putra' ? 'selected' : '' }}>Kos Putra</option>
                <option value="putri" {{ request('room_type') == 'putri' ? 'selected' : '' }}>Kos Putri</option>
                <option value="campur" {{ request('room_type') == 'campur' ? 'selected' : '' }}>Kos Campur</option>
            </select>

            <select name="verified"
                class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                <option value="">Semua Status</option>
                <option value="1" {{ request('verified') == '1' ? 'selected' : '' }}>Terverifikasi</option>
                <option value="0" {{ request('verified') == '0' ? 'selected' : '' }}>Belum Diverifikasi</option>
            </select>

            <button type="submit"
                class="bg-lime-400 text-gray-900 px-6 py-2 rounded-lg font-semibold hover:bg-lime-500 transition">
                Filter
            </button>
        </form>
    </div>

    <!-- Kos Cards Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6">
        @forelse($kosListings as $kos)
            <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 hover:shadow-lg transition">
                <div class="relative">
                    <img src="{{ $kos->images->first()->image_url ?? 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=400&h=200&fit=crop' }}"
                        alt="{{ $kos->title }}" class="w-full h-48 object-cover">
                    <div class="absolute top-4 right-4">
                        @if ($kos->is_verified)
                            <span
                                class="bg-lime-400 text-gray-900 px-3 py-1 rounded-full text-xs font-semibold">Terverifikasi</span>
                        @else
                            <span
                                class="bg-yellow-400 text-gray-900 px-3 py-1 rounded-full text-xs font-semibold">Pending</span>
                        @endif
                    </div>
                </div>
                <div class="p-6">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 mb-1">{{ $kos->title }}</h3>
                            <p class="text-sm text-gray-600">{{ $kos->city }}</p>
                        </div>
                        <div class="flex items-center space-x-1 bg-yellow-50 px-2 py-1 rounded-full">
                            <span class="text-yellow-500 text-sm">★</span>
                            <span
                                class="text-sm font-semibold text-gray-900">{{ number_format($kos->reviews->avg('rating') ?? 0, 1) }}</span>
                        </div>
                    </div>

                    <div class="flex items-center space-x-2 mb-3">
                        <span class="bg-lime-50 text-lime-700 text-xs px-2 py-1 rounded-full">
                            {{ ucfirst($kos->room_type) }}
                        </span>
                        <span class="text-gray-600 text-sm">• {{ $kos->total_rooms }} Kamar</span>
                    </div>

                    <div class="text-2xl font-bold text-gray-900 mb-4">
                        Rp {{ number_format($kos->price_per_month, 0, ',', '.') }}<span
                            class="text-sm text-gray-600 font-normal">/bulan</span>
                    </div>

                    <div class="flex space-x-2">
                        <a href="{{ route('admin.kos.show', $kos) }}"
                            class="flex-1 bg-lime-400 text-gray-900 py-2 rounded-lg font-semibold hover:bg-lime-500 transition text-sm text-center">
                            Detail
                        </a>
                        @if (!$kos->is_verified)
                            <form method="POST" action="{{ route('admin.kos.verify', $kos) }}" class="inline">
                                @csrf
                                <button type="submit"
                                    class="px-4 border border-green-200 rounded-lg hover:bg-green-50 transition">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('admin.kos.destroy', $kos) }}" class="inline"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus kos ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-4 border border-gray-200 rounded-lg hover:bg-red-50 transition">
                                <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                    </path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <svg class="w-24 h-24 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                    </path>
                </svg>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak ada kos</h3>
                <p class="text-gray-600 mb-4">Belum ada kos yang terdaftar.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if ($kosListings->hasPages())
        <div class="mt-8 flex justify-center">
            <div class="flex space-x-2">
                @if ($kosListings->onFirstPage())
                    <span class="px-4 py-2 border border-gray-200 rounded-lg text-gray-400">Previous</span>
                @else
                    <a href="{{ $kosListings->previousPageUrl() }}"
                        class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">Previous</a>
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
                        class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">Next</a>
                @else
                    <span class="px-4 py-2 border border-gray-200 rounded-lg text-gray-400">Next</span>
                @endif
            </div>
        </div>
    @endif
@endsection
