<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <a href="{{ route('sertifikat.index') }}" class="text-xs font-semibold text-slate-400 hover:text-blue-600 transition flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Kembali ke Daftar</span>
                    </a>
                    <span class="text-slate-300">&bull;</span>
                    <span class="text-xs text-slate-400">Detail Sertifikat</span>
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-slate-800 tracking-tight">
                    {{ $sertifikat->nama_sertifikat }}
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
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                {{-- Sisi Kiri: Informasi Rinci --}}
                <div class="lg:col-span-5 space-y-6">
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
                        <h2 class="text-base font-bold text-slate-800 pb-3 border-b border-slate-100 mb-4">
                            Informasi Dokumen
                        </h2>

                        <div class="space-y-4 text-sm">
                            <div>
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Nama Sertifikat</span>
                                <span class="font-bold text-slate-800 mt-0.5 block">{{ $sertifikat->nama_sertifikat }}</span>
                            </div>

                            <div>
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Lembaga Penyelenggara</span>
                                <span class="font-medium text-slate-700 mt-0.5 block">{{ $sertifikat->nama_penyelenggara ?? '-' }}</span>
                            </div>

                            <div>
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Bidang / Jenis Kompetensi</span>
                                <span class="inline-block mt-1 px-2.5 py-1 text-xs font-semibold rounded-lg bg-slate-100 text-slate-700 border border-slate-200">
                                    {{ $sertifikat->jenis_kompetensi }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-4 pt-2">
                                <div>
                                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Tanggal Terbit</span>
                                    <span class="font-medium text-slate-800 mt-0.5 block">
                                        {{ \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->format('d F Y') }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Masa Berlaku</span>
                                    <span class="font-medium text-slate-800 mt-0.5 block">
                                        {{ $sertifikat->masa_berlaku ? \Carbon\Carbon::parse($sertifikat->masa_berlaku)->format('d F Y') : 'Seumur Hidup' }}
                                    </span>
                                </div>
                            </div>

                            <div class="pt-2 border-t border-slate-100">
                                <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Waktu Pengajuan</span>
                                <span class="text-xs text-slate-600 mt-0.5 block">
                                    {{ $sertifikat->created_at->format('d M Y - H:i') }} WIB
                                </span>
                            </div>
                        </div>

                        {{-- Catatan Penolakan jika ada --}}
                        @if($sertifikat->catatan_admin)
                            <div class="mt-5 p-4 rounded-xl {{ $sertifikat->status_verifikasi === 'ditolak' ? 'bg-rose-50 border-rose-200 text-rose-800' : 'bg-blue-50 border-blue-200 text-blue-800' }} border space-y-1">
                                <div class="flex items-center gap-2">
                                    <svg class="w-4 h-4 {{ $sertifikat->status_verifikasi === 'ditolak' ? 'text-rose-600' : 'text-blue-600' }} shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                    </svg>
                                    <span class="text-xs font-bold uppercase tracking-wider">
                                        {{ $sertifikat->status_verifikasi === 'ditolak' ? 'Catatan dari Tim Verifikator:' : 'Riwayat Catatan Penolakan Sebelumnya:' }}
                                    </span>
                                </div>
                                <p class="text-xs {{ $sertifikat->status_verifikasi === 'ditolak' ? 'text-rose-700' : 'text-blue-700' }} leading-relaxed pl-6">{{ $sertifikat->catatan_admin }}</p>
                                @if($sertifikat->status_verifikasi === 'menunggu')
                                    <p class="text-[11px] text-blue-600 italic pl-6 pt-1 font-medium">* Dokumen ini telah diperbaiki dan diajukan ulang untuk diverifikasi kembali.</p>
                                @endif
                            </div>
                        @endif

                        {{-- Tombol Navigasi Kembali & Aksi --}}
                        <div class="mt-6 pt-5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                            <a href="{{ route('sertifikat.index') }}"
                               class="inline-flex items-center gap-2 px-4 py-2 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-semibold rounded-xl border border-slate-200 transition">
                                <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                                <span>Kembali ke Daftar Sertifikat</span>
                            </a>

                            @if($sertifikat->status_verifikasi === 'ditolak')
                                <a href="{{ route('sertifikat.edit', $sertifikat) }}"
                                   class="inline-flex items-center gap-2 px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs font-semibold rounded-xl shadow-xs transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                    <span>Perbaiki &amp; Ajukan Ulang</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Sisi Kanan: Pratinjau Dokumen Fisik --}}
                <div class="lg:col-span-7">
                    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs flex flex-col h-full">
                        <div class="flex items-center justify-between pb-3 mb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <h3 class="text-sm font-bold text-slate-800">Pratinjau Berkas Fisik</h3>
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

                        <div class="grow bg-slate-50 rounded-xl border border-slate-200/80 overflow-hidden flex items-center justify-center min-h-[480px]">
                            @if(\Illuminate\Support\Str::endsWith(strtolower($sertifikat->file_sertifikat), '.pdf'))
                                <iframe src="{{ asset('storage/' . $sertifikat->file_sertifikat) }}" class="w-full h-full min-h-[560px]" frameborder="0"></iframe>
                            @else
                                <div class="p-4 text-center">
                                    <img src="{{ asset('storage/' . $sertifikat->file_sertifikat) }}"
                                         alt="Dokumen Sertifikat"
                                         class="max-h-[520px] w-auto mx-auto rounded-lg shadow-sm object-contain">
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
