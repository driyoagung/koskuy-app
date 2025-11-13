@extends('layouts.app')

@section('title', 'Syarat & Ketentuan - KosKuy')

@section('content')
    <!-- Hero Section -->
    <section class="pt-32 pb-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold text-gray-900 mb-6">Syarat & Ketentuan</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Ketentuan penggunaan platform KosKuy
            </p>
        </div>
    </section>

    <!-- Terms Content -->
    <section class="py-12">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl p-8 border border-gray-100">
                <!-- Last Updated -->
                <div class="bg-lime-50 rounded-xl p-6 mb-8">
                    <div class="flex items-center space-x-3">
                        <svg class="w-6 h-6 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="font-semibold text-lime-800">Terakhir Diperbarui</p>
                            <p class="text-lime-700">1 Januari 2024</p>
                        </div>
                    </div>
                </div>

                <!-- Introduction -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">1. Pengenalan</h2>
                    <p class="text-gray-600 mb-4">
                        Selamat datang di KosKuy. Dengan mengakses atau menggunakan platform KosKuy, Anda setuju untuk
                        terikat
                        oleh Syarat dan Ketentuan yang diuraikan di bawah ini.
                    </p>
                    <p class="text-gray-600">
                        Syarat dan Ketentuan ini mengatur penggunaan layanan KosKuy, termasuk tetapi tidak terbatas pada
                        pencarian kos, pemesanan, pembayaran, dan semua fitur yang tersedia di platform kami.
                    </p>
                </div>

                <!-- Definitions -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">2. Definisi</h2>
                    <div class="space-y-3">
                        <p class="text-gray-600"><strong>"Platform"</strong> mengacu pada website KosKuy dan semua
                            layanannya.</p>
                        <p class="text-gray-600"><strong>"Pengguna"</strong> adalah setiap individu yang mengakses atau
                            menggunakan Platform.</p>
                        <p class="text-gray-600"><strong>"Pencari Kos"</strong> adalah Pengguna yang mencari dan/atau
                            memesan kos melalui Platform.</p>
                        <p class="text-gray-600"><strong>"Pemilik Kos"</strong> adalah Pengguna yang mendaftarkan dan
                            mengelola kos di Platform.</p>
                        <p class="text-gray-600"><strong>"Booking"</strong> adalah pemesanan kos yang dilakukan melalui
                            Platform.</p>
                    </div>
                </div>

                <!-- Account Registration -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">3. Pendaftaran Akun</h2>
                    <div class="space-y-4">
                        <p class="text-gray-600"><strong>3.1 Kelayakan</strong></p>
                        <p class="text-gray-600 ml-4">
                            Untuk menggunakan layanan tertentu di Platform, Anda harus mendaftar akun. Anda harus berusia
                            minimal 17 tahun atau telah mendapatkan persetujuan dari orang tua/wali untuk menggunakan
                            Platform.
                        </p>

                        <p class="text-gray-600"><strong>3.2 Keakuratan Informasi</strong></p>
                        <p class="text-gray-600 ml-4">
                            Anda bertanggung jawab untuk memberikan informasi yang akurat, lengkap, dan terkini selama
                            proses pendaftaran dan selama menggunakan Platform.
                        </p>

                        <p class="text-gray-600"><strong>3.3 Keamanan Akun</strong></p>
                        <p class="text-gray-600 ml-4">
                            Anda bertanggung jawab untuk menjaga kerahasiaan kredensial akun Anda dan untuk semua aktivitas
                            yang terjadi di bawah akun Anda.
                        </p>
                    </div>
                </div>

                <!-- For Kos Seekers -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">4. Ketentuan untuk Pencari Kos</h2>
                    <div class="space-y-4">
                        <p class="text-gray-600"><strong>4.1 Pencarian dan Booking</strong></p>
                        <p class="text-gray-600 ml-4">
                            Anda dapat menggunakan Platform untuk mencari kos yang sesuai dengan preferensi Anda. Setiap
                            booking yang dilakukan mengikat secara hukum.
                        </p>

                        <p class="text-gray-600"><strong>4.2 Pembayaran</strong></p>
                        <p class="text-gray-600 ml-4">
                            Pembayaran harus dilakukan sesuai dengan ketentuan yang berlaku. KosKuy berhak mengenakan biaya
                            administrasi untuk setiap transaksi.
                        </p>

                        <p class="text-gray-600"><strong>4.3 Pembatalan</strong></p>
                        <p class="text-gray-600 ml-4">
                            Kebijakan pembatalan mengikuti ketentuan yang ditetapkan oleh masing-masing pemilik kos. Silakan
                            baca kebijakan pembatalan sebelum melakukan booking.
                        </p>

                        <p class="text-gray-600"><strong>4.4 Perilaku</strong></p>
                        <p class="text-gray-600 ml-4">
                            Anda setuju untuk memperlakukan kos dan fasilitasnya dengan baik, serta mematuhi semua peraturan
                            yang ditetapkan oleh pemilik kos.
                        </p>
                    </div>
                </div>

                <!-- For Kos Owners -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">5. Ketentuan untuk Pemilik Kos</h2>
                    <div class="space-y-4">
                        <p class="text-gray-600"><strong>5.1 Keakuratan Informasi</strong></p>
                        <p class="text-gray-600 ml-4">
                            Anda bertanggung jawab untuk memberikan informasi yang akurat dan terkini mengenai kos yang
                            didaftarkan, termasuk fasilitas, harga, dan ketersediaan.
                        </p>

                        <p class="text-gray-600"><strong>5.2 Kualitas Layanan</strong></p>
                        <p class="text-gray-600 ml-4">
                            Anda setuju untuk menyediakan layanan yang sesuai dengan deskripsi di Platform dan memenuhi
                            standar kualitas yang wajar.
                        </p>

                        <p class="text-gray-600"><strong>5.3 Harga dan Komisi</strong></p>
                        <p class="text-gray-600 ml-4">
                            Harga yang ditampilkan harus sesuai dengan harga sebenarnya. KosKuy berhak mengenakan komisi
                            untuk setiap booking yang berhasil.
                        </p>

                        <p class="text-gray-600"><strong>5.4 Ketersediaan</strong></p>
                        <p class="text-gray-600 ml-4">
                            Anda harus memperbarui ketersediaan kos secara berkala dan tidak boleh menerima booking untuk
                            kos yang tidak tersedia.
                        </p>
                    </div>
                </div>

                <!-- Payments and Fees -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">6. Pembayaran dan Biaya</h2>
                    <div class="space-y-4">
                        <p class="text-gray-600"><strong>6.1 Biaya Layanan</strong></p>
                        <p class="text-gray-600 ml-4">
                            KosKuy dapat mengenakan biaya layanan untuk penggunaan Platform. Besaran biaya akan
                            diinformasikan secara transparan sebelum transaksi.
                        </p>

                        <p class="text-gray-600"><strong>6.2 Metode Pembayaran</strong></p>
                        <p class="text-gray-600 ml-4">
                            Kami mendukung berbagai metode pembayaran. Setiap metode pembayaran mungkin memiliki ketentuan
                            tambahan dari penyedia layanan.
                        </p>

                        <p class="text-gray-600"><strong>6.3 Pajak</strong></p>
                        <p class="text-gray-600 ml-4">
                            Semua harga yang ditampilkan sudah termasuk pajak yang berlaku, kecuali disebutkan secara
                            khusus.
                        </p>
                    </div>
                </div>

                <!-- Cancellation and Refunds -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">7. Pembatalan dan Pengembalian Dana</h2>
                    <div class="space-y-4">
                        <p class="text-gray-600"><strong>7.1 Kebijakan Pembatalan</strong></p>
                        <p class="text-gray-600 ml-4">
                            Kebijakan pembatalan ditetapkan oleh masing-masing pemilik kos. Silakan baca kebijakan
                            pembatalan sebelum melakukan booking.
                        </p>

                        <p class="text-gray-600"><strong>7.2 Pengembalian Dana</strong></p>
                        <p class="text-gray-600 ml-4">
                            Pengembalian dana mengikuti kebijakan pembatalan yang berlaku. Proses pengembalian dana dapat
                            memakan waktu 7-14 hari kerja.
                        </p>

                        <p class="text-gray-600"><strong>7.3 Force Majeure</strong></p>
                        <p class="text-gray-600 ml-4">
                            Dalam keadaan force majeure, ketentuan khusus dapat berlaku. Silakan hubungi customer service
                            untuk informasi lebih lanjut.
                        </p>
                    </div>
                </div>

                <!-- Intellectual Property -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">8. Kekayaan Intelektual</h2>
                    <div class="space-y-4">
                        <p class="text-gray-600"><strong>8.1 Hak Cipta Platform</strong></p>
                        <p class="text-gray-600 ml-4">
                            Semua konten, fitur, dan fungsi di Platform adalah milik KosKuy dan dilindungi oleh hukum hak
                            cipta internasional.
                        </p>

                        <p class="text-gray-600"><strong>8.2 Konten Pengguna</strong></p>
                        <p class="text-gray-600 ml-4">
                            Dengan mengunggah konten ke Platform, Anda memberikan KosKuy lisensi non-eksklusif untuk
                            menggunakan, menampilkan, dan mendistribusikan konten tersebut.
                        </p>

                        <p class="text-gray-600"><strong>8.3 Larangan</strong></p>
                        <p class="text-gray-600 ml-4">
                            Dilarang menyalin, memodifikasi, mendistribusikan, atau menggunakan konten dari Platform tanpa
                            izin tertulis dari KosKuy.
                        </p>
                    </div>
                </div>

                <!-- Privacy and Data -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">9. Privasi dan Data</h2>
                    <div class="space-y-4">
                        <p class="text-gray-600"><strong>9.1 Kebijakan Privasi</strong></p>
                        <p class="text-gray-600 ml-4">
                            Penggunaan data pribadi Anda diatur oleh Kebijakan Privasi KosKuy. Dengan menggunakan Platform,
                            Anda menyetujui pengumpulan dan penggunaan data sesuai dengan Kebijakan Privasi kami.
                        </p>

                        <p class="text-gray-600"><strong>9.2 Keamanan Data</strong></p>
                        <p class="text-gray-600 ml-4">
                            Kami menerapkan langkah-langkah keamanan yang wajar untuk melindungi data pribadi Anda, namun
                            tidak dapat menjamin keamanan absolut.
                        </p>
                    </div>
                </div>

                <!-- Limitation of Liability -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">10. Pembatasan Tanggung Jawab</h2>
                    <div class="space-y-4">
                        <p class="text-gray-600"><strong>10.1 Platform "As Is"</strong></p>
                        <p class="text-gray-600 ml-4">
                            Platform disediakan "sebagaimana adanya". KosKuy tidak memberikan jaminan apapun mengenai
                            ketersediaan, keakuratan, atau keandalan Platform.
                        </p>

                        <p class="text-gray-600"><strong>10.2 Tanggung Jawab Terbatas</strong></p>
                        <p class="text-gray-600 ml-4">
                            KosKuy tidak bertanggung jawab atas kerugian tidak langsung, insidental, khusus, atau
                            konsekuensial yang timbul dari penggunaan Platform.
                        </p>

                        <p class="text-gray-600"><strong>10.3 Resolusi Konflik</strong></p>
                        <p class="text-gray-600 ml-4">
                            Dalam hal konflik antara pencari kos dan pemilik kos, KosKuy dapat bertindak sebagai mediator
                            namun tidak bertanggung jawab atas penyelesaian akhir.
                        </p>
                    </div>
                </div>

                <!-- Termination -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">11. Pengakhiran</h2>
                    <div class="space-y-4">
                        <p class="text-gray-600"><strong>11.1 Hak Pengakhiran</strong></p>
                        <p class="text-gray-600 ml-4">
                            KosKuy berhak menghentikan atau menangguhkan akses Anda ke Platform kapan saja, dengan atau
                            tanpa
                            pemberitahuan, jika Anda melanggar Syarat dan Ketentuan ini.
                        </p>

                        <p class="text-gray-600"><strong>11.2 Akibat Pengakhiran</strong></p>
                        <p class="text-gray-600 ml-4">
                            Setelah pengakhiran, Anda harus segera menghentikan semua penggunaan Platform. Ketentuan yang
                            seharusnya tetap berlaku akan terus berlaku setelah pengakhiran.
                        </p>
                    </div>
                </div>

                <!-- Changes to Terms -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">12. Perubahan Ketentuan</h2>
                    <p class="text-gray-600">
                        KosKuy berhak mengubah Syarat dan Ketentuan ini kapan saja. Perubahan akan efektif setelah diposting
                        di Platform. Penggunaan Platform yang berkelanjutan setelah perubahan berarti Anda menerima
                        ketentuan yang baru.
                    </p>
                </div>

                <!-- Governing Law -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">13. Hukum yang Berlaku</h2>
                    <p class="text-gray-600">
                        Syarat dan Ketentuan ini diatur oleh dan ditafsirkan sesuai dengan hukum Republik Indonesia. Setiap
                        sengketa yang timbul akan diselesaikan di pengadilan yang berwenang di Indonesia.
                    </p>
                </div>

                <!-- Contact -->
                <div class="bg-gray-50 rounded-xl p-6 mt-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Pertanyaan tentang Syarat & Ketentuan?</h2>
                    <p class="text-gray-600 mb-4">
                        Jika Anda memiliki pertanyaan tentang Syarat dan Ketentuan ini, jangan ragu untuk menghubungi kami.
                    </p>
                    <a href="{{ route('contact') }}"
                        class="inline-flex items-center text-lime-600 font-semibold hover:text-lime-700 transition">
                        Hubungi Kami
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
