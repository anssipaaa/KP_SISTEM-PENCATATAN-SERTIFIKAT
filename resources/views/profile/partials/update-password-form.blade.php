<section>
    <header class="pb-4 border-b border-slate-100">
        <h2 class="text-lg font-bold text-slate-800">
            Perbarui Kata Sandi
        </h2>
        <p class="mt-0.5 text-xs text-slate-500">
            Pastikan akun Anda menggunakan kata sandi yang kuat dan aman untuk melindungi data sertifikat Anda.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-4 max-w-xl">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                Kata Sandi Saat Ini <span class="text-rose-500">*</span>
            </label>
            <input id="update_password_current_password"
                   name="current_password"
                   type="password"
                   autocomplete="current-password"
                   placeholder="••••••••"
                   class="w-full text-xs sm:text-sm rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 transition shadow-2xs">
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1.5" />
        </div>

        <div>
            <label for="update_password_password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                Kata Sandi Baru <span class="text-rose-500">*</span>
            </label>
            <input id="update_password_password"
                   name="password"
                   type="password"
                   autocomplete="new-password"
                   placeholder="Minimal 8 karakter"
                   class="w-full text-xs sm:text-sm rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 transition shadow-2xs">
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1.5" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">
                Konfirmasi Kata Sandi Baru <span class="text-rose-500">*</span>
            </label>
            <input id="update_password_password_confirmation"
                   name="password_confirmation"
                   type="password"
                   autocomplete="new-password"
                   placeholder="Ulangi kata sandi baru"
                   class="w-full text-xs sm:text-sm rounded-xl border-slate-200 focus:border-blue-600 focus:ring-blue-600 transition shadow-2xs">
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="flex items-center gap-4 pt-2">
            <button type="submit"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0a192f] hover:bg-[#0f284e] text-white font-semibold text-xs sm:text-sm rounded-xl shadow-md hover:shadow-lg transition-all cursor-pointer">
                <svg class="w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <span>Perbarui Kata Sandi</span>
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-xs font-semibold text-emerald-600 flex items-center gap-1.5"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Kata sandi berhasil diperbarui!</span>
                </p>
            @endif
        </div>
    </form>
</section>
