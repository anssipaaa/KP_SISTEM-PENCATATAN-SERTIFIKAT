<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-slate-400 hover:text-blue-600 transition flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        <span>Kembali ke Dashboard</span>
                    </a>
                    <span class="text-slate-300">&bull;</span>
                    <span class="text-xs text-slate-400">Pengaturan Akun</span>
                </div>
                <h1 class="text-2xl font-bold text-slate-800 tracking-tight flex items-center gap-2.5">
                    <span>Profil Pengguna</span>
                    @if(Auth::user()->role === 'super_admin')
                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-lg bg-purple-50 text-purple-700 border border-purple-200">
                            👑 Super Admin
                        </span>
                    @elseif(Auth::user()->role === 'admin')
                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-lg bg-sky-50 text-sky-800 border border-sky-200">
                            🛡️ Admin {{ Auth::user()->fakultas ? '· ' . Auth::user()->fakultas : '' }}
                        </span>
                    @elseif(Auth::user()->role === 'dosen')
                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-lg bg-teal-50 text-teal-800 border border-teal-200">
                            👨‍🏫 Dosen {{ Auth::user()->fakultas ? '· ' . Auth::user()->fakultas : '' }}
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200">
                            🎓 Mahasiswa {{ Auth::user()->fakultas ? '· ' . Auth::user()->fakultas : '' }}
                        </span>
                    @endif
                </h1>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">
                    @if(in_array(Auth::user()->role, ['admin', 'super_admin']))
                        Kelola data staf administrator, kontak resmi, foto profil, dan pengaturan keamanan akun SertiKom Anda.
                    @else
                        Kelola informasi biodata akademik, foto identitas resmi, dan pengaturan keamanan akun SertiKom Anda.
                    @endif
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Flash Message Success --}}
            @if (session('status') === 'profile-updated')
                <div class="flex items-center gap-3 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl shadow-xs"
                     x-data="{ show: true }" x-show="show" x-transition>
                    <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <div class="text-sm font-medium">
                        Profil Anda berhasil diperbarui!
                    </div>
                </div>
            @endif

            {{-- 1. Card Informasi Profil Lengkap --}}
            <div class="p-6 sm:p-8 bg-white border border-slate-200/80 shadow-xs rounded-2xl">
                @include('profile.partials.update-profile-information-form')
            </div>

            {{-- 2. Card Ubah Kata Sandi --}}
            <div class="p-6 sm:p-8 bg-white border border-slate-200/80 shadow-xs rounded-2xl">
                @include('profile.partials.update-password-form')
            </div>

            {{-- 3. Card Hapus Akun (Danger Zone - Khusus non-Super Admin) --}}
            @if(Auth::user()->role !== 'super_admin')
                <div class="p-6 sm:p-8 bg-white border border-slate-200/80 shadow-xs rounded-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
