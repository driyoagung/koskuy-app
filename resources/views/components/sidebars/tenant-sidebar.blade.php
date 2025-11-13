<div class="bg-white rounded-2xl p-6 border border-gray-100 sticky top-24">
    <!-- Profile Section -->
    <div class="text-center mb-6 pb-6 border-b border-gray-100">
        <div class="relative inline-block mb-4">
            <div class="w-20 h-20 bg-lime-400 rounded-full flex items-center justify-center mx-auto">
                <span class="text-3xl font-bold text-gray-900">{{ substr(auth()->user()->full_name, 0, 2) }}</span>
            </div>
            <a href="{{ route('profile.edit') }}"
                class="absolute bottom-0 right-0 w-7 h-7 bg-gray-900 rounded-full flex items-center justify-center hover:bg-gray-800 transition">
                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                    </path>
                </svg>
            </a>
        </div>
        <h3 class="font-bold text-gray-900 text-lg mb-1">{{ auth()->user()->full_name }}</h3>
        <p class="text-sm text-gray-600 mb-3">{{ auth()->user()->email }}</p>

        <!-- Profile Progress -->
        <div class="bg-gray-50 rounded-lg p-3">
            @php
                $profileFields = ['full_name', 'email', 'phone', 'date_of_birth', 'gender', 'address'];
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
            <div class="flex justify-between items-center mb-2">
                <span class="text-xs font-medium text-gray-700">Kelengkapan Profil</span>
                <span class="text-xs font-bold text-lime-600">{{ $completionPercentage }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-lime-400 h-2 rounded-full" style="width: {{ $completionPercentage }}%"></div>
            </div>
            <p class="text-xs text-gray-500 mt-2">{{ $filledFields }}/{{ count($profileFields) }} data profil terisi</p>
        </div>
    </div>

    <!-- Menu -->
    <nav class="space-y-1">
        <a href="{{ route('tenant.dashboard') }}"
            class="flex items-center space-x-3 px-4 py-3 {{ request()->routeIs('tenant.dashboard') ? 'bg-lime-50 text-lime-600 rounded-lg font-medium' : 'text-gray-700 hover:bg-gray-50 rounded-lg transition' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6">
                </path>
            </svg>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('tenant.bookings.index') }}"
            class="flex items-center space-x-3 px-4 py-3 {{ request()->routeIs('tenant.bookings.*') ? 'bg-lime-50 text-lime-600 rounded-lg font-medium' : 'text-gray-700 hover:bg-gray-50 rounded-lg transition' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                </path>
            </svg>
            <span>Bookings Saya</span>
            @if ($pendingBookingsCount ?? 0 > 0)
                <span
                    class="ml-auto bg-red-500 text-white text-xs px-2 py-0.5 rounded-full font-semibold">{{ $pendingBookingsCount }}</span>
            @endif
        </a>

        <a href="{{ route('tenant.payments.index') }}"
            class="flex items-center space-x-3 px-4 py-3 {{ request()->routeIs('tenant.payments.*') ? 'bg-lime-50 text-lime-600 rounded-lg font-medium' : 'text-gray-700 hover:bg-gray-50 rounded-lg transition' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                </path>
            </svg>
            <span>Pembayaran</span>
        </a>

        <a href="{{ route('tenant.reviews.index') }}"
            class="flex items-center space-x-3 px-4 py-3 {{ request()->routeIs('tenant.reviews.*') ? 'bg-lime-50 text-lime-600 rounded-lg font-medium' : 'text-gray-700 hover:bg-gray-50 rounded-lg transition' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                </path>
            </svg>
            <span>Reviews Saya</span>
        </a>

        <a href="{{ route('public.search') }}"
            class="flex items-center space-x-3 px-4 py-3 {{ request()->routeIs('tenant.search.*') ? 'bg-lime-50 text-lime-600 rounded-lg font-medium' : 'text-gray-700 hover:bg-gray-50 rounded-lg transition' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <span>Cari Kos Baru</span>
        </a>

        <a href="{{ route('profile.show') }}"
            class="flex items-center space-x-3 px-4 py-3 {{ request()->routeIs('profile.*') ? 'bg-lime-50 text-lime-600 rounded-lg font-medium' : 'text-gray-700 hover:bg-gray-50 rounded-lg transition' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                </path>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
            </svg>
            <span>Profil Saya</span>
        </a>
    </nav>
</div>
