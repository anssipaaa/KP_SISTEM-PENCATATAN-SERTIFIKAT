<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 tracking-tight flex items-center gap-2">
                    <span>Dashboard Pengguna</span>
                    <span class="text-xs px-2.5 py-0.5 rounded-full font-semibold {{ Auth::user()->role === 'dosen' ? 'bg-teal-100 text-teal-800 border border-teal-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200' }}">
                        {{ Auth::user()->role === 'dosen' ? '👨‍🏫 Dosen' : '🎓 Mahasiswa' }}
                    </span>
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Selamat datang kembali, <span class="font-semibold text-slate-700">{{ Auth::user()->name }}</span>. Kelola dan pantau seluruh sertifikat kompetensi Anda.
                </p>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('sertifikat.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#0a192f] hover:bg-[#0f284e] text-white text-xs sm:text-sm font-semibold rounded-xl shadow-md hover:shadow-lg transition-all">
                    <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>Unggah Sertifikat Baru</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Flash Message Success --}}
            @if(session('success'))
                <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl shadow-xs">
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
            @endif

            {{-- 1. Profile Information Card --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-xs relative overflow-hidden">
                <div class="absolute -right-16 -top-16 w-48 h-48 bg-sky-100/40 rounded-full blur-2xl pointer-events-none"></div>

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-5 relative z-10">
                    <div class="flex items-center gap-4">
                        @if(Auth::user()->foto_url)
                            <img src="{{ Auth::user()->foto_url }}" alt="{{ Auth::user()->name }}" class="w-14 h-14 rounded-2xl object-cover border-2 border-sky-400 shadow-md shrink-0">
                        @else
                            <div class="w-14 h-14 rounded-2xl bg-[#0a192f] text-sky-400 font-extrabold text-xl flex items-center justify-center shrink-0 shadow-md">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h2 class="text-lg font-bold text-slate-800">{{ Auth::user()->name }}</h2>
                                @if(Auth::user()->nim_nip)
                                    <span class="text-xs font-semibold px-2 py-0.5 rounded-md bg-sky-50 text-sky-800 border border-sky-200">
                                        {{ Auth::user()->role === 'mahasiswa' ? 'NIM: ' : 'NIP: ' }}{{ Auth::user()->nim_nip }}
                                    </span>
                                @endif
                                <span class="text-[11px] font-semibold px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 border border-slate-200">
                                    {{ strtoupper(Auth::user()->role) }}
                                </span>
                            </div>
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mt-1 text-xs text-slate-500">
                                @if(Auth::user()->program_studi)
                                    <span class="font-medium text-slate-700">
                                        {{ Auth::user()->program_studi }}
                                    </span>
                                    <span class="text-slate-300 hidden sm:inline">&bull;</span>
                                @endif
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                    {{ Auth::user()->fakultas ?? 'Fakultas Belum Diatur' }}
                                </span>
                                <span class="text-slate-300 hidden sm:inline">&bull;</span>
                                <span class="flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                    {{ Auth::user()->email }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <a href="{{ route('sertifikat.index') }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-semibold text-slate-700 bg-slate-50 hover:bg-slate-100 rounded-xl border border-slate-200 transition">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <span>Daftar Sertifikat Saya</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- 2. Statistics Grid --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                {{-- Total --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:border-blue-300 hover:shadow-sm transition-all group">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Sertifikat</span>
                        <div class="w-9 h-9 rounded-xl bg-slate-100 text-[#0a192f] flex items-center justify-center group-hover:scale-105 transition-transform">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-[#0a192f] tracking-tight tabular-nums">{{ $statistik['total'] ?? 0 }}</p>
                    <p class="text-[11px] text-slate-400 mt-1">Total diunggah ke sistem</p>
                </div>

                {{-- Menunggu --}}
                <div class="bg-white rounded-2xl border border-amber-200/80 p-5 shadow-xs hover:border-amber-300 hover:shadow-sm transition-all group">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-semibold text-amber-700 uppercase tracking-wider">Menunggu Review</span>
                        <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-amber-700 tracking-tight tabular-nums">{{ $statistik['menunggu'] ?? 0 }}</p>
                    <p class="text-[11px] text-amber-600/80 mt-1">Dalam antrean verifikasi admin</p>
                </div>

                {{-- Disetujui --}}
                <div class="bg-white rounded-2xl border border-emerald-200/80 p-5 shadow-xs hover:border-emerald-300 hover:shadow-sm transition-all group">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-semibold text-emerald-700 uppercase tracking-wider">Disetujui</span>
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-emerald-700 tracking-tight tabular-nums">{{ $statistik['disetujui'] ?? 0 }}</p>
                    <p class="text-[11px] text-emerald-600/80 mt-1">Valid & terverifikasi resmi</p>
                </div>

                {{-- Ditolak --}}
                <div class="bg-white rounded-2xl border border-rose-200/80 p-5 shadow-xs hover:border-rose-300 hover:shadow-sm transition-all group">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-semibold text-rose-700 uppercase tracking-wider">Ditolak</span>
                        <div class="w-9 h-9 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-rose-700 tracking-tight tabular-nums">{{ $statistik['ditolak'] ?? 0 }}</p>
                    <p class="text-[11px] text-rose-600/80 mt-1">Perlu perbaikan / upload ulang</p>
                </div>
            </div>



        </div>
    </div>
</x-app-layout>
