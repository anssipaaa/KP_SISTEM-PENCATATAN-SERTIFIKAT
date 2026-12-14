<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <h1 class="text-2xl font-bold text-slate-800 tracking-tight">
                    Dashboard Verifikasi
                </h1>
                @if(Auth::user()->role === 'super_admin')
                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-lg bg-purple-50 text-purple-700 border border-purple-200">
                        👑 Super Admin
                    </span>
                @else
                    <span class="px-2.5 py-0.5 text-xs font-semibold rounded-lg bg-sky-50 text-sky-800 border border-sky-200">
                        🛡️ {{ Auth::user()->fakultas }}
                    </span>
                @endif
            </div>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                @if(Auth::user()->role === 'super_admin')
                    Monitoring dan supervisi pengajuan sertifikat kompetensi dari seluruh fakultas di UIN Siber Cirebon.
                @else
                    Pemeriksaan keabsahan dokumen sertifikat mahasiswa dan dosen {{ Auth::user()->fakultas }}.
                @endif
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- 1. Statistics Summary Grid --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                {{-- Total --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs hover:border-blue-300 hover:shadow-sm transition-all group">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Pengajuan</span>
                        <div class="w-9 h-9 rounded-xl bg-slate-100 text-[#0a192f] flex items-center justify-center group-hover:scale-105 transition-transform">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-[#0a192f] tracking-tight tabular-nums">{{ $statistik['total'] ?? 0 }}</p>
                    <p class="text-[11px] text-slate-400 mt-1">
                        {{ Auth::user()->role === 'super_admin' ? 'Total seluruh fakultas' : 'Fakultas ' . Auth::user()->fakultas }}
                    </p>
                </div>

                {{-- Menunggu --}}
                <div class="bg-white rounded-2xl border border-amber-200/80 p-5 shadow-xs hover:border-amber-300 hover:shadow-sm transition-all group">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-semibold text-amber-700 uppercase tracking-wider">Perlu Ditinjau</span>
                        <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center group-hover:scale-105 transition-transform">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="text-2xl sm:text-3xl font-extrabold text-amber-700 tracking-tight tabular-nums">{{ $statistik['menunggu'] ?? 0 }}</p>
                    <p class="text-[11px] text-amber-600/80 mt-1">Menunggu persetujuan admin</p>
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
                    <p class="text-[11px] text-emerald-600/80 mt-1">Dokumen sah dan valid</p>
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
                    <p class="text-[11px] text-rose-600/80 mt-1">Memerlukan revisi mahasiswa</p>
                </div>
            </div>

            {{-- 2. Antrean Verifikasi Section --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="px-6 py-4.5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50/50">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <h2 class="text-base font-bold text-slate-800 tracking-tight">Antrean Verifikasi</h2>
                            @if(($statistik['menunggu'] ?? 0) > 0)
                                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200/60 tabular-nums">
                                    {{ $statistik['menunggu'] }} menunggu
                                </span>
                            @endif
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">Sertifikat yang menunggu pemeriksaan Anda</p>
                    </div>
                    <div>
                        <a href="{{ route('admin.sertifikat.index', ['status' => 'menunggu']) }}"
                           class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-semibold text-blue-600 hover:text-blue-700 bg-blue-50/60 hover:bg-blue-50 border border-blue-200/60 rounded-xl transition">
                            <span>Lihat Semua</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>

                @if(isset($perluVerifikasi) && $perluVerifikasi->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-slate-50/80 text-slate-500 text-xs uppercase font-bold tracking-wider border-b border-slate-200/80">
                                    <th class="py-3.5 px-4 text-center w-12">Nomor</th>
                                    <th class="py-3.5 px-4">Nama Mahasiswa / Dosen</th>
                                    <th class="py-3.5 px-4">Nama Sertifikat</th>
                                    <th class="py-3.5 px-4">Jenis Sertifikat</th>
                                    <th class="py-3.5 px-4">Tanggal Pengajuan</th>
                                    <th class="py-3.5 px-4 text-center">Status</th>
                                    <th class="py-3.5 px-6 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @foreach($perluVerifikasi as $item)
                                    <tr class="hover:bg-slate-50/60 transition">
                                        {{-- Nomor --}}
                                        <td class="py-4 px-4 text-center text-xs font-semibold text-slate-400 tabular-nums">
                                            {{ $loop->iteration }}
                                        </td>

                                        {{-- Nama Mahasiswa / Dosen --}}
                                        <td class="py-4 px-4 whitespace-nowrap">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-8 rounded-xl {{ ($item->user->role ?? '') === 'dosen' ? 'bg-teal-50 text-teal-700 border border-teal-200/60' : 'bg-sky-50 text-sky-700 border border-sky-200/60' }} flex items-center justify-center font-bold text-xs shrink-0">
                                                    {{ ($item->user->role ?? '') === 'dosen' ? '👨‍🏫' : '🎓' }}
                                                </div>
                                                <div>
                                                    <p class="font-bold text-slate-900 text-sm">{{ $item->user->name ?? 'Pengguna' }}</p>
                                                    <p class="text-xs text-slate-400 font-medium">
                                                        {{ ($item->user->role ?? '') === 'dosen' ? 'Dosen' : 'Mahasiswa' }}
                                                        @if(!empty($item->user->nim_nip))
                                                            • {{ $item->user->nim_nip }}
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- Nama Sertifikat --}}
                                        <td class="py-4 px-4">
                                            <div class="font-semibold text-slate-800 text-sm max-w-xs sm:max-w-sm truncate" title="{{ $item->nama_sertifikat }}">
                                                {{ $item->nama_sertifikat }}
                                            </div>
                                            <div class="text-xs text-slate-400 truncate max-w-xs mt-0.5">
                                                {{ $item->nama_penyelenggara ?? 'Penyelenggara tidak disebutkan' }}
                                            </div>
                                        </td>

                                        {{-- Jenis Sertifikat --}}
                                        <td class="py-4 px-4 whitespace-nowrap">
                                            <span class="inline-block px-2.5 py-1 text-xs font-medium rounded-lg bg-slate-100 text-slate-700 border border-slate-200">
                                                {{ $item->jenis_kompetensi ?? 'Kompetensi' }}
                                            </span>
                                        </td>

                                        {{-- Tanggal Pengajuan --}}
                                        <td class="py-4 px-4 text-xs text-slate-600 whitespace-nowrap tabular-nums">
                                            <span class="font-medium text-slate-700">{{ $item->created_at->format('d M Y') }}</span>
                                            <span class="text-slate-400 text-[11px] block">{{ $item->created_at->format('H:i') }} WIB</span>
                                        </td>

                                        {{-- Status --}}
                                        <td class="py-4 px-4 text-center whitespace-nowrap">
                                            @if($item->status_verifikasi === 'menunggu')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/80">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                    Menunggu
                                                </span>
                                            @elseif($item->status_verifikasi === 'disetujui')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                                    Disetujui
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200/80">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                    Ditolak
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Aksi --}}
                                        <td class="py-4 px-6 text-center whitespace-nowrap">
                                            <a href="{{ route('admin.sertifikat.show', $item) }}"
                                               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-[#0a192f] hover:bg-[#0f284e] text-white text-xs font-semibold rounded-lg shadow-2xs hover:shadow-xs transition">
                                                <span>Periksa</span>
                                                <svg class="w-3.5 h-3.5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-12 text-center">
                        <div class="w-14 h-14 mx-auto mb-3 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center border border-emerald-100 shadow-2xs">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h4 class="text-base font-bold text-slate-800">Tidak ada sertifikat yang menunggu verifikasi saat ini.</h4>
                        <p class="text-xs text-slate-500 max-w-md mx-auto mt-1 leading-relaxed">
                            Semua pengajuan sertifikat telah selesai ditinjau. Pengajuan baru dari mahasiswa dan dosen akan otomatis muncul dalam antrean ini.
                        </p>
                    </div>
                @endif
            </div>

            {{-- 3. Faculty Summary (Super Admin only) --}}
            @if(Auth::user()->role === 'super_admin' && !empty($fakultasStats))
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                    <div class="px-6 py-4.5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-bold text-slate-800">Statistik Sebaran Per-Fakultas</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Ringkasan pengajuan dokumen kompetensi dari seluruh fakultas.</p>
                        </div>
                        <span class="text-xs font-semibold text-purple-700 bg-purple-50 px-2.5 py-1 rounded-lg border border-purple-200">
                            Super Admin Overview
                        </span>
                    </div>

                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($fakultasStats as $fak)
                            <div class="border border-slate-200/80 rounded-xl p-4 hover:border-blue-300 hover:shadow-xs transition">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-8 h-8 rounded-lg bg-sky-50 text-sky-700 flex items-center justify-center font-bold text-xs">
                                            🏛️
                                        </div>
                                        <h4 class="text-xs sm:text-sm font-bold text-slate-800">{{ $fak['nama'] }}</h4>
                                    </div>
                                    <span class="text-xs font-bold text-[#0a192f] tabular-nums bg-slate-100 px-2 py-0.5 rounded-md">
                                        {{ $fak['total'] }}
                                    </span>
                                </div>
                                <div class="grid grid-cols-2 gap-2 text-xs pt-3 border-t border-slate-100">
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                        <span class="text-slate-500">Menunggu:</span>
                                        <span class="font-bold text-amber-700 tabular-nums">{{ $fak['menunggu'] }}</span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                        <span class="text-slate-500">Disetujui:</span>
                                        <span class="font-bold text-emerald-700 tabular-nums">{{ $fak['disetujui'] }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
