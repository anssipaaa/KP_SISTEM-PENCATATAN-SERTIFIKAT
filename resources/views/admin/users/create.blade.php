<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                        {{ __('Tambah Pengguna Baru') }}
                    </h2>
                    <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-purple-100 text-purple-700 border border-purple-200">
                        Super Admin
                    </span>
                </div>
                <p class="text-sm text-slate-500 mt-1">
                    Buat akun baru untuk Mahasiswa, Admin Fakultas, Dosen, atau Super Admin.
                </p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900 transition flex items-center gap-1">
                ← Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-xs border border-slate-200/80 overflow-hidden">
                
                {{-- Form Header Banner --}}
                <div class="p-6 bg-gradient-to-r from-blue-600 to-indigo-700 text-white flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-lg">Informasi Akun Pengguna</h3>
                        <p class="text-xs text-blue-100 mt-0.5">Pengguna akan langsung dapat masuk ke sistem dengan kredensial ini.</p>
                    </div>
                    <div class="w-10 h-10 rounded-xl bg-white/10 backdrop-blur-xs flex items-center justify-center text-xl">
                        👤
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
                        @csrf

                        {{-- Nama Lengkap --}}
                        <div>
                            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                                   placeholder="Contoh: Cipa / Ahmad Fauzi, M.Pd"
                                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition" />
                            <x-input-error class="mt-1" :messages="$errors->get('name')" />
                        </div>

                        {{-- NIM / NIP --}}
                        <div>
                            <label for="nim_nip" class="block text-sm font-semibold text-slate-700 mb-1">
                                NIM / NIP (Username Login)
                            </label>
                            <input id="nim_nip" name="nim_nip" type="text" value="{{ old('nim_nip') }}"
                                   placeholder="Contoh: 2108107001 (NIM) atau 19800101... (NIP)"
                                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition" />
                            <p class="text-[11px] text-slate-400 mt-1">Digunakan untuk login dengan akun portal kampus.</p>
                            <x-input-error class="mt-1" :messages="$errors->get('nim_nip')" />
                        </div>

                        {{-- Email Address --}}
                        <div>
                            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">
                                Alamat Email <span class="text-rose-500">*</span>
                            </label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required
                                   placeholder="Contoh: cipa@sistem.com / nama@kampus.ac.id"
                                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition" />
                            <x-input-error class="mt-1" :messages="$errors->get('email')" />
                        </div>

                        {{-- Grid Peran & Fakultas --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5" x-data="{ role: '{{ old('role', 'mahasiswa') }}' }">
                            
                            {{-- Role --}}
                            <div>
                                <label for="role" class="block text-sm font-semibold text-slate-700 mb-1">
                                    Peran (Hak Akses) <span class="text-rose-500">*</span>
                                </label>
                                <select id="role" name="role" x-model="role" required
                                        class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition">
                                    <option value="mahasiswa">🎓 Mahasiswa</option>
                                    <option value="admin">🛡️ Admin Fakultas</option>
                                    <option value="dosen">👨‍🏫 Dosen</option>
                                    <option value="super_admin">👑 Super Admin</option>
                                </select>
                                <x-input-error class="mt-1" :messages="$errors->get('role')" />
                            </div>

                            {{-- Fakultas --}}
                            <div x-show="role !== 'super_admin'" x-transition>
                                <label for="fakultas" class="block text-sm font-semibold text-slate-700 mb-1">
                                    Fakultas
                                </label>
                                <input id="fakultas" name="fakultas" type="text" list="fakultas-list" 
                                       value="{{ old('fakultas', 'ILMU TARBIYAH DAN KEGURUAN') }}"
                                       placeholder="Pilih atau ketik fakultas..."
                                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition" />
                                <datalist id="fakultas-list">
                                    <option value="ILMU TARBIYAH DAN KEGURUAN">
                                    <option value="SYARIAH">
                                    <option value="USHULUDDIN DAN DAKWAH">
                                    <option value="EKONOMI DAN BISNIS ISLAM">
                                    <option value="SAINS DAN INOVASI">
                                </datalist>
                                <p class="text-[11px] text-slate-400 mt-1">Admin hanya akan memverifikasi mahasiswa dengan fakultas yang sama.</p>
                                <x-input-error class="mt-1" :messages="$errors->get('fakultas')" />
                            </div>

                        </div>

                        {{-- Password --}}
                        <div class="pt-4 border-t border-slate-100">
                            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">
                                Kata Sandi (Password) <span class="text-rose-500">*</span>
                            </label>
                            <input id="password" name="password" type="text" value="{{ old('password', 'password123') }}" required
                                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 font-mono transition" />
                            <p class="text-[11px] text-slate-500 mt-1">Default diisi <code class="bg-slate-100 px-1 py-0.5 rounded font-mono font-semibold">password123</code> agar mudah diingat, dapat Anda ganti sesuai keinginan.</p>
                            <x-input-error class="mt-1" :messages="$errors->get('password')" />
                        </div>

                        {{-- Tombol Tindakan --}}
                        <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                            <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-800 transition">
                                Batal
                            </a>
                            <button type="submit" 
                                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold text-sm shadow-md shadow-blue-500/25 transition">
                                <span>+ Daftarkan Pengguna Baru</span>
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
