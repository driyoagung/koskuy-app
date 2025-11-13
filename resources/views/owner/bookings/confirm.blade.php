@extends('layouts.owner')

@section('title', 'Konfirmasi Booking - KosKuy')

@section('page-title', 'Konfirmasi Booking')
@section('page-description', 'Konfirmasi booking dari penyewa')

@section('header-actions')
    <a href="{{ route('owner.bookings.index') }}"
        class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-semibold hover:bg-gray-300 transition">
        Kembali
    </a>
@endsection

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <!-- Booking Summary -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Konfirmasi Booking</h2>
                <p class="text-gray-600">Konfirmasi booking dari penyewa berikut</p>
            </div>

            <!-- Booking Details -->
            <div class="bg-gray-50 rounded-xl p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Detail Booking</h3>
                
                <div class="space-y-4">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Kode Booking:</span>
                        <span class="font-semibold text-gray-900">{{ $booking->booking_code }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Penyewa:</span>
                        <span class="font-semibold text-gray-900">{{ $booking->tenant->full_name }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Kos:</span>
                        <span class="font-semibold text-gray-900">{{ $booking->kos->title }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tanggal Mulai:</span>
                        <span class="font-semibold text-gray-900">{{ $booking->start_date->format('d F Y') }}</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Durasi:</span>
                        <span class="font-semibold text-gray-900">{{ $booking->duration_months }} bulan</span>
                    </div>
                    
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total Pembayaran:</span>
                        <span class="font-semibold text-gray-900">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="flex justify-between border-t border-gray-200 pt-4">
                        <span class="text-gray-600">Pendapatan Anda:</span>
                        <span class="font-semibold text-green-600">Rp {{ number_format($booking->owner_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            <!-- Tenant Information -->
            <div class="bg-gray-50 rounded-xl p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Informasi Penyewa</h3>
                
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-lime-100 rounded-full flex items-center justify-center">
                        <span class="text-lime-600 font-bold">{{ substr($booking->tenant->full_name, 0, 2) }}</span>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">{{ $booking->tenant->full_name }}</div>
                        <div class="text-sm text-gray-600">{{ $booking->tenant->email }}</div>
                    </div>
                </div>
                
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Telepon:</span>
                        <span class="text-gray-900">{{ $booking->tenant->phone ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- Confirmation Form -->
            <form method="POST" action="{{ route('owner.bookings.confirm', $booking) }}">
                @csrf
                
                <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 mb-6">
                    <div class="flex items-start space-x-3">
                        <svg class="w-5 h-5 text-yellow-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        <div>
                            <h4 class="font-semibold text-yellow-800">Konfirmasi Booking</h4>
                            <p class="text-yellow-700 text-sm mt-1">
                                Dengan mengkonfirmasi booking ini, Anda menyetujui penyewa untuk menempati kos Anda sesuai dengan periode yang ditentukan.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="flex space-x-4">
                    <a href="{{ route('owner.bookings.index') }}"
                        class="flex-1 bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-300 transition text-center">
                        Batal
                    </a>
                    <button type="submit"
                        class="flex-1 bg-lime-400 text-gray-900 px-6 py-3 rounded-lg font-semibold hover:bg-lime-500 transition">
                        Konfirmasi Booking
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection