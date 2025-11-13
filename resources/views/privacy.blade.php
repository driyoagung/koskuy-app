@extends('layouts.app')

@section('title', 'Kebijakan Privasi - KosKuy')

@section('content')
    <!-- Hero Section -->
    <section class="pt-32 pb-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold text-gray-900 mb-6">Kebijakan Privasi</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Bagaimana kami melindungi dan menggunakan data pribadi Anda
            </p>
        </div>
    </section>

    <!-- Privacy Content -->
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
                        Di KosKuy, kami menghargai dan melindungi privasi Anda. Kebijakan Privasi ini menjelaskan bagaimana
                        kami mengumpulkan, menggunakan, mengungkapkan, dan melindungi informasi pribadi Anda ketika Anda
                        menggunakan platform KosKuy.
                    </p>
                    <p class="text-gray-600">
                        Dengan menggunakan layanan kami, Anda menyetujui pengumpulan dan penggunaan informasi sesuai dengan
                        kebijakan ini.
                    </p>
                </div>

                <!-- Information We Collect -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">2. Informasi yang Kami Kumpulkan</h2>

                    <h3 class="text-xl font-semibold text-gray-900 mb-3">2.1 Informasi yang Anda Berikan</h3>
                    <div class="space-y-3 mb-6">
                        <p class="text-gray-600"><strong>Informasi Akun:</strong> nama, email, nomor telepon, foto profil,
                            dan informasi kontak lainnya.</p>
                        <p class="text-gray-600"><strong>Informasi Profil:</strong> tanggal lahir, jenis kelamin, alamat,
                            dan informasi demografis lainnya.</p>
                        <p class="text-gray-600"><strong>Informasi Kos:</strong> Untuk pemilik kos, kami mengumpulkan
                            informasi properti, foto, fasilitas, dan detail lainnya.</p>
                        <p class="text-gray-600"><strong>Informasi Pembayaran:</strong> data kartu kredit, rekening bank,
                            dan informasi pembayaran lainnya.</p>
                    </div>

                    <h3 class="text-xl font-semibold text-gray-900 mb-3">2.2 Informasi yang Dikumpulkan Otomatis</h3>
                    <div class="space-y-3">
                        <p class="text-gray-600"><strong>Informasi Perangkat:</strong> jenis perangkat, sistem operasi,
                            browser, dan pengaturan.</p>
                        <p class="text-gray-600"><strong>Informasi Log:</strong> alamat IP, waktu akses, halaman yang
                            dikunjungi, dan aktivitas di platform.</p>
                        <p class="text-gray-600"><strong>Cookies dan Teknologi Serupa:</strong> informasi yang dikumpulkan
                            melalui cookies, pixel tags, dan teknologi pelacakan lainnya.</p>
                    </div>
                </div>

                <!-- How We Use Information -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">3. Cara Kami Menggunakan Informasi</h2>
                    <div class="space-y-4">
                        <p class="text-gray-600"><strong>3.1 Penyediaan Layanan</strong></p>
                        <p class="text-gray-600 ml-4">
                            Untuk menyediakan, memelihara, dan meningkatkan layanan kami, termasuk memproses booking,
                            mengelola akun, dan memberikan dukungan pelanggan.
                        </p>

                        <p class="text-gray-600"><strong>3.2 Komunikasi</strong></p>
                        <p class="text-gray-600 ml-4">
                            Untuk mengirimkan pemberitahuan, update, promosi, dan informasi lainnya yang terkait dengan
                            layanan kami.
                        </p>

                        <p class="text-gray-600"><strong>3.3 Keamanan dan Penipuan</strong></p>
                        <p class="text-gray-600 ml-4">
                            Untuk mendeteksi, mencegah, dan menangani aktivitas penipuan, penyalahgunaan, dan keamanan
                            lainnya.
                        </p>

                        <p class="text-gray-600"><strong>3.4 Kepatuhan Hukum</strong></p>
                        <p class="text-gray-600 ml-4">
                            Untuk mematuhi kewajiban hukum, peraturan, dan proses hukum yang berlaku.
                        </p>

                        <p class="text-gray-600"><strong>3.5 Analitik dan Penelitian</strong></p>
                        <p class="text-gray-600 ml-4">
                            Untuk menganalisis penggunaan layanan, melakukan penelitian, dan mengembangkan fitur baru.
                        </p>
                    </div>
                </div>

                <!-- Information Sharing -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">4. Berbagi Informasi</h2>
                    <div class="space-y-4">
                        <p class="text-gray-600"><strong>4.1 Dengan Pengguna Lain</strong></p>
                        <p class="text-gray-600 ml-4">
                            Informasi tertentu (seperti nama, foto profil, dan informasi kontak) dapat dibagikan dengan
                            pengguna lain sesuai dengan fungsi platform.
                        </p>

                        <p class="text-gray-600"><strong>4.2 Dengan Penyedia Layanan</strong></p>
                        <p class="text-gray-600 ml-4">
                            Kami dapat berbagi informasi dengan penyedia layanan pihak ketiga yang membantu kami
                            mengoperasikan platform, seperti hosting, analitik, dan pemrosesan pembayaran.
                        </p>

                        <p class="text-gray-600"><strong>4.3 Untuk Kepatuhan Hukum</strong></p>
                        <p class="text-gray-600 ml-4">
                            Kami dapat mengungkapkan informasi jika diwajibkan oleh hukum atau untuk melindungi hak,
                            properti, atau keselamatan kami, pengguna kami, atau publik.
                        </p>

                        <p class="text-gray-600"><strong>4.4 Dengan Persetujuan Anda</strong></p>
                        <p class="text-gray-600 ml-4">
                            Kami dapat membagikan informasi dengan pihak ketiga lainnya dengan persetujuan eksplisit Anda.
                        </p>
                    </div>
                </div>

                <!-- Data Security -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">5. Keamanan Data</h2>
                    <div class="space-y-4">
                        <p class="text-gray-600"><strong>5.1 Tindakan Keamanan</strong></p>
                        <p class="text-gray-600 ml-4">
                            Kami menerapkan tindakan keamanan teknis dan organisasi yang wajar untuk melindungi informasi
                            pribadi Anda dari akses, penggunaan, atau pengungkapan yang tidak sah.
                        </p>

                        <p class="text-gray-600"><strong>5.2 Enkripsi</strong></p>
                        <p class="text-gray-600 ml-4">
                            Data sensitif ditransmisikan menggunakan enkripsi SSL dan disimpan dengan enkripsi yang sesuai.
                        </p>

                        <p class="text-gray-600"><strong>5.3 Akses Terbatas</strong></p>
                        <p class="text-gray-600 ml-4">
                            Akses ke informasi pribadi Anda dibatasi hanya untuk karyawan yang membutuhkannya untuk
                            menyediakan layanan.
                        </p>

                        <p class="text-gray-600"><strong>5.4 Tidak Ada Jaminan Keamanan Mutlak</strong></p>
                        <p class="text-gray-600 ml-4">
                            Meskipun kami berusaha melindungi informasi pribadi Anda, tidak ada metode transmisi melalui
                            internet atau penyimpanan elektronik yang 100% aman.
                        </p>
                    </div>
                </div>

                <!-- Data Retention -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">6. Penyimpanan Data</h2>
                    <div class="space-y-4">
                        <p class="text-gray-600"><strong>6.1 Periode Penyimpanan</strong></p>
                        <p class="text-gray-600 ml-4">
                            Kami menyimpan informasi pribadi Anda selama diperlukan untuk memenuhi tujuan yang diuraikan
                            dalam kebijakan ini, kecuali diharuskan lebih lama oleh hukum.
                        </p>

                        <p class="text-gray-600"><strong>6.2 Penghapusan Data</strong></p>
                        <p class="text-gray-600 ml-4">
                            Anda dapat meminta penghapusan data pribadi Anda kapan saja, dengan ketentuan bahwa kami mungkin
                            menyimpan informasi tertentu sebagaimana diizinkan atau diwajibkan oleh hukum.
                        </p>
                    </div>
                </div>

                <!-- Your Rights -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">7. Hak-Hak Anda</h2>
                    <div class="space-y-4">
                        <p class="text-gray-600"><strong>7.1 Akses dan Koreksi</strong></p>
                        <p class="text-gray-600 ml-4">
                            Anda memiliki hak untuk mengakses dan memperbarui informasi pribadi Anda melalui pengaturan
                            akun.
                        </p>

                        <p class="text-gray-600"><strong>7.2 Penghapusan</strong></p>
                        <p class="text-gray-600 ml-4">
                            Anda dapat meminta penghapusan informasi pribadi Anda, dengan ketentuan tertentu.
                        </p>

                        <p class="text-gray-600"><strong>7.3 Pembatasan Pemrosesan</strong></p>
                        <p class="text-gray-600 ml-4">
                            Anda dapat meminta pembatasan pemrosesan informasi pribadi Anda dalam keadaan tertentu.
                        </p>

                        <p class="text-gray-600"><strong>7.4 Portabilitas Data</strong></p>
                        <p class="text-gray-600 ml-4">
                            Anda memiliki hak untuk menerima informasi pribadi Anda dalam format yang terstruktur dan dapat
                            dibaca mesin.
                        </p>

                        <p class="text-gray-600"><strong>7.5 Penolakan</strong></p>
                        <p class="text-gray-600 ml-4">
                            Anda dapat menolak pemrosesan informasi pribadi Anda untuk tujuan pemasaran langsung.
                        </p>
                    </div>
                </div>

                <!-- Cookies -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">8. Cookies dan Teknologi Pelacakan</h2>
                    <div class="space-y-4">
                        <p class="text-gray-600"><strong>8.1 Jenis Cookies</strong></p>
                        <p class="text-gray-600 ml-4">
                            Kami menggunakan cookies dan teknologi pelacakan serupa untuk mengumpulkan informasi tentang
                            aktivitas Anda di platform.
                        </p>

                        <p class="text-gray-600"><strong>8.2 Tujuan Cookies</strong></p>
                        <p class="text-gray-600 ml-4">
                            Cookies membantu kami mengingat preferensi Anda, menganalisis tren, dan meningkatkan pengalaman
                            pengguna.
                        </p>

                        <p class="text-gray-600"><strong>8.3 Pengelolaan Cookies</strong></p>
                        <p class="text-gray-600 ml-4">
                            Anda dapat mengontrol penggunaan cookies melalui pengaturan browser Anda. Namun, menonaktifkan
                            cookies dapat membatasi fungsi tertentu dari platform.
                        </p>
                    </div>
                </div>

                <!-- Third-Party Links -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">9. Tautan Pihak Ketiga</h2>
                    <p class="text-gray-600">
                        Platform kami dapat berisi tautan ke situs web pihak ketiga. Kebijakan Privasi ini tidak berlaku
                        untuk situs web pihak ketiga. Kami menyarankan Anda untuk membaca kebijakan privasi dari setiap
                        situs web yang Anda kunjungi.
                    </p>
                </div>

                <!-- Children's Privacy -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">10. Privasi Anak</h2>
                    <p class="text-gray-600">
                        Layanan kami tidak ditujukan untuk anak di bawah 17 tahun. Kami tidak secara sadar mengumpulkan
                        informasi pribadi dari anak di bawah 17 tahun. Jika Anda adalah orang tua atau wali dan mengetahui
                        bahwa anak Anda telah memberikan informasi pribadi kepada kami, silakan hubungi kami.
                    </p>
                </div>

                <!-- International Transfer -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">11. Transfer Internasional</h2>
                    <p class="text-gray-600">
                        Informasi Anda dapat diproses di negara lain di mana fasilitas atau penyedia layanan kami berada.
                        Dengan menggunakan layanan kami, Anda menyetujui transfer informasi ini ke negara lain yang mungkin
                        memiliki undang-undang perlindungan data yang berbeda dari negara Anda.
                    </p>
                </div>

                <!-- Changes to Privacy Policy -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">12. Perubahan Kebijakan Privasi</h2>
                    <p class="text-gray-600">
                        Kami dapat memperbarui Kebijakan Privasi ini dari waktu ke waktu. Kami akan memberi tahu Anda
                        tentang perubahan material dengan memposting pemberitahuan di platform atau mengirimkan
                        pemberitahuan langsung. Penggunaan layanan yang berkelanjutan setelah perubahan berarti Anda
                        menerima kebijakan yang diperbarui.
                    </p>
                </div>

                <!-- Contact -->
                <div class="bg-gray-50 rounded-xl p-6 mt-8">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Pertanyaan tentang Kebijakan Privasi?</h2>
                    <p class="text-gray-600 mb-4">
                        Jika Anda memiliki pertanyaan atau kekhawatiran tentang Kebijakan Privasi kami, atau ingin
                        menggunakan hak privasi Anda, jangan ragu untuk menghubungi kami.
                    </p>
                    <div class="space-y-2">
                        <a href="{{ route('contact') }}"
                            class="inline-flex items-center text-lime-600 font-semibold hover:text-lime-700 transition block">
                            Hubungi Kami
                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                                </path>
                            </svg>
                        </a>
                        <p class="text-gray-600 text-sm">
                            Email: <a href="mailto:privacy@KosKuy.com"
                                class="text-lime-600 hover:text-lime-700">privacy@KosKuy.com</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
