<section x-cloak x-show="currentPage === 'warga-buat'" class="py-8 max-w-3xl mx-auto px-4">
    <div class="bg-white p-6 sm:p-10 rounded-3xl border border-slate-200 shadow-xl">
        <div class="flex items-center space-x-3 mb-6 pb-4 border-b border-slate-100">
            <button type="button" @click="cancelReportForm()" class="p-2 rounded-xl hover:bg-slate-100 text-slate-500 transition" aria-label="Kembali">
                <i data-lucide="arrow-left" class="w-5 h-5"></i>
            </button>
            <div>
                <h1 class="text-xl font-black text-slate-900" x-text="editingReportDbId ? 'Edit Pengaduan (' + editingReportCode + ')' : 'Formulir Pengaduan Warga'"></h1>
                <p class="text-xs text-slate-400">Lengkapi klasifikasi insiden, tagging lokasi, dan bukti media visual.</p>
            </div>
        </div>

        <div x-show="formError" class="mb-5 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700" x-text="formError"></div>

        <form @submit.prevent="submitReport()" class="space-y-5">
            <div>
                <label class="form-label" for="report-judul">Judul Pengaduan</label>
                <input id="report-judul" type="text" x-model="newReport.judul" required minlength="5" maxlength="180" class="form-input" placeholder="Contoh: Lampu Penerangan Jalan Padam di RT 02">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="form-label" for="report-kategori">Kategori Permasalahan</label>
                    <select id="report-kategori" x-model="newReport.kategori" class="form-input font-bold text-slate-800">
                        <option value="Infrastruktur">Infrastruktur &amp; Jalan</option>
                        <option value="Kebersihan">Kebersihan &amp; Sampah</option>
                        <option value="Fasilitas Publik">Fasilitas Publik &amp; PJU</option>
                        <option value="Keamanan">Keamanan &amp; Ketertiban</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="form-label" for="report-rtrw">Wilayah / RT / RW</label>
                    <input id="report-rtrw" type="text" x-model="newReport.rtRw" required maxlength="80" class="form-input" placeholder="RT 03 / RW 04 Kel. Sukamaju">
                </div>
            </div>

            <div>
                <label class="form-label" for="report-lokasi">Lokasi Detail Kejadian</label>
                <input id="report-lokasi" type="text" x-model="newReport.lokasi" required maxlength="255" class="form-input" placeholder="Jl. Anggrek No. 12 (Patokan dekat Masjid Al-Ikhlas)">
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <label class="form-label" for="report-deskripsi">Deskripsi Masalah Lengkap</label>
                    <span class="text-[10px] font-semibold text-slate-400" x-text="newReport.deskripsi.length + '/2000'"></span>
                </div>
                <textarea id="report-deskripsi" x-model="newReport.deskripsi" rows="4" required minlength="10" maxlength="2000" class="form-input" placeholder="Jelaskan kondisi detail kejadian, waktu terjadinya kendala, dan dampaknya..."></textarea>
            </div>

            <!-- Drag & Drop Photo Upload Box -->
            <div>
                <label class="form-label">Unggah Foto Bukti Kejadian (Opsional)</label>
                <div @dragover.prevent="isDragOver = true"
                     @dragleave.prevent="isDragOver = false"
                     @drop.prevent="handleDropFile($event)"
                     :class="isDragOver ? 'border-emerald-500 bg-emerald-50/70' : 'border-slate-300 bg-slate-50/50 hover:border-brand-500'"
                     class="border-2 border-dashed rounded-2xl p-6 text-center transition cursor-pointer relative">
                    <input type="file" x-ref="reportPhotoInput" accept="image/jpeg,image/png,image/webp" @change="handleFileUpload($event)" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer">
                    <template x-if="!newReport.fotoPreview">
                        <div>
                            <i data-lucide="upload-cloud" class="w-10 h-10 text-brand-500 mx-auto mb-2"></i>
                            <span class="text-xs font-bold text-slate-700 block">Klik atau seret foto ke area ini</span>
                            <span class="text-[10px] text-slate-400">Format JPG, PNG, WEBP (Maksimal 5MB)</span>
                        </div>
                    </template>
                    <template x-if="newReport.fotoPreview">
                        <div @click="$refs.reportPhotoInput?.click()" class="flex flex-col sm:flex-row items-center justify-center gap-4 relative z-10 cursor-pointer">
                            <img :src="newReport.fotoPreview" alt="Preview foto pengaduan" class="w-24 h-24 object-cover rounded-xl border border-slate-200 shadow-sm">
                            <div class="text-center sm:text-left">
                                <span class="text-xs font-bold text-emerald-700 block">Foto Siap Dilampirkan</span>
                                <span class="text-[10px] text-slate-400 block mt-0.5">Klik area kotak untuk mengganti foto</span>
                                <button type="button" @click.stop="clearReportPhoto()" class="mt-2 inline-flex items-center gap-1 rounded-lg bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-600 hover:bg-rose-100">
                                    <i data-lucide="trash-2" class="w-3 h-3"></i> Hapus Foto
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t border-slate-100">
                <button type="button" @click="cancelReportForm()" class="px-6 py-3 border border-slate-300 text-slate-700 font-bold rounded-xl text-xs hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" :disabled="isSubmitting" class="px-6 py-3 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-extrabold rounded-xl text-xs shadow-md transition disabled:opacity-60">
                    <span x-text="isSubmitting ? 'Menyimpan...' : (editingReportDbId ? 'Simpan Perubahan' : 'Kirimkan Pengaduan')"></span>
                </button>
            </div>
        </form>
    </div>
</section>
