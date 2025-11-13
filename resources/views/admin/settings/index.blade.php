@extends('layouts.admin')

@section('title', 'Pengaturan Sistem - KosKuy')

@section('page-title', 'Pengaturan Sistem')
@section('page-description', 'Kelola pengaturan sistem aplikasi')

@section('content')
    <div class="max-w-4xl">
        <div class="bg-white rounded-2xl p-6 border border-gray-100">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Pengaturan Umum</h3>



            <form method="POST" action="{{ route('admin.settings.update') }}">
                @csrf

                <div class="space-y-6">
                    <!-- Commission Settings -->
                    <div class="border-b border-gray-200 pb-6">
                        <h4 class="font-semibold text-gray-900 mb-4">Pengaturan Komisi</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Persentase Komisi Admin (%)
                                </label>
                                <input type="number" name="settings[admin_commission_percentage]"
                                    value="{{ $settings->firstWhere('key', 'admin_commission_percentage')->value ?? '10' }}"
                                    min="0" max="100" step="0.1"
                                    class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400"
                                    required>
                                <p class="text-sm text-gray-600 mt-1">
                                    Persentase komisi yang didapat admin dari setiap transaksi
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Booking Settings -->
                    <div class="border-b border-gray-200 pb-6">
                        <h4 class="font-semibold text-gray-900 mb-4">Pengaturan Booking</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Durasi Minimal Booking (bulan)
                                </label>
                                <input type="number" name="settings[min_booking_duration]"
                                    value="{{ $settings->firstWhere('key', 'min_booking_duration')->value ?? '1' }}"
                                    min="1" max="12"
                                    class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400"
                                    required>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    Durasi Maksimal Booking (bulan)
                                </label>
                                <input type="number" name="settings[max_booking_duration]"
                                    value="{{ $settings->firstWhere('key', 'max_booking_duration')->value ?? '12' }}"
                                    min="1" max="24"
                                    class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400"
                                    required>
                            </div>
                        </div>
                    </div>

                    <!-- Verification Settings -->
                    <div class="pb-6">
                        <h4 class="font-semibold text-gray-900 mb-4">Pengaturan Verifikasi</h4>
                        <div class="flex items-center space-x-3">
                            <input type="hidden" name="settings[auto_verify_kos]" value="false">
                            <input type="checkbox" name="settings[auto_verify_kos]" value="true"
                                {{ ($settings->firstWhere('key', 'auto_verify_kos')->value ?? 'false') == 'true' ? 'checked' : '' }}
                                class="w-4 h-4 text-lime-500 border-gray-300 rounded focus:ring-lime-400">
                            <div>
                                <label class="text-sm font-semibold text-gray-700">Verifikasi Kos Otomatis</label>
                                <p class="text-sm text-gray-600">
                                    Kos akan otomatis terverifikasi setelah dibuat oleh pemilik
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <form action="{{ route('admin.settings.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mt-8 pt-6 border-t border-gray-200 flex justify-end">
                        <button type="submit"
                            class="bg-lime-400 text-gray-900 px-8 py-3 rounded-lg font-semibold hover:bg-lime-500 transition">
                            Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </form>
        </div>

        <!-- System Information -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 mt-6">
            <h3 class="text-lg font-bold text-gray-900 mb-6">Informasi Sistem</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Versi Aplikasi</label>
                    <p class="text-gray-900">1.0.0</p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Framework</label>
                    <p class="text-gray-900">Laravel {{ app()->version() }}</p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Environment</label>
                    <p class="text-gray-900">{{ app()->environment() }}</p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Waktu Server</label>
                    <p class="text-gray-900">{{ now()->format('d F Y H:i:s') }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
