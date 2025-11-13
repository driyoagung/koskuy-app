@extends('layouts.owner')

@section('title', 'Edit Kos - KosKuy')

@section('page-title', 'Edit Kos')
@section('page-description', 'Edit informasi properti kos')

@section('header-actions')
    <a href="{{ route('owner.kos.index') }}"
        class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-semibold hover:bg-gray-300 transition">
        Kembali
    </a>
@endsection

@section('content')
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <div class="mb-4 bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex">
                    <svg class="w-5 h-5 text-red-600 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    <div class="text-sm text-red-800">
                        {{ $error }}
                    </div>
                </div>
            </div>
        @endforeach
    @endif

    <div class="bg-white rounded-2xl p-6 border border-gray-100">
        <form method="POST" action="{{ route('owner.kos.update', $kos) }}" id="kosForm" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Basic Information -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Dasar</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Kos *</label>
                        <input type="text" name="title" value="{{ old('title', $kos->title) }}" required
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kota *</label>
                        <input type="text" name="city" value="{{ old('city', $kos->city) }}" required
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                        @error('city')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Lengkap *</label>
                        <textarea name="address" rows="3" required
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">{{ old('address', $kos->address) }}</textarea>
                        @error('address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi *</label>
                        <textarea name="description" rows="4" required
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">{{ old('description', $kos->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Room Information -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Kamar</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Harga per Bulan *</label>
                        <input type="number" name="price_per_month"
                            value="{{ old('price_per_month', $kos->price_per_month) }}" required min="0"
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                        @error('price_per_month')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Ukuran Kamar *</label>
                        <input type="text" name="room_size" value="{{ old('room_size', $kos->room_size) }}" required
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400"
                            placeholder="Contoh: 3x4 meter">
                        @error('room_size')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Kamar *</label>
                        <select name="room_type" required
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                            <option value="">Pilih Tipe</option>
                            <option value="putra" {{ old('room_type', $kos->room_type) == 'putra' ? 'selected' : '' }}>
                                Putra</option>
                            <option value="putri" {{ old('room_type', $kos->room_type) == 'putri' ? 'selected' : '' }}>
                                Putri</option>
                            <option value="campur" {{ old('room_type', $kos->room_type) == 'campur' ? 'selected' : '' }}>
                                Campur</option>
                        </select>
                        @error('room_type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Kamar Mandi *</label>
                        <select name="bathroom_type" required
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                            <option value="">Pilih Tipe</option>
                            <option value="dalam"
                                {{ old('bathroom_type', $kos->bathroom_type) == 'dalam' ? 'selected' : '' }}>Dalam</option>
                            <option value="luar"
                                {{ old('bathroom_type', $kos->bathroom_type) == 'luar' ? 'selected' : '' }}>Luar</option>
                        </select>
                        @error('bathroom_type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Total Kamar *</label>
                        <input type="number" name="total_rooms" value="{{ old('total_rooms', $kos->total_rooms) }}"
                            required min="1"
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                        @error('total_rooms')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kamar Tersedia *</label>
                        <input type="number" name="available_rooms"
                            value="{{ old('available_rooms', $kos->available_rooms) }}" required min="0"
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                        @error('available_rooms')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status Ketersediaan</label>
                        <div class="flex items-center mt-2">
                            <input type="checkbox" name="is_available" value="1"
                                {{ old('is_available', $kos->is_available) ? 'checked' : '' }}
                                class="w-4 h-4 text-lime-600 border-gray-300 rounded focus:ring-lime-500">
                            <label class="ml-2 text-sm text-gray-700">Tersedia untuk booking</label>
                        </div>
                        @error('is_available')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Location Information -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Lokasi</h3>
                <div class="grid grid-cols-1 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Link Google Maps</label>
                        <input type="url" name="gmaps_link" value="{{ old('gmaps_link', $kos->gmaps_link) }}"
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400"
                            placeholder="https://maps.google.com/?q=Alamat+Lengkap+Kos">
                        <p class="text-xs text-gray-500 mt-1">
                            Cara mendapatkan link: Buka Google Maps → Cari alamat kos → Klik share → Salin link
                        </p>
                        @error('gmaps_link')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    @if ($kos->gmaps_link)
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Preview Lokasi</label>
                            <a href="{{ $kos->gmaps_link }}" target="_blank"
                                class="inline-flex items-center text-blue-600 hover:text-blue-800">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                        clip-rule="evenodd" />
                                </svg>
                                Lihat di Google Maps
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Existing Images -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Foto Kos Saat Ini</h3>
                @if ($kos->images->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4" id="existingImagesContainer">
                        @foreach ($kos->images as $image)
                            <div class="relative border border-gray-200 rounded-lg overflow-hidden"
                                data-image-id="{{ $image->id }}">
                                <img src="{{ $image->image_url }}" alt="Kos Image" class="w-full h-32 object-cover">
                                <div class="absolute top-2 right-2 flex space-x-1">
                                    @if ($image->is_primary)
                                        <span class="bg-lime-500 text-white text-xs px-2 py-1 rounded">Utama</span>
                                    @else
                                        <button type="button" onclick="setExistingAsPrimary({{ $image->id }})"
                                            class="bg-gray-600 text-white text-xs px-2 py-1 rounded hover:bg-lime-600 transition">
                                            Jadikan Utama
                                        </button>
                                    @endif
                                    @if (!$image->is_primary)
                                        <button type="button" onclick="deleteExistingImage({{ $image->id }})"
                                            class="bg-red-500 text-white text-xs px-2 py-1 rounded hover:bg-red-600 transition">
                                            Hapus
                                        </button>
                                    @endif
                                </div>
                                <input type="hidden" name="existing_images[]" value="{{ $image->id }}">
                                <input type="hidden" name="delete_images[{{ $image->id }}]"
                                    id="delete_image_{{ $image->id }}" value="0">
                            </div>
                        @endforeach
                    </div>
                    @php
                        $primaryImage = $kos->images->where('is_primary', true)->first();
                    @endphp
                    <input type="hidden" name="primary_image_id" id="primary_image_id"
                        value="{{ $primaryImage ? $primaryImage->id : '' }}">
                @else
                    <p class="text-gray-500 text-center py-4">Belum ada foto kos</p>
                @endif
            </div>

            <!-- New Images Upload -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Tambah Foto Baru</h3>
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6">
                    <div class="text-center">
                        <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                        <p class="mt-2 text-sm text-gray-600">Upload foto tambahan untuk kos</p>
                        <p class="text-xs text-gray-500">PNG, JPG, JPEG maksimal 5MB per gambar</p>
                    </div>

                    <input type="file" name="image_files[]" id="imageFiles" multiple accept="image/*" class="hidden"
                        onchange="handleImageSelection(this)">

                    <div class="mt-4 text-center">
                        <button type="button" onclick="document.getElementById('imageFiles').click()"
                            class="bg-lime-400 text-gray-900 px-6 py-2 rounded-lg font-semibold hover:bg-lime-500 transition">
                            Pilih Foto
                        </button>
                    </div>

                    <!-- Selected Images Preview -->
                    <div id="selectedImagesContainer" class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
                        <!-- New images will be added here dynamically -->
                    </div>

                    <!-- Hidden container for actual file inputs -->
                    <div id="actualFileInputs" class="hidden"></div>
                    <input type="hidden" name="primary_image_index" id="primaryImageIndex" value="-1">

                    @error('image_files.*')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Existing Facilities -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Fasilitas Saat Ini</h3>
                @if ($kos->facilities->count() > 0)
                    <div class="space-y-2 mb-4">
                        @foreach ($kos->facilities as $facility)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <span class="font-medium text-gray-900">{{ $facility->name }}</span>
                                    <span class="text-sm text-gray-500 ml-2">({{ $facility->facility_type }})</span>
                                </div>
                                <button type="button" onclick="deleteExistingFacility({{ $facility->id }})"
                                    class="text-red-600 hover:text-red-800 text-sm font-medium">
                                    Hapus
                                </button>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-2">Belum ada fasilitas</p>
                @endif
            </div>

            <!-- New Facilities -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Tambah Fasilitas Baru</h3>
                <div id="facilitiesContainer">
                    @php
                        $oldFacilities = old('facilities', []);
                    @endphp
                    @if (count($oldFacilities) > 0)
                        @foreach ($oldFacilities as $index => $facility)
                            <div
                                class="facility-item grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 p-4 bg-gray-50 rounded-lg">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Fasilitas</label>
                                    <select name="facilities[{{ $index }}][type]"
                                        class="w-full px-4 py-2 border border-gray-200 rounded-lg">
                                        <option value="room"
                                            {{ ($facility['type'] ?? 'room') == 'room' ? 'selected' : '' }}>Kamar</option>
                                        <option value="shared"
                                            {{ ($facility['type'] ?? 'room') == 'shared' ? 'selected' : '' }}>Bersama
                                        </option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Fasilitas</label>
                                    <input type="text" name="facilities[{{ $index }}][name]"
                                        value="{{ $facility['name'] ?? '' }}"
                                        class="w-full px-4 py-2 border border-gray-200 rounded-lg"
                                        placeholder="Contoh: AC, WiFi, dll">
                                </div>
                                <div class="flex items-end">
                                    <button type="button" onclick="removeFacility(this)"
                                        class="w-full bg-red-100 text-red-700 py-2 rounded-lg hover:bg-red-200 transition">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <!-- Default empty facility -->
                        <div class="facility-item grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 p-4 bg-gray-50 rounded-lg">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Fasilitas</label>
                                <select name="facilities[0][type]"
                                    class="w-full px-4 py-2 border border-gray-200 rounded-lg">
                                    <option value="room">Kamar</option>
                                    <option value="shared">Bersama</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Fasilitas</label>
                                <input type="text" name="facilities[0][name]"
                                    class="w-full px-4 py-2 border border-gray-200 rounded-lg"
                                    placeholder="Contoh: AC, WiFi, dll">
                            </div>
                            <div class="flex items-end">
                                <button type="button" onclick="removeFacility(this)"
                                    class="w-full bg-red-100 text-red-700 py-2 rounded-lg hover:bg-red-200 transition">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
                <button type="button" onclick="addFacility()"
                    class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                    + Tambah Fasilitas
                </button>
            </div>

            <!-- Existing Rules -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Peraturan Saat Ini</h3>
                @if ($kos->rules->count() > 0)
                    <div class="space-y-2 mb-4">
                        @foreach ($kos->rules as $rule)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <span class="font-medium text-gray-900">{{ $rule->rule_description }}</span>
                                    <span class="text-sm text-gray-500 ml-2 capitalize">({{ $rule->rule_type }})</span>
                                </div>
                                <button type="button" onclick="deleteExistingRule({{ $rule->id }})"
                                    class="text-red-600 hover:text-red-800 text-sm font-medium">
                                    Hapus
                                </button>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-2">Belum ada peraturan</p>
                @endif
            </div>

            <!-- New Rules -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Tambah Peraturan Baru</h3>
                <div id="rulesContainer">
                    @php
                        $oldRules = old('rules', []);
                    @endphp
                    @if (count($oldRules) > 0)
                        @foreach ($oldRules as $index => $rule)
                            <div class="rule-item grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 p-4 bg-gray-50 rounded-lg">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Peraturan</label>
                                    <select name="rules[{{ $index }}][type]"
                                        class="w-full px-4 py-2 border border-gray-200 rounded-lg">
                                        <option value="allowed"
                                            {{ ($rule['type'] ?? 'allowed') == 'allowed' ? 'selected' : '' }}>Diperbolehkan
                                        </option>
                                        <option value="prohibited"
                                            {{ ($rule['type'] ?? 'allowed') == 'prohibited' ? 'selected' : '' }}>Dilarang
                                        </option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi
                                        Peraturan</label>
                                    <input type="text" name="rules[{{ $index }}][description]"
                                        value="{{ $rule['description'] ?? '' }}"
                                        class="w-full px-4 py-2 border border-gray-200 rounded-lg"
                                        placeholder="Contoh: Boleh membawa tamu">
                                </div>
                                <div class="flex items-end">
                                    <button type="button" onclick="removeRule(this)"
                                        class="w-full bg-red-100 text-red-700 py-2 rounded-lg hover:bg-red-200 transition">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <!-- Default empty rule -->
                        <div class="rule-item grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 p-4 bg-gray-50 rounded-lg">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Peraturan</label>
                                <select name="rules[0][type]" class="w-full px-4 py-2 border border-gray-200 rounded-lg">
                                    <option value="allowed">Diperbolehkan</option>
                                    <option value="prohibited">Dilarang</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Peraturan</label>
                                <input type="text" name="rules[0][description]"
                                    class="w-full px-4 py-2 border border-gray-200 rounded-lg"
                                    placeholder="Contoh: Boleh membawa tamu">
                            </div>
                            <div class="flex items-end">
                                <button type="button" onclick="removeRule(this)"
                                    class="w-full bg-red-100 text-red-700 py-2 rounded-lg hover:bg-red-200 transition">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
                <button type="button" onclick="addRule()"
                    class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                    + Tambah Peraturan
                </button>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-4">
                <a href="{{ route('owner.kos.index') }}"
                    class="bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-300 transition">
                    Batal
                </a>
                <button type="submit"
                    class="bg-lime-400 text-gray-900 px-8 py-3 rounded-lg font-semibold hover:bg-lime-500 transition">
                    Update Kos
                </button>
            </div>
        </form>
    </div>

    <script>
        let facilityCount = {{ count(old('facilities', [])) > 0 ? count(old('facilities', [])) : 1 }};
        let ruleCount = {{ count(old('rules', [])) > 0 ? count(old('rules', [])) : 1 }};
        let selectedImages = [];

        function addFacility() {
            const container = document.getElementById('facilitiesContainer');
            const newFacility = document.createElement('div');
            newFacility.className = 'facility-item grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 p-4 bg-gray-50 rounded-lg';
            newFacility.innerHTML = `
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Fasilitas</label>
                <select name="facilities[${facilityCount}][type]" class="w-full px-4 py-2 border border-gray-200 rounded-lg">
                    <option value="room">Kamar</option>
                    <option value="shared">Bersama</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Fasilitas</label>
                <input type="text" name="facilities[${facilityCount}][name]" class="w-full px-4 py-2 border border-gray-200 rounded-lg" placeholder="Contoh: AC, WiFi, dll">
            </div>
            <div class="flex items-end">
                <button type="button" onclick="removeFacility(this)" class="w-full bg-red-100 text-red-700 py-2 rounded-lg hover:bg-red-200 transition">
                    Hapus
                </button>
            </div>
        `;
            container.appendChild(newFacility);
            facilityCount++;
        }

        function removeFacility(button) {
            if (document.querySelectorAll('.facility-item').length > 1) {
                button.closest('.facility-item').remove();
            }
        }

        function addRule() {
            const container = document.getElementById('rulesContainer');
            const newRule = document.createElement('div');
            newRule.className = 'rule-item grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 p-4 bg-gray-50 rounded-lg';
            newRule.innerHTML = `
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Peraturan</label>
                <select name="rules[${ruleCount}][type]" class="w-full px-4 py-2 border border-gray-200 rounded-lg">
                    <option value="allowed">Diperbolehkan</option>
                    <option value="prohibited">Dilarang</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Peraturan</label>
                <input type="text" name="rules[${ruleCount}][description]" class="w-full px-4 py-2 border border-gray-200 rounded-lg" placeholder="Contoh: Boleh membawa tamu">
            </div>
            <div class="flex items-end">
                <button type="button" onclick="removeRule(this)" class="w-full bg-red-100 text-red-700 py-2 rounded-lg hover:bg-red-200 transition">
                    Hapus
                </button>
            </div>
        `;
            container.appendChild(newRule);
            ruleCount++;
        }

        function removeRule(button) {
            if (document.querySelectorAll('.rule-item').length > 1) {
                button.closest('.rule-item').remove();
            }
        }

        function handleImageSelection(input) {
            if (input.files) {
                Array.from(input.files).forEach(file => {
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const imageData = {
                                id: Date.now() + Math.random(),
                                file: file,
                                url: e.target.result,
                                name: file.name,
                                isPrimary: selectedImages.length === 0 // Set pertama sebagai primary
                            };

                            selectedImages.push(imageData);
                            updateSelectedImagesDisplay();
                        };
                        reader.readAsDataURL(file);
                    }
                });

                // Reset input to allow selecting same files again
                input.value = '';
            }
        }

        function updateSelectedImagesDisplay() {
            const container = document.getElementById('selectedImagesContainer');
            container.innerHTML = '';

            if (selectedImages.length === 0) {
                container.innerHTML =
                    '<p class="col-span-full text-gray-500 text-center py-4">Belum ada gambar baru yang dipilih</p>';
                // Reset primary image index jika tidak ada gambar baru
                document.getElementById('primaryImageIndex').value = '';
                return;
            }

            selectedImages.forEach((image, index) => {
                const imageDiv = document.createElement('div');
                imageDiv.className = 'relative border border-gray-200 rounded-lg overflow-hidden';
                imageDiv.innerHTML = `
                <img src="${image.url}" class="w-full h-32 object-cover" alt="${image.name}">
                <div class="absolute top-2 right-2 flex space-x-1">
                    <button type="button" onclick="setNewAsPrimary(${index})" 
                        class="${image.isPrimary ? 'bg-lime-500' : 'bg-gray-600'} text-white text-xs px-2 py-1 rounded hover:bg-lime-600 transition">
                        ${image.isPrimary ? 'Utama' : 'Set Utama'}
                    </button>
                    <button type="button" onclick="removeSelectedImage(${index})" 
                        class="bg-red-500 text-white text-xs px-2 py-1 rounded hover:bg-red-600 transition">
                        Hapus
                    </button>
                </div>
                <div class="absolute bottom-2 left-2 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded">
                    ${image.name}
                </div>
            `;
                container.appendChild(imageDiv);
            });

            // Update hidden inputs
            updateFileInputs();
        }

        function updateFileInputs() {
            const container = document.getElementById('actualFileInputs');
            container.innerHTML = '';

            const dataTransfer = new DataTransfer();

            let primaryIndex = -1;

            selectedImages.forEach((image, index) => {
                dataTransfer.items.add(image.file);
                if (image.isPrimary) {
                    primaryIndex = index;
                }
            });

            // Set primary image index hanya jika ada gambar yang dipilih sebagai primary
            if (primaryIndex !== -1) {
                document.getElementById('primaryImageIndex').value = primaryIndex;
            } else {
                document.getElementById('primaryImageIndex').value = '';
            }

            const fileInput = document.createElement('input');
            fileInput.type = 'file';
            fileInput.name = 'image_files[]';
            fileInput.multiple = true;
            fileInput.files = dataTransfer.files;
            fileInput.style.display = 'none';
            container.appendChild(fileInput);
        }

        function setNewAsPrimary(index) {
            selectedImages.forEach((image, i) => {
                image.isPrimary = i === index;
            });
            updateSelectedImagesDisplay();
        }

        function removeSelectedImage(index) {
            const wasPrimary = selectedImages[index].isPrimary;
            selectedImages.splice(index, 1);

            // Jika yang dihapus adalah gambar primary, set gambar pertama sebagai primary
            if (wasPrimary && selectedImages.length > 0) {
                selectedImages[0].isPrimary = true;
            }

            updateSelectedImagesDisplay();
        }

        function setExistingAsPrimary(imageId) {
            document.getElementById('primary_image_id').value = imageId;

            // Update UI to show which image is primary
            document.querySelectorAll('#existingImagesContainer > div').forEach(div => {
                const currentImageId = parseInt(div.dataset.imageId);
                const buttonContainer = div.querySelector('.absolute.top-2.right-2');

                if (currentImageId === imageId) {
                    // This is now the primary image
                    buttonContainer.innerHTML =
                        '<span class="bg-lime-500 text-white text-xs px-2 py-1 rounded">Utama</span>';
                } else {
                    // This is not primary, show buttons
                    buttonContainer.innerHTML = `
                    <button type="button" onclick="setExistingAsPrimary(${currentImageId})" 
                        class="bg-gray-600 text-white text-xs px-2 py-1 rounded hover:bg-lime-600 transition">
                        Jadikan Utama
                    </button>
                    <button type="button" onclick="deleteExistingImage(${currentImageId})" 
                        class="bg-red-500 text-white text-xs px-2 py-1 rounded hover:bg-red-600 transition">
                        Hapus
                    </button>
                `;
                }
            });

            // Show confirmation message
            alert(`Gambar telah diatur sebagai thumbnail utama`);
        }

        function deleteExistingImage(imageId) {
            if (confirm('Apakah Anda yakin ingin menghapus gambar ini?')) {
                // Check if this is the primary image
                const isPrimary = document.getElementById('primary_image_id').value == imageId;

                if (isPrimary) {
                    alert('Tidak dapat menghapus gambar utama. Silakan atur gambar lain sebagai utama terlebih dahulu.');
                    return;
                }

                // Mark for deletion
                document.getElementById('delete_image_' + imageId).value = '1';

                // Hide from UI
                const imageElement = document.querySelector(`[data-image-id="${imageId}"]`);
                if (imageElement) {
                    imageElement.style.display = 'none';
                }
            }
        }

        function deleteExistingFacility(facilityId) {
            if (confirm('Apakah Anda yakin ingin menghapus fasilitas ini?')) {
                // Add hidden input to mark facility for deletion
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'delete_facilities[]';
                input.value = facilityId;
                document.getElementById('kosForm').appendChild(input);

                // Remove from UI
                event.target.closest('.flex.items-center').remove();
            }
        }

        function deleteExistingRule(ruleId) {
            if (confirm('Apakah Anda yakin ingin menghapus peraturan ini?')) {
                // Add hidden input to mark rule for deletion
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'delete_rules[]';
                input.value = ruleId;
                document.getElementById('kosForm').appendChild(input);

                // Remove from UI
                event.target.closest('.flex.items-center').remove();
            }
        }

        // Initialize selected images display
        document.addEventListener('DOMContentLoaded', function() {
            updateSelectedImagesDisplay();
        });

        // Handle form submission for new file uploads
        document.getElementById('kosForm').addEventListener('submit', function(e) {
            // Update file inputs before submission
            updateFileInputs();

            // Check if we have at least one image (existing or new)
            const existingImages = document.querySelectorAll(
                '#existingImagesContainer > div:not([style*="display: none"])');
            const hasExistingImages = existingImages.length > 0;
            const hasNewImages = selectedImages.length > 0;

            if (!hasExistingImages && !hasNewImages) {
                e.preventDefault();
                alert('Harap upload minimal satu foto kos.');
                return false;
            }
        });
    </script>
@endsection
