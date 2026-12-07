<section x-cloak x-show="currentPage === 'warga-profil' || currentPage === 'admin-profil'" class="py-8 max-w-4xl mx-auto px-4">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden">
        <div class="p-6 sm:p-8 bg-[#0b2118] text-white flex items-center gap-4">
            <img x-show="profileAvatarPreview || currentUser.avatar" :src="profileAvatarPreview || currentUser.avatar" alt="Foto profil" class="w-16 h-16 rounded-2xl object-cover border border-white/20">
            <div x-show="!(profileAvatarPreview || currentUser.avatar)" class="w-16 h-16 bg-gradient-to-tr from-emerald-600 to-teal-700 rounded-2xl flex items-center justify-center font-black text-2xl" x-text="currentUser.initial"></div>
            <div>
                <h1 class="text-xl font-black" x-text="currentUser.nama"></h1>
                <p class="text-xs text-emerald-300/80 font-mono" x-text="role === 'admin' ? ((currentUser.rtRw || 'ADM-001') + ' • ' + currentUser.email) : ('NIK: ' + (currentUser.nik || '-'))"></p>
            </div>
        </div>

        <div class="px-6 pt-5 border-b border-slate-100 flex gap-1 overflow-x-auto">
            <button type="button" @click="profileTab = 'personal'" :class="profileTab === 'personal' ? 'border-brand-600 text-brand-700' : 'border-transparent text-slate-400'" class="px-4 py-3 border-b-2 text-xs font-bold whitespace-nowrap">Informasi Pribadi</button>
            <button type="button" @click="profileTab = 'account'" :class="profileTab === 'account' ? 'border-brand-600 text-brand-700' : 'border-transparent text-slate-400'" class="px-4 py-3 border-b-2 text-xs font-bold whitespace-nowrap">Keamanan &amp; Sandi</button>
            <button type="button" x-show="role === 'warga'" @click="profileTab = 'history'" :class="profileTab === 'history' ? 'border-brand-600 text-brand-700' : 'border-transparent text-slate-400'" class="px-4 py-3 border-b-2 text-xs font-bold whitespace-nowrap">Riwayat Pengaduan Saya</button>
        </div>

        <div class="p-6 sm:p-8">
            <div x-show="formError" class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700" x-text="formError"></div>

            <!-- Tab 1: Personal Info -->
            <div x-show="profileTab === 'personal'" class="space-y-6">
                <!-- Warga Stats -->
                <div x-show="role === 'warga'" class="grid sm:grid-cols-3 gap-4">
                    <div class="bg-brand-50 p-4 rounded-2xl">
                        <div class="text-2xl font-black text-brand-700" x-text="myReports.length"></div>
                        <div class="text-[10px] font-bold text-brand-600 uppercase mt-1">Pengaduan Diajukan</div>
                    </div>
                    <div class="bg-emerald-50 p-4 rounded-2xl">
                        <div class="text-2xl font-black text-emerald-700" x-text="myReports.filter(r => r.status === 'Selesai').length"></div>
                        <div class="text-[10px] font-bold text-emerald-600 uppercase mt-1">Laporan Selesai</div>
                    </div>
                    <div class="bg-red-50 p-4 rounded-2xl">
                        <div class="text-2xl font-black text-red-700" x-text="myReports.filter(r => r.status === 'Ditolak').length"></div>
                        <div class="text-[10px] font-bold text-red-600 uppercase mt-1">Laporan Ditolak</div>
                    </div>
                </div>

                <!-- Admin Operational Summary -->
                <div x-show="role === 'admin'" class="grid sm:grid-cols-3 gap-4">
                    <div class="bg-brand-50 p-4 rounded-2xl">
                        <div class="text-2xl font-black text-brand-700" x-text="reports.length"></div>
                        <div class="text-[10px] font-bold text-brand-600 uppercase mt-1">Total Laporan Dikelola</div>
                    </div>
                    <div class="bg-emerald-50 p-4 rounded-2xl">
                        <div class="text-2xl font-black text-emerald-700" x-text="officers.filter(o => o.status === 'Aktif').length"></div>
                        <div class="text-[10px] font-bold text-emerald-600 uppercase mt-1">Petugas Lapangan Aktif</div>
                    </div>
                    <div class="bg-teal-50 p-4 rounded-2xl">
                        <div class="text-2xl font-black text-teal-700" x-text="completionRate + '%'"></div>
                        <div class="text-[10px] font-bold text-teal-600 uppercase mt-1">Tingkat Penyelesaian</div>
                    </div>
                </div>

                <form @submit.prevent="saveProfile()" class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label" for="prof-nama">Nama Lengkap</label>
                        <input id="prof-nama" x-model="profileForm.nama" required minlength="3" class="form-input">
                    </div>
                    <div>
                        <label class="form-label" for="prof-phone">Nomor WhatsApp</label>
                        <input id="prof-phone" x-model="profileForm.phone" required minlength="8" class="form-input">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label" for="prof-domisili">Alamat Domisili / Unit Kerja</label>
                        <input id="prof-domisili" x-model="profileForm.domisili" required class="form-input">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="form-label">Pasfoto Profil (Maks 2MB)</label>
                        <input type="file" x-ref="profileAvatarInput" accept="image/jpeg,image/png,image/webp" @change="handleProfilePhoto($event)" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-brand-50 file:text-brand-700">
                    </div>
                    <button type="submit" :disabled="isSubmitting" class="sm:col-span-2 bg-brand-600 hover:bg-brand-700 text-white py-3 rounded-xl text-xs font-bold disabled:opacity-60">
                        <span x-text="isSubmitting ? 'Menyimpan...' : 'Simpan Profil'"></span>
                    </button>
                </form>
            </div>

            <!-- Tab 2: Account & Password -->
            <div x-show="profileTab === 'account'" class="max-w-xl">
                <h2 class="text-base font-black text-slate-900 mb-4">Ubah Kata Sandi</h2>
                <form @submit.prevent="changePassword()" class="space-y-4">
                    <div>
                        <label class="form-label" for="pwd-current">Kata Sandi Lama</label>
                        <input id="pwd-current" type="password" x-model="passwordForm.currentPassword" required class="form-input">
                    </div>
                    <div>
                        <label class="form-label" for="pwd-new">Kata Sandi Baru</label>
                        <input id="pwd-new" type="password" x-model="passwordForm.newPassword" required minlength="8" class="form-input">
                    </div>
                    <div>
                        <label class="form-label" for="pwd-confirm">Konfirmasi Kata Sandi Baru</label>
                        <input id="pwd-confirm" type="password" x-model="passwordForm.confirmPassword" required minlength="8" class="form-input">
                    </div>
                    <button type="submit" :disabled="isSubmitting" class="w-full bg-slate-900 hover:bg-slate-800 text-white py-3 rounded-xl text-xs font-bold disabled:opacity-60">
                        <span x-text="isSubmitting ? 'Memperbarui...' : 'Perbarui Kata Sandi'"></span>
                    </button>
                </form>
                <button type="button" @click="logout()" class="mt-8 w-full bg-red-50 text-red-600 hover:bg-red-100 py-3 rounded-xl text-xs font-extrabold transition">Keluar dari Sesi Akun</button>
            </div>

            <!-- Tab 3: Warga History -->
            <div x-show="profileTab === 'history' && role === 'warga'" class="space-y-3">
                <template x-for="item in myReports" :key="'prof-hist-' + item.id">
                    <button type="button" @click="viewDetail(item)" class="w-full text-left bg-slate-50 hover:bg-emerald-50/40 border border-slate-200 rounded-2xl p-4 flex justify-between items-center gap-4 transition">
                        <div>
                            <span class="font-mono text-[10px] text-brand-600 font-bold" x-text="item.id"></span>
                            <h3 class="text-sm font-bold text-slate-900 mt-1" x-text="item.judul"></h3>
                        </div>
                        <span class="text-[10px] font-bold px-3 py-1 rounded-full shrink-0" :class="getStatusBadgeClass(item.status)" x-text="item.status"></span>
                    </button>
                </template>
                <p x-show="myReports.length === 0" class="text-center py-8 text-xs text-slate-400">Belum ada riwayat pengaduan.</p>
            </div>
        </div>
    </div>
</section>
