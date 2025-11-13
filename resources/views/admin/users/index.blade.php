@extends('layouts.admin')

@section('title', 'Kelola User - KosKuy')

@section('page-title', 'Kelola User')
@section('page-description', 'Kelola semua data pengguna sistem')

@section('content')
    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl p-6 mb-6 border border-gray-100">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..."
                class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">

            <select name="role"
                class="px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                <option value="">Semua Role</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="owner" {{ request('role') == 'owner' ? 'selected' : '' }}>Pemilik Kos</option>
                <option value="tenant" {{ request('role') == 'tenant' ? 'selected' : '' }}>Penyewa</option>
            </select>

            <button type="submit"
                class="bg-lime-400 text-gray-900 px-6 py-2 rounded-lg font-semibold hover:bg-lime-500 transition">
                Filter
            </button>
            <a href="{{ route('admin.users.index') }}"
                class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-semibold hover:bg-gray-300 transition text-center">
                Reset
            </a>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">User</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Role</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Status</th>
                        <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Tanggal Daftar</th>
                        <th class="px-6 py-4 text-right text-sm font-semibold text-gray-900">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-lime-100 rounded-full flex items-center justify-center">
                                        <span
                                            class="text-lime-600 font-bold text-sm">{{ substr($user->full_name, 0, 2) }}</span>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-900">{{ $user->full_name }}</div>
                                        <div class="text-sm text-gray-600">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if ($user->role == 'admin')
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-purple-100 text-purple-800">
                                        Admin
                                    </span>
                                @elseif($user->role == 'owner')
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-800">
                                        Pemilik Kos
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                                        Penyewa
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if ($user->is_verified)
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-lime-100 text-lime-800">
                                        Terverifikasi
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800">
                                        Belum Verifikasi
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $user->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('admin.users.show', $user) }}"
                                        class="px-3 py-1 bg-blue-100 text-blue-700 rounded-lg text-sm font-semibold hover:bg-blue-200 transition">
                                        Detail
                                    </a>
                                    @if (!$user->is_verified)
                                        <form method="POST" action="{{ route('admin.users.verify', $user) }}"
                                            class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="px-3 py-1 bg-lime-100 text-lime-700 rounded-lg text-sm font-semibold hover:bg-lime-200 transition">
                                                Verifikasi
                                            </button>
                                        </form>
                                    @endif
                                    @if ($user->id != auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                            class="inline"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="px-3 py-1 bg-red-100 text-red-700 rounded-lg text-sm font-semibold hover:bg-red-200 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                    </path>
                                </svg>
                                <h3 class="text-lg font-semibold text-gray-900 mb-2">Tidak ada user</h3>
                                <p class="text-gray-600">Belum ada user yang terdaftar.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if ($users->hasPages())
        <div class="mt-6 flex justify-between items-center">
            <div class="text-sm text-gray-600">
                Menampilkan {{ $users->firstItem() }} - {{ $users->lastItem() }} dari {{ $users->total() }} user
            </div>
            <div class="flex space-x-2">
                @if ($users->onFirstPage())
                    <span class="px-4 py-2 border border-gray-200 rounded-lg text-gray-400">Previous</span>
                @else
                    <a href="{{ $users->previousPageUrl() }}"
                        class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">Previous</a>
                @endif

                @foreach ($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                    @if ($page == $users->currentPage())
                        <span
                            class="px-4 py-2 bg-lime-400 text-gray-900 rounded-lg font-semibold">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}"
                            class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">{{ $page }}</a>
                    @endif
                @endforeach

                @if ($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}"
                        class="px-4 py-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition">Next</a>
                @else
                    <span class="px-4 py-2 border border-gray-200 rounded-lg text-gray-400">Next</span>
                @endif
            </div>
        </div>
    @endif
@endsection
