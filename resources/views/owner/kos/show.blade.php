@extends('layouts.owner')

@section('title', $kos->title . ' - KosKuy')

@section('page-title', $kos->title)
@section('page-description', 'Detail informasi kos')

@section('header-actions')
    <div class="flex space-x-3">
        <a href="{{ route('owner.kos.edit', $kos) }}"
            class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-semibold hover:bg-gray-300 transition">
            Edit
        </a>
        <a href="{{ route('owner.kos.index') }}"
            class="bg-lime-400 text-gray-900 px-6 py-2 rounded-lg font-semibold hover:bg-lime-500 transition">
            Kembali
        </a>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Images Gallery -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Galeri Foto</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @forelse($kos->images as $image)
                        <img src="{{ $image->image_url }}" alt="{{ $kos->title }}" 
                            class="w-full h-32 object-cover rounded-lg">
                    @empty
                        <div class="col-span-3 text-center py-8 text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <p>Belum ada foto</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Basic Information -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Dasar</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Kos</label>
                        <p class="text-gray-900">{{ $kos->title }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kota</label>
                        <p class="text-gray-900">{{ $kos->city }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat</label>
                        <p class="text-gray-900">{{ $kos->address }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi</label>
                        <p class="text-gray-900 whitespace-pre-line">{{ $kos->description }}</p>
                    </div>
                </div>
            </div>

            <!-- Room Information -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Kamar</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Harga/Bulan</label>
                        <p class="text-gray-900 font-semibold">Rp {{ number_format($kos->price_per_month, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Ukuran Kamar</label>
                        <p class="text-gray-900">{{ $kos->room_size }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Kamar</label>
                        <p class="text-gray-900 capitalize">{{ $kos->room_type }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kamar Mandi</label>
                        <p class="text-gray-900 capitalize">{{ $kos->bathroom_type }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Total Kamar</label>
                        <p class="text-gray-900">{{ $kos->total_rooms }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tersedia</label>
                        <p class="text-gray-900">{{ $kos->available_rooms }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                        @if ($kos->is_available)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                                Tersedia
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800">
                                Penuh
                            </span>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Verifikasi</label>
                        @if ($kos->is_verified)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-lime-100 text-lime-800">
                                Terverifikasi
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800">
                                Menunggu
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Facilities -->
            @if($kos->facilities->count() > 0)
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Fasilitas</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($kos->facilities as $facility)
                        <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                            <svg class="w-5 h-5 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-gray-900">{{ $facility->name }}</span>
                            <span class="text-xs text-gray-500 capitalize">({{ $facility->facility_type }})</span>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Rules -->
            @if($kos->rules->count() > 0)
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Peraturan</h3>
                <div class="space-y-3">
                    @foreach($kos->rules as $rule)
                        <div class="flex items-start space-x-3">
                            @if($rule->rule_type == 'allowed')
                                <svg class="w-5 h-5 text-green-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            @else
                                <svg class="w-5 h-5 text-red-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            @endif
                            <div>
                                <p class="text-gray-900">{{ $rule->rule_description }}</p>
                                <span class="text-xs text-gray-500 capitalize">{{ $rule->rule_type }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Statistics -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h4 class="font-semibold text-gray-900 mb-4">Statistik</h4>
                <div class="space-y-4">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Total Booking</span>
                        <span class="font-semibold text-gray-900">{{ $kos->bookings->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Active Booking</span>
                        <span class="font-semibold text-gray-900">{{ $kos->bookings->where('status', 'active')->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Total Reviews</span>
                        <span class="font-semibold text-gray-900">{{ $kos->reviews->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Rating Rata-rata</span>
                        <span class="font-semibold text-gray-900">
                            {{ number_format($kos->reviews->avg('rating') ?? 0, 1) }}/5
                        </span>
                    </div>
                </div>
            </div>

            <!-- Recent Bookings -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h4 class="font-semibold text-gray-900 mb-4">Booking Terbaru</h4>
                <div class="space-y-3">
                    @forelse($kos->bookings->take(3) as $booking)
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <div class="flex justify-between items-start mb-2">
                                <span class="font-semibold text-sm text-gray-900">{{ $booking->tenant->full_name }}</span>
                                <span class="text-xs px-2 py-1 rounded-full 
                                    {{ $booking->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $booking->status == 'confirmed' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $booking->status == 'active' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $booking->status == 'completed' ? 'bg-gray-100 text-gray-800' : '' }}
                                    {{ $booking->status == 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ $booking->status }}
                                </span>
                            </div>
                            <div class="text-xs text-gray-600">
                                {{ $booking->start_date->format('d M Y') }} • {{ $booking->duration_months }} bulan
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm text-center">Belum ada booking</p>
                    @endforelse
                </div>
            </div>

            <!-- Recent Reviews -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h4 class="font-semibold text-gray-900 mb-4">Review Terbaru</h4>
                <div class="space-y-3">
                    @forelse($kos->reviews->take(3) as $review)
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center justify-between mb-1">
                                <div class="flex items-center">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <svg class="w-3 h-3 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                    @endfor
                                </div>
                                <span class="text-xs text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-xs text-gray-600">{{ Str::limit($review->review_text, 60) }}</p>
                            <div class="text-xs text-gray-500 mt-1">- {{ $review->tenant->full_name }}</div>
                        </div>
                    @empty
                        <p class="text-gray-500 text-sm text-center">Belum ada review</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection