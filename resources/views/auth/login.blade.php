<x-guest-layout>
    {{-- Card Container --}}
    <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/60 border border-slate-100 overflow-hidden"
         x-data="{ showPass: false, loading: false }">

        {{-- Top Accent Bar --}}
        <div class="h-1.5 w-full bg-gradient-to-r from-[#0a192f] via-blue-700 to-sky-500"></div>

        <div class="p-6 sm:p-8">
            {{-- Header & Branding --}}
            <div class="text-center mb-6">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 group mb-4">
                    <x-application-logo class="w-12 h-12 rounded-xl group-hover:scale-105 transition-transform" />
                    <div class="text-left">
                        <span class="block font-extrabold text-xl tracking-tight text-[#0a192f]">
                            Serti<span class="text-sky-600">Kom</span>
                        </span>
                        <span class="block text-[11px] font-medium text-slate-400 -mt-0.5">
                            UIN Siber Syekh Nurjati Cirebon
                        </span>
                    </div>
                </a>

                <h1 class="text-2xl font-bold text-slate-800 tracking-tight">
                    Masuk ke SertiKom
                </h1>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed max-w-sm mx-auto">
                    Gunakan akun portal kampus (NIM bagi Mahasiswa atau NIP/Username bagi Dosen & Admin).
                </p>
            </div>

            {{-- Session Status / Flash Message --}}
            @if (session('status'))
                <div class="mb-5 p-3.5 bg-sky-50 border border-sky-200 text-sky-800 text-xs rounded-xl flex items-center gap-2">
                    <svg class="w-4 h-4 text-sky-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            {{-- Alert Error Umum jika login gagal --}}
            @if ($errors->any())
                <div class="mb-5 p-3.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="space-y-0.5">
                        <p class="font-semibold text-rose-800">Gagal masuk ke sistem</p>
                        <p>{{ $errors->first() }}</p>
                    </div>
                </div>
            @endif

            {{-- Login Form --}}
            <form method="POST" action="{{ route('login') }}" @submit="loading = true" class="space-y-4">
                @csrf

                {{-- NIM / Username Input --}}
                <div>
                    <label for="username" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        NIM / Username Akun Kampus
                    </label>
                    <div class="relative rounded-xl shadow-xs">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input id="username"
                               type="text"
                               name="username"
                               value="{{ old('username') }}"
                               required
                               autofocus
                               autocomplete="username"
                               placeholder="Masukkan NIM atau Username"
                               class="w-full pl-10 pr-4 py-2.5 text-sm bg-slate-50/50 border {{ $errors->has('username') ? 'border-rose-400 focus:ring-rose-400' : 'border-slate-200 focus:border-blue-600 focus:ring-blue-600' }} rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-opacity-20 transition" />
                    </div>
                    @error('username')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password Input with Toggle --}}
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Kata Sandi
                    </label>
                    <div class="relative rounded-xl shadow-xs">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input id="password"
                               :type="showPass ? 'text' : 'password'"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full pl-10 pr-11 py-2.5 text-sm bg-slate-50/50 border {{ $errors->has('password') ? 'border-rose-400 focus:ring-rose-400' : 'border-slate-200 focus:border-blue-600 focus:ring-blue-600' }} rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-opacity-20 transition" />
                        <button type="button"
                                @click="showPass = !showPass"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none transition"
                                tabindex="-1"
                                aria-label="Tampilkan atau sembunyikan password">
                            {{-- Icon Show --}}
                            <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            {{-- Icon Hide --}}
                            <svg x-show="showPass" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Captcha / Keamanan --}}
                <div x-data="{
                    question: '{{ $captchaQuestion ?? '1 + 1' }}',
                    loadingCaptcha: false,
                    refreshCaptcha() {
                        this.loadingCaptcha = true;
                        fetch('{{ route('captcha.refresh') }}')
                            .then(res => res.json())
                            .then(data => {
                                this.question = data.question;
                                this.loadingCaptcha = false;
                            })
                            .catch(() => { this.loadingCaptcha = false; });
                    }
                }" class="pt-1">
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="captcha" class="block text-xs font-semibold text-slate-700">
                            Verifikasi Keamanan
                        </label>
                        <button type="button"
                                @click="refreshCaptcha()"
                                :disabled="loadingCaptcha"
                                class="text-[11px] text-sky-600 hover:text-sky-700 font-medium inline-flex items-center gap-1 transition cursor-pointer disabled:opacity-50"
                                title="Ganti soal captcha">
                            <svg class="w-3.5 h-3.5" :class="{ 'animate-spin': loadingCaptcha }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span>Ganti Soal</span>
                        </button>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <div class="flex-1 px-3.5 py-2.5 bg-slate-100 border border-slate-200 rounded-xl text-center select-none font-mono font-bold text-slate-800 text-sm tracking-wider shadow-2xs">
                            <span x-text="question + ' = ?'"></span>
                        </div>
                        <div class="flex-1 relative rounded-xl shadow-xs">
                            <input id="captcha"
                                   type="number"
                                   name="captcha"
                                   required
                                   autocomplete="off"
                                   placeholder="Jawaban"
                                   class="w-full px-3.5 py-2.5 text-sm bg-slate-50/50 border {{ $errors->has('captcha') ? 'border-rose-400 focus:ring-rose-400' : 'border-slate-200 focus:border-blue-600 focus:ring-blue-600' }} rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-opacity-20 transition text-center font-semibold" />
                        </div>
                    </div>
                    @error('captcha')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me & Info --}}
                <div class="flex items-center justify-between pt-1">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer select-none">
                        <input id="remember_me"
                               type="checkbox"
                               name="remember"
                               class="w-4 h-4 rounded border-slate-300 text-blue-600 shadow-xs focus:ring-blue-500 transition">
                        <span class="ms-2 text-xs font-medium text-slate-600">Ingat sesi saya</span>
                    </label>
                </div>

                {{-- Submit Button --}}
                <div class="pt-2">
                    <button type="submit"
                            :disabled="loading"
                            class="w-full py-2.5 px-4 bg-[#0a192f] hover:bg-[#0f284e] active:bg-[#06101e] text-white font-semibold text-sm rounded-xl shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-2 group cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed">
                        <span x-show="!loading" class="flex items-center gap-2">
                            <span>Masuk ke Akun</span>
                            <svg class="w-4 h-4 text-sky-400 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </span>
                        <span x-show="loading" class="flex items-center gap-2" style="display: none;">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Memproses...</span>
                        </span>
                    </button>
                </div>
            </form>

            {{-- Divider --}}
            <div class="mt-6 pt-6 border-t border-slate-100 text-center">
                <a href="{{ url('/') }}"
                   class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 hover:text-blue-600 transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    <span>Kembali ke Beranda SertiKom</span>
                </a>
            </div>
        </div>
    </div>
</x-guest-layout>
