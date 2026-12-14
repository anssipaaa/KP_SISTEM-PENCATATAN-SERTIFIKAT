<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Statistik jumlah sertifikat per fakultas di UIN Siber Syekh Nurjati Cirebon.">
    <title>{{ config('app.name', 'SertiKom') }} — Statistik Per Fakultas</title>

    {{-- Google Fonts: Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Tailwind CSS CDN & App Vite --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        navy: {
                            800: '#0f284e',
                            900: '#0a192f',
                            950: '#06101e',
                        }
                    }
                }
            }
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html { scroll-behavior: smooth; }
        * { font-family: 'Inter', sans-serif; }

        .hero-navy-bg {
            background: linear-gradient(135deg, #0a192f 0%, #0f284e 55%, #1e3a8a 100%);
            position: relative;
            overflow: hidden;
        }
        .hero-navy-bg::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(ellipse at 80% 40%, rgba(56, 189, 248, 0.12) 0%, transparent 65%),
                              radial-gradient(ellipse at 20% 80%, rgba(30, 58, 138, 0.3) 0%, transparent 60%);
        }

        .card-hover {
            transition: all .25s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px -8px rgba(15, 40, 78, 0.12);
            border-color: #93c5fd;
        }

        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #0284c7;
            transition: width .25s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
    </style>
</head>
<body class="bg-white text-slate-800 antialiased" x-data="{ mobileMenuOpen: false }">

{{-- ======================== A. NAVBAR ======================== --}}
<nav id="navbar" class="fixed top-0 inset-x-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-xs transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-20">

            {{-- Logo & Brand --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-navy-900 flex items-center justify-center text-sky-400 shadow-md group-hover:bg-blue-800 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
                <div>
                    <span class="text-xl font-extrabold text-navy-900 tracking-tight">Serti<span class="text-sky-600">Kom</span></span>
                    <span class="hidden sm:block text-[10px] text-slate-500 font-medium -mt-1">Pencatatan & Verifikasi Sertifikat</span>
                </div>
            </a>

            {{-- Desktop Navigation Links --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ url('/') }}" class="nav-link text-sm font-semibold text-slate-600 hover:text-navy-900 transition py-1">Beranda</a>
                <a href="{{ url('/#tentang') }}" class="nav-link text-sm font-semibold text-slate-600 hover:text-navy-900 transition py-1">Tentang Sistem</a>
                <a href="{{ route('statistik.fakultas') }}" class="nav-link text-sm font-semibold text-sky-700 transition py-1">Statistik Fakultas</a>
            </div>

            {{-- CTA Tombol Login Desktop --}}
            <div class="hidden md:flex items-center">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center gap-2 bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm transition">
                        Buka Dashboard &rarr;
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center gap-2 bg-navy-900 hover:bg-navy-800 text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-sm transition">
                        <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        Login
                    </a>
                @endauth
            </div>

            {{-- Mobile Hamburger Button --}}
            <div class="md:hidden flex items-center">
                <button type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        aria-label="Toggle Menu"
                        class="p-2 rounded-lg text-slate-600 hover:text-navy-900 hover:bg-slate-100 transition">
                    <svg class="w-6 h-6" x-show="!mobileMenuOpen" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg class="w-6 h-6" x-show="mobileMenuOpen" x-cloak fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>

    {{-- Mobile Dropdown Menu --}}
    <div x-show="mobileMenuOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden bg-white border-b border-slate-200 px-4 pt-3 pb-5 space-y-2">
        <a href="{{ url('/') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50">Beranda</a>
        <a href="{{ url('/#tentang') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50">Tentang Sistem</a>
        <a href="{{ route('statistik.fakultas') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-sky-700 bg-sky-50">Statistik Fakultas</a>
        <div class="pt-3 border-t border-slate-100">
            @auth
                <a href="{{ route('dashboard') }}" class="w-full text-center block bg-navy-900 text-white font-semibold text-sm py-2.5 rounded-xl shadow-sm">
                    Buka Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="w-full text-center block bg-navy-900 text-white font-semibold text-sm py-2.5 rounded-xl shadow-sm">
                    Login ke Sistem
                </a>
            @endauth
        </div>
    </div>
</nav>

{{-- ======================== B. HEADER SECTION ======================== --}}
<section class="hero-navy-bg pt-28 pb-12 sm:pt-32 sm:pb-16 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-slate-300 mb-6">
            <a href="{{ url('/') }}" class="hover:text-white transition">Beranda</a>
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-sky-300 font-semibold">Statistik Fakultas</span>
        </nav>

        {{-- Judul Halaman --}}
        <div class="text-center sm:text-left space-y-4">
            <div class="inline-flex items-center gap-2 bg-white/10 border border-white/20 backdrop-blur-sm px-3.5 py-1.5 rounded-full text-xs font-semibold text-sky-200 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Data Publik
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">
                Statistik Sertifikat
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-200 via-sky-300 to-blue-200">Per Fakultas</span>
            </h1>
            <p class="text-slate-200/90 text-sm sm:text-base leading-relaxed max-w-2xl">
                Rekapitulasi jumlah sertifikat yang tercatat di setiap fakultas UIN Siber Syekh Nurjati Cirebon beserta status verifikasinya.
            </p>
        </div>

        {{-- Ringkasan Total --}}
        <div class="mt-10 pt-6 border-t border-white/10">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                {{-- Total --}}
                <div class="bg-white/[0.06] hover:bg-white/[0.09] border border-white/10 rounded-2xl p-4 sm:p-5 backdrop-blur-md transition text-center">
                    <p class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">{{ number_format($grandTotal, 0, ',', '.') }}</p>
                    <p class="text-xs font-medium text-slate-300 mt-1">Total Sertifikat</p>
                </div>
                {{-- Disetujui --}}
                <div class="bg-white/[0.06] hover:bg-white/[0.09] border border-white/10 rounded-2xl p-4 sm:p-5 backdrop-blur-md transition text-center">
                    <p class="text-2xl sm:text-3xl font-extrabold text-emerald-300 tracking-tight">{{ number_format($grandDisetujui, 0, ',', '.') }}</p>
                    <p class="text-xs font-medium text-slate-300 mt-1">Disetujui</p>
                </div>
                {{-- Menunggu --}}
                <div class="bg-white/[0.06] hover:bg-white/[0.09] border border-white/10 rounded-2xl p-4 sm:p-5 backdrop-blur-md transition text-center">
                    <p class="text-2xl sm:text-3xl font-extrabold text-amber-300 tracking-tight">{{ number_format($grandMenunggu, 0, ',', '.') }}</p>
                    <p class="text-xs font-medium text-slate-300 mt-1">Menunggu</p>
                </div>
                {{-- Ditolak --}}
                <div class="bg-white/[0.06] hover:bg-white/[0.09] border border-white/10 rounded-2xl p-4 sm:p-5 backdrop-blur-md transition text-center">
                    <p class="text-2xl sm:text-3xl font-extrabold text-rose-300 tracking-tight">{{ number_format($grandDitolak, 0, ',', '.') }}</p>
                    <p class="text-xs font-medium text-slate-300 mt-1">Ditolak</p>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- ======================== C. TABEL STATISTIK PER FAKULTAS ======================== --}}
<section class="py-16 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Judul Seksi --}}
        <div class="text-center max-w-2xl mx-auto mb-12">
            <span class="inline-block text-xs font-bold text-sky-700 bg-sky-50 border border-sky-100 px-3 py-1 rounded-full uppercase tracking-wider mb-3">
                Data Fakultas
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-navy-900 tracking-tight mb-3">
                Jumlah Sertifikat Tiap Fakultas
            </h2>
            <p class="text-slate-600 text-sm sm:text-base">
                Data berikut menampilkan jumlah sertifikat yang tercatat di masing-masing fakultas, diurutkan berdasarkan jumlah terbanyak.
            </p>
        </div>

        @if ($fakultasStats->isEmpty())
            {{-- Empty State --}}
            <div class="text-center py-16">
                <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-700 mb-1">Belum Ada Data</h3>
                <p class="text-sm text-slate-500">Statistik sertifikat per fakultas belum tersedia saat ini.</p>
            </div>
        @else
            {{-- Card Grid untuk Mobile, Tabel untuk Desktop --}}

            {{-- Desktop: Tabel --}}
            <div class="hidden md:block">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-navy-900 text-white text-sm">
                                <th class="text-left px-6 py-4 font-semibold rounded-tl-2xl">No</th>
                                <th class="text-left px-6 py-4 font-semibold">Fakultas</th>
                                <th class="text-center px-6 py-4 font-semibold">Total</th>
                                <th class="text-center px-6 py-4 font-semibold">
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                        Disetujui
                                    </span>
                                </th>
                                <th class="text-center px-6 py-4 font-semibold">
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                        Menunggu
                                    </span>
                                </th>
                                <th class="text-center px-6 py-4 font-semibold rounded-tr-2xl">
                                    <span class="inline-flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-rose-400"></span>
                                        Ditolak
                                    </span>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($fakultasStats as $index => $fak)
                                <tr class="border-t border-slate-100 hover:bg-sky-50/40 transition">
                                    <td class="px-6 py-4 text-sm font-bold text-slate-400">{{ $index + 1 }}</td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-xl bg-navy-900/5 text-navy-900 flex items-center justify-center shrink-0">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                                </svg>
                                            </div>
                                            <span class="text-sm font-semibold text-navy-900">{{ $fak['nama'] }}</span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center justify-center min-w-[2.5rem] bg-navy-900 text-white text-sm font-bold px-3 py-1.5 rounded-lg shadow-sm">
                                            {{ $fak['total'] }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center justify-center min-w-[2.5rem] bg-emerald-50 text-emerald-700 border border-emerald-200 text-sm font-bold px-3 py-1.5 rounded-lg">
                                            {{ $fak['disetujui'] }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center justify-center min-w-[2.5rem] bg-amber-50 text-amber-700 border border-amber-200 text-sm font-bold px-3 py-1.5 rounded-lg">
                                            {{ $fak['menunggu'] }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <span class="inline-flex items-center justify-center min-w-[2.5rem] bg-rose-50 text-rose-700 border border-rose-200 text-sm font-bold px-3 py-1.5 rounded-lg">
                                            {{ $fak['ditolak'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-slate-50 border-t-2 border-slate-200">
                                <td class="px-6 py-4" colspan="2">
                                    <span class="text-sm font-bold text-navy-900">Total Keseluruhan</span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center min-w-[2.5rem] bg-navy-900 text-white text-sm font-bold px-3 py-1.5 rounded-lg shadow-sm">
                                        {{ $grandTotal }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center min-w-[2.5rem] bg-emerald-100 text-emerald-800 text-sm font-bold px-3 py-1.5 rounded-lg">
                                        {{ $grandDisetujui }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center min-w-[2.5rem] bg-amber-100 text-amber-800 text-sm font-bold px-3 py-1.5 rounded-lg">
                                        {{ $grandMenunggu }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="inline-flex items-center justify-center min-w-[2.5rem] bg-rose-100 text-rose-800 text-sm font-bold px-3 py-1.5 rounded-lg">
                                        {{ $grandDitolak }}
                                    </span>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Mobile: Card Grid --}}
            <div class="md:hidden space-y-4">
                @foreach ($fakultasStats as $index => $fak)
                    <div class="card-hover bg-white rounded-2xl border border-slate-100 shadow-sm p-5 space-y-4">
                        {{-- Header Card --}}
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-navy-900 text-white flex items-center justify-center font-bold text-sm shadow-sm shrink-0">
                                {{ $index + 1 }}
                            </div>
                            <h3 class="text-sm font-bold text-navy-900 leading-snug">{{ $fak['nama'] }}</h3>
                        </div>

                        {{-- Grid Status --}}
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-navy-900/5 rounded-xl p-3 text-center">
                                <p class="text-lg font-extrabold text-navy-900">{{ $fak['total'] }}</p>
                                <p class="text-[11px] font-medium text-slate-500">Total</p>
                            </div>
                            <div class="bg-emerald-50 rounded-xl p-3 text-center border border-emerald-100">
                                <p class="text-lg font-extrabold text-emerald-700">{{ $fak['disetujui'] }}</p>
                                <p class="text-[11px] font-medium text-emerald-600">Disetujui</p>
                            </div>
                            <div class="bg-amber-50 rounded-xl p-3 text-center border border-amber-100">
                                <p class="text-lg font-extrabold text-amber-700">{{ $fak['menunggu'] }}</p>
                                <p class="text-[11px] font-medium text-amber-600">Menunggu</p>
                            </div>
                            <div class="bg-rose-50 rounded-xl p-3 text-center border border-rose-100">
                                <p class="text-lg font-extrabold text-rose-700">{{ $fak['ditolak'] }}</p>
                                <p class="text-[11px] font-medium text-rose-600">Ditolak</p>
                            </div>
                        </div>

                        {{-- Progress Bar --}}
                        @if ($fak['total'] > 0)
                            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                @php
                                    $pctDisetujui = ($fak['disetujui'] / $fak['total']) * 100;
                                    $pctMenunggu = ($fak['menunggu'] / $fak['total']) * 100;
                                    $pctDitolak = ($fak['ditolak'] / $fak['total']) * 100;
                                @endphp
                                <div class="h-full flex">
                                    <div class="bg-emerald-500 h-full" style="width: {{ $pctDisetujui }}%"></div>
                                    <div class="bg-amber-400 h-full" style="width: {{ $pctMenunggu }}%"></div>
                                    <div class="bg-rose-400 h-full" style="width: {{ $pctDitolak }}%"></div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Keterangan Warna --}}
            <div class="mt-8 flex flex-wrap items-center justify-center gap-6 text-xs text-slate-500">
                <span class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-emerald-500"></span> Disetujui
                </span>
                <span class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-amber-400"></span> Menunggu Verifikasi
                </span>
                <span class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-rose-400"></span> Ditolak
                </span>
            </div>
        @endif

    </div>
</section>

{{-- ======================== D. CTA KEMBALI ======================== --}}
<section class="py-12 bg-slate-50 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <a href="{{ url('/') }}"
           class="inline-flex items-center gap-2 bg-navy-900 hover:bg-navy-800 text-white font-semibold text-sm px-6 py-3 rounded-xl shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Beranda
        </a>
    </div>
</section>

{{-- ======================== E. FOOTER ======================== --}}
<footer class="bg-navy-950 text-slate-400 py-10 border-t border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-6">

            {{-- Logo & Deskripsi Singkat --}}
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-lg bg-navy-800 text-sky-400 flex items-center justify-center font-bold text-xs shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-white tracking-tight">SertiKom</p>
                    <p class="text-xs text-slate-400">Platform Pencatatan dan Verifikasi Sertifikat Mahasiswa dan Dosen</p>
                </div>
            </div>

            {{-- Identitas Kampus & Copyright --}}
            <div class="text-center sm:text-right space-y-1">
                <p class="text-xs font-semibold text-slate-300">UIN Siber Syekh Nurjati Cirebon</p>
                <p class="text-[11px] text-slate-500">&copy; {{ date('Y') }} SertiKom. Hak cipta dilindungi.</p>
            </div>

        </div>
    </div>
</footer>

</body>
</html>

