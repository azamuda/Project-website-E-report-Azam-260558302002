<section x-cloak x-show="currentPage === 'warga-detail-pengaduan' || currentPage === 'admin-detail-pengaduan'" class="py-8 max-w-4xl mx-auto px-4">
    <template x-if="selectedReport">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl overflow-hidden">

            <!-- Detail Header Bar -->
            <div class="p-6 sm:p-8 bg-[#0b2118] text-white flex flex-wrap justify-between items-start gap-4">
                <div>
                    <div class="flex items-center space-x-3 mb-2">
                        <span class="font-mono text-xs font-bold text-emerald-300" x-text="selectedReport.id"></span>
                        <span class="text-[10px] font-extrabold px-3 py-1 rounded-full uppercase tracking-wider" :class="getStatusBadgeClass(selectedReport.status)" x-text="selectedReport.status"></span>
                    </div>
                    <h1 class="text-xl sm:text-2xl font-black text-white" x-text="selectedReport.judul"></h1>
                    <p class="text-xs text-slate-300/80 mt-1" x-text="'Oleh: ' + selectedReport.pelapor + ' • Tanggal: ' + selectedReport.tanggal + ' • ' + (selectedReport.rtRw || 'RT/RW General')"></p>
                </div>

                <div class="flex items-center gap-2 no-print">
                    <button type="button"
                            x-show="role === 'warga' && selectedReport.status === 'Pending' && isOwnReport(selectedReport)"
                            @click="editReport(selectedReport)"
                            class="px-3.5 py-2 bg-amber-500/20 hover:bg-amber-500/30 text-amber-200 text-xs font-bold rounded-xl transition">
                        Edit
                    </button>
                    <button type="button" @click="goBackFromDetail()" class="px-4 py-2 bg-white/10 hover:bg-white/20 text-white text-xs font-bold rounded-xl transition backdrop-blur-md">
                        &larr; Kembali
                    </button>
                </div>
            </div>

            <!-- 4-Step Progress Stepper -->
            <div class="px-6 sm:px-8 py-5 bg-slate-50 border-b border-slate-100">
                <div class="grid grid-cols-4 gap-2 sm:gap-4 text-center">
                    <div class="flex flex-col items-center gap-1.5">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black bg-emerald-600 text-white shadow-xs">1</div>
                        <span class="text-[10px] sm:text-xs font-bold text-slate-800">Diterima</span>
                    </div>
                    <div class="flex flex-col items-center gap-1.5">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black transition"
                             :class="detailStepIndex >= 1 ? 'bg-emerald-600 text-white shadow-xs' : 'bg-slate-200 text-slate-500'">2</div>
                        <span class="text-[10px] sm:text-xs font-bold" :class="detailStepIndex >= 1 ? 'text-slate-800' : 'text-slate-400'">Verifikasi</span>
                    </div>
                    <div class="flex flex-col items-center gap-1.5">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black transition"
                             :class="detailStepIndex >= 2 ? (selectedReport.status === 'Ditolak' ? 'bg-rose-600 text-white' : 'bg-teal-600 text-white shadow-xs') : 'bg-slate-200 text-slate-500'">3</div>
                        <span class="text-[10px] sm:text-xs font-bold" :class="detailStepIndex >= 2 ? 'text-slate-800' : 'text-slate-400'">Penanganan</span>
                    </div>
                    <div class="flex flex-col items-center gap-1.5">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black transition"
                             :class="detailStepIndex >= 3 ? (selectedReport.status === 'Ditolak' ? 'bg-rose-600 text-white' : 'bg-emerald-600 text-white shadow-xs') : 'bg-slate-200 text-slate-500'">4</div>
                        <span class="text-[10px] sm:text-xs font-bold" :class="detailStepIndex >= 3 ? 'text-slate-800' : 'text-slate-400'" x-text="selectedReport.status === 'Ditolak' ? 'Ditolak' : 'Selesai'"></span>
                    </div>
                </div>
            </div>

            <!-- Detail Content -->
            <div class="p-6 sm:p-8 space-y-8">
                <!-- Image & Main Info Grid -->
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 h-64 relative group cursor-zoom-in"
                         @click="openLightbox(selectedReport.foto || 'https://images.unsplash.com/photo-1584467735815-f778f274e296?auto=format&fit=crop&w=800&q=80', selectedReport.judul)">
                        <img :src="selectedReport.foto || 'https://images.unsplash.com/photo-1584467735815-f778f274e296?auto=format&fit=crop&w=800&q=80'"
                             :alt="selectedReport.judul"
                             class="w-full h-full object-cover transition duration-500 group-hover:scale-105"
                             onerror="this.onerror=null;this.src='https://placehold.co/600x400/e2e8f0/64748b?text=Tidak+Ada+Foto'">
                        <span class="no-print absolute bottom-3 right-3 rounded-xl bg-slate-900/75 px-3 py-1.5 text-[10px] font-bold text-white backdrop-blur-xs flex items-center gap-1.5">
                            <i data-lucide="zoom-in" class="w-3.5 h-3.5"></i> Perbesar Foto
                        </span>
                    </div>

                    <div class="space-y-4">
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Kategori Insiden</span>
                            <span class="text-sm font-extrabold text-slate-800" x-text="selectedReport.kategori"></span>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Tagging Lokasi &amp; RT/RW</span>
                            <span class="text-sm font-extrabold text-slate-800" x-text="selectedReport.lokasi + ' (' + (selectedReport.rtRw || 'RT/RW -') + ')'"></span>
                        </div>
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100" x-show="selectedReport.petugasResponder">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Petugas Penanggung Jawab</span>
                            <span class="text-sm font-extrabold text-emerald-700" x-text="selectedReport.petugasResponder"></span>
                        </div>
                    </div>
                </div>

                <!-- Description Box -->
                <div>
                    <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Deskripsi Pengaduan</h2>
                    <div class="p-5 bg-slate-50 rounded-2xl border border-slate-200 text-xs text-slate-700 leading-relaxed font-medium" x-text="selectedReport.deskripsi"></div>
                </div>

                <!-- Official Officer Response Box -->
                <template x-if="selectedReport.tanggapan">
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-5">
                        <div class="flex items-center justify-between gap-2 mb-2">
                            <span class="inline-flex items-center gap-1.5 text-xs font-black text-emerald-800 uppercase tracking-wider">
                                <i data-lucide="message-square-check" class="w-4 h-4 text-emerald-600"></i>
                                Tanggapan Resmi Petugas
                            </span>
                            <span class="text-[11px] font-bold text-emerald-700" x-text="selectedReport.petugasResponder || 'Petugas Admin Wilayah'"></span>
                        </div>
                        <p class="text-xs text-emerald-950 leading-relaxed font-medium" x-text="selectedReport.tanggapan"></p>
                    </div>
                </template>

                <!-- Timeline History -->
                <div class="border-t border-slate-100 pt-6">
                    <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-6">Linimasa Penanganan &amp; Dispatch Petugas</h2>

                    <div class="space-y-6 relative before:absolute before:inset-0 before:left-4 before:w-0.5 before:bg-slate-200">
                        <template x-for="item in selectedReport.history" :key="item.id">
                            <div class="relative flex items-start space-x-4 pl-10">
                                <div class="absolute left-2 top-0.5 w-4 h-4 rounded-full border-4 border-white shadow-sm"
                                     :class="item.type === 'status' ? 'bg-brand-500' : 'bg-teal-500'"></div>
                                <div class="w-full">
                                    <span class="text-[10px] font-bold text-slate-400 block" x-text="item.timestamp"></span>
                                    <h3 class="text-xs font-bold text-slate-900" x-text="item.title"></h3>
                                    <p class="text-[11px] text-slate-500 mt-0.5" x-text="item.description"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Completion Photo -->
                <template x-if="selectedReport.fotoSelesai">
                    <div class="border-t border-slate-100 pt-6">
                        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Dokumentasi Bukti Penanganan Selesai</h2>
                        <img :src="selectedReport.fotoSelesai"
                             alt="Bukti penanganan selesai"
                             @click="openLightbox(selectedReport.fotoSelesai, 'Bukti Penanganan: ' + selectedReport.judul)"
                             class="w-full max-h-96 object-cover rounded-2xl border border-slate-200 cursor-zoom-in">
                    </div>
                </template>

                <!-- Discussion -->
                <div class="border-t border-slate-100 pt-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xs font-bold text-slate-400 uppercase tracking-wider">Diskusi &amp; Pembaruan</h2>
                        <span class="text-[10px] font-bold text-brand-600" x-text="(selectedReport.comments?.length || 0) + ' diskusi'"></span>
                    </div>
                    <div class="space-y-3 max-h-72 overflow-y-auto custom-scrollbar">
                        <template x-for="comment in selectedReport.comments" :key="comment.id">
                            <div class="flex gap-3 bg-slate-50 border border-slate-100 rounded-2xl p-4">
                                <div class="w-8 h-8 shrink-0 rounded-full flex items-center justify-center text-xs font-black"
                                     :class="comment.role === 'admin' ? 'bg-[#0b2118] text-emerald-300' : 'bg-brand-100 text-brand-700'"
                                     x-text="comment.author.charAt(0).toUpperCase()"></div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-xs font-extrabold text-slate-800" x-text="comment.author"></span>
                                        <span x-show="comment.role === 'admin'" class="rounded-md bg-emerald-100 px-1.5 py-0.5 text-[9px] font-black uppercase text-emerald-800">Admin</span>
                                        <span class="text-[10px] text-slate-400" x-text="comment.timestamp"></span>
                                    </div>
                                    <p class="text-xs text-slate-600 mt-1 leading-relaxed" x-text="comment.message"></p>
                                </div>
                            </div>
                        </template>
                        <p x-show="!selectedReport.comments || selectedReport.comments.length === 0" class="text-xs text-slate-400 italic">Belum ada komentar diskusi pada laporan ini.</p>
                    </div>
                    <form @submit.prevent="addComment()" class="mt-4 flex gap-3 no-print">
                        <input x-model="newComment" required maxlength="500" class="flex-1 px-4 py-3 rounded-xl border border-slate-300 text-xs focus:ring-2 focus:ring-brand-500 focus:outline-none" placeholder="Tulis pembaruan atau pertanyaan...">
                        <button type="submit" :disabled="isSubmitting" class="px-5 py-3 bg-brand-600 hover:bg-brand-700 text-white rounded-xl text-xs font-bold disabled:opacity-60">Kirim</button>
                    </form>
                </div>

                <div class="flex justify-end no-print">
                    <button type="button" @click="printReport()" class="bg-white border border-slate-300 hover:bg-slate-50 text-slate-800 px-5 py-3 rounded-xl text-xs font-extrabold flex items-center gap-2">
                        <i data-lucide="printer" class="w-4 h-4"></i>
                        Unduh PDF / Cetak Bukti Pengaduan
                    </button>
                </div>

                <!-- Admin Action Box -->
                <template x-if="role === 'admin'">
                    <div class="no-print bg-[#0b2118] text-white p-6 sm:p-8 rounded-3xl space-y-5 shadow-xl border border-[#163a2c] mt-8">
                        <div class="flex items-center space-x-2 border-b border-white/10 pb-3">
                            <i data-lucide="sliders" class="w-4 h-4 text-emerald-400"></i>
                            <h2 class="text-xs font-extrabold text-emerald-300 uppercase tracking-wider">Panel Aksi Petugas Administrator</h2>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-emerald-200/70 uppercase tracking-wider mb-2">Status Pengaduan Workflow</label>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                <button type="button" @click="adminStatusDraft = 'Pending'" :class="adminStatusDraft === 'Pending' ? 'bg-amber-500 text-white font-extrabold' : 'bg-[#163a2c] text-slate-300 hover:bg-[#1f4d3b]'" class="py-2.5 rounded-xl text-xs transition">Pending</button>
                                <button type="button" @click="adminStatusDraft = 'Proses'" :class="adminStatusDraft === 'Proses' ? 'bg-teal-600 text-white font-extrabold' : 'bg-[#163a2c] text-slate-300 hover:bg-[#1f4d3b]'" class="py-2.5 rounded-xl text-xs transition">Proses</button>
                                <button type="button" @click="adminStatusDraft = 'Selesai'" :class="adminStatusDraft === 'Selesai' ? 'bg-emerald-600 text-white font-extrabold' : 'bg-[#163a2c] text-slate-300 hover:bg-[#1f4d3b]'" class="py-2.5 rounded-xl text-xs transition">Selesai</button>
                                <button type="button" @click="adminStatusDraft = 'Ditolak'" :class="adminStatusDraft === 'Ditolak' ? 'bg-red-600 text-white font-extrabold' : 'bg-[#163a2c] text-slate-300 hover:bg-[#1f4d3b]'" class="py-2.5 rounded-xl text-xs transition">Ditolak</button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Tugaskan Petugas Lapangan</label>
                            <select x-model="adminResponderDraft" class="w-full rounded-xl bg-[#163a2c] border border-emerald-500/20 px-4 py-3 text-xs font-semibold text-white outline-none">
                                <option value="Petugas Admin Wilayah">Petugas Admin Wilayah (Default)</option>
                                <template x-for="officer in officers" :key="'resp-' + officer.id">
                                    <option :value="officer.nama" x-text="officer.nama + ' (' + officer.bidang + ')'"></option>
                                </template>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-2">Tulis Respon / Instruksi Petugas</label>
                            <textarea x-model="adminTanggapan" rows="3" class="w-full px-4 py-3 text-xs text-slate-900 bg-white rounded-xl focus:outline-none font-medium" placeholder="Tuliskan jawaban atau instruksi resmi untuk warga..."></textarea>
                        </div>

                        <div x-show="adminStatusDraft === 'Selesai'" class="space-y-3">
                            <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Unggah Foto Bukti Penanganan Selesai</label>
                            <input type="file" x-ref="completionPhotoInput" accept="image/jpeg,image/png,image/webp" @change="handleCompletionPhoto($event)" class="w-full text-xs text-slate-300 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-emerald-600 file:text-white">
                            <div x-show="adminCompletionPhotoPreview" class="flex items-center gap-4 bg-white/5 p-3 rounded-2xl">
                                <img :src="adminCompletionPhotoPreview" alt="Preview bukti selesai" class="w-20 h-20 object-cover rounded-xl">
                                <button type="button" @click="clearCompletionPhoto()" class="rounded-xl bg-rose-500/20 px-3 py-2 text-xs font-bold text-rose-200 hover:bg-rose-500/30">Hapus Foto</button>
                            </div>
                        </div>

                        <button type="button" @click="saveAdminResponse()" :disabled="isSubmitting" class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-xs py-3.5 rounded-xl font-extrabold transition shadow-lg shadow-emerald-600/20 disabled:opacity-60">
                            <span x-text="isSubmitting ? 'Menyimpan...' : 'Simpan Perubahan & Terbitkan Respon'"></span>
                        </button>
                    </div>
                </template>
            </div>
        </div>
    </template>
</section>
