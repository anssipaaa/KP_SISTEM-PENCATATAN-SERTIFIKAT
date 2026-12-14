<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <a href="{{ route('admin.sertifikat.index') }}" class="text-xs font-semibold text-slate-400 hover:text-blue-600 transition flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Kembali ke Antrean</span>
                    </a>
                    <span class="text-slate-300">&bull;</span>
                    <span class="text-xs text-slate-400">Verifikasi Dokumen</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-800 tracking-tight">
                    Review: {{ $sertifikat->nama_sertifikat }}
                </h1>
            </div>

            <div class="flex items-center gap-2">
                @if($sertifikat->status_verifikasi === 'disetujui')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Disetujui
                    </span>
                @elseif($sertifikat->status_verifikasi === 'menunggu')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                        <svg class="w-4 h-4 text-amber-500 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Menunggu Verifikasi
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Ditolak
                    </span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                {{-- Kolom Kiri: Data Pemilik, Sertifikat, dan Form Aksi --}}
                <div class="lg:col-span-5 space-y-6">

                    {{-- 1. Card Identitas Mahasiswa/Pemilik --}}
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-xs">
                        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 pb-2 border-b border-slate-100 flex items-center justify-between">
                            <span>Identitas Pemilik Dokumen</span>
                            <span class="text-slate-400 text-[10px] font-normal">Data Akun Terdaftar</span>
                        </h2>

                        <div class="flex items-center gap-3.5 mb-4">
                            @if($sertifikat->user && $sertifikat->user->foto_url)
                                <img src="{{ $sertifikat->user->foto_url }}" alt="{{ $sertifikat->user->name }}" class="w-14 h-14 rounded-xl object-cover border-2 border-sky-400 shadow-sm shrink-0">
                            @else
                                <div class="w-14 h-14 rounded-xl bg-[#0a192f] text-sky-400 font-bold text-xl flex items-center justify-center shrink-0 shadow-sm">
                                    {{ strtoupper(substr($sertifikat->user->name ?? 'U', 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <h3 class="font-bold text-slate-900 text-sm sm:text-base">{{ $sertifikat->user->name ?? 'Pengguna Dihapus' }}</h3>
                                <p class="text-xs text-slate-500">{{ $sertifikat->user->email ?? '-' }}</p>
                                @if($sertifikat->user && $sertifikat->user->nim_nip)
                                    <p class="text-xs font-semibold text-sky-700 mt-0.5">
                                        {{ $sertifikat->user->role === 'mahasiswa' ? 'NIM: ' : 'NIP: ' }}{{ $sertifikat->user->nim_nip }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="space-y-2 text-xs bg-slate-50 p-3.5 rounded-xl border border-slate-200/60">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Peran Akun:</span>
                                <span class="font-semibold text-slate-800 capitalize">{{ $sertifikat->user->role ?? '-' }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Fakultas:</span>
                                <span class="font-semibold text-slate-800">{{ $sertifikat->user->fakultas ?? 'Tidak Ada' }}</span>
                            </div>
                            @if($sertifikat->user && $sertifikat->user->program_studi)
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500">Program Studi:</span>
                                    <span class="font-semibold text-slate-800">{{ $sertifikat->user->program_studi }}</span>
                                </div>
                            @endif
                            @if($sertifikat->user && $sertifikat->user->tanggal_lahir)
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500">Tgl. Lahir:</span>
                                    <span class="font-semibold text-slate-800">{{ $sertifikat->user->tanggal_lahir->format('d M Y') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- 2. Card Detail Sertifikat --}}
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-xs">
                        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4 pb-2 border-b border-slate-100">
                            Informasi Sertifikat
                        </h2>

                        <div class="space-y-3.5 text-xs sm:text-sm">
                            <div>
                                <span class="text-slate-400 text-xs block">Nama Dokumen</span>
                                <span class="font-bold text-slate-900 block mt-0.5">{{ $sertifikat->nama_sertifikat }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 text-xs block">Lembaga Penyelenggara</span>
                                <span class="font-medium text-slate-700 block mt-0.5">{{ $sertifikat->nama_penyelenggara ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 text-xs block">Bidang Kompetensi</span>
                                <span class="inline-block mt-1 px-2.5 py-1 text-xs font-semibold rounded-lg bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $sertifikat->jenis_kompetensi }}
                                </span>
                            </div>
                            <div class="grid grid-cols-2 gap-3 pt-1">
                                <div>
                                    <span class="text-slate-400 text-xs block">Tanggal Terbit</span>
                                    <span class="font-medium text-slate-800 mt-0.5 block">
                                        {{ \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->format('d M Y') }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-slate-400 text-xs block">Masa Berlaku</span>
                                    <span class="font-medium text-slate-800 mt-0.5 block">
                                        {{ $sertifikat->masa_berlaku ? \Carbon\Carbon::parse($sertifikat->masa_berlaku)->format('d M Y') : 'Seumur Hidup' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        {{-- Catatan Penolakan bila ada --}}
                        @if($sertifikat->catatan_admin)
                            <div class="mt-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                                <span class="font-bold block mb-1">Catatan Verifikator:</span>
                                <p class="text-rose-700 leading-relaxed">{{ $sertifikat->catatan_admin }}</p>
                            </div>
                        @endif
                    </div>

                    {{-- 3. Form Tindakan Verifikasi --}}
                    @if($sertifikat->status_verifikasi === 'menunggu')
                        <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-xs space-y-4">
                            <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider pb-2 border-b border-slate-100">
                                Tindakan Verifikasi
                            </h2>

                            {{-- Tombol Setujui --}}
                            <form id="form-approve-sertifikat" action="{{ route('admin.sertifikat.approve', $sertifikat) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="button"
                                        class="w-full py-2.5 px-4 bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-bold text-sm rounded-xl shadow-md transition flex items-center justify-center gap-2 cursor-pointer"
                                        onclick="handleApproveSertifikat()">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>Setujui Sertifikat (Valid)</span>
                                </button>
                            </form>

                            {{-- Form Tolak --}}
                            <form id="form-reject-sertifikat" action="{{ route('admin.sertifikat.reject', $sertifikat) }}" method="POST" class="pt-2 border-t border-slate-100">
                                @csrf
                                @method('PATCH')
                                <label for="catatan_admin" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                    Alasan Penolakan <span class="text-rose-500">*</span>
                                </label>
                                <textarea id="catatan_admin"
                                          name="catatan_admin"
                                          rows="3"
                                          required
                                          placeholder="Tuliskan alasan penolakan secara jelas (contoh: Gambar buram, nama tidak sesuai, dll)..."
                                          class="w-full text-xs rounded-xl border-slate-200 focus:border-rose-500 focus:ring-rose-500 mb-2">{{ old('catatan_admin') }}</textarea>
                                @error('catatan_admin')
                                    <p class="text-rose-600 text-xs mb-2">{{ $message }}</p>
                                @enderror

                                <button type="button"
                                        class="w-full py-2.5 px-4 bg-rose-600 hover:bg-rose-700 active:bg-rose-800 text-white font-bold text-sm rounded-xl shadow-md transition flex items-center justify-center gap-2 cursor-pointer"
                                        onclick="handleRejectSertifikat()">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    <span>Tolak Sertifikat</span>
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="bg-slate-50 rounded-2xl border border-slate-200/80 p-4 text-center">
                            <p class="text-xs text-slate-500">
                                Status sertifikat ini sudah <span class="font-bold text-slate-800">{{ strtoupper($sertifikat->status_verifikasi) }}</span>.
                            </p>
                        </div>
                    @endif

                </div>

                {{-- Kolom Kanan: Pratinjau Dokumen Fisik --}}
                <div class="lg:col-span-7">
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex flex-col h-full">
                        <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <h3 class="text-sm font-bold text-slate-800">Pratinjau Berkas Fisik Sertifikat</h3>
                            </div>
                            <a href="{{ asset('storage/' . $sertifikat->file_sertifikat) }}"
                               target="_blank"
                               class="inline-flex items-center gap-1.5 px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-lg transition">
                                <span>Buka di Tab Baru</span>
                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                </svg>
                            </a>
                        </div>

                        <div class="grow bg-slate-50 rounded-xl border border-slate-200/80 overflow-hidden flex items-center justify-center min-h-[520px]">
                            @if(\Illuminate\Support\Str::endsWith(strtolower($sertifikat->file_sertifikat), '.pdf'))
                                <iframe src="{{ asset('storage/' . $sertifikat->file_sertifikat) }}" class="w-full h-full min-h-[600px]" frameborder="0"></iframe>
                            @else
                                <div class="p-4 text-center">
                                    <img src="{{ asset('storage/' . $sertifikat->file_sertifikat) }}"
                                         alt="Dokumen Sertifikat"
                                         class="max-h-[560px] w-auto mx-auto rounded-lg shadow-sm object-contain">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    @push('scripts')
    <script>
        function handleApproveSertifikat() {
            Swal.fire({
                title: 'Setujui Sertifikat Ini?',
                text: 'Pastikan dokumen fisik dan data sertifikat sudah valid dan sesuai ketentuan.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Setujui Sekarang',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-slate-100 font-sans p-6',
                    title: 'text-lg font-bold text-slate-900',
                    htmlContainer: 'text-sm text-slate-600',
                    confirmButton: 'px-5 py-2.5 rounded-xl font-semibold text-sm bg-emerald-600 hover:bg-emerald-700 text-white shadow-md transition mx-1.5',
                    cancelButton: 'px-5 py-2.5 rounded-xl font-semibold text-sm bg-slate-100 hover:bg-slate-200 text-slate-700 shadow-xs transition mx-1.5'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-approve-sertifikat').submit();
                }
            });
        }

        function handleRejectSertifikat() {
            const alasanInput = document.getElementById('catatan_admin');
            const alasan = alasanInput.value.trim();

            if (!alasan) {
                Swal.fire({
                    title: 'Alasan Penolakan Wajib Diisi!',
                    text: 'Silakan ketikkan alasan penolakan pada kolom teks agar mahasiswa mengetahui bagian yang perlu diperbaiki.',
                    icon: 'warning',
                    confirmButtonText: 'Tulis Alasan',
                    customClass: {
                        popup: 'rounded-2xl shadow-2xl border border-slate-100 font-sans p-6',
                        title: 'text-lg font-bold text-rose-800',
                        htmlContainer: 'text-sm text-slate-600',
                        confirmButton: 'px-5 py-2.5 rounded-xl font-semibold text-sm bg-rose-600 hover:bg-rose-700 text-white shadow-md transition'
                    },
                    buttonsStyling: false
                }).then(() => {
                    alasanInput.focus();
                });
                return;
            }

            Swal.fire({
                title: 'Tolak Sertifikat Ini?',
                text: 'Sertifikat akan dikembalikan ke mahasiswa dengan catatan: "' + (alasan.length > 50 ? alasan.substring(0, 50) + '...' : alasan) + '"',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Tolak Sertifikat',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-2xl shadow-2xl border border-slate-100 font-sans p-6',
                    title: 'text-lg font-bold text-slate-900',
                    htmlContainer: 'text-sm text-slate-600',
                    confirmButton: 'px-5 py-2.5 rounded-xl font-semibold text-sm bg-rose-600 hover:bg-rose-700 text-white shadow-md transition mx-1.5',
                    cancelButton: 'px-5 py-2.5 rounded-xl font-semibold text-sm bg-slate-100 hover:bg-slate-200 text-slate-700 shadow-xs transition mx-1.5'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-reject-sertifikat').submit();
                }
            });
        }
    </script>
    @endpush
</x-app-layout>
