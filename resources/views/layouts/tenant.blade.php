<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tenant - KosKuy')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-4px);
        }

        /* Animasi untuk alert */
        @keyframes slideInDown {
            0% {
                transform: translateY(-100%) scale(0.8);
                opacity: 0;
            }

            70% {
                transform: translateY(10%) scale(1.05);
                opacity: 0.8;
            }

            100% {
                transform: translateY(0) scale(1);
                opacity: 1;
            }
        }

        @keyframes slideOutUp {
            0% {
                transform: translateY(0) scale(1);
                opacity: 1;
            }

            30% {
                transform: translateY(-10%) scale(1.05);
                opacity: 0.8;
            }

            100% {
                transform: translateY(-100%) scale(0.8);
                opacity: 0;
            }
        }

        @keyframes bounce {

            0%,
            20%,
            50%,
            80%,
            100% {
                transform: translateY(0);
            }

            40% {
                transform: translateY(-8px);
            }

            60% {
                transform: translateY(-4px);
            }
        }

        @keyframes progressShrink {
            0% {
                width: 100%;
            }

            100% {
                width: 0%;
            }
        }

        .alert-animation {
            animation:
                slideInDown 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) forwards,
                bounce 1s 0.7s ease-out;
        }

        .alert-hide {
            animation: slideOutUp 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        .progress-bar {
            height: 3px;
            background: linear-gradient(90deg, #10b981, #34d399);
            animation: progressShrink 3s linear forwards;
            border-radius: 0 0 4px 4px;
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Navbar -->
    @include('components.navbars.tenant-navbar')

    <div class="pt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    @include('components.sidebars.tenant-sidebar')
                </div>

                <!-- Main Content -->
                <div class="lg:col-span-3">
                    <!-- Alert Container -->
                    <div id="alert-container" class="fixed top-20 left-1/2 transform -translate-x-1/2 z-50 w-full max-w-md">
                        @if (session('success'))
                            <div id="success-alert"
                                class="bg-green-50 border border-green-200 rounded-lg shadow-lg overflow-hidden alert-animation">
                                <div class="p-4">
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 text-green-600 mt-0.5 mr-3 flex-shrink-0" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <div class="flex-1">
                                            <div class="text-sm font-medium text-green-800">
                                                {{ session('success') }}
                                            </div>
                                        </div>
                                        <button onclick="closeAlert()"
                                            class="text-green-400 hover:text-green-600 transition-colors ml-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="progress-bar"></div>
                            </div>
                        @endif

                        @if (session('error'))
                            <div id="error-alert"
                                class="bg-red-50 border border-red-200 rounded-lg shadow-lg overflow-hidden alert-animation">
                                <div class="p-4">
                                    <div class="flex items-start">
                                        <svg class="w-5 h-5 text-red-600 mt-0.5 mr-3 flex-shrink-0" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <div class="flex-1">
                                            <div class="text-sm font-medium text-red-800">
                                                {{ session('error') }}
                                            </div>
                                        </div>
                                        <button onclick="closeAlert('error')"
                                            class="text-red-400 hover:text-red-600 transition-colors ml-2">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="h-1 bg-red-500 progress-bar"></div>
                            </div>
                        @endif
                    </div>

                    <!-- Content -->
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white py-12 mt-20 border-t border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h4 class="font-bold text-gray-900 mb-4">Perusahaan</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('about') }}" class="text-gray-600 hover:text-lime-500 transition">Tentang Kami</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-lime-500 transition">Karir</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-lime-500 transition">Blog</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-4">Bantuan</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('faq') }}" class="text-gray-600 hover:text-lime-500 transition">FAQ</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-600 hover:text-lime-500 transition">Kontak</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-lime-500 transition">Panduan</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-4">Legal</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('privacy') }}" class="text-gray-600 hover:text-lime-500 transition">Privasi</a></li>
                        <li><a href="{{ route('terms') }}" class="text-gray-600 hover:text-lime-500 transition">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 mb-4">Ikuti Kami</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-lime-400 rounded-lg flex items-center justify-center hover:bg-lime-500 transition">
                            <span class="text-gray-900 font-bold">f</span>
                        </a>
                        <a href="#" class="w-10 h-10 bg-lime-400 rounded-lg flex items-center justify-center hover:bg-lime-500 transition">
                            <span class="text-gray-900 font-bold">ig</span>
                        </a>
                        <a href="#" class="w-10 h-10 bg-lime-400 rounded-lg flex items-center justify-center hover:bg-lime-500 transition">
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

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const successAlert = document.getElementById('success-alert');
            const errorAlert = document.getElementById('error-alert');

            if (successAlert) {
                setTimeout(() => {
                    closeAlert('success');
                }, 3000);
            }

            if (errorAlert) {
                setTimeout(() => {
                    closeAlert('error');
                }, 3000);
            }
        });

        function closeAlert(type = 'success') {
            const alertElement = document.getElementById(type + '-alert');
            if (alertElement) {
                alertElement.classList.remove('alert-animation');
                alertElement.classList.add('alert-hide');

                setTimeout(() => {
                    alertElement.remove();
                }, 500);
            }
        }
    </script>

    @stack('scripts')
</body>

</html>