<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="SertiKom — Platform Pencatatan dan Verifikasi Sertifikat Mahasiswa dan Dosen UIN Siber Syekh Nurjati Cirebon.">
    <title>{{ config('app.name', 'SertiKom') }} — Pencatatan & Verifikasi Sertifikat</title>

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

        /* Background Hero Navy Gradient */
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

        /* Card Hover Effects */
        .card-hover {
            transition: all .25s ease;
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 32px -8px rgba(15, 40, 78, 0.12);
            border-color: #93c5fd;
        }

        /* Active Navigation Link */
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
            <a href="#hero" class="flex items-center gap-3 group">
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
                <a href="#hero" class="nav-link text-sm font-semibold text-slate-600 hover:text-navy-900 transition py-1">Beranda</a>
                <a href="#tentang" class="nav-link text-sm font-semibold text-slate-600 hover:text-navy-900 transition py-1">Tentang Sistem</a>
                <a href="{{ route('statistik.fakultas') }}" class="nav-link text-sm font-semibold text-slate-600 hover:text-navy-900 transition py-1">Statistik Fakultas</a>
                <a href="#alur" class="nav-link text-sm font-semibold text-slate-600 hover:text-navy-900 transition py-1">Alur Verifikasi</a>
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
        <a href="#hero" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50">Beranda</a>
        <a href="#tentang" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50">Tentang Sistem</a>
        <a href="{{ route('statistik.fakultas') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50">Statistik Fakultas</a>
        <a href="#alur" @click="mobileMenuOpen = false" class="block px-3 py-2 rounded-lg text-sm font-semibold text-slate-700 hover:bg-slate-50">Alur Verifikasi</a>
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

{{-- ======================== B. HERO SECTION ======================== --}}
<section id="hero" class="hero-navy-bg pt-28 pb-12 sm:pt-32 sm:pb-16 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

            {{-- Kolom Kiri: Teks & Tombol --}}
            <div class="lg:col-span-7 text-white text-center lg:text-left space-y-6">

                {{-- Badge Kampus --}}
                <div class="inline-flex items-center gap-2 bg-white/10 border border-white/20 backdrop-blur-sm px-3.5 py-1.5 rounded-full text-xs font-semibold text-sky-200 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                    UIN Siber Syekh Nurjati Cirebon
                </div>

                {{-- Teks Utama --}}
                <h1 class="text-3xl sm:text-5xl font-extrabold leading-tight tracking-tight">
                    Kelola Sertifikat Kompetensimu<br class="hidden sm:inline">
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-200 via-sky-300 to-blue-200">
                        dalam Satu Platform
                    </span>
                </h1>

                {{-- Deskripsi --}}
                <p class="text-slate-200/90 text-sm sm:text-base leading-relaxed max-w-xl mx-auto lg:mx-0">
                    SertiKom membantu mahasiswa dan dosen mencatat, menyimpan, serta memantau status verifikasi sertifikat yang dimiliki dengan lebih mudah dan terorganisir.
                </p>

                {{-- Tombol Aksi --}}
                <div class="flex flex-wrap items-center justify-center lg:justify-start gap-4 pt-2">
                    <a href="#tentang"
                       class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white font-semibold text-sm sm:text-base px-6 py-3 rounded-xl border border-white/25 backdrop-blur-sm transition">
                        Pelajari Sistem
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </a>
                </div>

                {{-- Info Pengguna --}}
                <div class="pt-4 flex items-center justify-center lg:justify-start gap-6 text-xs text-slate-300 border-t border-white/10">
                    <span class="flex items-center gap-1.5">
                        <span class="text-sky-300 font-bold">✓</span> Mahasiswa & Dosen
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="text-sky-300 font-bold">✓</span> Verifikasi Admin Fakultas
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="text-sky-300 font-bold">✓</span> Arsip Dokumen Digital
                    </span>
                </div>

            </div>

            {{-- Kolom Kanan: Ilustrasi Kartu Dokumen / Sertifikat Digital Modern --}}
            <div class="lg:col-span-5 flex justify-center">
                <div class="w-full max-w-sm sm:max-w-md relative">

                    {{-- Subtle Glow Accent --}}
                    <div class="absolute -inset-2 bg-gradient-to-r from-sky-400/20 to-blue-500/20 rounded-3xl blur-xl"></div>

                    {{-- Digital Certificate Card Mockup --}}
                    <div class="relative bg-white rounded-2xl shadow-2xl border-2 border-white/80 p-6 sm:p-7 text-slate-800">

                        {{-- Header Sertifikat --}}
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-navy-900 text-sky-400 flex items-center justify-center font-bold text-xs shadow-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-navy-900 uppercase tracking-wider">UIN Siber Syekh Nurjati Cirebon</p>
                                    <p class="text-xs font-semibold text-slate-600">Dokumen Sertifikat Digital</p>
                                </div>
                            </div>
                            <span class="text-[10px] font-mono bg-sky-50 text-sky-700 px-2.5 py-1 rounded-md font-semibold border border-sky-100">
                                TERVERIFIKASI
                            </span>
                        </div>

                        {{-- Isi Sertifikat Mockup --}}
                        <div class="space-y-3.5 mb-5">
                            <div>
                                <p class="text-[11px] font-medium text-slate-400 uppercase tracking-wider">Nama Dokumen</p>
                                <h4 class="text-base font-bold text-navy-900 leading-tight">Sertifikat Pelatihan Kompetensi</h4>
                                <p class="text-xs text-slate-500">Kategori: Pelatihan dan Kompetensi</p>
                            </div>

                            <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100 space-y-2 text-xs">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500">Status Pemeriksaan:</span>
                                    <span class="font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2 py-0.5 rounded text-[11px] flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Disetujui Fakultas
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500">Tipe Pengguna:</span>
                                    <span class="font-medium text-slate-700">Mahasiswa / Dosen</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500">Penyimpanan:</span>
                                    <span class="font-medium text-slate-700">Arsip Digital Terstruktur</span>
                                </div>
                            </div>
                        </div>

                        {{-- Bagian Validasi QR & Keabsahan --}}
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100 text-xs">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-navy-900 text-white flex items-center justify-center p-1">
                                    <svg class="w-6 h-6 text-sky-400" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-slate-700">Validasi Sistem</p>
                                    <p class="text-[9px] text-slate-400">Pencatatan Resmi Kampus</p>
                                </div>
                            </div>

                            <span class="text-[11px] font-semibold text-sky-700 flex items-center gap-1">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                Sah Terverifikasi
                            </span>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        {{-- Statistik Ringkas di Dalam Hero Section (Dark Glassmorphic) --}}
        <div class="mt-10 sm:mt-12 pt-6 sm:pt-7 border-t border-white/10">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 lg:gap-6">

                {{-- Total Sertifikat --}}
                <div class="bg-white/[0.06] hover:bg-white/[0.09] border border-white/10 rounded-2xl p-5 sm:p-6 backdrop-blur-md transition flex items-center gap-4"
                     x-data="{ count: 0, target: {{ (int) ($totalSertifikat ?? 0) }} }"
                     x-init="
                        let step = Math.max(1, Math.ceil(target / 60));
                        let interval = setInterval(() => {
                            count += step;
                            if (count >= target) { count = target; clearInterval(interval); }
                        }, 25);
                     ">
                    <div class="w-12 h-12 rounded-xl bg-sky-500/20 text-sky-300 flex items-center justify-center shrink-0 border border-sky-400/30 shadow-inner">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight" x-text="count.toLocaleString('id-ID')">{{ $totalSertifikat ?? 0 }}</p>
                        <p class="text-xs sm:text-sm font-medium text-slate-300 mt-0.5">Total Sertifikat Tercatat</p>
                    </div>
                </div>

                {{-- Total Pengguna --}}
                <div class="bg-white/[0.06] hover:bg-white/[0.09] border border-white/10 rounded-2xl p-5 sm:p-6 backdrop-blur-md transition flex items-center gap-4"
                     x-data="{ count: 0, target: {{ (int) ($totalPengguna ?? 0) }} }"
                     x-init="
                        let step = Math.max(1, Math.ceil(target / 60));
                        let interval = setInterval(() => {
                            count += step;
                            if (count >= target) { count = target; clearInterval(interval); }
                        }, 25);
                     ">
                    <div class="w-12 h-12 rounded-xl bg-indigo-500/20 text-indigo-300 flex items-center justify-center shrink-0 border border-indigo-400/30 shadow-inner">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight" x-text="count.toLocaleString('id-ID')">{{ $totalPengguna ?? 0 }}</p>
                        <p class="text-xs sm:text-sm font-medium text-slate-300 mt-0.5">Pengguna Terdaftar</p>
                    </div>
                </div>

                {{-- Total Terverifikasi --}}
                <div class="bg-white/[0.06] hover:bg-white/[0.09] border border-white/10 rounded-2xl p-5 sm:p-6 backdrop-blur-md transition flex items-center gap-4"
                     x-data="{ count: 0, target: {{ (int) ($totalTerverifikasi ?? 0) }} }"
                     x-init="
                        let step = Math.max(1, Math.ceil(target / 60));
                        let interval = setInterval(() => {
                            count += step;
                            if (count >= target) { count = target; clearInterval(interval); }
                        }, 25);
                     ">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center shrink-0 border border-emerald-400/30 shadow-inner">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight" x-text="count.toLocaleString('id-ID')">{{ $totalTerverifikasi ?? 0 }}</p>
                        <p class="text-xs sm:text-sm font-medium text-slate-300 mt-0.5">Sertifikat Terverifikasi</p>
                    </div>
                </div>

            </div>
        </div>

    </div>
</section>

{{-- ======================== C. TENTANG SISTEM ======================== --}}
<section id="tentang" class="py-16 sm:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Judul & Deskripsi --}}
        <div class="text-center max-w-3xl mx-auto mb-14">
            <span class="inline-block text-xs font-bold text-sky-700 bg-sky-50 border border-sky-100 px-3 py-1 rounded-full uppercase tracking-wider mb-3">
                Layanan Kampus
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-navy-900 tracking-tight mb-4">
                Tentang SertiKom
            </h2>
            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                SertiKom merupakan sistem berbasis web yang membantu pencatatan dan pengelolaan sertifikat mahasiswa dan dosen. Setiap sertifikat yang diunggah dapat diperiksa oleh admin fakultas sehingga statusnya dapat dipantau melalui sistem.
            </p>
        </div>

        {{-- 3 Manfaat Utama --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            {{-- Manfaat 1 --}}
            <div class="card-hover bg-slate-50/60 rounded-2xl p-7 border border-slate-100 space-y-4">
                <div class="w-12 h-12 rounded-xl bg-navy-900 text-sky-400 flex items-center justify-center shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-navy-900">Pencatatan Terorganisir</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Informasi sertifikat tersimpan dalam sistem secara rapi, memudahkan pencarian kembali saat diperlukan untuk keperluan akademik atau administratif.
                </p>
            </div>

            {{-- Manfaat 2 --}}
            <div class="card-hover bg-slate-50/60 rounded-2xl p-7 border border-slate-100 space-y-4">
                <div class="w-12 h-12 rounded-xl bg-navy-900 text-sky-400 flex items-center justify-center shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-navy-900">Verifikasi Sertifikat</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Setiap sertifikat diperiksa langsung oleh admin fakultas untuk memastikan validitas dan kesesuaian dokumen yang diajukan.
                </p>
            </div>

            {{-- Manfaat 3 --}}
            <div class="card-hover bg-slate-50/60 rounded-2xl p-7 border border-slate-100 space-y-4">
                <div class="w-12 h-12 rounded-xl bg-navy-900 text-sky-400 flex items-center justify-center shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-navy-900">Pemantauan Status</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Pengguna dapat melihat perkembangan verifikasi sertifikat secara berkala apakah sedang menunggu, disetujui, atau ditolak.
                </p>
            </div>

        </div>

    </div>
</section>

{{-- ======================== D. JENIS SERTIFIKAT ======================== --}}
<section id="jenis-sertifikat" class="py-16 sm:py-24 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Judul & Catatan Kategori --}}
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="inline-block text-xs font-bold text-sky-700 bg-sky-100/70 border border-sky-200 px-3 py-1 rounded-full uppercase tracking-wider mb-3">
                Kategori Dokumen
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-navy-900 tracking-tight mb-3">
                Berbagai Jenis Sertifikat
            </h2>
            <p class="text-slate-500 text-xs sm:text-sm">
                Kategori ini merupakan contoh awal dan dapat disesuaikan dengan kebijakan kampus UIN Siber Syekh Nurjati Cirebon.
            </p>
        </div>

        {{-- 4 Card Kategori --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            {{-- 1. Kegiatan Kampus --}}
            <div class="card-hover bg-white rounded-2xl p-6 border border-slate-100 space-y-3.5 shadow-sm">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-navy-900">Kegiatan Kampus</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Sertifikat partisipasi kegiatan kampus seperti PBAK, kepanitiaan agenda universitas, dan kegiatan organisasi mahasiswa.
                </p>
            </div>

            {{-- 2. Seminar dan Workshop --}}
            <div class="card-hover bg-white rounded-2xl p-6 border border-slate-100 space-y-3.5 shadow-sm">
                <div class="w-12 h-12 rounded-xl bg-sky-50 text-sky-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-navy-900">Seminar dan Workshop</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Dokumen keikutsertaan dalam seminar ilmiah, webinar akademik, simposium, dan workshop keahlian baik nasional maupun internasional.
                </p>
            </div>

            {{-- 3. Pelatihan dan Kompetensi --}}
            <div class="card-hover bg-white rounded-2xl p-6 border border-slate-100 space-y-3.5 shadow-sm">
                <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-navy-900">Pelatihan dan Kompetensi</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Sertifikat kursus keahlian terapan, bootcamp keterampilan digital, pelatihan vokasi, serta sertifikasi kompetensi profesi/BNSP.
                </p>
            </div>

            {{-- 4. Prestasi dan Penghargaan --}}
            <div class="card-hover bg-white rounded-2xl p-6 border border-slate-100 space-y-3.5 shadow-sm">
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-navy-900">Prestasi dan Penghargaan</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Sertifikat atau piagam pencapaian atas kemenangan lomba akademik, karya ilmiah, seni, MTQ, maupun kompetisi olahraga.
                </p>
            </div>

        </div>

    </div>
</section>

{{-- ======================== E. ALUR PENGGUNAAN SISTEM ======================== --}}
<section id="alur" class="py-16 sm:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Judul Alur --}}
        <div class="text-center max-w-2xl mx-auto mb-14">
            <span class="inline-block text-xs font-bold text-sky-700 bg-sky-50 border border-sky-100 px-3 py-1 rounded-full uppercase tracking-wider mb-3">
                Proses Kerja
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-navy-900 tracking-tight mb-3">
                Bagaimana SertiKom Bekerja?
            </h2>
            <p class="text-slate-600 text-sm sm:text-base">
                Empat langkah mudah untuk mencatat dan memverifikasi sertifikat dalam platform.
            </p>
        </div>

        {{-- 4 Langkah (Horizontal di Desktop, Vertikal di HP) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

            {{-- Langkah 1 --}}
            <div class="relative flex flex-col items-center text-center p-5 rounded-2xl bg-slate-50/70 border border-slate-100 card-hover">
                <div class="w-14 h-14 rounded-2xl bg-navy-900 text-white flex items-center justify-center font-bold text-lg mb-4 shadow-md">
                    1
                </div>
                <h3 class="text-base font-bold text-navy-900 mb-2">Login</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Mahasiswa atau dosen masuk ke sistem menggunakan akun resmi yang telah terdaftar.
                </p>
            </div>

            {{-- Langkah 2 --}}
            <div class="relative flex flex-col items-center text-center p-5 rounded-2xl bg-slate-50/70 border border-slate-100 card-hover">
                <div class="w-14 h-14 rounded-2xl bg-navy-900 text-white flex items-center justify-center font-bold text-lg mb-4 shadow-md">
                    2
                </div>
                <h3 class="text-base font-bold text-navy-900 mb-2">Unggah Sertifikat</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Pengguna mengisi informasi data sertifikat dan mengunggah dokumen bukti dalam format yang ditentukan.
                </p>
            </div>

            {{-- Langkah 3 --}}
            <div class="relative flex flex-col items-center text-center p-5 rounded-2xl bg-navy-900 text-white border border-navy-800 shadow-lg card-hover">
                <div class="w-14 h-14 rounded-2xl bg-sky-400 text-navy-950 flex items-center justify-center font-bold text-lg mb-4 shadow-md">
                    3
                </div>
                <h3 class="text-base font-bold text-white mb-2">Verifikasi</h3>
                <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">
                    Admin fakultas memeriksa keaslian dan kelayakan sertifikat yang diajukan oleh pengguna.
                </p>
            </div>

            {{-- Langkah 4 --}}
            <div class="relative flex flex-col items-center text-center p-5 rounded-2xl bg-slate-50/70 border border-slate-100 card-hover">
                <div class="w-14 h-14 rounded-2xl bg-navy-900 text-white flex items-center justify-center font-bold text-lg mb-4 shadow-md">
                    4
                </div>
                <h3 class="text-base font-bold text-navy-900 mb-2">Pantau Status</h3>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                    Pengguna melihat hasil verifikasi sertifikat secara berkala melalui akun masing-masing.
                </p>
            </div>

        </div>

    </div>
</section>



{{-- ======================== G. FOOTER ======================== --}}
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
