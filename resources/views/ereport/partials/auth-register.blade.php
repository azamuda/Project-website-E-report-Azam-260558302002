<section x-cloak x-show="currentPage === 'register'" class="py-12 max-w-2xl mx-auto px-4">
    <div class="bg-white p-6 sm:p-10 rounded-3xl border border-slate-200 shadow-2xl">
        <div class="text-center mb-8">
            <div class="inline-flex p-3 bg-brand-50 text-brand-600 rounded-2xl mb-3">
                <i data-lucide="user-plus" class="w-6 h-6"></i>
            </div>
            <h1 class="text-2xl font-black text-slate-900">Registrasi Warga Baru</h1>
            <p class="text-xs text-slate-400 mt-1">Lengkapi data identitas untuk membuat akun E-Report.</p>
        </div>

        <div x-show="formError" class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700" x-text="formError"></div>

        <form @submit.prevent="registerCitizen()" class="grid sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label class="form-label" for="reg-nik">NIK (16 digit)</label>
                <input id="reg-nik" type="text" inputmode="numeric" maxlength="16" x-model="registration.nik" required pattern="[0-9]{16}" class="form-input" placeholder="3201xxxxxxxxxxxx">
                <p class="text-[10px] text-rose-600 font-semibold mt-1" x-show="registration.nik.length > 0 && !/^\d{16}$/.test(registration.nik)">NIK harus terdiri dari tepat 16 digit angka.</p>
            </div>
            <div class="sm:col-span-2">
                <label class="form-label" for="reg-nama">Nama Lengkap</label>
                <input id="reg-nama" type="text" x-model="registration.nama" required minlength="3" class="form-input" placeholder="Nama sesuai KTP">
            </div>
            <div>
                <label class="form-label" for="reg-email">Email</label>
                <input id="reg-email" type="email" x-model="registration.email" required class="form-input" placeholder="nama@email.com">
            </div>
            <div>
                <label class="form-label" for="reg-phone">Nomor WhatsApp / HP</label>
                <input id="reg-phone" type="tel" x-model="registration.phone" required minlength="8" class="form-input" placeholder="08xxxxxxxxxx">
            </div>
            <div>
                <label class="form-label" for="reg-password">Kata Sandi</label>
                <div class="relative">
                    <input id="reg-password" :type="showPasswordRegister ? 'text' : 'password'" x-model="registration.password" required minlength="8" class="form-input pr-11" placeholder="Minimal 8 karakter">
                    <button type="button" @click="showPasswordRegister = !showPasswordRegister" class="absolute right-3 top-2.5 p-1 text-slate-400 hover:text-slate-600" aria-label="Tampilkan sandi">
                        <span x-show="!showPasswordRegister"><i data-lucide="eye" class="w-4 h-4"></i></span>
                        <span x-show="showPasswordRegister" x-cloak><i data-lucide="eye-off" class="w-4 h-4"></i></span>
                    </button>
                </div>
            </div>
            <div>
                <label class="form-label" for="reg-password-confirm">Konfirmasi Kata Sandi</label>
                <input id="reg-password-confirm" :type="showPasswordRegister ? 'text' : 'password'" x-model="registration.passwordConfirmation" required minlength="8" class="form-input" placeholder="Ulangi kata sandi">
            </div>
            <div>
                <label class="form-label" for="reg-kelurahan">Kelurahan</label>
                <select id="reg-kelurahan" x-model="registration.kelurahan" required class="form-input">
                    <option value="">Pilih Kelurahan</option>
                    <option value="Sukamaju">Sukamaju</option>
                    <option value="Sukaraja">Sukaraja</option>
                    <option value="Cempaka">Cempaka</option>
                </select>
            </div>
            <div>
                <label class="form-label" for="reg-rtrw">RT / RW</label>
                <input id="reg-rtrw" type="text" x-model="registration.rtRw" required class="form-input" placeholder="RT 03 / RW 04">
            </div>
            <button type="submit" :disabled="isSubmitting" class="sm:col-span-2 bg-brand-600 hover:bg-brand-700 text-white py-3.5 rounded-xl text-xs font-extrabold shadow-lg transition disabled:opacity-60">
                <span x-text="isSubmitting ? 'Mendaftarkan Akun...' : 'Daftar Sekarang'"></span>
            </button>
        </form>

        <p class="text-center text-xs text-slate-400 mt-6">
            Sudah punya akun?
            <button type="button" @click="navigate('login')" class="text-brand-600 font-bold hover:underline">Masuk</button>
        </p>
    </div>
</section>
