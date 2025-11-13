@extends('layouts.app')

@section('title', 'FAQ - KosKuy')

@section('content')
    <!-- Hero Section -->
    <section class="pt-32 pb-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold text-gray-900 mb-6">FAQ</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Pertanyaan yang sering diajukan tentang KosKuy
            </p>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Search FAQ -->
            <div class="mb-12">
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Cari Pertanyaan</h3>
                    <input type="text" placeholder="Ketik pertanyaan Anda..."
                        class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                </div>
            </div>

            <!-- FAQ Categories -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
                <div class="bg-lime-50 rounded-2xl p-6 text-center cursor-pointer hover:bg-lime-100 transition">
                    <div class="w-12 h-12 bg-lime-400 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Untuk Pencari Kos</h3>
                    <p class="text-sm text-gray-600">Panduan bagi yang mencari kos</p>
                </div>

                <div class="bg-lime-50 rounded-2xl p-6 text-center cursor-pointer hover:bg-lime-100 transition">
                    <div class="w-12 h-12 bg-lime-400 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Untuk Pemilik Kos</h3>
                    <p class="text-sm text-gray-600">Panduan bagi pemilik kos</p>
                </div>

                <div class="bg-lime-50 rounded-2xl p-6 text-center cursor-pointer hover:bg-lime-100 transition">
                    <div class="w-12 h-12 bg-lime-400 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-gray-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900 mb-2">Keamanan & Pembayaran</h3>
                    <p class="text-sm text-gray-600">Tentang keamanan dan pembayaran</p>
                </div>
            </div>

            <!-- FAQ List -->
            <div class="space-y-4">
                <!-- For Kos Seekers -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Untuk Pencari Kos</h3>
                    <div class="space-y-4">
                        <details class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                            <summary class="font-semibold text-gray-900 cursor-pointer flex justify-between items-center">
                                Bagaimana cara mencari kos yang sesuai?
                                <svg class="w-5 h-5 text-lime-500 transition-transform duration-300" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </summary>
                            <div class="mt-4 text-gray-600 space-y-2">
                                <p>Anda bisa mencari kos dengan beberapa cara:</p>
                                <ul class="list-disc list-inside ml-4 space-y-1">
                                    <li>Gunakan fitur pencarian di halaman utama</li>
                                    <li>Filter berdasarkan lokasi, harga, dan fasilitas</li>
                                    <li>Lihat rekomendasi kos populer</li>
                                    <li>Jelajahi kos berdasarkan kota</li>
                                </ul>
                            </div>
                        </details>

                        <details class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                            <summary class="font-semibold text-gray-900 cursor-pointer flex justify-between items-center">
                                Apakah semua kos di KosKuy sudah terverifikasi?
                                <svg class="w-5 h-5 text-lime-500 transition-transform duration-300" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </summary>
                            <div class="mt-4 text-gray-600">
                                <p>Ya, semua kos yang ditampilkan di platform KosKuy telah melalui proses verifikasi oleh
                                    tim
                                    kami. Kami memastikan:</p>
                                <ul class="list-disc list-inside ml-4 mt-2 space-y-1">
                                    <li>Data kos valid dan akurat</li>
                                    <li>Foto-foto asli dan terkini</li>
                                    <li>Informasi fasilitas sesuai kenyataan</li>
                                    <li>Pemilik kos terverifikasi</li>
                                </ul>
                            </div>
                        </details>

                        <details class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                            <summary class="font-semibold text-gray-900 cursor-pointer flex justify-between items-center">
                                Bagaimana cara booking kos?
                                <svg class="w-5 h-5 text-lime-500 transition-transform duration-300" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </summary>
                            <div class="mt-4 text-gray-600 space-y-2">
                                <p>Proses booking kos di KosKuy sangat mudah:</p>
                                <ol class="list-decimal list-inside ml-4 space-y-2">
                                    <li>Login atau daftar akun KosKuy</li>
                                    <li>Cari dan pilih kos yang diinginkan</li>
                                    <li>Klik tombol "Booking Sekarang"</li>
                                    <li>Isi formulir booking dengan data yang valid</li>
                                    <li>Lakukan pembayaran sesuai instruksi</li>
                                    <li>Tunggu konfirmasi dari pemilik kos</li>
                                </ol>
                            </div>
                        </details>
                    </div>
                </div>

                <!-- For Kos Owners -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Untuk Pemilik Kos</h3>
                    <div class="space-y-4">
                        <details class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                            <summary class="font-semibold text-gray-900 cursor-pointer flex justify-between items-center">
                                Bagaimana cara mendaftarkan kos saya?
                                <svg class="w-5 h-5 text-lime-500 transition-transform duration-300" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </summary>
                            <div class="mt-4 text-gray-600 space-y-2">
                                <p>Untuk mendaftarkan kos:</p>
                                <ol class="list-decimal list-inside ml-4 space-y-2">
                                    <li>Daftar akun sebagai pemilik kos</li>
                                    <li>Verifikasi email dan lengkapi profil</li>
                                    <li>Klik "Tambah Kos" di dashboard</li>
                                    <li>Isi informasi kos secara lengkap</li>
                                    <li>Upload foto-foto kos yang jelas</li>
                                    <li>Submit untuk proses verifikasi</li>
                                </ol>
                                <p class="mt-2 text-sm">Proses verifikasi biasanya memakan waktu 1-3 hari kerja.</p>
                            </div>
                        </details>

                        <details class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                            <summary class="font-semibold text-gray-900 cursor-pointer flex justify-between items-center">
                                Apakah ada biaya untuk mendaftarkan kos?
                                <svg class="w-5 h-5 text-lime-500 transition-transform duration-300" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </summary>
                            <div class="mt-4 text-gray-600">
                                <p>Pendaftaran kos di KosKuy sepenuhnya <strong>GRATIS</strong>! Anda tidak dikenakan biaya
                                    apapun untuk:</p>
                                <ul class="list-disc list-inside ml-4 mt-2 space-y-1">
                                    <li>Mendaftar akun pemilik kos</li>
                                    <li>Menambah listing kos</li>
                                    <li>Mengelola informasi kos</li>
                                    <li>Menerima inquiry dari pencari kos</li>
                                </ul>
                                <p class="mt-2">Kami hanya mengenakan komisi kecil untuk setiap transaksi booking yang
                                    berhasil melalui platform.</p>
                            </div>
                        </details>

                        <details class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                            <summary class="font-semibold text-gray-900 cursor-pointer flex justify-between items-center">
                                Bagaimana cara mengelola booking?
                                <svg class="w-5 h-5 text-lime-500 transition-transform duration-300" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </summary>
                            <div class="mt-4 text-gray-600 space-y-2">
                                <p>Anda dapat mengelola booking melalui dashboard pemilik kos:</p>
                                <ul class="list-disc list-inside ml-4 space-y-1">
                                    <li>Lihat semua booking di menu "Bookings"</li>
                                    <li>Konfirmasi booking yang masuk</li>
                                    <li>Update status booking (pending, confirmed, active, completed)</li>
                                    <li>Kelola pembayaran dan komisi</li>
                                    <li>Berikan review untuk penyewa</li>
                                </ul>
                                <p class="mt-2">Notifikasi real-time akan dikirimkan setiap ada booking baru.</p>
                            </div>
                        </details>
                    </div>
                </div>

                <!-- Security & Payment -->
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="text-xl font-bold text-gray-900 mb-6">Keamanan & Pembayaran</h3>
                    <div class="space-y-4">
                        <details class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                            <summary class="font-semibold text-gray-900 cursor-pointer flex justify-between items-center">
                                Apakah data pribadi saya aman?
                                <svg class="w-5 h-5 text-lime-500 transition-transform duration-300" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </summary>
                            <div class="mt-4 text-gray-600">
                                <p>Ya, kami sangat serius dengan keamanan data pribadi Anda. Langkah-langkah keamanan yang
                                    kami terapkan:</p>
                                <ul class="list-disc list-inside ml-4 mt-2 space-y-1">
                                    <li>Enkripsi data sensitif</li>
                                    <li>Protokol HTTPS untuk semua transaksi</li>
                                    <li>Penyimpanan data yang aman</li>
                                    <li>Tidak membagikan data ke pihak ketiga tanpa izin</li>
                                    <li>Regular security audit</li>
                                </ul>
                            </div>
                        </details>

                        <details class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                            <summary class="font-semibold text-gray-900 cursor-pointer flex justify-between items-center">
                                Metode pembayaran apa yang tersedia?
                                <svg class="w-5 h-5 text-lime-500 transition-transform duration-300" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </summary>
                            <div class="mt-4 text-gray-600">
                                <p>KosKuy mendukung berbagai metode pembayaran:</p>
                                <div class="grid grid-cols-2 gap-4 mt-3">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-8 h-8 bg-blue-100 rounded flex items-center justify-center">
                                            <span class="text-blue-600 font-bold text-sm">BCA</span>
                                        </div>
                                        <span class="text-sm">Transfer Bank BCA</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <div class="w-8 h-8 bg-green-100 rounded flex items-center justify-center">
                                            <span class="text-green-600 font-bold text-sm">BNI</span>
                                        </div>
                                        <span class="text-sm">Transfer Bank BNI</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <div class="w-8 h-8 bg-red-100 rounded flex items-center justify-center">
                                            <span class="text-red-600 font-bold text-sm">M</span>
                                        </div>
                                        <span class="text-sm">Mandiri</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <div class="w-8 h-8 bg-orange-100 rounded flex items-center justify-center">
                                            <span class="text-orange-600 font-bold text-xs">GOPAY</span>
                                        </div>
                                        <span class="text-sm">Gopay</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <div class="w-8 h-8 bg-purple-100 rounded flex items-center justify-center">
                                            <span class="text-purple-600 font-bold text-xs">OVO</span>
                                        </div>
                                        <span class="text-sm">OVO</span>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <div class="w-8 h-8 bg-gray-100 rounded flex items-center justify-center">
                                            <span class="text-gray-600 font-bold text-xs">QRIS</span>
                                        </div>
                                        <span class="text-sm">QRIS</span>
                                    </div>
                                </div>
                            </div>
                        </details>

                        <details class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                            <summary class="font-semibold text-gray-900 cursor-pointer flex justify-between items-center">
                                Bagaimana jika terjadi masalah dengan booking?
                                <svg class="w-5 h-5 text-lime-500 transition-transform duration-300" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </summary>
                            <div class="mt-4 text-gray-600 space-y-2">
                                <p>Jika mengalami masalah dengan booking, Anda dapat:</p>
                                <ul class="list-disc list-inside ml-4 space-y-1">
                                    <li>Hubungi customer service kami via chat atau telepon</li>
                                    <li>Kirim email ke support@KosKuy.com</li>
                                    <li>Gunakan fitur bantuan di dashboard</li>
                                    <li>Laporkan masalah melalui halaman kontak</li>
                                </ul>
                                <p class="mt-2">Tim support kami tersedia Senin - Minggu, pukul 08:00 - 22:00 WIB.</p>
                            </div>
                        </details>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <!-- Still Have Questions -->
    <section class="py-12 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-gray-900 mb-4">Masih Ada Pertanyaan?</h2>
            <p class="text-xl text-gray-600 mb-8">
                Tim support kami siap membantu menjawab pertanyaan Anda
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('contact') }}"
                    class="bg-lime-400 text-gray-900 px-8 py-4 rounded-lg font-semibold hover:bg-lime-500 transition text-lg">
                    Hubungi Kami
                </a>
                <a href="https://wa.me/6281234567890" target="_blank"
                    class="border-2 border-gray-900 text-gray-900 px-8 py-4 rounded-lg font-semibold hover:bg-gray-900 hover:text-white transition text-lg">
                    Chat WhatsApp
                </a>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        // Add smooth animation for FAQ details
        document.addEventListener('DOMContentLoaded', function() {
            const details = document.querySelectorAll('details');

            details.forEach(detail => {
                detail.addEventListener('click', function() {
                    const summary = this.querySelector('summary');
                    const icon = summary.querySelector('svg');

                    if (this.open) {
                        icon.style.transform = 'rotate(0deg)';
                    } else {
                        // Close other open details
                        details.forEach(otherDetail => {
                            if (otherDetail !== this && otherDetail.open) {
                                otherDetail.open = false;
                                otherDetail.querySelector('svg').style.transform =
                                    'rotate(0deg)';
                            }
                        });
                        icon.style.transform = 'rotate(180deg)';
                    }
                });
            });
        });
    </script>
@endpush
