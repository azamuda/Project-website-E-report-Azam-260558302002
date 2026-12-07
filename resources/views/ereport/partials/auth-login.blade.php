<section x-cloak x-show="currentPage === 'login'" class="py-12 sm:py-16 flex justify-center items-center px-4">
    <div class="bg-white p-7 sm:p-10 rounded-3xl border border-slate-200 shadow-2xl w-full max-w-md relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-brand-500/10 rounded-bl-full pointer-events-none"></div>

        <div class="text-center mb-7">
            <div class="inline-flex p-3 bg-brand-50 text-brand-600 rounded-2xl mb-3 shadow-sm border border-brand-100">
                <i data-lucide="lock" class="w-6 h-6"></i>
            </div>
            <h1 class="text-2xl font-black text-slate-900">Selamat Datang</h1>
            <p class="text-xs text-slate-400 mt-1">Masuk untuk mengelola &amp; memantau pengaduan</p>
        </div>

        <div x-show="formError" class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700" x-text="formError"></div>

        <form @submit.prevent="login()" class="space-y-4">
            <div>
                <label class="form-label" for="login-identifier">Email atau NIK (16 Digit)</label>
                <input id="login-identifier"
                       type="text"
                       x-model="loginForm.identifier"
                       required
                       class="form-input"
                       placeholder="budi@warga.id atau 3201982736450001">
            </div>

            <div>
                <label class="form-label" for="login-password">Kata Sandi</label>
                <div class="relative">
                    <input id="login-password"
                           :type="showPasswordLogin ? 'text' : 'password'"
                           x-model="loginForm.password"
                           required
                           class="form-input pr-11"
                           placeholder="Masukkan kata sandi">
                    <button type="button"
                            @click="showPasswordLogin = !showPasswordLogin"
                            class="absolute right-3 top-2.5 p-1 text-slate-400 hover:text-slate-600"
                            aria-label="Tampilkan atau sembunyikan kata sandi">
                        <span x-show="!showPasswordLogin"><i data-lucide="eye" class="w-4 h-4"></i></span>
                        <span x-show="showPasswordLogin" x-cloak><i data-lucide="eye-off" class="w-4 h-4"></i></span>
                    </button>
                </div>
            </div>

            <button type="submit"
                    :disabled="isSubmitting"
                    class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-extrabold py-3.5 rounded-xl shadow-lg shadow-emerald-600/20 transition text-xs uppercase tracking-wider disabled:opacity-60 flex items-center justify-center gap-2">
                <span x-text="isSubmitting ? 'Memproses...' : 'Masuk ke Dashboard'"></span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </form>

        <!-- Demo Credentials Hint & 1-Click Demo -->
        <div class="mt-6 pt-5 border-t border-slate-100 space-y-3">
            <div class="rounded-2xl bg-slate-50 border border-slate-200/70 p-3 text-[11px] text-slate-600 space-y-1">
                <p class="font-extrabold text-slate-700">Akun Demo Terdaftar:</p>
                <p>Warga: <code class="font-mono text-emerald-700">budi@warga.id</code> • Sandi: <code class="font-mono">Password123!</code></p>
                <p>Admin: <code class="font-mono text-emerald-700">admin@gmail.com</code> • Sandi: <code class="font-mono">Password123!</code></p>
            </div>
            <p class="text-[10px] font-black uppercase tracking-wider text-slate-400 text-center">Simulasi Cepat (1-Klik Demo)</p>
            <div class="grid grid-cols-2 gap-2.5">
                <button type="button" @click="setRole('warga')" :disabled="isSubmitting" class="py-2.5 px-3 rounded-xl border border-emerald-200 bg-emerald-50/70 text-emerald-800 text-xs font-bold hover:bg-emerald-100 transition flex items-center justify-center gap-1.5">
                    <i data-lucide="users" class="w-3.5 h-3.5"></i> Demo Warga
                </button>
                <button type="button" @click="setRole('admin')" :disabled="isSubmitting" class="py-2.5 px-3 rounded-xl bg-[#0b2118] text-emerald-300 text-xs font-bold hover:bg-[#153a2c] transition flex items-center justify-center gap-1.5">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Demo Admin
                </button>
            </div>
        </div>

        <div class="mt-6 text-center text-xs text-slate-400 border-t border-slate-100 pt-5">
            Belum memiliki akun resmi?
            <button type="button" @click="navigate('register')" class="text-brand-600 font-extrabold hover:underline">Registrasi Warga Baru</button>
        </div>
    </div>
</section>
