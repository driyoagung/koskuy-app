@extends('layouts.owner')

@section('title', 'Tambah Kos - KosKuy')

@section('page-title', 'Tambah Kos')
@section('page-description', 'Tambahkan properti kos baru')

@section('header-actions')
    <a href="{{ route('owner.kos.index') }}"
        class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg font-semibold hover:bg-gray-300 transition">
        Kembali
    </a>
@endsection

@section('content')
    <div class="bg-white rounded-2xl p-6 border border-gray-100">
        <form method="POST" action="{{ route('owner.kos.store') }}" id="kosForm" enctype="multipart/form-data">
            @csrf

            <!-- Basic Information -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Informasi Dasar</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Kos *</label>
                        <input type="text" name="title" value="{{ old('title') }}" required
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                        @error('title')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kota *</label>
                        <input type="text" name="city" value="{{ old('city') }}" required
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                        @error('city')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Lengkap *</label>
                        <textarea name="address" rows="3" required
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi *</label>
                        <textarea name="description" rows="4" required
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">{{ old('description') }}</textarea>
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
                        <input type="number" name="price_per_month" value="{{ old('price_per_month') }}" required
                            min="0"
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                        @error('price_per_month')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Ukuran Kamar *</label>
                        <input type="text" name="room_size" value="{{ old('room_size') }}" required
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
                            <option value="putra" {{ old('room_type') == 'putra' ? 'selected' : '' }}>Putra</option>
                            <option value="putri" {{ old('room_type') == 'putri' ? 'selected' : '' }}>Putri</option>
                            <option value="campur" {{ old('room_type') == 'campur' ? 'selected' : '' }}>Campur</option>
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
                            <option value="dalam" {{ old('bathroom_type') == 'dalam' ? 'selected' : '' }}>Dalam</option>
                            <option value="luar" {{ old('bathroom_type') == 'luar' ? 'selected' : '' }}>Luar</option>
                        </select>
                        @error('bathroom_type')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Total Kamar *</label>
                        <input type="number" name="total_rooms" value="{{ old('total_rooms') }}" required min="1"
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                        @error('total_rooms')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kamar Tersedia *</label>
                        <input type="number" name="available_rooms" value="{{ old('available_rooms') }}" required
                            min="0"
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400">
                        @error('available_rooms')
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
                        <input type="url" name="gmaps_link" value="{{ old('gmaps_link') }}"
                            class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-lime-400"
                            placeholder="https://maps.google.com/?q=Alamat+Lengkap+Kos">
                        <p class="text-xs text-gray-500 mt-1">
                            Cara mendapatkan link: Buka Google Maps → Cari alamat kos → Klik share → Salin link
                        </p>
                        @error('gmaps_link')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Images Upload -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Foto Kos *</h3>
                <div class="border-2 border-dashed border-gray-300 rounded-xl p-6">
                    <div class="text-center">
                        <svg class="w-12 h-12 mx-auto text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                        <p class="mt-2 text-sm text-gray-600">Upload foto kos Anda</p>
                        <p class="text-xs text-gray-500">PNG, JPG, JPEG maksimal 5MB per gambar</p>
                    </div>

                    <input type="file" name="temp_images" id="imageFiles" multiple accept="image/*" class="hidden">

                    <div class="mt-4 text-center">
                        <button type="button" onclick="document.getElementById('imageFiles').click()"
                            class="bg-lime-400 text-gray-900 px-6 py-2 rounded-lg font-semibold hover:bg-lime-500 transition">
                            Pilih Foto
                        </button>
                    </div>

                    <!-- Selected Images Preview -->
                    <div id="selectedImagesContainer" class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4">
                        <!-- Images will be added here dynamically -->
                    </div>

                    @error('image_files')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                    @error('image_files.*')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Facilities -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Fasilitas</h3>
                <div id="facilitiesContainer">
                    @php
                        $oldFacilities = old('facilities', [['type' => 'room', 'name' => '']]);
                    @endphp
                    @foreach ($oldFacilities as $index => $facility)
                        <div class="facility-item grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 p-4 bg-gray-50 rounded-lg">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Tipe Fasilitas</label>
                                <select name="facilities[{{ $index }}][type]"
                                    class="w-full px-4 py-2 border border-gray-200 rounded-lg">
                                    <option value="room"
                                        {{ ($facility['type'] ?? 'room') == 'room' ? 'selected' : '' }}>Kamar</option>
                                    <option value="shared"
                                        {{ ($facility['type'] ?? 'room') == 'shared' ? 'selected' : '' }}>Bersama</option>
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
                </div>
                <button type="button" onclick="addFacility()"
                    class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                    + Tambah Fasilitas
                </button>
                @error('facilities.*.type')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                @error('facilities.*.name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Rules -->
            <div class="mb-8">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Peraturan</h3>
                <div id="rulesContainer">
                    @php
                        $oldRules = old('rules', [['type' => 'allowed', 'description' => '']]);
                    @endphp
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
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Peraturan</label>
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
                </div>
                <button type="button" onclick="addRule()"
                    class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                    + Tambah Peraturan
                </button>
                @error('rules.*.type')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
                @error('rules.*.description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Hidden container for actual file inputs -->
            <div id="actualFileInputs"></div>
            <input type="hidden" name="primary_image_index" id="primaryImageIndex" value="0">

            <!-- Submit Button -->
            <div class="flex justify-end">
                <button type="submit"
                    class="bg-lime-400 text-gray-900 px-8 py-3 rounded-lg font-semibold hover:bg-lime-500 transition">
                    Tambah Kos
                </button>
            </div>
        </form>
    </div>

    <script>
        let facilityCount = {{ count(old('facilities', [['type' => 'room', 'name' => '']])) }};
        let ruleCount = {{ count(old('rules', [['type' => 'allowed', 'description' => '']])) }};
        let selectedImages = [];
        let primaryImageIndex = 0;

        // Handle image file selection
        document.getElementById('imageFiles').addEventListener('change', function(e) {
            const files = Array.from(e.target.files);

            files.forEach(file => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        const imageData = {
                            id: Date.now() + Math.random(),
                            file: file,
                            url: event.target.result,
                            name: file.name,
                            isPrimary: selectedImages.length === 0
                        };

                        selectedImages.push(imageData);
                        updateSelectedImagesDisplay();
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Reset input
            e.target.value = '';
        });

        function updateSelectedImagesDisplay() {
            const container = document.getElementById('selectedImagesContainer');
            container.innerHTML = '';

            if (selectedImages.length === 0) {
                container.innerHTML =
                    '<p class="col-span-full text-gray-500 text-center py-4">Belum ada gambar yang dipilih</p>';
                return;
            }

            selectedImages.forEach((image, index) => {
                const imageDiv = document.createElement('div');
                imageDiv.className = 'relative border border-gray-200 rounded-lg overflow-hidden';
                imageDiv.innerHTML = `
                    <img src="${image.url}" class="w-full h-32 object-cover" alt="${image.name}">
                    <div class="absolute top-2 right-2 flex space-x-1">
                        <button type="button" onclick="setAsPrimary(${index})" 
                            class="${image.isPrimary ? 'bg-lime-500' : 'bg-gray-600'} text-white text-xs px-2 py-1 rounded hover:bg-lime-600 transition">
                            ${image.isPrimary ? 'Utama' : 'Set Utama'}
                        </button>
                        <button type="button" onclick="removeSelectedImage(${index})" 
                            class="bg-red-500 text-white text-xs px-2 py-1 rounded hover:bg-red-600 transition">
                            Hapus
                        </button>
                    </div>
                    <div class="absolute bottom-2 left-2 bg-black bg-opacity-50 text-white text-xs px-2 py-1 rounded truncate max-w-[90%]">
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

            selectedImages.forEach((image, index) => {
                dataTransfer.items.add(image.file);
                if (image.isPrimary) {
                    document.getElementById('primaryImageIndex').value = index;
                }
            });

            const fileInput = document.createElement('input');
            fileInput.type = 'file';
            fileInput.name = 'image_files[]';
            fileInput.multiple = true;
            fileInput.files = dataTransfer.files;
            fileInput.style.display = 'none';
            container.appendChild(fileInput);
        }

        function setAsPrimary(index) {
            selectedImages.forEach((image, i) => {
                image.isPrimary = i === index;
            });
            primaryImageIndex = index;
            updateSelectedImagesDisplay();
        }

        function removeSelectedImage(index) {
            selectedImages.splice(index, 1);

            if (selectedImages.length > 0 && !selectedImages.some(img => img.isPrimary)) {
                selectedImages[0].isPrimary = true;
                primaryImageIndex = 0;
            }

            updateSelectedImagesDisplay();
        }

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

        // Form validation before submit
        document.getElementById('kosForm').addEventListener('submit', function(e) {
            if (selectedImages.length === 0) {
                e.preventDefault();
                alert('Harap upload minimal satu foto kos.');
                return false;
            }
        });
    </script>
@endsection
