@extends('layouts.app')

@section('title', 'Tentang Kami - KosKuy')

@section('content')
    <!-- Hero Section -->
    <section class="pt-32 pb-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold text-gray-900 mb-6">Tentang KosKuy</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Platform terpercaya untuk menemukan kos impian dengan mudah dan aman
            </p>
        </div>
    </section>

    <!-- About Content -->
    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-6">Misi Kami</h2>
                    <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                        KosKuy hadir untuk memudahkan pencarian kos dengan menyediakan platform yang terpercaya,
                        transparan, dan user-friendly. Kami berkomitmen untuk menghubungkan pencari kos dengan
                        pemilik kos terverifikasi di seluruh Indonesia.
                    </p>
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                        Dengan teknologi terkini, kami memastikan setiap pengalaman pencarian kos menjadi
                        lebih mudah, cepat, dan menyenangkan. Kami percaya bahwa menemukan tempat tinggal
                        yang nyaman seharusnya tidak menjadi hal yang rumit.
                    </p>
                    <div class="flex space-x-6">
                        <div class="text-center">
                            <div class="text-3xl font-bold text-lime-500 mb-2">{{ $stats['total_kos'] ?? '5K+' }}</div>
                            <div class="text-gray-600">Kos Terdaftar</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-lime-500 mb-2">{{ $stats['total_cities'] ?? '50+' }}</div>
                            <div class="text-gray-600">Kota</div>
                        </div>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-lime-500 mb-2">{{ $stats['total_users'] ?? '10K+' }}</div>
                            <div class="text-gray-600">Pengguna</div>
                        </div>
                    </div>
                </div>
                <div>
                    <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=600&h=400&fit=crop"
                        alt="About KosKuy" class="rounded-2xl shadow-2xl w-full">
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Nilai Kami</h2>
                <p class="text-xl text-gray-600">Prinsip yang kami pegang teguh dalam setiap layanan</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-20 h-20 bg-lime-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Terpercaya</h3>
                    <p class="text-gray-600">Semua kos melalui proses verifikasi ketat untuk memastikan keamanan dan
                        kenyamanan Anda. Kami hanya menampilkan listing yang terverifikasi dan terpercaya.</p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-lime-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Cepat & Mudah</h3>
                    <p class="text-gray-600">Proses pencarian dan booking yang cepat, menghemat waktu dan tenaga Anda.
                        Interface yang intuitif membuat pengalaman pengguna menjadi lebih baik.</p>
                </div>

                <div class="text-center">
                    <div class="w-20 h-20 bg-lime-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-10 h-10 text-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Peduli</h3>
                    <p class="text-gray-600">Kami peduli dengan setiap kebutuhan dan kepuasan pengguna platform. Tim support
                        kami siap membantu 24/7 untuk menjawab pertanyaan Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Tim Kami</h2>
                <p class="text-xl text-gray-600">Orang-orang di balik kesuksesan KosKuy</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="w-32 h-32 bg-lime-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-3xl font-bold text-lime-600">AS</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Ahmad Surya</h3>
                    <p class="text-lime-600 font-semibold mb-2">Founder & CEO</p>
                    <p class="text-gray-600">Memiliki visi untuk membuat pencarian kos menjadi lebih mudah dan terpercaya di
                        Indonesia.</p>
                </div>

                <div class="text-center">
                    <div class="w-32 h-32 bg-lime-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-3xl font-bold text-lime-600">BD</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Budi Darmawan</h3>
                    <p class="text-lime-600 font-semibold mb-2">CTO</p>
                    <p class="text-gray-600">Bertanggung jawab atas pengembangan teknologi dan infrastruktur platform
                        KosKuy.
                    </p>
                </div>

                <div class="text-center">
                    <div class="w-32 h-32 bg-lime-100 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="text-3xl font-bold text-lime-600">CW</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Citra Wijaya</h3>
                    <p class="text-lime-600 font-semibold mb-2">Head of Operations</p>
                    <p class="text-gray-600">Mengawasi operasional harian dan memastikan kualitas layanan tetap terjaga.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Story Section -->
    <section class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&h=400&fit=crop"
                        alt="KosKuy Story" class="rounded-2xl shadow-2xl w-full">
                </div>
                <div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-6">Cerita Kami</h2>
                    <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                        KosKuy dimulai dari pengalaman pribadi founder yang kesulitan menemukan kos yang tepat
                        saat merantau untuk kuliah. Frustasi dengan proses pencarian yang memakan waktu dan
                        kurang terpercaya, kami memutuskan untuk menciptakan solusi.
                    </p>
                    <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                        Sejak diluncurkan pada tahun 2020, KosKuy telah membantu ribuan mahasiswa dan pekerja
                        menemukan tempat tinggal yang nyaman. Kami terus berinovasi untuk memberikan
                        pengalaman terbaik bagi pengguna.
                    </p>
                    <div class="bg-lime-50 rounded-2xl p-6">
                        <p class="text-lime-800 font-semibold italic">
                            "Misi kami sederhana: membuat pencarian kos menjadi pengalaman yang menyenangkan,
                            terpercaya, dan efisien bagi semua orang."
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold text-gray-900 mb-6">Siap Bergabung dengan Kami?</h2>
            <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
                Baik Anda mencari kos atau ingin memasang listing kos, KosKuy adalah platform terpercaya untuk Anda.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('public.search') }}"
                    class="bg-lime-400 text-gray-900 px-8 py-4 rounded-lg font-semibold hover:bg-lime-500 transition text-lg">
                    Cari Kos Sekarang
                </a>
                @auth
                    @if (auth()->user()->role === 'owner')
                        <a href="{{ route('owner.kos.index') }}"
                            class="border-2 border-gray-900 text-gray-900 px-8 py-4 rounded-lg font-semibold hover:bg-gray-900 hover:text-white transition text-lg">
                            Kelola Kos Saya
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                            class="border-2 border-gray-900 text-gray-900 px-8 py-4 rounded-lg font-semibold hover:bg-gray-900 hover:text-white transition text-lg">
                            Daftar sebagai Pemilik Kos
                        </a>
                    @endif
                @else
                    <a href="{{ route('register') }}"
                        class="border-2 border-gray-900 text-gray-900 px-8 py-4 rounded-lg font-semibold hover:bg-gray-900 hover:text-white transition text-lg">
                        Daftar sebagai Pemilik Kos
                    </a>
                @endauth
            </div>
        </div>
    </section>
@endsection
