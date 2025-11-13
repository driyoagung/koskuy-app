@extends('layouts.app')

@section('title', 'Cari Kos - KosKuy')

@section('content')
    <div class="pt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <form method="GET" action="{{ route('public.search') }}" id="searchForm">
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                    <!-- Sidebar Filter -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-2xl p-6 sticky top-24">
                            <h2 class="text-xl font-bold text-gray-900 mb-6">Filter Pencarian</h2>

                            <!-- Search -->
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Cari</label>
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Nama kos atau area..."
                                    class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                            </div>

                            <!-- Lokasi -->
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Lokasi</label>
                                <input type="text" name="city" value="{{ request('city') }}"
                                    placeholder="Cari kota..."
                                    class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                            </div>

                            <!-- Tipe Kos -->
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Kos</label>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="radio" name="room_type" value="all"
                                            {{ !request('room_type') || request('room_type') == 'all' ? 'checked' : '' }}
                                            class="w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400">
                                        <span class="ml-2 text-gray-700">Semua Tipe</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="room_type" value="putra"
                                            {{ request('room_type') == 'putra' ? 'checked' : '' }}
                                            class="w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400">
                                        <span class="ml-2 text-gray-700">Kos Putra</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="room_type" value="putri"
                                            {{ request('room_type') == 'putri' ? 'checked' : '' }}
                                            class="w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400">
                                        <span class="ml-2 text-gray-700">Kos Putri</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="room_type" value="campur"
                                            {{ request('room_type') == 'campur' ? 'checked' : '' }}
                                            class="w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400">
                                        <span class="ml-2 text-gray-700">Kos Campur</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Tipe Kamar Mandi -->
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Kamar Mandi</label>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="radio" name="bathroom_type" value="all"
                                            {{ !request('bathroom_type') || request('bathroom_type') == 'all' ? 'checked' : '' }}
                                            class="w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400">
                                        <span class="ml-2 text-gray-700">Semua Tipe</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="bathroom_type" value="dalam"
                                            {{ request('bathroom_type') == 'dalam' ? 'checked' : '' }}
                                            class="w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400">
                                        <span class="ml-2 text-gray-700">Kamar Mandi Dalam</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="bathroom_type" value="luar"
                                            {{ request('bathroom_type') == 'luar' ? 'checked' : '' }}
                                            class="w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400">
                                        <span class="ml-2 text-gray-700">Kamar Mandi Luar</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Range Harga -->
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Range Harga</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <input type="number" name="min_price" value="{{ request('min_price') }}"
                                        placeholder="Min"
                                        class="px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                                    <input type="number" name="max_price" value="{{ request('max_price') }}"
                                        placeholder="Max"
                                        class="px-3 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                                </div>
                            </div>

                            <!-- Fasilitas -->
                            <div class="mb-6">
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Fasilitas</label>
                                <div class="space-y-2">
                                    <label class="flex items-center">
                                        <input type="checkbox" name="facilities[]" value="wifi"
                                            {{ in_array('wifi', request('facilities', [])) ? 'checked' : '' }}
                                            class="w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400">
                                        <span class="ml-2 text-gray-700">WiFi</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="facilities[]" value="ac"
                                            {{ in_array('ac', request('facilities', [])) ? 'checked' : '' }}
                                            class="w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400">
                                        <span class="ml-2 text-gray-700">AC</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="facilities[]" value="parkir"
                                            {{ in_array('parkir', request('facilities', [])) ? 'checked' : '' }}
                                            class="w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400">
                                        <span class="ml-2 text-gray-700">Parkir</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="facilities[]" value="dapur"
                                            {{ in_array('dapur', request('facilities', [])) ? 'checked' : '' }}
                                            class="w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400">
                                        <span class="ml-2 text-gray-700">Dapur</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="facilities[]" value="laundry"
                                            {{ in_array('laundry', request('facilities', [])) ? 'checked' : '' }}
                                            class="w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400">
                                        <span class="ml-2 text-gray-700">Laundry</span>
                                    </label>

                                    <label class="flex items-center">
                                        <input type="checkbox" name="facilities[]" value="lemari"
                                            {{ in_array('lemari', request('facilities', [])) ? 'checked' : '' }}
                                            class="w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400">
                                        <span class="ml-2 text-gray-700">Lemari</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="checkbox" name="facilities[]" value="kasur"
                                            {{ in_array('kasur', request('facilities', [])) ? 'checked' : '' }}
                                            class="w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400">
                                        <span class="ml-2 text-gray-700">Kasur</span>
                                    </label>
                                </div>
                            </div>

                            <button type="submit"
                                class="w-full bg-lime-400 text-gray-900 py-3 rounded-lg font-semibold hover:bg-lime-500 transition">
                                Terapkan Filter
                            </button>
                            <a href="{{ route('public.search') }}"
                                class="w-full mt-2 text-gray-600 py-2 font-medium hover:text-lime-500 transition block text-center">
                                Reset Filter
                            </a>
                        </div>
                    </div>

                    <!-- Listing Results -->
                    <div class="lg:col-span-3">
                        <!-- Search Bar & Sorting -->
                        <div class="bg-white rounded-2xl p-6 mb-6">
                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                <div class="flex-1">
                                    <input type="text" name="search" value="{{ request('search') }}"
                                        placeholder="Cari nama kos atau area..."
                                        class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400"
                                        id="mainSearch">
                                </div>
                                <div class="flex gap-2">
                                    <select name="sort"
                                        class="px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>
                                            Urutkan: Terbaru</option>
                                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>
                                            Harga Terendah</option>
                                        <option value="price_high"
                                            {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi
                                        </option>
                                        <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Rating
                                            Tertinggi</option>
                                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nama A-Z
                                        </option>
                                    </select>
                                    <button type="submit"
                                        class="bg-lime-400 text-gray-900 px-6 py-3 rounded-lg font-semibold hover:bg-lime-500 transition whitespace-nowrap">
                                        Cari
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Filter Tags -->
                        @if (request()->anyFilled(['search', 'city', 'room_type', 'bathroom_type', 'min_price', 'max_price', 'facilities']))
                            <div class="mb-6">
                                <div class="flex flex-wrap gap-2">
                                    @if (request('search'))
                                        <span
                                            class="bg-lime-100 text-lime-800 px-3 py-1 rounded-full text-sm flex items-center">
                                            Pencarian: "{{ request('search') }}"
                                            <button type="button" onclick="removeFilter('search')"
                                                class="ml-2 text-lime-600 hover:text-lime-800">
                                                ×
                                            </button>
                                        </span>
                                    @endif

                                    @if (request('city'))
                                        <span
                                            class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm flex items-center">
                                            Lokasi: {{ request('city') }}
                                            <button type="button" onclick="removeFilter('city')"
                                                class="ml-2 text-blue-600 hover:text-blue-800">
                                                ×
                                            </button>
                                        </span>
                                    @endif

                                    @if (request('room_type') && request('room_type') != 'all')
                                        <span
                                            class="bg-purple-100 text-purple-800 px-3 py-1 rounded-full text-sm flex items-center">
                                            Tipe: {{ ucfirst(request('room_type')) }}
                                            <button type="button" onclick="removeFilter('room_type')"
                                                class="ml-2 text-purple-600 hover:text-purple-800">
                                                ×
                                            </button>
                                        </span>
                                    @endif

                                    @if (request('bathroom_type') && request('bathroom_type') != 'all')
                                        <span
                                            class="bg-orange-100 text-orange-800 px-3 py-1 rounded-full text-sm flex items-center">
                                            Kamar Mandi: {{ ucfirst(request('bathroom_type')) }}
                                            <button type="button" onclick="removeFilter('bathroom_type')"
                                                class="ml-2 text-orange-600 hover:text-orange-800">
                                                ×
                                            </button>
                                        </span>
                                    @endif

                                    @if (request('min_price'))
                                        <span
                                            class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm flex items-center">
                                            Min: Rp {{ number_format(request('min_price'), 0, ',', '.') }}
                                            <button type="button" onclick="removeFilter('min_price')"
                                                class="ml-2 text-green-600 hover:text-green-800">
                                                ×
                                            </button>
                                        </span>
                                    @endif

                                    @if (request('max_price'))
                                        <span
                                            class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm flex items-center">
                                            Max: Rp {{ number_format(request('max_price'), 0, ',', '.') }}
                                            <button type="button" onclick="removeFilter('max_price')"
                                                class="ml-2 text-green-600 hover:text-green-800">
                                                ×
                                            </button>
                                        </span>
                                    @endif

                                    @if (request('facilities'))
                                        @foreach (request('facilities') as $facility)
                                            <span
                                                class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm flex items-center">
                                                {{ ucfirst($facility) }}
                                                <button type="button"
                                                    onclick="removeFacilityFilter('{{ $facility }}')"
                                                    class="ml-2 text-gray-600 hover:text-gray-800">
                                                    ×
                                                </button>
                                            </span>
                                        @endforeach
                                    @endif

                                    <a href="{{ route('public.search') }}"
                                        class="text-red-600 hover:text-red-800 text-sm font-medium flex items-center">
                                        Hapus Semua Filter
                                    </a>
                                </div>
                            </div>
                        @endif

                        <div class="mb-4 text-gray-600">
                            Menampilkan <span class="font-semibold text-gray-900">{{ $totalCount }} kos</span>
                            @if (request('city'))
                                di {{ request('city') }}
                            @endif
                        </div>

                        <!-- Kos Listings -->
                        <div class="space-y-6">
                            @forelse($kosListings as $kos)
                                <div
                                    class="bg-white rounded-2xl overflow-hidden border border-gray-100 hover:shadow-lg transition">
                                    <div class="grid grid-cols-1 md:grid-cols-3">
                                        <img src="{{ $kos->images->first()->image_url ?? 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=400&h=300&fit=crop' }}"
                                            alt="{{ $kos->title }}" class="h-64 md:h-full w-full object-cover">
                                        <div class="col-span-2 p-6">
                                            <div class="flex items-start justify-between mb-3">
                                                <div>
                                                    <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $kos->title }}
                                                    </h3>
                                                    <p class="text-gray-600 flex items-center">
                                                        <svg class="w-4 h-4 mr-1" fill="currentColor"
                                                            viewBox="0 0 20 20">
                                                            <path
                                                                d="M10 2a6 6 0 00-6 6c0 4.5 6 10 6 10s6-5.5 6-10a6 6 0 00-6-6z" />
                                                        </svg>
                                                        {{ $kos->address }}, {{ $kos->city }}
                                                    </p>
                                                </div>
                                                <div class="flex items-center bg-lime-50 px-3 py-1 rounded-full">
                                                    <span class="text-yellow-400 mr-1">★</span>
                                                    <span
                                                        class="font-semibold text-gray-900">{{ number_format($kos->reviews->avg('rating') ?? 0, 1) }}</span>
                                                </div>
                                            </div>

                                            <div class="flex flex-wrap gap-2 mb-4">
                                                <span
                                                    class="bg-gray-100 text-gray-700 text-xs px-3 py-1 rounded-full">{{ ucfirst($kos->room_type) }}</span>
                                                <span
                                                    class="bg-gray-100 text-gray-700 text-xs px-3 py-1 rounded-full">{{ ucfirst($kos->bathroom_type) }}</span>
                                                @foreach ($kos->facilities->take(3) as $facility)
                                                    <span
                                                        class="bg-lime-50 text-lime-700 text-xs px-3 py-1 rounded-full">{{ $facility->name }}</span>
                                                @endforeach
                                                @if ($kos->facilities->count() > 3)
                                                    <span
                                                        class="bg-gray-100 text-gray-700 text-xs px-3 py-1 rounded-full">+{{ $kos->facilities->count() - 3 }}
                                                        lainnya</span>
                                                @endif
                                            </div>

                                            <p class="text-gray-600 mb-4 line-clamp-2">
                                                {{ $kos->description ?? 'Kos nyaman dengan fasilitas lengkap di lokasi strategis.' }}
                                            </p>

                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <span class="text-3xl font-bold text-gray-900">Rp
                                                        {{ number_format($kos->price_per_month, 0, ',', '.') }}</span>
                                                    <span class="text-gray-600">/bulan</span>
                                                    <div class="text-sm text-lime-600 font-medium mt-1">
                                                        {{ $kos->available_rooms }} kamar tersisa</div>
                                                </div>
                                                <a href="{{ route('public.kos.detail', $kos) }}"
                                                    class="bg-lime-400 text-gray-900 px-6 py-3 rounded-lg font-semibold hover:bg-lime-500 transition">
                                                    Lihat Detail
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="bg-white rounded-2xl p-12 text-center">
                                    <svg class="w-24 h-24 mx-auto mb-4 text-gray-400" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                        </path>
                                    </svg>
                                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Tidak ada kos ditemukan</h3>
                                    <p class="text-gray-600 mb-4">Coba ubah filter pencarian Anda atau lihat semua kos yang
                                        tersedia.</p>
                                    <a href="{{ route('public.search') }}"
                                        class="bg-lime-400 text-gray-900 px-6 py-3 rounded-lg font-semibold hover:bg-lime-500 transition">
                                        Lihat Semua Kos
                                    </a>
                                </div>
                            @endforelse
                        </div>

                        <!-- Pagination -->
                        @if ($kosListings->hasPages())
                            <div class="mt-8 flex justify-center">
                                <div class="flex space-x-2">
                                    @if ($kosListings->onFirstPage())
                                        <span class="px-4 py-2 border border-gray-200 rounded-lg text-gray-400">←
                                            Sebelumnya</span>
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
                                        <span class="px-4 py-2 border border-gray-200 rounded-lg text-gray-400">Selanjutnya
                                            →</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Auto submit form when filter changes
        document.addEventListener('DOMContentLoaded', function() {
            const filterForm = document.getElementById('searchForm');
            const inputs = filterForm.querySelectorAll(
                'input[type="text"], input[type="number"], input[type="radio"], input[type="checkbox"], select'
            );

            inputs.forEach(input => {
                if (input.type !== 'text' && input.id !== 'mainSearch') {
                    input.addEventListener('change', function() {
                        filterForm.submit();
                    });
                }
            });

            // Debounce search input
            let searchTimeout;
            const mainSearch = document.getElementById('mainSearch');
            if (mainSearch) {
                mainSearch.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => {
                        filterForm.submit();
                    }, 500);
                });
            }
        });

        // Function to remove individual filters
        function removeFilter(filterName) {
            const url = new URL(window.location.href);
            url.searchParams.delete(filterName);
            window.location.href = url.toString();
        }

        function removeFacilityFilter(facilityValue) {
            const url = new URL(window.location.href);
            const facilities = url.searchParams.getAll('facilities[]');
            const newFacilities = facilities.filter(f => f !== facilityValue);

            url.searchParams.delete('facilities[]');
            newFacilities.forEach(f => url.searchParams.append('facilities[]', f));

            window.location.href = url.toString();
        }
    </script>
@endpush
