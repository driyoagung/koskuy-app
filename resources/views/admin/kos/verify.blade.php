@extends('layouts.admin')

@section('title', 'Verifikasi Kos - KosKuy')

@section('page-title', 'Verifikasi Kos')
@section('page-description', 'Verifikasi data kos sebelum ditampilkan ke publik')

@section('header-actions')
    <a href="{{ route('admin.kos.show', $kos) }}"
        class="bg-gray-500 text-white px-6 py-2 rounded-lg font-semibold hover:bg-gray-600 transition flex items-center space-x-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
            </path>
        </svg>
        <span>Kembali ke Detail</span>
    </a>
@endsection

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl p-6 border border-gray-100 mb-6">
            <div class="text-center mb-6">
                <div class="w-20 h-20 bg-lime-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Verifikasi Kos</h2>
                <p class="text-gray-600">Pastikan data kos sudah lengkap dan sesuai sebelum diverifikasi</p>
            </div>

            <!-- Kos Information Summary -->
            <div class="bg-gray-50 rounded-xl p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Data Kos</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Nama Kos:</span>
                        <span class="font-semibold text-gray-900">{{ $kos->title }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Pemilik:</span>
                        <span class="font-semibold text-gray-900">{{ $kos->owner->full_name }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Lokasi:</span>
                        <span class="font-semibold text-gray-900">{{ $kos->city }}, {{ $kos->address }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Harga:</span>
                        <span class="font-semibold text-gray-900">Rp
                            {{ number_format($kos->price_per_month, 0, ',', '.') }}/bulan</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tipe:</span>
                        <span class="font-semibold text-gray-900">{{ ucfirst($kos->room_type) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total Kamar:</span>
                        <span class="font-semibold text-gray-900">{{ $kos->total_rooms }} Kamar</span>
                    </div>
                </div>
            </div>

            <!-- Verification Checklist -->
            <div class="bg-gray-50 rounded-xl p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Checklist Verifikasi</h3>
                <div class="space-y-3">
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" id="check1" class="w-5 h-5 text-lime-500 rounded focus:ring-lime-400">
                        <label for="check1" class="text-gray-900">Data kos lengkap dan valid</label>
                    </div>
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" id="check2" class="w-5 h-5 text-lime-500 rounded focus:ring-lime-400">
                        <label for="check2" class="text-gray-900">Foto kos jelas dan sesuai</label>
                    </div>
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" id="check3" class="w-5 h-5 text-lime-500 rounded focus:ring-lime-400">
                        <label for="check3" class="text-gray-900">Fasilitas sesuai deskripsi</label>
                    </div>
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" id="check4" class="w-5 h-5 text-lime-500 rounded focus:ring-lime-400">
                        <label for="check4" class="text-gray-900">Harga sesuai dengan lokasi dan fasilitas</label>
                    </div>
                    <div class="flex items-center space-x-3">
                        <input type="checkbox" id="check5" class="w-5 h-5 text-lime-500 rounded focus:ring-lime-400">
                        <label for="check5" class="text-gray-900">Tidak mengandung konten yang melanggar</label>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-center space-x-4">
                <form method="POST" action="{{ route('admin.kos.verify', $kos) }}" class="inline" id="verifyForm">
                    @csrf
                    <button type="button" onclick="confirmVerification()"
                        class="bg-lime-400 text-gray-900 px-8 py-3 rounded-lg font-semibold hover:bg-lime-500 transition flex items-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Verifikasi Kos</span>
                    </button>
                </form>

                <a href="{{ route('admin.kos.show', $kos) }}"
                    class="bg-gray-500 text-white px-8 py-3 rounded-lg font-semibold hover:bg-gray-600 transition flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                    <span>Batal</span>
                </a>
            </div>
        </div>

        <!-- Quick Preview -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Pratinjau Kos</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <img src="{{ $kos->images->first()->image_url ?? 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=400&h=300&fit=crop' }}"
                        alt="{{ $kos->title }}" class="w-full h-48 object-cover rounded-lg">
                </div>
                <div>
                    <h4 class="text-xl font-bold text-gray-900 mb-2">{{ $kos->title }}</h4>
                    <p class="text-gray-600 mb-3">{{ $kos->city }}</p>
                    <div class="flex items-center space-x-2 mb-3">
                        <span class="bg-lime-50 text-lime-700 text-sm px-3 py-1 rounded-full">
                            {{ ucfirst($kos->room_type) }}
                        </span>
                        <span class="text-gray-600 text-sm">• {{ $kos->total_rooms }} Kamar</span>
                    </div>
                    <div class="text-2xl font-bold text-gray-900">
                        Rp {{ number_format($kos->price_per_month, 0, ',', '.') }}<span
                            class="text-sm text-gray-600 font-normal">/bulan</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function confirmVerification() {
            if (confirm(
                    'Apakah Anda yakin ingin memverifikasi kos ini? Kos akan ditampilkan ke publik setelah diverifikasi.'
                )) {
                document.getElementById('verifyForm').submit();
            }
        }
    </script>
@endpush
