@extends('layouts.admin')

@section('title', 'Detail Kos - KosKuy')

@section('page-title', 'Detail Kos')
@section('page-description', 'Lihat detail lengkap data kos')

@section('header-actions')
    <div class="flex space-x-2">
        @if (!$kos->is_verified)
            <form method="POST" action="{{ route('admin.kos.verify', $kos) }}" class="inline">
                @csrf
                <button type="submit"
                    class="bg-green-500 text-white px-6 py-2 rounded-lg font-semibold hover:bg-green-600 transition flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Verifikasi Kos</span>
                </button>
            </form>
        @else
            <form method="POST" action="{{ route('admin.kos.unverify', $kos) }}" class="inline">
                @csrf
                <button type="submit"
                    class="bg-yellow-500 text-white px-6 py-2 rounded-lg font-semibold hover:bg-yellow-600 transition flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                        </path>
                    </svg>
                    <span>Batalkan Verifikasi</span>
                </button>
            </form>
        @endif

        <form method="POST" action="{{ route('admin.kos.destroy', $kos) }}" class="inline"
            onsubmit="return confirm('Apakah Anda yakin ingin menghapus kos ini?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                class="bg-red-500 text-white px-6 py-2 rounded-lg font-semibold hover:bg-red-600 transition flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                    </path>
                </svg>
                <span>Hapus Kos</span>
            </button>
        </form>

        <a href="{{ route('admin.kos.index') }}"
            class="bg-gray-500 text-white px-6 py-2 rounded-lg font-semibold hover:bg-gray-600 transition flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
            </svg>
            <span>Kembali</span>
        </a>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Information -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Images Gallery -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Gambar Kos</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @forelse($kos->images as $image)
                        <img src="{{ $image->image_url }}" alt="Kos Image"
                            class="w-full h-32 object-cover rounded-lg cursor-pointer hover:opacity-80 transition">
                    @empty
                        <div class="col-span-full text-center py-8">
                            <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                </path>
                            </svg>
                            <p class="text-gray-600">Tidak ada gambar</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Basic Information -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Dasar</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm text-gray-600">Nama Kos</label>
                        <p class="font-semibold text-gray-900">{{ $kos->title }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Harga per Bulan</label>
                        <p class="font-semibold text-gray-900">Rp {{ number_format($kos->price_per_month, 0, ',', '.') }}
                        </p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Alamat</label>
                        <p class="font-semibold text-gray-900">{{ $kos->address }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Kota</label>
                        <p class="font-semibold text-gray-900">{{ $kos->city }}</p>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Tipe Kamar</label>
                        <span class="bg-lime-50 text-lime-700 text-sm px-3 py-1 rounded-full font-semibold">
                            {{ ucfirst($kos->room_type) }}
                        </span>
                    </div>
                    <div>
                        <label class="text-sm text-gray-600">Total Kamar</label>
                        <p class="font-semibold text-gray-900">{{ $kos->total_rooms }} Kamar</p>
                    </div>
                    <div class="md:col-span-2">
                        <label class="text-sm text-gray-600">Deskripsi</label>
                        <p class="text-gray-900 mt-1">{{ $kos->description ?? 'Tidak ada deskripsi' }}</p>
                    </div>
                </div>
            </div>

            <!-- Facilities -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Fasilitas</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    @forelse($kos->facilities as $facility)
                        <div class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                                </path>
                            </svg>
                            <span class="text-gray-900">{{ $facility->name }}</span>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-4">
                            <p class="text-gray-600">Tidak ada fasilitas</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Rules -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Peraturan</h3>
                <div class="space-y-2">
                    @forelse($kos->rules as $rule)
                    
                        <div class="flex items-start space-x-2">
                            <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z">
                                </path>
                            </svg>
                            <span class="text-gray-900">{{ $rule->rule_description }}</span>
                        </div>
                    @empty
                        <p class="text-gray-600 text-center py-4">Tidak ada peraturan</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Status Card -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Status</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Verifikasi</span>
                        @if ($kos->is_verified)
                            <span class="bg-lime-400 text-gray-900 px-3 py-1 rounded-full text-sm font-semibold">
                                Terverifikasi
                            </span>
                        @else
                            <span class="bg-yellow-400 text-gray-900 px-3 py-1 rounded-full text-sm font-semibold">
                                Pending
                            </span>
                        @endif
                    </div>

                    @if ($kos->is_verified && $kos->verified_by)
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Diverifikasi Oleh</span>
                            <span class="font-semibold text-gray-900">{{ $kos->verifier->full_name ?? 'Admin' }}</span>
                        </div>

                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Tanggal Verifikasi</span>
                            <span class="font-semibold text-gray-900">{{ $kos->verified_at->format('d M Y H:i') }}</span>
                        </div>
                    @endif

                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Rating</span>
                        <div class="flex items-center space-x-1">
                            <span class="text-yellow-500">★</span>
                            <span class="font-semibold text-gray-900">
                                {{ number_format($kos->reviews->avg('rating') ?? 0, 1) }}
                            </span>
                            <span class="text-gray-600 text-sm">
                                ({{ $kos->reviews->count() }} review)
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Owner Information -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Pemilik Kos</h3>
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-lime-400 rounded-full flex items-center justify-center">
                        <span class="text-gray-900 font-bold text-sm">
                            {{ substr($kos->owner->full_name, 0, 2) }}
                        </span>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">{{ $kos->owner->full_name }}</div>
                        <div class="text-sm text-gray-600">{{ $kos->owner->email }}</div>
                        <div class="text-sm text-gray-600">{{ $kos->owner->phone_number ?? 'No telepon tidak tersedia' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reviews Preview -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Ulasan Terbaru</h3>
                <div class="space-y-4">
                    @forelse($kos->reviews->take(3) as $review)
                        <div class="border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                            <div class="flex justify-between items-start mb-2">
                                <div class="font-semibold text-gray-900">{{ $review->user->full_name ?? 'Anonim' }}</div>
                                <div class="flex items-center space-x-1">
                                    <span class="text-yellow-500 text-sm">★</span>
                                    <span class="text-sm font-semibold text-gray-900">{{ $review->rating }}</span>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 line-clamp-2">{{ $review->comment }}</p>
                            <div class="text-xs text-gray-500 mt-1">{{ $review->created_at->format('d M Y') }}</div>
                        </div>
                    @empty
                        <p class="text-gray-600 text-center py-4">Belum ada ulasan</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
