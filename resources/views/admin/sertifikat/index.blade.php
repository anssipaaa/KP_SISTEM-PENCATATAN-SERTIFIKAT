<x-app-layout>
    <x-slot name="header">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">
                    {{ __('Verifikasi Sertifikat') }}
                </h2>
                @if(auth()->user()->role === 'super_admin')
                    <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-purple-100 text-purple-700 border border-purple-200">
                        👑 Super Admin
                    </span>
                @else
                    <span class="px-2.5 py-0.5 text-xs font-bold rounded-full bg-blue-100 text-blue-700 border border-blue-200">
                        🏛️ {{ auth()->user()->fakultas }}
                    </span>
                @endif
            </div>
            <p class="text-sm text-slate-500 mt-1">
                @if(auth()->user()->role === 'super_admin')
                    Tinjau dan kelola seluruh pengajuan sertifikat kompetensi dari semua fakultas.
                @else
                    Tinjau keaslian dan validitas dokumen sertifikat mahasiswa Fakultas {{ auth()->user()->fakultas }}.
                @endif
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Pesan Notifikasi Sukses --}}
            @if(session('success'))
                <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl shadow-xs">
                    <span class="text-xl">✅</span>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Filter Status Tabs & Filter Fakultas --}}
            <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-xs border border-slate-200/80 flex flex-col md:flex-row md:items-center justify-between gap-4">
                {{-- Status Pills --}}
                <div class="flex gap-2 flex-wrap items-center">
                    <a href="{{ route('admin.sertifikat.index', ['fakultas' => request('fakultas')]) }}" 
                       class="px-4 py-2 rounded-xl text-xs font-bold transition {{ !request('status') ? 'bg-[#0a192f] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        Semua Status
                    </a>
                    <a href="{{ route('admin.sertifikat.index', ['status' => 'menunggu', 'fakultas' => request('fakultas')]) }}" 
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold transition {{ request('status') === 'menunggu' ? 'bg-amber-500 text-white shadow-sm' : 'bg-amber-50 text-amber-700 hover:bg-amber-100' }}">
                        <span>⏳ Menunggu Review</span>
                    </a>
                    <a href="{{ route('admin.sertifikat.index', ['status' => 'disetujui', 'fakultas' => request('fakultas')]) }}" 
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold transition {{ request('status') === 'disetujui' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                        <span>✅ Disetujui</span>
                    </a>
                    <a href="{{ route('admin.sertifikat.index', ['status' => 'ditolak', 'fakultas' => request('fakultas')]) }}" 
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold transition {{ request('status') === 'ditolak' ? 'bg-rose-600 text-white shadow-sm' : 'bg-rose-50 text-rose-700 hover:bg-rose-100' }}">
                        <span>❌ Ditolak</span>
                    </a>
                </div>

                {{-- Filter Fakultas Khusus Super Admin --}}
                @if(auth()->user()->role === 'super_admin' && !empty($daftarFakultas))
                    <form action="{{ route('admin.sertifikat.index') }}" method="GET" class="flex items-center gap-2">
                        @if(request('status'))
                            <input type="hidden" name="status" value="{{ request('status') }}">
                        @endif
                        <label class="text-xs font-semibold text-slate-500 whitespace-nowrap">Filter Fakultas:</label>
                        <select name="fakultas" class="rounded-xl border border-slate-200 text-xs py-2 px-3 focus:border-blue-500 focus:ring-blue-500 text-slate-700" onchange="this.form.submit()">
                            <option value="">Semua Fakultas</option>
                            @foreach($daftarFakultas as $fakultas)
                                <option value="{{ $fakultas }}" {{ request('fakultas') === $fakultas ? 'selected' : '' }}>
                                    {{ $fakultas }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                @endif
            </div>

            {{-- Tabel Sertifikat --}}
            <div class="bg-white rounded-2xl shadow-xs border border-slate-200/80 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-slate-50/75 text-slate-500 text-xs uppercase font-bold tracking-wider border-b border-slate-200/80">
                                <th class="py-3.5 px-6">Mahasiswa</th>
                                @if(auth()->user()->role === 'super_admin')
                                    <th class="py-3.5 px-4">Fakultas</th>
                                @endif
                                <th class="py-3.5 px-4">Nama Sertifikat</th>
                                <th class="py-3.5 px-4">Bidang / Jenis</th>
                                <th class="py-3.5 px-4">Tanggal Terbit</th>
                                <th class="py-3.5 px-4 text-center">Status</th>
                                <th class="py-3.5 px-6 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($sertifikats as $sertifikat)
                                <tr class="hover:bg-blue-50/30 transition">
                                    {{-- Mahasiswa --}}
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-xs shrink-0">
                                                🎓
                                            </div>
                                            <div>
                                                <p class="font-bold text-slate-800 text-sm">{{ $sertifikat->user->name ?? 'User dihapus' }}</p>
                                                <p class="text-xs text-slate-400 font-medium">{{ $sertifikat->user->email ?? '-' }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Fakultas (Super Admin) --}}
                                    @if(auth()->user()->role === 'super_admin')
                                        <td class="py-4 px-4 whitespace-nowrap">
                                            <span class="text-xs font-semibold text-slate-700 bg-slate-100 px-2.5 py-1 rounded-lg">
                                                🏛️ {{ $sertifikat->user->fakultas ?? '-' }}
                                            </span>
                                        </td>
                                    @endif

                                    {{-- Nama Sertifikat --}}
                                    <td class="py-4 px-4">
                                        <p class="font-bold text-slate-800">{{ $sertifikat->nama_sertifikat }}</p>
                                        @if($sertifikat->catatan_admin)
                                            <p class="text-[11px] text-rose-600 mt-0.5 truncate max-w-xs">
                                                Catatan: {{ $sertifikat->catatan_admin }}
                                            </p>
                                        @endif
                                    </td>

                                    {{-- Jenis Kompetensi --}}
                                    <td class="py-4 px-4 text-xs text-slate-600">
                                        <span class="px-2.5 py-1 rounded-md bg-slate-100 font-medium">
                                            {{ $sertifikat->jenis_kompetensi }}
                                        </span>
                                    </td>

                                    {{-- Tanggal Terbit --}}
                                    <td class="py-4 px-4 text-xs text-slate-500 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($sertifikat->tanggal_terbit)->format('d M Y') }}
                                    </td>

                                    {{-- Status Verifikasi --}}
                                    <td class="py-4 px-4 text-center whitespace-nowrap">
                                        @if($sertifikat->status_verifikasi === 'menunggu')
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                                ⏳ Menunggu
                                            </span>
                                        @elseif($sertifikat->status_verifikasi === 'disetujui')
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                ✅ Disetujui
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                                ❌ Ditolak
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Tombol Aksi --}}
                                    <td class="py-4 px-6 text-center whitespace-nowrap">
                                        <div class="flex items-center justify-center gap-2">
                                            {{-- Tombol Review / Detail --}}
                                            <a href="{{ route('admin.sertifikat.show', $sertifikat) }}" 
                                               class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#0a192f] hover:bg-[#0f284e] text-white font-semibold text-xs shadow-2xs transition">
                                                <span>Review</span>
                                                <svg class="w-3.5 h-3.5 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </a>

                                            {{-- Tindakan Hapus (Admin Fakultas & Super Admin) --}}
                                            @if(in_array(auth()->user()->role, ['admin', 'super_admin']))
                                                <form action="{{ route('admin.sertifikat.destroy', $sertifikat) }}" method="POST" 
                                                      onsubmit="return confirmDelete(event, this, 'Sertifikat &quot;{{ addslashes($sertifikat->nama_sertifikat) }}&quot;');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 hover:bg-rose-100 font-semibold text-xs transition cursor-pointer"
                                                            title="Hapus Sertifikat Permanen">
                                                        🗑️ Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ auth()->user()->role === 'super_admin' ? '7' : '6' }}" class="py-12 px-6 text-center text-slate-400">
                                        <div class="w-12 h-12 mx-auto mb-2 rounded-full bg-slate-100 flex items-center justify-center text-xl">
                                            📂
                                        </div>
                                        <p class="font-semibold text-slate-700">Belum ada berkas sertifikat yang diajukan.</p>
                                        <p class="text-xs text-slate-400 mt-0.5">Sertifikat yang diunggah mahasiswa akan muncul di tabel ini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
