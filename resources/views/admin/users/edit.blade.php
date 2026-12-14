<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                        {{ __('Edit Pengguna') }}
                    </h2>
                    <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-purple-100 text-purple-700 border border-purple-200">
                        Super Admin
                    </span>
                </div>
                <p class="text-sm text-slate-500 mt-1">
                    Ubah data akun, hak akses, atau perbarui kata sandi pengguna.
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
                <div class="p-6 bg-slate-900 text-white flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        @php
                            $words = explode(' ', $user->name);
                            $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                        @endphp
                        <div class="w-12 h-12 rounded-xl bg-blue-600 text-white flex items-center justify-center font-bold text-sm shadow-md">
                            {{ $initials }}
                        </div>
                        <div>
                            <h3 class="font-bold text-lg leading-tight">{{ $user->name }}</h3>
                            <p class="text-xs text-slate-400">{{ $user->email }} • Terdaftar sejak {{ $user->created_at->format('d M Y') }}</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        {{-- Nama Lengkap --}}
                        <div>
                            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition" />
                            <x-input-error class="mt-1" :messages="$errors->get('name')" />
                        </div>

                        {{-- NIM / NIP --}}
                        <div>
                            <label for="nim_nip" class="block text-sm font-semibold text-slate-700 mb-1">
                                NIM / NIP (Username Login)
                            </label>
                            <input id="nim_nip" name="nim_nip" type="text" value="{{ old('nim_nip', $user->nim_nip) }}"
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
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition" />
                            <x-input-error class="mt-1" :messages="$errors->get('email')" />
                        </div>

                        {{-- Grid Peran & Fakultas --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5" x-data="{ role: '{{ old('role', $user->role) }}' }">
                            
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
                                       value="{{ old('fakultas', $user->fakultas) }}"
                                       placeholder="Pilih atau ketik fakultas..."
                                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 transition" />
                                <datalist id="fakultas-list">
                                    <option value="ILMU TARBIYAH DAN KEGURUAN">
                                    <option value="SYARIAH">
                                    <option value="USHULUDDIN DAN DAKWAH">
                                    <option value="EKONOMI DAN BISNIS ISLAM">
                                    <option value="SAINS DAN INOVASI">
                                </datalist>
                                <x-input-error class="mt-1" :messages="$errors->get('fakultas')" />
                            </div>

                        </div>

                        {{-- Ganti Password (Opsional) --}}
                        <div class="pt-4 border-t border-slate-100">
                            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">
                                Ganti Password (Opsional)
                            </label>
                            <input id="password" name="password" type="password" 
                                   placeholder="Kosongkan jika tidak ingin mengubah password"
                                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500 font-mono transition" />
                            <p class="text-[11px] text-slate-400 mt-1">Hanya isi kolom ini jika Anda ingin menyetel ulang kata sandi pengguna.</p>
                            <x-input-error class="mt-1" :messages="$errors->get('password')" />
                        </div>

                        {{-- Tombol Tindakan --}}
                        <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                            <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-800 transition">
                                Batal
                            </a>
                            <button type="submit" 
                                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold text-sm shadow-md shadow-blue-500/25 transition">
                                <span>💾 Simpan Perubahan Pengguna</span>
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
