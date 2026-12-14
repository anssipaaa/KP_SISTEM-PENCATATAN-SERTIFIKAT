<section class="space-y-4">
    <header class="pb-4 border-b border-slate-100">
        <h2 class="text-lg font-bold text-rose-700 flex items-center gap-2">
            <span>Zona Bahaya: Hapus Akun</span>
        </h2>
        <p class="mt-0.5 text-xs text-slate-500">
            Setelah akun Anda dihapus, seluruh data profil dan sertifikat yang Anda miliki akan dihapus secara permanen. Pastikan Anda telah mengunduh berkas yang diperlukan sebelum melanjutkan.
        </p>
    </header>

    <div>
        <button type="button"
                x-data=""
                x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                class="inline-flex items-center gap-2 px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 font-semibold text-xs rounded-xl border border-rose-200 transition cursor-pointer">
            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
            </svg>
            <span>Hapus Akun Saya</span>
        </button>
    </div>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-base font-bold text-slate-900">
                Apakah Anda yakin ingin menghapus akun Anda?
            </h2>

            <p class="mt-2 text-xs text-slate-500 leading-relaxed">
                Tindakan ini tidak dapat dibatalkan. Masukkan kata sandi akun Anda untuk mengonfirmasi bahwa Anda benar-benar ingin menghapus akun ini secara permanen.
            </p>

            <div class="mt-5">
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">
                    Kata Sandi Konfirmasi
                </label>
                <input id="password"
                       name="password"
                       type="password"
                       placeholder="Masukkan kata sandi Anda"
                       class="w-full text-xs sm:text-sm rounded-xl border-slate-200 focus:border-rose-500 focus:ring-rose-500 transition shadow-2xs">
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button"
                        x-on:click="$dispatch('close')"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition cursor-pointer">
                    Batal
                </button>

                <button type="submit"
                        class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl transition cursor-pointer">
                    Hapus Akun Permanen
                </button>
            </div>
        </form>
    </x-modal>
</section>
