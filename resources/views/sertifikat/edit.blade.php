<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-2xl text-gray-800 leading-tight">Perbaiki &amp; Ajukan Ulang Sertifikat</h2>
                <p class="text-sm text-gray-500 mt-1">Sesuaikan data sertifikat yang ditolak kemudian ajukan kembali untuk verifikasi.</p>
            </div>
            <a href="{{ route('sertifikat.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-semibold text-sm rounded-lg shadow-xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert Error Validasi --}}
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

            {{-- Tampilkan alasan penolakan (catatan admin) jika ada --}}
            @if($sertifikat->catatan_admin)
                <div class="mb-6 p-5 bg-rose-50 border border-rose-200 rounded-2xl text-rose-800 space-y-1 shadow-xs">
                    <div class="flex items-center gap-2 font-bold text-sm">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>Alasan Penolakan dari Admin:</span>
                    </div>
                    <p class="text-sm text-rose-700 leading-relaxed pl-7">{{ $sertifikat->catatan_admin }}</p>
                    <p class="text-xs text-rose-600/80 italic pl-7 pt-1">Silakan perbaiki data di bawah ini atau ganti file dokumen sesuai dengan catatan verifikator.</p>
                </div>
            @endif

            <form action="{{ route('sertifikat.update', $sertifikat) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                {{-- Section 1: Informasi Sertifikat --}}
                <div class="bg-white rounded-xl shadow-xs border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                        <h3 class="font-bold text-gray-800 text-sm flex items-center gap-2">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            Informasi Sertifikat
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5 ml-6">Data dasar mengenai sertifikat yang ingin diunggah</p>
                    </div>
                    <div class="p-6 space-y-5">
                        {{-- Nama Sertifikat --}}
                        <div>
                            <label for="nama_sertifikat" class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Sertifikat <span class="text-red-500">*</span></label>
                            <input type="text" id="nama_sertifikat" name="nama_sertifikat" required
                                   value="{{ old('nama_sertifikat', $sertifikat->nama_sertifikat) }}"
                                   class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm"
                                   placeholder="Contoh: Sertifikat Kompetensi Web Developer">
                            <p class="text-xs text-gray-400 mt-1">Tuliskan nama lengkap sertifikat sesuai dokumen asli.</p>
                        </div>

                        {{-- Jenis Kompetensi (x-data untuk dinamis) --}}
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
                            $isLainnya = !in_array($sertifikat->jenis_kompetensi, array_keys($jenisList)) || str_starts_with($sertifikat->jenis_kompetensi, 'Lainnya');
                            $jenisAwal = $isLainnya ? 'Lainnya' : $sertifikat->jenis_kompetensi;
                            $lainnyaAwal = '';
                            if ($isLainnya) {
                                if (preg_match('/^Lainnya\s*\((.*)\)$/', $sertifikat->jenis_kompetensi, $matches)) {
                                    $lainnyaAwal = $matches[1];
                                } else {
                                    $lainnyaAwal = $sertifikat->jenis_kompetensi === 'Lainnya' ? '' : $sertifikat->jenis_kompetensi;
                                }
                            }
                        @endphp
                        <div x-data="{ jenis: '{{ old('jenis_kompetensi', $jenisAwal) }}' }">
                            <label for="jenis_kompetensi" class="block text-sm font-semibold text-gray-700 mb-1.5">Jenis / Bidang Kompetensi <span class="text-red-500">*</span></label>
                            <select id="jenis_kompetensi" name="jenis_kompetensi" required x-model="jenis"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                <option value="" disabled>— Pilih Jenis Kompetensi —</option>
                                @foreach($jenisList as $value => $label)
                                    <option value="{{ $value }}" {{ (old('jenis_kompetensi', $jenisAwal) === $value) ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            <p class="text-xs text-gray-400 mt-1">Pilih kategori yang paling sesuai dengan sertifikat Anda.</p>

                            {{-- Jika pilih Lainnya, tampilkan input tambahan --}}
                            <div x-show="jenis === 'Lainnya'" x-cloak x-transition class="mt-3.5 p-3.5 bg-blue-50/70 rounded-xl border border-blue-100">
                                <label for="jenis_kompetensi_lainnya" class="block text-sm font-semibold text-blue-900 mb-1">Sebutkan Bidang Kompetensi Lainnya <span class="text-red-500">*</span></label>
                                <input type="text" id="jenis_kompetensi_lainnya" name="jenis_kompetensi_lainnya"
                                       value="{{ old('jenis_kompetensi_lainnya', $lainnyaAwal) }}"
                                       :required="jenis === 'Lainnya'"
                                       placeholder="Contoh: Robotika & Otomasi, Desain Komunikasi Visual, dll"
                                       class="w-full border-gray-300 rounded-lg shadow-xs focus:border-blue-500 focus:ring-blue-500 text-sm">
                                <p class="text-[11px] text-blue-700/80 mt-1">Tuliskan bidang keahlian sertifikat Anda agar Admin Fakultas dapat memverifikasinya dengan tepat.</p>
                            </div>
                        </div>

                        {{-- Nama Penyelenggara --}}
                        <div>
                            <label for="nama_penyelenggara" class="block text-sm font-semibold text-gray-700 mb-1.5">Nama Penyelenggara / Penerbit</label>
                            <input type="text" id="nama_penyelenggara" name="nama_penyelenggara"
                                   value="{{ old('nama_penyelenggara', $sertifikat->nama_penyelenggara) }}"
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
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            Periode &amp; Masa Berlaku
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5 ml-6">Informasi tanggal terbit dan masa berlaku sertifikat</p>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            {{-- Tanggal Terbit --}}
                            <div>
                                <label for="tanggal_terbit" class="block text-sm font-semibold text-gray-700 mb-1.5">Tanggal Terbit <span class="text-red-500">*</span></label>
                                <input type="date" id="tanggal_terbit" name="tanggal_terbit" required
                                       value="{{ old('tanggal_terbit', $sertifikat->tanggal_terbit ? \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->format('Y-m-d') : '') }}"
                                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                <p class="text-xs text-gray-400 mt-1">Tanggal sertifikat diterbitkan secara resmi.</p>
                            </div>
                            {{-- Masa Berlaku (opsional) --}}
                            <div>
                                <label for="masa_berlaku" class="block text-sm font-semibold text-gray-700 mb-1.5">Masa Berlaku <span class="text-xs font-normal text-gray-400">(opsional)</span></label>
                                <input type="date" id="masa_berlaku" name="masa_berlaku"
                                       value="{{ old('masa_berlaku', $sertifikat->masa_berlaku ? \Carbon\Carbon::parse($sertifikat->masa_berlaku)->format('Y-m-d') : '') }}"
                                       class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                <p class="text-xs text-gray-400 mt-1">Kosongkan jika berlaku seumur hidup / tidak ada batas waktu.</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Section 3: Upload File (optional) --}}
                <div class="bg-white rounded-xl shadow-xs border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                        <h3 class="font-bold text-gray-800 text-sm flex items-center gap-2">
                            <svg class="w-4 h-4 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            Upload Dokumen
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5 ml-6">Unggah file baru jika perlu mengganti dokumen yang sebelumnya ditolak</p>
                    </div>
                    <div class="p-6">
                        @if($sertifikat->file_sertifikat)
                            <div class="mb-4 p-3.5 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-between text-xs text-slate-600">
                                <div class="flex items-center gap-2 truncate pr-2">
                                    <svg class="w-4 h-4 text-sky-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span class="truncate">Dokumen saat ini: <strong class="text-slate-800 font-medium">{{ basename($sertifikat->file_sertifikat) }}</strong></span>
                                </div>
                                <a href="{{ asset('storage/' . $sertifikat->file_sertifikat) }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-semibold underline shrink-0">
                                    Lihat Berkas
                                </a>
                            </div>
                        @endif

                        <label for="file_sertifikat" class="block text-sm font-semibold text-gray-700 mb-2">
                            Ganti Berkas Sertifikat <span class="text-xs font-normal text-gray-400">(opsional, biarkan kosong jika file tidak diganti)</span>
                        </label>
                        <div id="drop-zone" class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-blue-400 hover:bg-blue-50/30 transition cursor-pointer"
                             onclick="document.getElementById('file_sertifikat').click()">
                            <svg class="w-10 h-10 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            <p class="text-sm text-gray-600 font-medium">Klik untuk memilih file baru</p>
                            <p class="text-xs text-gray-400 mt-1">atau drag &amp; drop file baru di sini</p>
                            <p class="text-xs text-gray-400 mt-2">
                                Format file: <span class="font-semibold text-gray-500">JPG, JPEG, PNG, WEBP</span>. Maksimal ukuran file <span class="font-semibold text-red-600">1,5 MB</span>.
                            </p>
                            <input type="file" id="file_sertifikat" name="file_sertifikat" accept=".jpg,.jpeg,.png,.webp"
                                   class="hidden"
                                   onchange="handleFileValidation(this)">
                        </div>

                        {{-- Alert Error jika file > 1.5MB --}}
                        <div id="file-error-alert" class="hidden mt-3 p-3.5 bg-red-50 border border-red-200 rounded-xl text-red-700 text-xs"></div>

                        {{-- Info Nama File --}}
                        <p id="file-name-display" class="text-xs text-gray-500 mt-2 ml-1">Tidak ada file baru dipilih</p>

                        {{-- Thumbnail Preview Gambar Baru --}}
                        <div id="file-preview-container" class="hidden mt-3 p-2 bg-gray-50 border border-gray-200 rounded-xl w-fit">
                            <p class="text-[11px] font-semibold text-gray-500 mb-1.5 ml-1">Pratinjau Dokumen Pengganti:</p>
                            <img id="file-preview-image" src="#" alt="Pratinjau Sertifikat Baru" class="max-h-48 max-w-full rounded-lg object-contain shadow-xs">
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <a href="{{ route('sertifikat.index') }}" class="text-sm text-gray-600 hover:text-gray-900 hover:underline">← Batal &amp; Kembali</a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0a192f] hover:bg-[#0f284e] text-white text-sm font-semibold rounded-xl shadow-md hover:shadow-lg transition">
                        <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        <span>Perbaiki &amp; Ajukan Ulang</span>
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
                if (nameDisplay) nameDisplay.innerHTML = 'Tidak ada file baru dipilih';
                if (previewContainer) previewContainer.classList.add('hidden');
                return;
            }

            const file = input.files[0];
            const fileSizeMB = (file.size / (1024 * 1024)).toFixed(2);

            // JIKA UKURAN MELEBIHI 1,5 MB -> LANGSUNG TOLAK SEKETIKA
            if (file.size > maxSizeBytes) {
                // 1. Kosongkan file input seketika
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

                // 4. Highlight alert merah tanpa freeze pop-up browser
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
