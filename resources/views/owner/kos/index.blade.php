@extends('layouts.owner')

@section('title', 'Kelola Kos - KosKuy')

@section('page-title', 'Kelola Kos')
@section('page-description', 'Kelola semua properti kos Anda')

@section('header-actions')
    <a href="{{ route('owner.kos.create') }}"
        class="bg-lime-400 text-gray-900 px-6 py-2 rounded-lg font-semibold hover:bg-lime-500 transition">
        Tambah Kos
    </a>
@endsection

@section('content')
    <!-- Kos List -->
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Kos</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Lokasi</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Harga/Bulan</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Kamar Tersedia</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Status</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Verifikasi</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-gray-900">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($kosListings as $kos)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <img src="{{ $kos->images->first()->image_url ?? 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=100&h=100&fit=crop' }}"
                                        alt="{{ $kos->title }}" class="w-12 h-12 rounded-lg object-cover">
                                    <div>
                                        <div class="font-semibold text-gray-900">{{ $kos->title }}</div>
                                        <div class="text-sm text-gray-600 capitalize">{{ $kos->room_type }} •
                                            {{ $kos->bathroom_type }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-gray-900">{{ $kos->city }}</div>
                                <div class="text-sm text-gray-600">{{ Str::limit($kos->address, 30) }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-semibold text-gray-900">Rp
                                    {{ number_format($kos->price_per_month, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-gray-900">{{ $kos->available_rooms }} / {{ $kos->total_rooms }}</div>
                            </td>
                            <td class="px-6 py-4">
                                @if ($kos->is_available)
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                                        Tersedia
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-red-100 text-red-800">
                                        Penuh
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if ($kos->is_verified)
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-lime-100 text-lime-800">
                                        Terverifikasi
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800">
                                        Menunggu
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('owner.kos.show', $kos) }}"
                                        class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-sm font-semibold hover:bg-blue-200 transition">
                                        Detail
                                    </a>
                                    <a href="{{ route('owner.kos.edit', $kos) }}"
                                        class="px-3 py-1 bg-gray-100 text-gray-700 rounded-lg text-sm font-semibold hover:bg-gray-200 transition">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('owner.kos.destroy', $kos) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus kos ini?')"
                                            class="px-3 py-1 bg-red-100 text-red-700 rounded-lg text-sm font-semibold hover:bg-red-200 transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                    </path>
                                </svg>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Belum ada kos</h3>
                                <p class="text-gray-600 mb-4">Mulai dengan menambahkan kos pertama Anda.</p>
                                <a href="{{ route('owner.kos.create') }}"
                                    class="bg-lime-400 text-gray-900 px-6 py-2 rounded-lg font-semibold hover:bg-lime-500 transition">
                                    Tambah Kos
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if ($kosListings->hasPages())
        <div class="mt-6 flex justify-between items-center">
            <div class="text-sm text-gray-600">
                Menampilkan {{ $kosListings->firstItem() }} - {{ $kosListings->lastItem() }} dari
                {{ $kosListings->total() }} kos
            </div>
            <div class="flex space-x-2">
                @if ($kosListings->onFirstPage())
                    <span class="px-4 py-2 border border-gray-200 rounded-lg text-gray-400">Previous</span>
                @else
                    <a href="{{ $kosListings->previousPageUrl() }}"
                        class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">Previous</a>
                @endif

                @foreach ($kosListings->getUrlRange(1, $kosListings->lastPage()) as $page => $url)
                    @if ($page == $kosListings->currentPage())
                        <span
                            class="px-4 py-2 bg-lime-400 text-gray-900 rounded-lg font-semibold">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}"
                            class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($kosListings->hasMorePages())
                    <a href="{{ $kosListings->nextPageUrl() }}"
                        class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">Next</a>
                @else
                    <span class="px-4 py-2 border border-gray-200 rounded-lg text-gray-400">Next</span>
                @endif
            </div>
        </div>
    @endif
@endsection
