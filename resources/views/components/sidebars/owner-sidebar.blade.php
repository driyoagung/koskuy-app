<aside class="w-64 bg-gray-900 text-white flex-shrink-0">
    <div class="p-6">
        <div class="flex items-center space-x-2 mb-8">
            <div class="w-10 h-10 bg-lime-400 rounded-lg flex items-center justify-center">
                <span class="text-gray-900 font-bold text-xl">K</span>
            </div>
            <div>
                <div class="font-bold text-lg">KosKuy</div>
                <div class="text-xs text-gray-400">Owner Panel</div>
            </div>
        </div>

        <nav class="space-y-2">
            <a href="{{ route('owner.dashboard') }}"
                class="flex items-center space-x-3 px-4 py-3 {{ request()->routeIs('owner.dashboard') ? 'bg-lime-400 text-gray-900 font-semibold' : 'text-gray-300 hover:bg-gray-800' }} rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                    </path>
                </svg>
                <span>Dashboard</span>
            </a>

            <a href="{{ route('owner.kos.index') }}"
                class="flex items-center space-x-3 px-4 py-3 {{ request()->routeIs('owner.kos.*') ? 'bg-lime-400 text-gray-900 font-semibold' : 'text-gray-300 hover:bg-gray-800' }} rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                    </path>
                </svg>
                <span>Kelola Kos</span>
            </a>

            <a href="{{ route('owner.bookings.index') }}"
                class="flex items-center space-x-3 px-4 py-3 {{ request()->routeIs('owner.bookings.*') ? 'bg-lime-400 text-gray-900 font-semibold' : 'text-gray-300 hover:bg-gray-800' }} rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Bookings</span>
                @if ($pendingBookingsCount ?? 0 > 0)
                    <span
                        class="ml-auto bg-lime-400 text-gray-900 text-xs px-2 py-1 rounded-full font-bold">{{ $pendingBookingsCount }}</span>
                @endif
            </a>

            <a href="{{ route('owner.payments.index') }}"
                class="flex items-center space-x-3 px-4 py-3 {{ request()->routeIs('owner.payments.*') ? 'bg-lime-400 text-gray-900 font-semibold' : 'text-gray-300 hover:bg-gray-800' }} rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                    </path>
                </svg>
                <span>Pembayaran</span>
            </a>

            <a href="{{ route('owner.reviews.index') }}"
                class="flex items-center space-x-3 px-4 py-3 {{ request()->routeIs('owner.reviews.*') ? 'bg-lime-400 text-gray-900 font-semibold' : 'text-gray-300 hover:bg-gray-800' }} rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                    </path>
                </svg>
                <span>Reviews</span>
            </a>

            <!-- Profile Menu -->
            <a href="{{ route('profile.show') }}"
                class="flex items-center space-x-3 px-4 py-3 {{ request()->routeIs('profile.*') ? 'bg-lime-400 text-gray-900 font-semibold' : 'text-gray-300 hover:bg-gray-800' }} rounded-lg transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                    </path>
                </svg>
                <span>Profil Saya</span>
            </a>
        </nav>
    </div>

    <div class="absolute bottom-0 w-64 p-6 border-t border-gray-800">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-lime-400 rounded-full flex items-center justify-center">
                <span class="text-gray-900 font-bold">{{ substr(auth()->user()->full_name, 0, 2) }}</span>
            </div>
            <div class="flex-1">
                <div class="font-semibold text-sm">{{ auth()->user()->full_name }}</div>
                <div class="text-xs text-gray-400">{{ auth()->user()->email }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-gray-400 hover:text-white transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</aside>
