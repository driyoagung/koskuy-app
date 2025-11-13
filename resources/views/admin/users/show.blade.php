@extends('layouts.admin')

@section('title', 'Detail User - KosKuy')

@section('page-title', 'Detail User')
@section('page-description', 'Informasi lengkap pengguna')

@section('header-actions')
    <a href="{{ route('admin.users.index') }}"
        class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-semibold hover:bg-gray-300 transition">
        Kembali
    </a>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- User Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Info -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Dasar</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                        <p class="text-gray-900">{{ $user->full_name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                        <p class="text-gray-900">{{ $user->email }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon</label>
                        <p class="text-gray-900">{{ $user->phone ?? '-' }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Role</label>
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
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status Verifikasi</label>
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
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Daftar</label>
                        <p class="text-gray-900">{{ $user->created_at->format('d F Y H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Profile Info -->
            @if ($user->profile)
                <div class="bg-white rounded-2xl p-6 border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Profil</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Tanggal Lahir</label>
                            <p class="text-gray-900">
                                {{ $user->profile->date_of_birth ? $user->profile->date_of_birth->format('d F Y') : '-' }}
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Kelamin</label>
                            <p class="text-gray-900">
                                @if ($user->profile->gender == 'male')
                                    Laki-laki
                                @elseif($user->profile->gender == 'female')
                                    Perempuan
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat</label>
                            <p class="text-gray-900">{{ $user->profile->address ?? '-' }}</p>
                        </div>
                        @if ($user->role == 'owner')
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Bank</label>
                                <p class="text-gray-900">{{ $user->profile->bank_name ?? '-' }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">No. Rekening</label>
                                <p class="text-gray-900">{{ $user->profile->bank_account ?? '-' }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- User Summary -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <div class="text-center">
                    <div class="w-20 h-20 bg-lime-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <span class="text-lime-600 font-bold text-xl">{{ substr($user->full_name, 0, 2) }}</span>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $user->full_name }}</h3>
                    <p class="text-gray-600 mb-4">{{ $user->email }}</p>

                    <div class="space-y-3">
                        @if (!$user->is_verified)
                            <form method="POST" action="{{ route('admin.users.verify', $user) }}" class="w-full">
                                @csrf
                                <button type="submit"
                                    class="w-full bg-lime-400 text-gray-900 py-2 rounded-lg font-semibold hover:bg-lime-500 transition">
                                    Verifikasi User
                                </button>
                            </form>
                        @endif

                        @if ($user->id != auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?')" class="w-full">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full bg-red-100 text-red-700 py-2 rounded-lg font-semibold hover:bg-red-200 transition">
                                    Hapus User
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <h4 class="font-semibold text-gray-900 mb-4">Statistik</h4>
                <div class="space-y-4">
                    @if ($user->role == 'owner')
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Total Kos</span>
                            <span class="font-semibold text-gray-900">{{ $user->kosListings->count() }}</span>
                        </div>
                    @endif

                    @if ($user->role == 'tenant')
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">Total Booking</span>
                            <span class="font-semibold text-gray-900">{{ $user->bookingsAsTenant->count() }}</span>
                        </div>
                    @endif

                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Terdaftar Sejak</span>
                        <span class="font-semibold text-gray-900">{{ $user->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
