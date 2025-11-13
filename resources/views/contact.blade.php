@extends('layouts.app')

@section('title', 'Hubungi Kami - KosKuy')

@section('content')
    <!-- Hero Section -->
    <section class="pt-32 pb-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold text-gray-900 mb-6">Hubungi Kami</h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Punya pertanyaan atau butuh bantuan? Tim kami siap membantu Anda!
            </p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Contact Info -->
                <div class="space-y-6">
                    <!-- Card 1 -->
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <div class="w-14 h-14 bg-lime-100 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-7 h-7 text-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Email</h3>
                        <p class="text-gray-600 mb-2">Kirim email ke kami</p>
                        <a href="mailto:info@KosKuy.com"
                            class="text-lime-500 font-semibold hover:text-lime-600">info@KosKuy.com</a>
                    </div>

                    <!-- Card 2 -->
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <div class="w-14 h-14 bg-lime-100 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-7 h-7 text-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Telepon</h3>
                        <p class="text-gray-600 mb-2">Sen - Jum: 09:00 - 17:00</p>
                        <a href="tel:+6281234567890" class="text-lime-500 font-semibold hover:text-lime-600">+62
                            812-3456-7890</a>
                    </div>

                    <!-- Card 3 -->
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <div class="w-14 h-14 bg-lime-100 rounded-xl flex items-center justify-center mb-4">
                            <svg class="w-7 h-7 text-lime-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900 mb-2">Alamat</h3>
                        <p class="text-gray-600">Jl. Teknologi No. 123<br />Yogyakarta, Indonesia 55281</p>
                    </div>

                    <!-- Social Media -->
                    <div class="bg-white rounded-2xl p-6 border border-gray-100">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Ikuti Kami</h3>
                        <div class="flex space-x-3">
                            <a href="#"
                                class="w-12 h-12 bg-lime-400 rounded-lg flex items-center justify-center hover:bg-lime-500 transition">
                                <span class="text-gray-900 font-bold text-lg">f</span>
                            </a>
                            <a href="#"
                                class="w-12 h-12 bg-lime-400 rounded-lg flex items-center justify-center hover:bg-lime-500 transition">
                                <span class="text-gray-900 font-bold text-sm">ig</span>
                            </a>
                            <a href="#"
                                class="w-12 h-12 bg-lime-400 rounded-lg flex items-center justify-center hover:bg-lime-500 transition">
                                <span class="text-gray-900 font-bold text-sm">tw</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl p-8 border border-gray-100">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">Kirim Pesan</h2>

                        <form action="#" method="POST">
                            @csrf
                            <div class="space-y-6">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-900 mb-2">Nama Lengkap</label>
                                        <input type="text" name="name" placeholder="Masukkan nama Anda"
                                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-900 mb-2">Email</label>
                                        <input type="email" name="email" placeholder="nama@email.com"
                                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-900 mb-2">Nomor Telepon</label>
                                        <input type="tel" name="phone" placeholder="+62 812-xxxx-xxxx"
                                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-gray-900 mb-2">Subjek</label>
                                        <select name="subject"
                                            class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                                            <option>Pilih subjek</option>
                                            <option>Pertanyaan Umum</option>
                                            <option>Bantuan Teknis</option>
                                            <option>Kerja Sama</option>
                                            <option>Keluhan</option>
                                            <option>Lainnya</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-900 mb-2">Pesan</label>
                                    <textarea name="message" rows="6" placeholder="Tulis pesan Anda di sini..."
                                        class="w-full px-4 py-3 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400 resize-none"></textarea>
                                </div>

                                <button type="submit"
                                    class="w-full bg-lime-400 text-gray-900 py-4 rounded-lg font-semibold hover:bg-lime-500 transition text-lg">
                                    Kirim Pesan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
