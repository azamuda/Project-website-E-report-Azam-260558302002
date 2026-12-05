<!-- Delete Confirmation Modal -->
<div x-cloak x-show="confirmDeleteTarget"
     @keydown.escape.window="confirmDeleteTarget = null"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div @click.outside="confirmDeleteTarget = null" class="w-full max-w-md rounded-3xl bg-white p-6 sm:p-7 shadow-2xl border border-slate-200">
        <div class="flex items-center gap-3 mb-4">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-rose-600">
                <i data-lucide="triangle-alert" class="w-5 h-5"></i>
            </div>
            <div>
                <h2 class="text-base font-black text-slate-900">Hapus Pengaduan?</h2>
                <p class="text-xs text-slate-500">Tindakan ini akan menghapus pengaduan secara permanen.</p>
            </div>
        </div>
        <p class="rounded-2xl bg-slate-50 border border-slate-200/70 p-3.5 text-xs font-bold text-slate-800 mb-5"
           x-text="confirmDeleteTarget ? (confirmDeleteTarget.id + ' — ' + confirmDeleteTarget.judul) : ''"></p>
        <div class="flex justify-end gap-2.5">
            <button type="button" @click="confirmDeleteTarget = null" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">Batal</button>
            <button type="button" @click="confirmDeleteReport()" :disabled="isSubmitting" class="px-4 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-xs font-bold text-white disabled:opacity-60">
                <span x-text="isSubmitting ? 'Menghapus...' : 'Ya, Hapus'"></span>
            </button>
        </div>
    </div>
</div>

<!-- Image Zoom Lightbox Modal -->
<div x-cloak x-show="lightboxImage"
     @keydown.escape.window="lightboxImage = ''"
     @click="lightboxImage = ''"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-sm">
    <div class="relative max-w-4xl w-full" @click.stop>
        <button type="button" @click="lightboxImage = ''" class="absolute -top-11 right-0 p-2 rounded-xl bg-white/10 text-white hover:bg-white/20" aria-label="Tutup pratinjau">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>
        <img :src="lightboxImage" :alt="lightboxCaption" class="w-full max-h-[82vh] object-contain rounded-2xl shadow-2xl bg-slate-900">
        <p x-show="lightboxCaption" class="mt-3 text-center text-xs font-semibold text-slate-200" x-text="lightboxCaption"></p>
    </div>
</div>

<!-- Public Ticket Tracking Modal -->
<div x-cloak x-show="trackedReport"
     @keydown.escape.window="trackedReport = null"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <template x-if="trackedReport">
        <div @click.outside="trackedReport = null" class="w-full max-w-2xl max-h-[88vh] overflow-y-auto rounded-3xl bg-white shadow-2xl border border-slate-200">
            <div class="p-6 bg-[#0b2118] text-white flex items-start justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2.5 mb-2">
                        <span class="font-mono text-xs font-bold text-emerald-300" x-text="trackedReport.id"></span>
                        <span class="rounded-full px-3 py-0.5 text-[10px] font-black uppercase" :class="getStatusBadgeClass(trackedReport.status)" x-text="trackedReport.status"></span>
                    </div>
                    <h2 class="text-lg font-black text-white" x-text="trackedReport.judul"></h2>
                    <p class="text-[11px] text-slate-300/80 mt-1" x-text="trackedReport.kategori + ' • ' + trackedReport.lokasi + ' • ' + trackedReport.tanggal"></p>
                </div>
                <button type="button" @click="trackedReport = null" class="p-2 rounded-xl bg-white/10 text-white hover:bg-white/20" aria-label="Tutup">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <div class="p-6 space-y-5">
                <img x-show="trackedReport.foto" :src="trackedReport.foto" :alt="trackedReport.judul" class="w-full h-52 object-cover rounded-2xl border border-slate-200">
                <div>
                    <p class="text-[10px] font-black uppercase tracking-wider text-slate-400 mb-1.5">Deskripsi</p>
                    <p class="text-xs text-slate-700 leading-relaxed bg-slate-50 p-4 rounded-2xl border border-slate-100" x-text="trackedReport.deskripsi"></p>
                </div>
                <div x-show="trackedReport.tanggapan" class="rounded-2xl border border-emerald-200 bg-emerald-50/70 p-4">
                    <p class="text-[10px] font-black uppercase tracking-wider text-emerald-800 mb-1">Tanggapan Petugas</p>
                    <p class="text-xs text-emerald-950 leading-relaxed" x-text="trackedReport.tanggapan"></p>
                </div>
                <div x-show="trackedReport.history && trackedReport.history.length > 0">
                    <p class="text-[10px] font-black uppercase tracking-wider text-slate-400 mb-3">Linimasa Status</p>
                    <div class="space-y-3">
                        <template x-for="h in trackedReport.history" :key="'tr-' + h.id">
                            <div class="flex items-start gap-3 text-xs">
                                <span class="mt-1.5 h-2.5 w-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                                <div>
                                    <p class="font-bold text-slate-800" x-text="h.title"></p>
                                    <p class="text-[11px] text-slate-500" x-text="h.description + ' (' + h.timestamp + ')'"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>

<!-- Bantuan & Panduan Modal -->
<div x-cloak x-show="showHelpModal"
     @keydown.escape.window="showHelpModal = false"
     class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
    <div @click.outside="showHelpModal = false" class="w-full max-w-lg rounded-3xl bg-white p-6 sm:p-7 shadow-2xl border border-slate-200 space-y-5">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                    <i data-lucide="life-buoy" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 class="text-base font-black text-slate-900">Pusat Bantuan E-Report</h2>
                    <p class="text-[11px] text-slate-400">Panduan singkat pelaporan &amp; layanan warga</p>
                </div>
            </div>
            <button type="button" @click="showHelpModal = false" class="p-2 rounded-xl text-slate-400 hover:bg-slate-100" aria-label="Tutup bantuan">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <div class="space-y-3 text-xs text-slate-600 leading-relaxed">
            <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                <p class="font-extrabold text-slate-800 mb-1">1. Kapan pengaduan bisa diedit atau dihapus?</p>
                <p>Pengaduan hanya dapat diubah atau dihapus oleh pelapor selama statusnya masih <span class="font-bold text-amber-700">Pending</span>.</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                <p class="font-extrabold text-slate-800 mb-1">2. Bagaimana melacak progres tanpa login?</p>
                <p>Gunakan fitur <span class="font-bold text-emerald-700">Lacak Tiket</span> di halaman beranda dengan memasukkan kode laporan (contoh: <code class="font-mono">REP-2026-001</code>).</p>
            </div>
            <div class="rounded-2xl bg-slate-50 p-4 border border-slate-100">
                <p class="font-extrabold text-slate-800 mb-1">3. Kontak Layanan Darurat Wilayah</p>
                <p>WhatsApp Posko Wilayah: <span class="font-bold text-slate-800">0811-0000-0001</span> (Aktif 24/7).</p>
            </div>
        </div>
        <div class="text-right">
            <button type="button" @click="showHelpModal = false" class="px-5 py-2.5 rounded-xl bg-[#0b2118] text-white text-xs font-bold hover:bg-emerald-800 transition">Mengerti</button>
        </div>
    </div>
</div>
