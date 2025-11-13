<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - KosKuy')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        * {
            font-family: 'Inter', sans-serif;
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
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        @include('components.sidebars.admin-sidebar')

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="bg-white border-b border-gray-200 px-6 py-4">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-gray-600 text-sm">@yield('page-description', '')</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        @yield('header-actions')
                    </div>
                </div>
            </header>

            <!-- Alert Container - Posisi Tengah Atas -->
            <div id="alert-container" class="fixed top-4 left-1/2 transform -translate-x-1/2 z-50 w-full max-w-md">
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
            </div>

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alertElement = document.getElementById('success-alert');

            if (alertElement) {
                // Setelah 3 detik, tambahkan class untuk animasi keluar
                setTimeout(() => {
                    closeAlert();
                }, 3000);
            }
        });

        function closeAlert() {
            const alertElement = document.getElementById('success-alert');
            if (alertElement) {
                alertElement.classList.remove('alert-animation');
                alertElement.classList.add('alert-hide');

                // Hapus elemen dari DOM setelah animasi selesai
                setTimeout(() => {
                    alertElement.remove();
                }, 500);
            }
        }
    </script>

    @stack('scripts')
</body>

</html>
