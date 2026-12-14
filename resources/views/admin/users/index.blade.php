<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">
                        {{ __('Manajemen Pengguna') }}
                    </h2>
                    <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-purple-100 text-purple-700 border border-purple-200">
                        👑 Super Admin
                    </span>
                </div>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola seluruh akun hak akses sistem: Super Admin, Admin Fakultas, Dosen, dan Mahasiswa.
                </p>
            </div>
            <div>
                <a href="{{ route('admin.users.create') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#0a192f] hover:bg-[#0f284e] text-white font-semibold text-xs sm:text-sm shadow-md hover:shadow-lg transition-all">
                    <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Tambah Pengguna Baru</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Pesan Notifikasi Sukses / Error --}}
            @if(session('success'))
                <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl shadow-xs">
                    <span class="text-xl">✅</span>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="flex items-center gap-3 p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl shadow-xs">
                    <span class="text-xl">⚠️</span>
                    <p class="text-sm font-medium">{{ session('error') }}</p>
                </div>
            @endif

            {{-- 4 Kartu Statistik Pengguna --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                {{-- Total --}}
                <div class="bg-white rounded-2xl p-5 shadow-xs border border-slate-200/80 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Akun</span>
                        <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-xl font-bold">
                            👥
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-slate-800 mt-2">{{ $statistik['total'] ?? 0 }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">Semua pengguna aktif</p>
                </div>

                {{-- Mahasiswa --}}
                <div class="bg-white rounded-2xl p-5 shadow-xs border border-slate-200/80 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">Mahasiswa</span>
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                            🎓
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-emerald-600 mt-2">{{ $statistik['mahasiswa'] ?? 0 }}</p>
                    <p class="text-xs text-emerald-700/80 mt-0.5">Pemilik portofolio</p>
                </div>

                {{-- Admin Fakultas --}}
                <div class="bg-white rounded-2xl p-5 shadow-xs border border-slate-200/80 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-blue-600 uppercase tracking-wider">Admin Fakultas</span>
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                            🛡️
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-blue-600 mt-2">{{ $statistik['admin'] ?? 0 }}</p>
                    <p class="text-xs text-blue-700/80 mt-0.5">Verifikator fakultas</p>
                </div>

                {{-- Dosen --}}
                <div class="bg-white rounded-2xl p-5 shadow-xs border border-slate-200/80 hover:shadow-md transition">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Dosen</span>
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                            👨‍🏫
                        </div>
                    </div>
                    <p class="text-3xl font-extrabold text-amber-600 mt-2">{{ $statistik['dosen'] ?? 0 }}</p>
                    <p class="text-xs text-amber-700/80 mt-0.5">Pembimbing akademik</p>
                </div>
            </div>

            {{-- Filter & Pencarian Bar --}}
            <div class="bg-white rounded-2xl p-5 shadow-xs border border-slate-200/80">
                <form action="{{ route('admin.users.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                    
                    {{-- Search Input --}}
                    <div class="sm:col-span-5 relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Cari nama atau email pengguna..." 
                               class="w-full pl-10 pr-4 py-2 rounded-xl border border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500 transition">
                    </div>

                    {{-- Role Filter --}}
                    <div class="sm:col-span-3">
                        <select name="role" onchange="this.form.submit()" class="w-full py-2 rounded-xl border border-slate-200 text-sm text-slate-700 focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua Peran (Role)</option>
                            <option value="super_admin" {{ request('role') === 'super_admin' ? 'selected' : '' }}>👑 Super Admin</option>
                            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>🛡️ Admin Fakultas</option>
                            <option value="mahasiswa" {{ request('role') === 'mahasiswa' ? 'selected' : '' }}>🎓 Mahasiswa</option>
                            <option value="dosen" {{ request('role') === 'dosen' ? 'selected' : '' }}>👨‍🏫 Dosen</option>
                        </select>
                    </div>

                    {{-- Fakultas Filter --}}
                    <div class="sm:col-span-3">
                        <select name="fakultas" onchange="this.form.submit()" class="w-full py-2 rounded-xl border border-slate-200 text-sm text-slate-700 focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua Fakultas</option>
                            @foreach($daftarFakultas as $fak)
                                <option value="{{ $fak }}" {{ request('fakultas') === $fak ? 'selected' : '' }}>
                                    {{ $fak }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Reset / Submit --}}
                    <div class="sm:col-span-1 flex gap-2">
                        @if(request('search') || request('role') || request('fakultas'))
                            <a href="{{ route('admin.users.index') }}" title="Reset Filter" 
                               class="p-2 w-full text-center rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-500 text-sm transition">
                                ✕
                            </a>
                        @else
                            <button type="submit" class="p-2 w-full text-center rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold transition">
                                🔍
                            </button>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Tabel Daftar Pengguna --}}
            <div class="bg-white rounded-2xl shadow-xs border border-slate-200/80 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-slate-50/75 text-slate-500 text-xs uppercase font-bold tracking-wider border-b border-slate-200/80">
                                <th class="py-3.5 px-6">Pengguna</th>
                                <th class="py-3.5 px-4">Peran (Role)</th>
                                <th class="py-3.5 px-4">Fakultas</th>
                                <th class="py-3.5 px-4">Tanggal Daftar</th>
                                <th class="py-3.5 px-6 text-center">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($users as $user)
                                <tr class="hover:bg-blue-50/30 transition">
                                    {{-- Kolom Pengguna (Avatar Inisial + Nama + Email) --}}
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            @php
                                                // Generate inisial 2 huruf
                                                $words = explode(' ', $user->name);
                                                $initials = strtoupper(substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));
                                                
                                                // Warna avatar berdasarkan role
                                                $avatarColor = match($user->role) {
                                                    'super_admin' => 'bg-purple-600 text-white shadow-purple-200',
                                                    'admin' => 'bg-blue-600 text-white shadow-blue-200',
                                                    'dosen' => 'bg-amber-500 text-white shadow-amber-200',
                                                    default => 'bg-emerald-600 text-white shadow-emerald-200',
                                                };
                                            @endphp
                                            <div class="w-10 h-10 rounded-xl {{ $avatarColor }} flex items-center justify-center font-bold text-xs shrink-0 shadow-sm">
                                                {{ $initials }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-800 flex items-center gap-2">
                                                    <span>{{ $user->name }}</span>
                                                    @if($user->id === auth()->id())
                                                        <span class="px-1.5 py-0.2 text-[10px] font-bold rounded bg-slate-100 text-slate-600 border border-slate-200">
                                                            Anda
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="text-xs text-slate-400 font-medium mt-0.5">
                                                    {{ $user->email }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Kolom Role --}}
                                    <td class="py-4 px-4 whitespace-nowrap">
                                        @if($user->role === 'super_admin')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-700 border border-purple-200">
                                                👑 Super Admin
                                            </span>
                                        @elseif($user->role === 'admin')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700 border border-blue-200">
                                                🛡️ Admin Fakultas
                                            </span>
                                        @elseif($user->role === 'dosen')
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-700 border border-amber-200">
                                                👨‍🏫 Dosen
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700 border border-emerald-200">
                                                🎓 Mahasiswa
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Kolom Fakultas --}}
                                    <td class="py-4 px-4">
                                        @if($user->role === 'super_admin')
                                            <span class="text-xs font-semibold text-purple-600 bg-purple-50 px-2 py-0.5 rounded">
                                                🌐 Semua Fakultas (Pusat)
                                            </span>
                                        @else
                                            <span class="text-slate-700 font-medium text-xs">
                                                🏛️ {{ $user->fakultas ?? '-' }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Kolom Tanggal --}}
                                    <td class="py-4 px-4 text-xs text-slate-500 whitespace-nowrap">
                                        {{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}
                                    </td>

                                    {{-- Kolom Aksi --}}
                                    <td class="py-4 px-6 text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-2">
                                            {{-- Tombol Edit --}}
                                            <a href="{{ route('admin.users.edit', $user) }}" 
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-blue-50 text-slate-600 hover:text-blue-600 font-semibold text-xs transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                                </svg>
                                                Edit
                                            </a>

                                            {{-- Tombol Hapus (Kecuali Akun Sendiri) --}}
                                            @if($user->id !== auth()->id())
                                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" 
                                                      onsubmit="return confirmDelete(event, this, 'akun pengguna &quot;{{ addslashes($user->name) }}&quot;');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 font-semibold text-xs transition cursor-pointer">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                        </svg>
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-12 px-6 text-center text-slate-400">
                                        <div class="w-12 h-12 mx-auto mb-2 rounded-full bg-slate-100 flex items-center justify-center text-xl">
                                            🔍
                                        </div>
                                        <p class="font-semibold text-slate-700">Tidak ada pengguna yang cocok</p>
                                        <p class="text-xs text-slate-400 mt-0.5">Coba ubah kata kunci pencarian atau reset filter.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination Links --}}
                @if($users->hasPages())
                    <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
