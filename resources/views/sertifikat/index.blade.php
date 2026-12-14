<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800 tracking-tight">
                    Sertifikat Saya
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    Kelola dan pantau status verifikasi seluruh sertifikat kompetensi Anda.
                </p>
            </div>
            <div>
                <a href="{{ route('sertifikat.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#0a192f] hover:bg-[#0f284e] text-white text-xs sm:text-sm font-semibold rounded-xl shadow-md hover:shadow-lg transition-all">
                    <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>+ Unggah Sertifikat Baru</span>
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

            {{-- Table Container --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <div>
                        <h2 class="text-base font-bold text-slate-800">Daftar Dokumen Sertifikat</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Total {{ $sertifikats->count() }} dokumen tercatat pada akun Anda.</p>
                    </div>
                </div>

                @if($sertifikats->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse text-sm">
                            <thead>
                                <tr class="bg-slate-50/80 text-slate-500 text-xs uppercase font-bold tracking-wider border-b border-slate-200/80">
                                    <th class="py-3.5 px-6">Nama Dokumen & Penyelenggara</th>
                                    <th class="py-3.5 px-4">Kompetensi</th>
                                    <th class="py-3.5 px-4">Tanggal & Masa Berlaku</th>
                                    <th class="py-3.5 px-4">Status Verifikasi</th>
                                    <th class="py-3.5 px-6 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @foreach($sertifikats as $sertifikat)
                                    <tr class="hover:bg-slate-50/60 transition">
                                        <td class="py-4 px-6">
                                            <div class="font-bold text-slate-900">{{ $sertifikat->nama_sertifikat }}</div>
                                            <div class="text-xs text-slate-400 mt-0.5 flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                </svg>
                                                {{ $sertifikat->nama_penyelenggara ?? 'Penyelenggara tidak disebutkan' }}
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <span class="inline-block px-2.5 py-1 text-xs font-medium rounded-lg bg-slate-100 text-slate-700 border border-slate-200">
                                                {{ $sertifikat->jenis_kompetensi }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-4 text-xs">
                                            <div class="font-medium text-slate-800">
                                                Terbit: {{ \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->format('d M Y') }}
                                            </div>
                                            <div class="text-slate-400 mt-0.5">
                                                Berlaku: {{ $sertifikat->masa_berlaku ? \Carbon\Carbon::parse($sertifikat->masa_berlaku)->format('d M Y') : 'Seumur Hidup' }}
                                            </div>
                                        </td>
                                        <td class="py-4 px-4">
                                            @if($sertifikat->status_verifikasi === 'disetujui')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/80">
                                                    <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    Disetujui
                                                </span>
                                            @elseif($sertifikat->status_verifikasi === 'menunggu')
                                                <div class="space-y-1">
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200/80">
                                                        <svg class="w-3.5 h-3.5 text-amber-500 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                        Menunggu
                                                    </span>
                                                    @if($sertifikat->catatan_admin)
                                                        <div>
                                                            <span class="inline-flex items-center gap-1 text-[10px] font-semibold text-blue-700 bg-blue-50 border border-blue-200 px-2 py-0.5 rounded-md">
                                                                Diajukan Ulang
                                                            </span>
                                                        </div>
                                                    @endif
                                                </div>
                                            @else
                                                <div class="space-y-1">
                                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold bg-rose-50 text-rose-700 border border-rose-200/80">
                                                        <svg class="w-3.5 h-3.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                        </svg>
                                                        Ditolak
                                                    </span>
                                                    @if($sertifikat->catatan_admin)
                                                        <div class="text-[11px] text-rose-600 bg-rose-50/80 p-2 rounded-lg border border-rose-100 max-w-xs">
                                                            <strong class="font-semibold">Catatan Admin:</strong> {{ $sertifikat->catatan_admin }}
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                        <td class="py-4 px-6 text-center">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="{{ route('sertifikat.show', $sertifikat) }}"
                                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-50 hover:bg-blue-50 text-slate-700 hover:text-blue-700 text-xs font-semibold rounded-lg border border-slate-200 hover:border-blue-200 shadow-2xs transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    <span>Lihat Detail</span>
                                                </a>

                                                @if($sertifikat->status_verifikasi === 'ditolak')
                                                    <a href="{{ route('sertifikat.edit', $sertifikat) }}"
                                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 hover:text-amber-900 text-xs font-semibold rounded-lg border border-amber-300 shadow-2xs transition">
                                                        <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                        <span>Perbaiki &amp; Ajukan Ulang</span>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    {{-- Empty State --}}
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center mx-auto mb-4 border border-sky-100">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h4 class="text-base font-bold text-slate-800">Anda belum memiliki sertifikat</h4>
                        <p class="text-xs text-slate-500 max-w-sm mx-auto mt-1 mb-5">
                            Unggah sertifikat pertama Anda sekarang agar dapat diverifikasi oleh admin fakultas.
                        </p>
                        <a href="{{ route('sertifikat.create') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 bg-[#0a192f] hover:bg-[#0f284e] text-white text-xs font-semibold rounded-xl shadow-md transition">
                            <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Unggah Sertifikat Pertama</span>
                        </a>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
