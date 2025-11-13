<nav class="fixed w-full bg-white/80 backdrop-blur-md z-50 border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center space-x-2">
                <a href="{{ route('tenant.dashboard') }}" class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-lime-400 rounded-lg flex items-center justify-center">
                        <span class="text-gray-900 font-bold text-xl">K</span>
                    </div>
                    <span class="text-xl font-bold text-gray-900">KosKuy</span>
                </a>
            </div>

            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('tenant.dashboard') }}"
                    class="text-gray-600 hover:text-lime-500 font-medium transition {{ request()->routeIs('tenant.dashboard') ? 'text-lime-500' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('public.search') }}"
                    class="text-gray-600 hover:text-lime-500 font-medium transition {{ request()->routeIs('tenant.search.*') ? 'text-lime-500' : '' }}">
                    Cari Kos
                </a>
                <a href="{{ route('tenant.bookings.index') }}"
                    class="text-gray-600 hover:text-lime-500 font-medium transition {{ request()->routeIs('tenant.bookings.*') ? 'text-lime-500' : '' }}">
                    Bookings
                </a>
                <a href="{{ route('tenant.payments.index') }}"
                    class="text-gray-600 hover:text-lime-500 font-medium transition {{ request()->routeIs('tenant.payments.*') ? 'text-lime-500' : '' }}">
                    Pembayaran
                </a>
            </div>

            <div class="flex items-center space-x-4">
                <button class="relative p-2 text-gray-600 hover:text-lime-500 transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                        </path>
                    </svg>
                    @if ($pendingBookingsCount ?? 0 > 0)
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                    @endif
                </button>

                <div class="relative group">
                    <button class="flex items-center space-x-2">
                        <div class="w-10 h-10 bg-lime-400 rounded-full flex items-center justify-center">
                            <span class="text-gray-900 font-bold">{{ substr(auth()->user()->full_name, 0, 2) }}</span>
                        </div>
                    </button>

                    <!-- Dropdown Menu -->
                    <div
                        class="absolute right-0 mt-2 w-64 bg-white rounded-xl shadow-lg border border-gray-100 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all z-50">
                        <div class="p-4 border-b border-gray-100">
                            <div class="font-semibold text-gray-900">{{ auth()->user()->full_name }}</div>
                            <div class="text-sm text-gray-600">{{ auth()->user()->email }}</div>
                            <div class="mt-2 flex items-center">
                                @php
                                    $profileFields = [
                                        'full_name',
                                        'email',
                                        'phone',
                                        'date_of_birth',
                                        'gender',
                                        'address',
                                    ];
                                    $filledFields = 0;
                                    foreach ($profileFields as $field) {
                                        if (
                                            !empty(auth()->user()->$field) ||
                                            (auth()->user()->profile && !empty(auth()->user()->profile->$field))
                                        ) {
                                            $filledFields++;
                                        }
                                    }
                                    $completionPercentage = round(($filledFields / count($profileFields)) * 100);
                                @endphp
                                <div class="flex-1 bg-gray-200 rounded-full h-2">
                                    <div class="bg-lime-400 h-2 rounded-full"
                                        style="width: {{ $completionPercentage }}%"></div>
                                </div>
                                <span class="ml-2 text-xs text-gray-600">{{ $completionPercentage }}%</span>
                            </div>
                            <div class="text-xs text-gray-500 mt-1">{{ $filledFields }}/{{ count($profileFields) }}
                                data profil terisi</div>
                        </div>
                        <div class="py-2">
                            <a href="{{ route('profile.show') }}"
                                class="block px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                        </path>
                                    </svg>
                                    <span>Profil Saya</span>
                                </div>
                            </a>
                            <a href="{{ route('tenant.bookings.index') }}"
                                class="block px-4 py-2 text-gray-700 hover:bg-gray-50 transition">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                    <span>Riwayat Bookings</span>
                                    @if ($pendingBookingsCount ?? 0 > 0)
                                        <span
                                            class="ml-auto bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">{{ $pendingBookingsCount }}</span>
                                    @endif
                                </div>
                            </a>
                        </div>
                        <div class="border-t border-gray-100 p-2">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg transition text-left">
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                                            </path>
                                        </svg>
                                        <span>Keluar</span>
                                    </div>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>
