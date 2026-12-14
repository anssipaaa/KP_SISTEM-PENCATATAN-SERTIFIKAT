<nav x-data="{ open: false }" class="bg-white border-b border-slate-200/80 shadow-xs sticky top-0 z-40">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo & Brand -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 group">
                        <x-application-logo class="block h-9 w-9 shadow-xs rounded-xl group-hover:scale-105 transition-transform" />
                        <div class="flex flex-col">
                            <span class="font-extrabold text-lg tracking-tight text-[#0a192f] leading-tight">
                                Serti<span class="text-sky-600">Kom</span>
                            </span>
                            <span class="hidden md:block text-[10px] text-slate-400 font-medium -mt-0.5">
                                UIN Siber Syekh Nurjati Cirebon
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-8 sm:flex items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard') || request()->routeIs('admin.dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if(in_array(Auth::user()->role, ['admin', 'super_admin']))
                        <x-nav-link :href="route('admin.sertifikat.index')" :active="request()->routeIs('admin.sertifikat.*')">
                            {{ __('Verifikasi Sertifikat') }}
                            @php
                                $badgeQuery = \App\Models\Sertifikat::where('status_verifikasi', 'menunggu');
                                if (Auth::user()->role === 'admin' && Auth::user()->fakultas) {
                                    $badgeQuery->whereHas('user', fn($q) => $q->where('fakultas', Auth::user()->fakultas));
                                }
                                $pendingCount = $badgeQuery->count();
                            @endphp
                            @if($pendingCount > 0)
                                <span class="ms-2 px-2 py-0.5 text-[11px] font-bold rounded-full bg-amber-100 text-amber-800 border border-amber-200/60 tabular-nums">
                                    {{ $pendingCount }}
                                </span>
                            @endif
                        </x-nav-link>

                        @if(Auth::user()->role === 'super_admin')
                            <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                                {{ __('Kelola Pengguna') }}
                            </x-nav-link>
                        @endif
                    @else
                        <x-nav-link :href="route('sertifikat.index')" :active="request()->routeIs('sertifikat.index') || request()->routeIs('sertifikat.show')">
                            {{ __('Sertifikat Saya') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <!-- User Role Badge -->
                <div class="me-3">
                    @if(Auth::user()->role === 'super_admin')
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-purple-50 text-purple-700 border border-purple-200/80 inline-flex items-center gap-1.5 shadow-2xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                            👑 Super Admin
                        </span>
                    @elseif(Auth::user()->role === 'admin')
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-sky-50 text-sky-800 border border-sky-200/80 inline-flex items-center gap-1.5 shadow-2xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-sky-500"></span>
                            🛡️ Admin {{ Auth::user()->fakultas ? '· ' . Auth::user()->fakultas : '' }}
                        </span>
                    @elseif(Auth::user()->role === 'dosen')
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-teal-50 text-teal-800 border border-teal-200/80 inline-flex items-center gap-1.5 shadow-2xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-teal-500"></span>
                            👨‍🏫 Dosen {{ Auth::user()->fakultas ? '· ' . Auth::user()->fakultas : '' }}
                        </span>
                    @else
                        <span class="px-2.5 py-1 text-xs font-semibold rounded-lg bg-emerald-50 text-emerald-800 border border-emerald-200/80 inline-flex items-center gap-1.5 shadow-2xs">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            🎓 Mahasiswa {{ Auth::user()->fakultas ? '· ' . Auth::user()->fakultas : '' }}
                        </span>
                    @endif
                </div>

                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-3 py-1.5 border border-slate-200 text-sm font-medium rounded-xl text-slate-700 bg-white hover:bg-slate-50 hover:text-slate-900 focus:outline-none transition shadow-2xs cursor-pointer">
                            @if(Auth::user()->foto_url)
                                <img src="{{ Auth::user()->foto_url }}" alt="{{ Auth::user()->name }}" class="w-7 h-7 rounded-lg object-cover border border-slate-200 shrink-0">
                            @else
                                <div class="w-7 h-7 rounded-lg bg-[#0a192f] text-sky-400 font-bold text-xs flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                            @endif
                            <span class="font-semibold text-slate-800 max-w-[140px] truncate text-left">{{ Auth::user()->name }}</span>

                            <svg class="h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-2.5 border-b border-slate-100 bg-slate-50/50">
                            <p class="text-[11px] text-slate-400">Masuk sebagai:</p>
                            <p class="text-xs font-semibold text-slate-800 truncate">{{ Auth::user()->email }}</p>
                            <p class="text-[11px] text-sky-600 font-medium capitalize mt-0.5">{{ str_replace('_', ' ', Auth::user()->role) }}</p>
                        </div>

                        @if(in_array(Auth::user()->role, ['admin', 'super_admin']))
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profil Saya') }}
                            </x-dropdown-link>
                        @endif

                        <x-dropdown-link :href="url('/')" target="_blank">
                            {{ __('Lihat Beranda Publik') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <div class="border-t border-slate-100">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();"
                                        class="text-rose-600 hover:text-rose-700 hover:bg-rose-50/50">
                                    {{ __('Keluar (Log Out)') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-xl text-slate-500 hover:text-slate-700 hover:bg-slate-100 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-slate-200">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard') || request()->routeIs('admin.dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if(in_array(Auth::user()->role, ['admin', 'super_admin']))
                <x-responsive-nav-link :href="route('admin.sertifikat.index')" :active="request()->routeIs('admin.sertifikat.*')">
                    {{ __('Verifikasi Sertifikat') }}
                </x-responsive-nav-link>

                @if(Auth::user()->role === 'super_admin')
                    <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                        {{ __('Kelola Pengguna') }}
                    </x-responsive-nav-link>
                @endif
            @else
                <x-responsive-nav-link :href="route('sertifikat.index')" :active="request()->routeIs('sertifikat.index')">
                    {{ __('Sertifikat Saya') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-3 border-t border-slate-200 bg-slate-50/50">
            <div class="px-4 flex items-center gap-3">
                @if(Auth::user()->foto_url)
                    <img src="{{ Auth::user()->foto_url }}" alt="{{ Auth::user()->name }}" class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0">
                @else
                    <div class="w-10 h-10 rounded-xl bg-[#0a192f] text-sky-400 font-bold text-sm flex items-center justify-center shrink-0">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                @endif
                <div>
                    <div class="font-bold text-sm text-slate-800">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-slate-500">{{ Auth::user()->email }}</div>
                    <div class="mt-1 flex items-center gap-2">
                        <span class="text-[10px] px-2 py-0.5 rounded-md bg-white border border-slate-200 font-semibold text-slate-700 shadow-2xs">
                            {{ strtoupper(str_replace('_', ' ', Auth::user()->role)) }} {{ Auth::user()->fakultas ? '· ' . Auth::user()->fakultas : '' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="mt-3 space-y-1">
                @if(in_array(Auth::user()->role, ['admin', 'super_admin']))
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Profil Saya') }}
                    </x-responsive-nav-link>
                @endif

                <x-responsive-nav-link :href="url('/')" target="_blank">
                    {{ __('Lihat Beranda Publik') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                            class="text-rose-600 font-semibold">
                        {{ __('Keluar (Log Out)') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
