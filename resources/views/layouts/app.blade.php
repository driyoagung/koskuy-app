<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KosKuy - Temukan Kos Impianmu')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        .hero-pattern {
            background-image: radial-gradient(circle at 1px 1px, rgb(229 231 235) 1px, transparent 0);
            background-size: 40px 40px;
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-8px);
        }

        .fade-in {
            animation: fadeIn 0.6s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="bg-white">
    <!-- Navbar -->
    <nav class="fixed w-full bg-white/80 backdrop-blur-md z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-2">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-lime-400 rounded-lg flex items-center justify-center">
                            <span class="text-gray-900 font-bold text-xl">K</span>
                        </div>
                        <span class="text-xl font-bold text-gray-900">KosKuy</span>
                    </a>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}"
                        class="text-gray-600 hover:text-lime-500 font-medium transition {{ request()->routeIs('home') ? 'text-lime-500' : '' }}">Beranda</a>
                    <a href="{{ route('public.search') }}"
                        class="text-gray-600 hover:text-lime-500 font-medium transition {{ request()->routeIs('public.*') ? 'text-lime-500' : '' }}">Cari
                        Kos</a>
                    <a href="{{ route('about') }}"
                        class="text-gray-600 hover:text-lime-500 font-medium transition {{ request()->routeIs('about') ? 'text-lime-500' : '' }}">Tentang</a>
                    <a href="{{ route('faq') }}"
                        class="text-gray-600 hover:text-lime-500 font-medium transition {{ request()->routeIs('faq') ? 'text-lime-500' : '' }}">FAQ</a>
                    <a href="{{ route('contact') }}"
                        class="text-gray-600 hover:text-lime-500 font-medium transition {{ request()->routeIs('contact') ? 'text-lime-500' : '' }}">Kontak</a>
                </div>

                <div class="flex items-center space-x-4">
                    @auth
                        <a href="{{ route('profile.show') }}"
                            class="text-gray-700 font-medium hover:text-lime-500 transition">Profil</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="bg-lime-400 text-gray-900 px-6 py-2 rounded-lg font-semibold hover:bg-lime-500 transition">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="text-gray-700 font-medium hover:text-lime-500 transition">Masuk</a>
                        <a href="{{ route('register') }}"
                            class="bg-lime-400 text-gray-900 px-6 py-2 rounded-lg font-semibold hover:bg-lime-500 transition">Daftar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-50 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h4 class="font-bold text-gray-900 mb-4">Perusahaan</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('about') }}" class="text-gray-600 hover:text-lime-500 transition">Tentang
                                Kami</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-lime-500 transition">Karir</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-lime-500 transition">Blog</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-4">Bantuan</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('faq') }}" class="text-gray-600 hover:text-lime-500 transition">FAQ</a>
                        </li>
                        <li><a href="{{ route('contact') }}"
                                class="text-gray-600 hover:text-lime-500 transition">Kontak</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-lime-500 transition">Panduan</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-4">Legal</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('privacy') }}"
                                class="text-gray-600 hover:text-lime-500 transition">Privasi</a></li>
                        <li><a href="{{ route('terms') }}" class="text-gray-600 hover:text-lime-500 transition">Syarat
                                & Ketentuan</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-4">Ikuti Kami</h4>
                    <div class="flex space-x-4">
                        <a href="#"
                            class="w-10 h-10 bg-lime-400 rounded-lg flex items-center justify-center hover:bg-lime-500 transition">
                            <span class="text-gray-900 font-bold">f</span>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-lime-400 rounded-lg flex items-center justify-center hover:bg-lime-500 transition">
                            <span class="text-gray-900 font-bold">ig</span>
                        </a>
                        <a href="#"
                            class="w-10 h-10 bg-lime-400 rounded-lg flex items-center justify-center hover:bg-lime-500 transition">
                            <span class="text-gray-900 font-bold">tw</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-200 pt-8 text-center text-gray-600">
                <p>&copy; 2024 KosKuy. All rights reserved.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>

</html>
