<section x-cloak x-show="currentPage === 'admin-pengaduan'" class="min-h-screen bg-slate-50/70 px-4 py-6 sm:px-8 lg:px-10">
    <div class="mx-auto max-w-[1440px]">
        <header class="mb-7 flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <p class="mb-1 text-[10px] font-black uppercase tracking-[0.2em] text-emerald-700">Manajemen Operasional</p>
                <h1 class="text-2xl font-black tracking-tight text-slate-900">Kelola Pengaduan</h1>
                <p class="mt-1 text-xs text-slate-400">Tinjau, filtrasi, dan lanjutkan penanganan laporan warga.</p>
            </div>
            <button type="button" @click="exportReportsCsv()" class="flex h-11 items-center justify-center gap-2 rounded-xl bg-[#0b2118] px-5 text-xs font-bold text-white transition hover:bg-emerald-700">
                <i data-lucide="download" class="h-4 w-4"></i> Ekspor Data CSV
            </button>
        </header>

        <!-- 5 Status Filter Cards -->
        <div class="mb-5 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
            <button type="button" @click="adminFilterStatus = 'all'" :class="adminFilterStatus === 'all' ? 'border-[#0b2118] bg-[#0b2118] text-white' : 'border-slate-200 bg-white text-slate-600'" class="rounded-2xl border p-4 text-left transition">
                <span class="block text-[10px] font-bold uppercase tracking-wider opacity-70">Semua</span>
                <span class="mt-1 block text-2xl font-black" x-text="reports.length"></span>
            </button>
            <button type="button" @click="adminFilterStatus = 'Pending'" :class="adminFilterStatus === 'Pending' ? 'border-amber-500 bg-amber-500 text-white' : 'border-slate-200 bg-white text-slate-600'" class="rounded-2xl border p-4 text-left transition">
                <span class="block text-[10px] font-bold uppercase tracking-wider opacity-70">Pending</span>
                <span class="mt-1 block text-2xl font-black" x-text="reports.filter(r => r.status === 'Pending').length"></span>
            </button>
            <button type="button" @click="adminFilterStatus = 'Proses'" :class="adminFilterStatus === 'Proses' ? 'border-teal-600 bg-teal-600 text-white' : 'border-slate-200 bg-white text-slate-600'" class="rounded-2xl border p-4 text-left transition">
                <span class="block text-[10px] font-bold uppercase tracking-wider opacity-70">Proses</span>
                <span class="mt-1 block text-2xl font-black" x-text="reports.filter(r => r.status === 'Proses').length"></span>
            </button>
            <button type="button" @click="adminFilterStatus = 'Selesai'" :class="adminFilterStatus === 'Selesai' ? 'border-emerald-600 bg-emerald-600 text-white' : 'border-slate-200 bg-white text-slate-600'" class="rounded-2xl border p-4 text-left transition">
                <span class="block text-[10px] font-bold uppercase tracking-wider opacity-70">Selesai</span>
                <span class="mt-1 block text-2xl font-black" x-text="reports.filter(r => r.status === 'Selesai').length"></span>
            </button>
            <button type="button" @click="adminFilterStatus = 'Ditolak'" :class="adminFilterStatus === 'Ditolak' ? 'border-rose-600 bg-rose-600 text-white' : 'border-slate-200 bg-white text-slate-600'" class="col-span-2 sm:col-span-1 rounded-2xl border p-4 text-left transition">
                <span class="block text-[10px] font-bold uppercase tracking-wider opacity-70">Ditolak</span>
                <span class="mt-1 block text-2xl font-black" x-text="reports.filter(r => r.status === 'Ditolak').length"></span>
            </button>
        </div>

        <div class="overflow-hidden rounded-[24px] border border-slate-200 bg-white shadow-sm">
            <div class="grid gap-3 border-b border-slate-100 p-5 md:grid-cols-[1fr_220px_160px]">
                <div class="relative">
                    <i data-lucide="search" class="absolute left-3.5 top-3 h-4 w-4 text-slate-400"></i>
                    <input x-model="adminSearch" type="search" placeholder="Cari kode, pelapor, lokasi, atau judul..." class="w-full rounded-xl border border-slate-200 py-2.5 pl-10 pr-3 text-xs outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                </div>
                <select x-model="adminFilterCategory" class="rounded-xl border border-slate-200 px-3 py-2.5 text-xs font-semibold text-slate-600 outline-none">
                    <option value="all">Semua kategori</option>
                    <option value="Infrastruktur">Infrastruktur</option>
                    <option value="Kebersihan">Kebersihan</option>
                    <option value="Fasilitas Publik">Fasilitas Publik</option>
                    <option value="Keamanan">Keamanan</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
                <button type="button" @click="adminFilterStatus = 'all'; adminFilterCategory = 'all'; adminSearch = ''" class="rounded-xl border border-slate-200 py-2.5 text-xs font-bold text-slate-500 hover:bg-slate-50">Reset Filter</button>
            </div>

            <!-- Mobile Cards -->
            <div class="divide-y divide-slate-100 md:hidden">
                <template x-for="item in adminFilteredReports" :key="'adm-m-' + item.id">
                    <div class="p-5 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-xs font-black text-emerald-700" x-text="item.id"></span>
                            <span class="rounded-full px-3 py-1 text-[10px] font-black uppercase" :class="getStatusBadgeClass(item.status)" x-text="item.status"></span>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900" x-text="item.judul"></h3>
                        <p class="text-[11px] text-slate-500" x-text="item.pelapor + ' • ' + item.lokasi"></p>
                        <div class="flex flex-wrap gap-2">
                            <button type="button" @click="viewDetail(item)" class="flex-1 rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700">Buka</button>
                            <button type="button" x-show="item.status === 'Pending'" @click="updateQuickStatus(item, 'Proses')" class="rounded-xl bg-teal-600 px-3 py-2 text-xs font-bold text-white">Proseskan</button>
                            <button type="button" x-show="item.status === 'Proses'" @click="updateQuickStatus(item, 'Selesai')" class="rounded-xl bg-emerald-600 px-3 py-2 text-xs font-bold text-white">Selesaikan</button>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Desktop Table -->
            <div class="hidden md:block overflow-x-auto custom-scrollbar">
                <table class="w-full min-w-[1020px] text-left text-xs">
                    <thead class="bg-slate-50 text-[10px] font-black uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Pengaduan</th>
                            <th class="px-6 py-4">Pelapor &amp; Lokasi</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="item in adminFilteredReports" :key="'adm-d-' + item.id">
                            <tr class="group transition hover:bg-emerald-50/40">
                                <td class="px-6 py-5"><span class="block font-mono font-black text-emerald-700" x-text="item.id"></span><span class="mt-1 block max-w-xs truncate font-bold text-slate-900" x-text="item.judul"></span></td>
                                <td class="px-6 py-5"><span class="block font-bold text-slate-800" x-text="item.pelapor"></span><span class="mt-1 block max-w-[220px] truncate text-[11px] text-slate-400" x-text="item.lokasi"></span></td>
                                <td class="px-6 py-5 text-slate-600" x-text="item.kategori"></td>
                                <td class="px-6 py-5 text-slate-500" x-text="item.tanggal"></td>
                                <td class="px-6 py-5"><span class="rounded-full px-3 py-1 text-[10px] font-black uppercase" :class="getStatusBadgeClass(item.status)" x-text="item.status"></span></td>
                                <td class="px-6 py-5">
                                    <div class="flex justify-end gap-2">
                                        <button type="button" @click="viewDetail(item)" class="rounded-xl border border-slate-200 bg-white px-3 py-2 font-bold text-slate-600 hover:border-emerald-300 hover:text-emerald-700">Buka</button>
                                        <button type="button" x-show="item.status === 'Pending'" @click="updateQuickStatus(item, 'Proses')" class="rounded-xl bg-teal-600 px-3 py-2 font-bold text-white hover:bg-teal-700">Proseskan</button>
                                        <button type="button" x-show="item.status === 'Proses'" @click="updateQuickStatus(item, 'Selesai')" class="rounded-xl bg-emerald-600 px-3 py-2 font-bold text-white hover:bg-emerald-700">Selesaikan</button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <div x-show="adminFilteredReports.length === 0" class="px-6 py-16 text-center">
                <i data-lucide="search-x" class="mx-auto h-8 w-8 text-slate-300"></i>
                <p class="mt-3 text-sm font-bold text-slate-500">Tidak ada pengaduan yang cocok</p>
            </div>
        </div>
    </div>
</section>
