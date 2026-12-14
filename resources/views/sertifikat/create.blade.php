<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                    {{ __('Unggah Sertifikat Baru') }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Lengkapi informasi sertifikat kompetensi Anda di bawah ini.
                </p>
            </div>
            <a href="{{ route('sertifikat.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold text-sm rounded-lg shadow-xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert Error --}}
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <h4 class="font-semibold text-red-800 text-sm">Terdapat kesalahan pada pengisian form:</h4>
                    </div>
                    <ul class="list-disc list-inside text-sm text-red-700 space-y-1 ml-7">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('sertifikat.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Section 1: Informasi Sertifikat --}}
                <div class="bg-white rounded-xl shadow-xs border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                        <h3 class="font-bold text-gray-800 text-sm flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            Informasi Sertifikat
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5 ml-6">Data dasar mengenai sertifikat yang ingin diunggah</p>
                    </div>
                    <div class="p-6 space-y-5">

                        {{-- Nama Sertifikat --}}
                        <div>
                            <label for="nama_sertifikat" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Nama Sertifikat <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="nama_sertifikat" name="nama_sertifikat" required
                                   value="{{ old('nama_sertifikat') }}"
                                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                   placeholder="Contoh: Sertifikat Kompetensi Web Developer">
                            <p class="text-xs text-gray-400 mt-1">Tuliskan nama lengkap sertifikat sesuai dokumen asli.</p>
                        </div>

                        {{-- Jenis Kompetensi --}}
                        <div x-data="{ jenis: '{{ old('jenis_kompetensi', '') }}' }">
                            <label for="jenis_kompetensi" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Jenis / Bidang Kompetensi <span class="text-red-500">*</span>
                            </label>
                            <select id="jenis_kompetensi" name="jenis_kompetensi" required x-model="jenis"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                <option value="" disabled {{ old('jenis_kompetensi') ? '' : 'selected' }}>— Pilih Jenis Kompetensi —</option>
                                @php
                                    $jenisList = [
                                        'Bahasa' => 'Bahasa (TOEFL, IELTS, JLPT, dll)',
                                        'Teknologi Informasi' => 'Teknologi Informasi (Pemrograman, Jaringan, dll)',
                                        'Kependidikan' => 'Kependidikan (Pedagogi, Kurikulum, dll)',
                                        'Keagamaan' => 'Keagamaan (Tahfidz, Dakwah, dll)',
                                        'Organisasi' => 'Organisasi & Kepemimpinan',
                                        'Kewirausahaan' => 'Kewirausahaan',
                                        'Penelitian' => 'Penelitian & Publikasi Ilmiah',
                                        'Seni & Budaya' => 'Seni & Budaya',
                                        'Olahraga' => 'Olahraga & Kesehatan',
                                        'Lainnya' => 'Lainnya',
                                    ];
                                @endphp
                                @foreach($jenisList as $value => $label)
                                    <option value="{{ $value }}" {{ old('jenis_kompetensi') === $value ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-400 mt-1">Pilih kategori yang paling sesuai dengan sertifikat Anda.</p>

                            {{-- Keterangan Dinamis Jika Memilih 'Lainnya' --}}
                            <div x-show="jenis === 'Lainnya'" x-cloak x-transition class="mt-3.5 p-3.5 bg-blue-50/70 rounded-xl border border-blue-100">
                                <label for="jenis_kompetensi_lainnya" class="block text-sm font-semibold text-blue-900 mb-1">
                                    Sebutkan Bidang Kompetensi Lainnya <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="jenis_kompetensi_lainnya" name="jenis_kompetensi_lainnya"
                                       value="{{ old('jenis_kompetensi_lainnya') }}"
                                       :required="jenis === 'Lainnya'"
                                       placeholder="Contoh: Robotika & Otomasi, Desain Komunikasi Visual, dll"
                                       class="w-full border-gray-300 rounded-lg shadow-xs focus:border-blue-500 focus:ring-blue-500 text-sm">
                                <p class="text-[11px] text-blue-700/80 mt-1">Tuliskan bidang keahlian sertifikat Anda agar Admin Fakultas dapat memverifikasinya dengan tepat.</p>
                                <x-input-error class="mt-1" :messages="$errors->get('jenis_kompetensi_lainnya')" />
                            </div>
                        </div>

                        {{-- Nama Penyelenggara --}}
                        <div>
                            <label for="nama_penyelenggara" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Nama Penyelenggara / Penerbit
                            </label>
                            <input type="text" id="nama_penyelenggara" name="nama_penyelenggara"
                                   value="{{ old('nama_penyelenggara') }}"
                                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                   placeholder="Contoh: BNSP, Microsoft, Google, Universitas XYZ">
                            <p class="text-xs text-gray-400 mt-1">Nama lembaga atau organisasi yang menerbitkan sertifikat ini.</p>
                        </div>

                    </div>
                </div>

                {{-- Section 2: Periode Berlaku --}}
                <div class="bg-white rounded-xl shadow-xs border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                        <h3 class="font-bold text-gray-800 text-sm flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            Periode & Masa Berlaku
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5 ml-6">Informasi tanggal terbit dan masa berlaku sertifikat</p>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            {{-- Tanggal Terbit --}}
                            <div>
                                <label for="tanggal_terbit" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                    Tanggal Terbit <span class="text-red-500">*</span>
                                </label>
                                <input type="date" id="tanggal_terbit" name="tanggal_terbit" required
                                       value="{{ old('tanggal_terbit') }}"
                                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                <p class="text-xs text-gray-400 mt-1">Tanggal sertifikat diterbitkan secara resmi.</p>
                            </div>
                            {{-- Masa Berlaku --}}
                            <div>
                                <label for="masa_berlaku" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                    Masa Berlaku
                                    <span class="text-xs font-normal text-gray-400">(opsional)</span>
                                </label>
                                <input type="date" id="masa_berlaku" name="masa_berlaku"
                                       value="{{ old('masa_berlaku') }}"
                                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                <p class="text-xs text-gray-400 mt-1">Kosongkan jika berlaku seumur hidup / tidak ada batas waktu.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section 3: Upload File --}}
                <div class="bg-white rounded-xl shadow-xs border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                        <h3 class="font-bold text-gray-800 text-sm flex items-center gap-2">
                            <svg class="w-4 h-4 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            Upload Dokumen
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5 ml-6">Unggah file scan atau foto sertifikat Anda</p>
                    </div>
                    <div class="p-6">
                        <label for="file_sertifikat" class="block text-sm font-semibold text-gray-700 mb-2">
                            File Sertifikat <span class="text-red-500">*</span>
                        </label>

                        {{-- Drag & drop area --}}
                        <div id="drop-zone" class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-blue-400 hover:bg-blue-50/30 transition cursor-pointer"
                             onclick="document.getElementById('file_sertifikat').click()">
                            <svg class="w-10 h-10 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            <p class="text-sm text-gray-600 font-medium">Klik untuk memilih file</p>
                            <p class="text-xs text-gray-400 mt-1">atau drag & drop file sertifikat di sini</p>
                            <p class="text-xs text-gray-400 mt-2">
                                Format file: <span class="font-semibold text-gray-500">JPG, JPEG, PNG, WEBP</span>. Maksimal ukuran file <span class="font-semibold text-red-600">1,5 MB</span>.
                            </p>
                            <input type="file" id="file_sertifikat" name="file_sertifikat" required
                                   accept=".jpg,.jpeg,.png,.webp" class="hidden"
                                   onchange="handleFileValidation(this)">
                        </div>

                        {{-- Alert Error jika file > 1.5MB --}}
                        <div id="file-error-alert" class="hidden mt-3 p-3.5 bg-red-50 border border-red-200 rounded-xl text-red-700 text-xs"></div>

                        {{-- Preview dan Info File --}}
                        <div id="file-info-container" class="mt-3 flex items-center justify-between">
                            <p id="file-name-display" class="text-xs text-gray-500 ml-1">Belum ada file dipilih</p>
                        </div>

                        {{-- Thumbnail Preview Gambar --}}
                        <div id="file-preview-container" class="hidden mt-3 p-2 bg-gray-50 border border-gray-200 rounded-xl w-fit">
                            <p class="text-[11px] font-semibold text-gray-500 mb-1.5 ml-1">Pratinjau Dokumen:</p>
                            <img id="file-preview-image" src="#" alt="Pratinjau Sertifikat" class="max-h-48 max-w-full rounded-lg object-contain shadow-xs">
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="flex items-center justify-between pt-2">
                    <a href="{{ route('sertifikat.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 font-medium transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Batalkan
                    </a>
                    <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-semibold text-sm rounded-lg shadow-sm transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                        </svg>
                        Unggah Sertifikat
                    </button>
                </div>

            </form>

        </div>
    </div>

    @push('scripts')
    <script>
        function handleFileValidation(input) {
            const maxSizeBytes = 1.5 * 1024 * 1024; // 1,5 MB (1.572.864 bytes)
            const errorAlert = document.getElementById('file-error-alert');
            const nameDisplay = document.getElementById('file-name-display');
            const previewContainer = document.getElementById('file-preview-container');
            const previewImage = document.getElementById('file-preview-image');

            if (!input.files || input.files.length === 0) {
                if (errorAlert) errorAlert.classList.add('hidden');
                if (nameDisplay) nameDisplay.innerHTML = 'Belum ada file dipilih';
                if (previewContainer) previewContainer.classList.add('hidden');
                return;
            }

            const file = input.files[0];
            const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);

            // JIKA UKURAN MELEBIHI 1,5 MB -> LANGSUNG TOLAK SEKETIKA
            if (file.size > maxSizeBytes) {
                // 1. Kosongkan file input agar tidak bisa disubmit
                input.value = '';

                // 2. Tampilkan alert penolakan
                if (errorAlert) {
                    errorAlert.innerHTML = `
                        <div class="flex items-start gap-2.5">
                            <svg class="w-5 h-5 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <div>
                                <strong class="font-bold text-red-800 text-sm">Ukuran File Terlalu Besar (Ditolak Langsung)!</strong>
                                <p class="text-xs text-red-700 mt-0.5">
                                    Berkas <strong>"${file.name}"</strong> berukuran <strong>${fileSizeMB} MB</strong>. Maksimal ukuran file yang diperbolehkan adalah <strong>1,5 MB</strong>. Silakan pilih berkas yang lebih kecil atau kompres terlebih dahulu.
                                </p>
                            </div>
                        </div>
                    `;
                    errorAlert.classList.remove('hidden');
                }

                // 3. Reset teks display & sembunyikan preview
                if (nameDisplay) {
                    nameDisplay.innerHTML = `<span class="text-red-500 font-semibold">❌ File ditolak (${fileSizeMB} MB) — Melebihi batas 1,5 MB</span>`;
                }
                if (previewContainer) {
                    previewContainer.classList.add('hidden');
                }

                // 4. Animasi getar halus / highlight pada alert merah tanpa freeze pop-up browser
                errorAlert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                return;
            }

            // JIKA VALID (<= 1,5 MB)
            if (errorAlert) {
                errorAlert.classList.add('hidden');
            }

            const fileSizeKB = (file.size / 1024).toFixed(1);
            if (nameDisplay) {
                nameDisplay.innerHTML = `
                    <span class="inline-flex items-center gap-1.5 text-emerald-700 font-medium">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        <span>${file.name}</span>
                        <span class="text-xs text-gray-500">(${fileSizeKB} KB)</span>
                    </span>
                `;
            }

            // Tampilkan preview jika format gambar
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    if (previewImage) previewImage.src = e.target.result;
                    if (previewContainer) previewContainer.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                if (previewContainer) previewContainer.classList.add('hidden');
            }
        }

        // Dukungan Drag & Drop
        document.addEventListener('DOMContentLoaded', function () {
            const dropZone = document.getElementById('drop-zone');
            const fileInput = document.getElementById('file_sertifikat');

            if (dropZone && fileInput) {
                ['dragenter', 'dragover'].forEach(eventName => {
                    dropZone.addEventListener(eventName, (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        dropZone.classList.add('border-blue-500', 'bg-blue-50/50');
                    }, false);
                });

                ['dragleave', 'drop'].forEach(eventName => {
                    dropZone.addEventListener(eventName, (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        dropZone.classList.remove('border-blue-500', 'bg-blue-50/50');
                    }, false);
                });

                dropZone.addEventListener('drop', (e) => {
                    const dt = e.dataTransfer;
                    if (dt && dt.files && dt.files.length > 0) {
                        fileInput.files = dt.files;
                        handleFileValidation(fileInput);
                    }
                }, false);
            }
        });
    </script>
    @endpush
</x-app-layout>
