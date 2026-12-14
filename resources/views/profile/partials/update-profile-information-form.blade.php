<section x-data="{
    photoPreview: null,
    deletePhoto: false,
    previewImage(event) {
        const file = event.target.files[0];
        if (file) {
            this.deletePhoto = false;
            const reader = new FileReader();
            reader.onload = (e) => {
                this.photoPreview = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    },
    removeCurrentPhoto() {
        this.photoPreview = null;
        this.deletePhoto = true;
        const fileInput = document.getElementById('foto_profil');
        if (fileInput) fileInput.value = '';
    }
}">
    <header class="pb-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                <span>Informasi Biodata & Identitas Akun</span>
            </h2>
            <p class="mt-0.5 text-xs text-slate-500">
                @if(in_array($user->role, ['admin', 'super_admin']))
                    Kelola data staf administrator, kontak resmi, dan foto profil Anda di portal SertiKom.
                @else
                    Lengkapi identitas diri, data akademik, kontak, dan foto resmi Anda di portal SertiKom.
                @endif
            </p>
        </div>
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $user->role === 'dosen' ? 'bg-teal-50 text-teal-800 border border-teal-200' : ($user->role === 'mahasiswa' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : ($user->role === 'super_admin' ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-sky-50 text-sky-800 border border-sky-200')) }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $user->role === 'dosen' ? 'bg-teal-500' : ($user->role === 'mahasiswa' ? 'bg-emerald-500' : ($user->role === 'super_admin' ? 'bg-purple-500' : 'bg-sky-500')) }}"></span>
                {{ strtoupper(str_replace('_', ' ', $user->role)) }} {{ $user->fakultas ? '· ' . $user->fakultas : '' }}
            </span>
        </div>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        {{-- Hidden input for delete photo flag --}}
        <input type="hidden" name="hapus_foto" :value="deletePhoto ? '1' : '0'">

        {{-- 1. Bagian Foto Profil --}}
        <div class="bg-slate-50/70 p-5 rounded-2xl border border-slate-200/80">
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-3">
                Foto Profil Resmi
            </label>

            <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                {{-- Preview Box --}}
                <div class="relative shrink-0">
                    {{-- Preview image uploaded in real time --}}
                    <template x-if="photoPreview">
                        <img :src="photoPreview" alt="Pratinjau Foto" class="w-24 h-24 rounded-2xl object-cover border-2 border-sky-400 shadow-sm">
                    </template>

                    {{-- Current photo from database (if not deleted and no new preview) --}}
                    <template x-if="!photoPreview && !deletePhoto">
                        <div>
                            @if($user->foto_url)
                                <img src="{{ $user->foto_url }}" alt="{{ $user->name }}" class="w-24 h-24 rounded-2xl object-cover border-2 border-slate-200 shadow-sm">
                            @else
                                <div class="w-24 h-24 rounded-2xl bg-[#0a192f] text-sky-400 font-extrabold text-2xl flex items-center justify-center border-2 border-slate-200 shadow-sm">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>
                    </template>

                    {{-- Fallback when photo is marked for deletion --}}
                    <template x-if="!photoPreview && deletePhoto">
                        <div class="w-24 h-24 rounded-2xl bg-slate-200 text-slate-500 font-bold text-2xl flex items-center justify-center border-2 border-dashed border-slate-300">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    </template>
                </div>

                {{-- Action Controls --}}
                <div class="space-y-2">
                    <div class="flex items-center gap-3 flex-wrap">
                        <label for="foto_profil"
                               class="cursor-pointer inline-flex items-center gap-2 px-3.5 py-2 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-xs rounded-xl border border-slate-200 shadow-2xs transition">
                            <svg class="w-4 h-4 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span>Pilih Foto Baru</span>
                        </label>

                        <button type="button"
                                @click="removeCurrentPhoto()"
                                class="inline-flex items-center gap-1.5 px-3 py-2 bg-white hover:bg-rose-50 text-rose-600 hover:text-rose-700 font-semibold text-xs rounded-xl border border-slate-200 hover:border-rose-200 transition cursor-pointer">
                            <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            <span>Hapus Foto</span>
                        </button>
                    </div>

                    <input type="file"
                           id="foto_profil"
                           name="foto_profil"
                           accept="image/png,image/jpeg,image/jpg,image/webp"
                           class="hidden"
                           @change="previewImage($event)">

                    <p class="text-[11px] text-slate-400">
                        Format: <span class="font-semibold text-slate-600">JPG, PNG, atau WEBP</span>. Ukuran maks <span class="font-semibold text-slate-600">2MB</span>. Disarankan rasio pas foto 1:1 atau 3:4.
                    </p>
                    <x-input-error class="mt-1" :messages="$errors->get('foto_profil')" />
                </div>
            </div>
        </div>

        {{-- 2. Grid Data Pribadi & Kontak --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- Nama Lengkap --}}
            <div>
                <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Nama Lengkap <span class="text-rose-500">*</span>
                </label>
                <input id="name"
                       name="name"
                       type="text"
                       required
                       value="{{ old('name', $user->name) }}"
                       placeholder="Masukkan nama lengkap beserta gelar jika ada"
                       class="w-full text-xs sm:text-sm rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 transition shadow-2xs">
                <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
            </div>

            {{-- NIM / NIP --}}
            <div>
                <label for="nim_nip" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    @if($user->role === 'mahasiswa')
                        Nomor Induk Mahasiswa (NIM)
                    @elseif($user->role === 'dosen')
                        NIP / NIDN Dosen
                    @else
                        NIP / Identitas Pegawai
                    @endif
                </label>
                <input id="nim_nip"
                       name="nim_nip"
                       type="text"
                       value="{{ old('nim_nip', $user->nim_nip) }}"
                       placeholder="{{ $user->role === 'mahasiswa' ? 'Contoh: 2108107001' : 'Contoh: 198001012005011002' }}"
                       class="w-full text-xs sm:text-sm rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 transition shadow-2xs">
                <x-input-error class="mt-1.5" :messages="$errors->get('nim_nip')" />
            </div>

            {{-- Alamat Email --}}
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Alamat Email Kampus <span class="text-rose-500">*</span>
                </label>
                <input id="email"
                       name="email"
                       type="email"
                       required
                       value="{{ old('email', $user->email) }}"
                       placeholder="nama@sistem.com"
                       class="w-full text-xs sm:text-sm rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 transition shadow-2xs">
                <x-input-error class="mt-1.5" :messages="$errors->get('email')" />

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-2">
                        <p class="text-xs text-amber-700">
                            Email belum diverifikasi.
                            <button form="send-verification" class="underline font-semibold hover:text-amber-900">
                                Kirim ulang link verifikasi.
                            </button>
                        </p>
                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-1 text-xs text-emerald-600 font-semibold">
                                Link verifikasi baru telah dikirimkan ke email Anda.
                            </p>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Nomor Telepon / WhatsApp --}}
            <div>
                <label for="no_hp" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Nomor WhatsApp / HP Aktif
                </label>
                <input id="no_hp"
                       name="no_hp"
                       type="tel"
                       value="{{ old('no_hp', $user->no_hp) }}"
                       placeholder="Contoh: 081234567890"
                       class="w-full text-xs sm:text-sm rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 transition shadow-2xs">
                <x-input-error class="mt-1.5" :messages="$errors->get('no_hp')" />
            </div>

            {{-- Fakultas / Lingkup Kewenangan --}}
            <div class="{{ in_array($user->role, ['admin', 'super_admin']) ? 'md:col-span-2' : '' }}">
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">
                    {{ $user->role === 'super_admin' ? 'Lingkup Kewenangan' : 'Fakultas / Unit Kerja' }}
                </label>
                @if($user->role === 'super_admin')
                    <div class="w-full px-3.5 py-2.5 rounded-xl bg-purple-50 border border-purple-200/80 text-xs sm:text-sm text-purple-800 font-semibold flex items-center gap-2">
                        <span>👑</span>
                        <span>Seluruh Fakultas & Unit UIN Siber Syekh Nurjati Cirebon</span>
                    </div>
                    <p class="text-[11px] text-purple-600/70 mt-1">Hak akses penuh sebagai Super Administrator.</p>
                @else
                    <div class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-xs sm:text-sm text-slate-700 font-medium">
                        {{ $user->fakultas ?? 'Tidak terikat fakultas spesifik' }}
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">Fakultas dikelola oleh Administrator sistem.</p>
                @endif
            </div>

            {{-- Khusus Mahasiswa & Dosen: Biodata Akademik & Pribadi --}}
            @if(!in_array($user->role, ['admin', 'super_admin']))
                {{-- Program Studi / Jurusan --}}
                <div>
                    <label for="program_studi" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Program Studi / Jurusan
                    </label>
                    <input id="program_studi"
                           name="program_studi"
                           type="text"
                           value="{{ old('program_studi', $user->program_studi) }}"
                           placeholder="Contoh: Pendidikan Agama Islam / Informatika"
                           class="w-full text-xs sm:text-sm rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 transition shadow-2xs">
                    <x-input-error class="mt-1.5" :messages="$errors->get('program_studi')" />
                </div>

                {{-- Tempat Lahir --}}
                <div>
                    <label for="tempat_lahir" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Tempat Lahir
                    </label>
                    <input id="tempat_lahir"
                           name="tempat_lahir"
                           type="text"
                           value="{{ old('tempat_lahir', $user->tempat_lahir) }}"
                           placeholder="Contoh: Cirebon"
                           class="w-full text-xs sm:text-sm rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 transition shadow-2xs">
                    <x-input-error class="mt-1.5" :messages="$errors->get('tempat_lahir')" />
                </div>

                {{-- Tanggal Lahir --}}
                <div>
                    <label for="tanggal_lahir" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Tanggal Lahir
                    </label>
                    <input id="tanggal_lahir"
                           name="tanggal_lahir"
                           type="date"
                           value="{{ old('tanggal_lahir', $user->tanggal_lahir ? $user->tanggal_lahir->format('Y-m-d') : '') }}"
                           class="w-full text-xs sm:text-sm rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 transition shadow-2xs">
                    <x-input-error class="mt-1.5" :messages="$errors->get('tanggal_lahir')" />
                </div>

                {{-- Jenis Kelamin --}}
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-2">
                        Jenis Kelamin
                    </label>
                    <div class="flex items-center gap-6">
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="radio"
                                   name="jenis_kelamin"
                                   value="Laki-laki"
                                   {{ old('jenis_kelamin', $user->jenis_kelamin) === 'Laki-laki' ? 'checked' : '' }}
                                   class="text-blue-600 focus:ring-blue-500 border-slate-300">
                            <span class="text-xs sm:text-sm text-slate-700">Laki-laki</span>
                        </label>
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="radio"
                                   name="jenis_kelamin"
                                   value="Perempuan"
                                   {{ old('jenis_kelamin', $user->jenis_kelamin) === 'Perempuan' ? 'checked' : '' }}
                                   class="text-blue-600 focus:ring-blue-500 border-slate-300">
                            <span class="text-xs sm:text-sm text-slate-700">Perempuan</span>
                        </label>
                    </div>
                    <x-input-error class="mt-1.5" :messages="$errors->get('jenis_kelamin')" />
                </div>

                {{-- Alamat Lengkap --}}
                <div class="md:col-span-2">
                    <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Alamat Domisili Lengkap
                    </label>
                    <textarea id="alamat"
                              name="alamat"
                              rows="3"
                              placeholder="Tuliskan nama jalan, kelurahan, kecamatan, kota/kabupaten..."
                              class="w-full text-xs sm:text-sm rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 transition shadow-2xs">{{ old('alamat', $user->alamat) }}</textarea>
                    <x-input-error class="mt-1.5" :messages="$errors->get('alamat')" />
                </div>
            @endif

        </div>

        {{-- Submit Button --}}
        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
            <p class="text-[11px] text-slate-400">
                @if(in_array($user->role, ['admin', 'super_admin']))
                    Pastikan data akun dan kontak staf akurat untuk kebutuhan operasional verifikasi.
                @else
                    Pastikan data yang Anda masukkan sesuai dengan identitas resmi kampus.
                @endif
            </p>
            <button type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0a192f] hover:bg-[#0f284e] active:bg-[#06101e] text-white font-semibold text-xs sm:text-sm rounded-xl shadow-md hover:shadow-lg transition-all cursor-pointer">
                <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>Simpan Perubahan Profil</span>
            </button>
        </div>
    </form>
</section>
