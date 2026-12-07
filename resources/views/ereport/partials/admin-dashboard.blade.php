<section x-cloak x-show="currentPage === 'admin-dashboard'" class="min-h-screen bg-[#f8fafc] px-4 py-6 sm:px-8 lg:px-10">
    <div class="mx-auto max-w-[1440px]">

        <!-- Header -->
        <header class="mb-7 flex flex-col justify-between gap-5 rounded-[26px] border border-slate-200/80 bg-white px-6 py-5 sm:px-7 sm:py-6 shadow-[0_4px_25px_rgba(0,0,0,0.03)] md:flex-row md:items-center">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 sm:h-14 sm:w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-700 text-white shadow-lg shadow-emerald-600/20">
                    <i data-lucide="sparkles" class="h-6 w-6"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h1 class="text-xl sm:text-3xl font-black tracking-tight text-slate-900">Welcome Administrator !</h1>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200/70 px-3 py-1 text-[11px] font-bold text-emerald-700">
                            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Sistem Aktif 24/7
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-slate-500 font-medium">E-REPORT Control Center • Pantau dan tangani seluruh pengaduan warga secara terpadu.</p>
                </div>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <div class="relative" @click.outside="showNotifications = false">
                    <button type="button" @click="showNotifications = !showNotifications; notificationsRead = true" class="relative flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:border-emerald-300 hover:text-emerald-700 hover:bg-slate-50" title="Notifikasi">
                        <i data-lucide="bell" class="h-5 w-5"></i>
                        <span x-show="!notificationsRead && pendingCount > 0" class="absolute right-2.5 top-2.5 h-2 w-2 rounded-full border-2 border-white bg-red-500"></span>
                    </button>
                    <div x-cloak x-show="showNotifications" class="absolute right-0 mt-2 w-72 rounded-2xl border border-slate-200 bg-white p-3 shadow-xl z-30">
                        <p class="text-[10px] font-black uppercase tracking-wider text-slate-400 px-2 pb-2 border-b border-slate-100">Aktivitas Laporan Masuk</p>
                        <div class="divide-y divide-slate-100 max-h-60 overflow-y-auto">
                            <template x-for="item in reports.slice(0, 4)" :key="'notif-admin-' + item.id">
                                <button type="button" @click="viewDetail(item); showNotifications = false" class="w-full text-left px-2 py-2.5 hover:bg-emerald-50/50 rounded-xl transition">
                                    <p class="text-xs font-bold text-slate-800 truncate" x-text="item.judul"></p>
                                    <p class="text-[10px] text-slate-400 mt-0.5" x-text="item.pelapor + ' • Status: ' + item.status"></p>
                                </button>
                            </template>
                        </div>
                    </div>
                </div>
                <button type="button" @click="exportReportsCsv()" class="flex h-11 items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-5 text-xs font-bold text-white shadow-md shadow-emerald-600/20 transition duration-200">
                    <i data-lucide="download" class="h-4 w-4"></i>
                    Ekspor CSV
                </button>
            </div>
        </header>

        <!-- 4 Clickable Stats Cards -->
        <div class="mb-8 grid grid-cols-2 gap-4 sm:gap-5 xl:grid-cols-4">
            <button type="button" @click="adminFilterStatus = 'all'; navigate('admin-pengaduan')"
                    class="text-left group rounded-[26px] border border-slate-200/80 bg-white p-5 sm:p-6 shadow-[0_4px_25px_rgba(0,0,0,0.03)] transition hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Pengaduan</p>
                        <p class="mt-3 text-3xl sm:text-4xl font-black text-slate-900 tracking-tight" x-text="reports.length">0</p>
                        <p class="mt-2 text-xs font-semibold text-emerald-700">Semua status</p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-100 text-slate-700"><i data-lucide="layers" class="h-5 w-5"></i></div>
                </div>
            </button>

            <button type="button" @click="adminFilterStatus = 'Pending'; navigate('admin-pengaduan')"
                    class="text-left group rounded-[26px] border border-slate-200/80 bg-white p-5 sm:p-6 shadow-[0_4px_25px_rgba(0,0,0,0.03)] transition hover:-translate-y-1 hover:border-amber-200 hover:shadow-lg">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Menunggu Konfirmasi</p>
                        <p class="mt-3 text-3xl sm:text-4xl font-black text-slate-900 tracking-tight" x-text="reports.filter(r => r.status === 'Pending').length">0</p>
                        <p class="mt-2 text-xs font-semibold text-amber-600">Perlu ditinjau</p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-50 text-amber-600"><i data-lucide="clock-3" class="h-5 w-5"></i></div>
                </div>
            </button>

            <button type="button" @click="adminFilterStatus = 'Proses'; navigate('admin-pengaduan')"
                    class="text-left group rounded-[26px] border border-slate-200/80 bg-white p-5 sm:p-6 shadow-[0_4px_25px_rgba(0,0,0,0.03)] transition hover:-translate-y-1 hover:border-teal-200 hover:shadow-lg">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Sedang Ditangani</p>
                        <p class="mt-3 text-3xl sm:text-4xl font-black text-slate-900 tracking-tight" x-text="reports.filter(r => r.status === 'Proses').length">0</p>
                        <p class="mt-2 text-xs font-semibold text-teal-700">Dalam penanganan</p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-teal-50 text-teal-700"><i data-lucide="truck" class="h-5 w-5"></i></div>
                </div>
            </button>

            <button type="button" @click="adminFilterStatus = 'Selesai'; navigate('admin-pengaduan')"
                    class="text-left group rounded-[26px] border border-[#1b3d2f] bg-[#0c241b] text-white p-5 sm:p-6 shadow-xl shadow-emerald-950/15 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:border-emerald-500/40">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-300/80">Selesai</p>
                        <p class="mt-3 text-3xl sm:text-4xl font-black text-emerald-400 tracking-tight" x-text="reports.filter(r => r.status === 'Selesai').length">0</p>
                        <p class="mt-2 text-xs font-semibold text-emerald-200/70">Selesai dituntaskan</p>
                    </div>
                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-500/20 text-emerald-400"><i data-lucide="circle-check-big" class="h-5 w-5"></i></div>
                </div>
            </button>
        </div>

        <!-- Analytics Row: Dynamic 6-Month Chart + Category Breakdown & Completion Rate -->
        <div class="mb-8 grid grid-cols-1 gap-5 xl:grid-cols-[1.4fr_0.6fr]">
            <div class="rounded-[26px] border border-slate-200/80 bg-white p-6 shadow-[0_4px_25px_rgba(0,0,0,0.03)]">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-black text-slate-900 text-base">Tren Pengaduan 6 Bulan Terakhir</h2>
                        <p class="mt-1 text-xs text-slate-400">Dihitung langsung dari tanggal laporan di database</p>
                    </div>
                    <span class="rounded-full bg-emerald-50 border border-emerald-200/70 px-3 py-1 text-[10px] font-black text-emerald-700" x-text="reports.length + ' total'"></span>
                </div>
                <div class="mt-8 flex h-52 items-end gap-3 sm:gap-5" aria-label="Grafik tren pengaduan bulanan">
                    <template x-for="month in monthlyTrend" :key="month.key">
                        <div class="flex flex-1 flex-col items-center gap-2 group">
                            <span class="text-[10px] font-black text-emerald-700 opacity-80 group-hover:opacity-100" x-text="month.count"></span>
                            <div class="flex w-full items-end justify-center rounded-t-xl bg-emerald-50/60" style="height: 150px">
                                <div class="w-full max-w-10 rounded-t-xl bg-gradient-to-t from-emerald-700 to-emerald-400 shadow-lg shadow-emerald-500/10 transition-all duration-500 group-hover:from-[#0b2118] group-hover:to-emerald-500"
                                     :style="'height:' + month.heightPct + '%'"
                                     :title="month.name + ': ' + month.count + ' laporan'"></div>
                            </div>
                            <span class="text-[10px] font-bold text-slate-400" x-text="month.name"></span>
                        </div>
                    </template>
                </div>
            </div>

            <div class="rounded-[26px] bg-[#0c241b] border border-[#1a3d2e] p-6 text-white shadow-xl shadow-emerald-950/15 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white/10">
                            <i data-lucide="gauge" class="h-5 w-5 text-emerald-300"></i>
                        </div>
                        <span class="text-3xl font-black text-emerald-400 tracking-tight" x-text="completionRate + '%'"></span>
                    </div>
                    <p class="mt-4 text-xs font-bold uppercase tracking-wider text-emerald-300/70">Tingkat Penyelesaian</p>
                    <div class="mt-3 h-2.5 rounded-full bg-white/10 overflow-hidden">
                        <div class="h-2.5 rounded-full bg-emerald-400 transition-all duration-500" :style="'width:' + completionRate + '%'"></div>
                    </div>
                </div>

                <div class="mt-6 pt-5 border-t border-white/10 space-y-2.5">
                    <p class="text-[10px] font-black uppercase tracking-wider text-emerald-300/70">Distribusi Kategori</p>
                    <template x-for="cat in categoryBreakdown" :key="'cat-' + cat.name">
                        <div class="space-y-1">
                            <div class="flex justify-between text-[11px] font-semibold text-emerald-100/80">
                                <span x-text="cat.name"></span>
                                <span class="font-mono text-emerald-300" x-text="cat.count"></span>
                            </div>
                            <div class="h-1.5 w-full rounded-full bg-white/10 overflow-hidden">
                                <div class="h-full rounded-full bg-emerald-400/80" :style="'width:' + cat.pct + '%'"></div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- Recent Reports Table (Latest 6) -->
        <div class="overflow-hidden rounded-[26px] border border-slate-200/80 bg-white shadow-[0_4px_25px_rgba(0,0,0,0.03)]">
            <div class="flex flex-col justify-between gap-4 border-b border-slate-100 px-6 py-5 md:flex-row md:items-center">
                <div>
                    <h2 class="text-base font-black text-slate-900">Pengaduan Terbaru</h2>
                    <p class="mt-1 text-xs text-slate-400">Menampilkan 6 pengaduan terbaru yang masuk ke sistem.</p>
                </div>
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <div class="relative w-full sm:w-64">
                        <i data-lucide="search" class="absolute left-3.5 top-3 h-4 w-4 text-slate-400"></i>
                        <input type="text" x-model="adminDashboardSearch" placeholder="Cari kode atau judul..." class="w-full rounded-xl border border-slate-200 py-2.5 pl-10 pr-3 text-xs font-medium outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                    </div>
                    <button type="button" @click="navigate('admin-pengaduan')" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-bold text-emerald-800 hover:bg-emerald-100 transition shrink-0">
                        Lihat Semua (<span x-text="reports.length"></span>)
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full min-w-[900px] text-left text-xs text-slate-600">
                    <thead class="border-b border-slate-100 bg-slate-50/80 text-[10px] font-black uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Kode</th>
                            <th class="px-6 py-4">Nama Pelapor</th>
                            <th class="px-6 py-4">Judul Laporan</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="item in adminDashboardReports" :key="'adm-tbl-' + item.id">
                            <tr class="transition hover:bg-emerald-50/30">
                                <td class="whitespace-nowrap px-6 py-4 font-mono font-bold text-emerald-700" x-text="item.id"></td>
                                <td class="whitespace-nowrap px-6 py-4 font-bold text-slate-900" x-text="item.pelapor"></td>
                                <td class="max-w-xs px-6 py-4"><p class="truncate font-semibold text-slate-800" x-text="item.judul"></p></td>
                                <td class="whitespace-nowrap px-6 py-4" x-text="item.kategori"></td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-500" x-text="item.tanggal"></td>
                                <td class="px-6 py-4"><span class="inline-flex rounded-full px-3 py-1 text-[10px] font-black uppercase tracking-wider" :class="getStatusBadgeClass(item.status)" x-text="item.status"></span></td>
                                <td class="px-6 py-4 text-right">
                                    <button type="button" @click="viewDetail(item)" class="rounded-xl bg-[#0b2118] px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#153a2c]">
                                        Kelola &amp; Respon
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <tr x-show="adminDashboardReports.length === 0">
                            <td colspan="7" class="px-6 py-10 text-center text-xs font-semibold text-slate-400">Tidak ada pengaduan yang sesuai dengan pencarian.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Visual Cards (Latest 6) -->
        <section class="mt-8">
            <div class="mb-5 flex items-end justify-between gap-4">
                <div>
                    <h2 class="text-base font-black text-slate-900">Sorotan Bukti Visual Terbaru</h2>
                    <p class="mt-1 text-xs text-slate-400">Tinjau laporan terbaru beserta bukti visual yang dilampirkan.</p>
                </div>
                <button type="button" @click="navigate('admin-pengaduan')" class="text-xs font-bold text-emerald-700 hover:text-emerald-900 transition">Kelola semua &rarr;</button>
            </div>
            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                <template x-for="item in adminDashboardReports" :key="'adm-card-' + item.id">
                    <article class="group overflow-hidden rounded-[26px] border border-slate-200/80 bg-white shadow-[0_4px_25px_rgba(0,0,0,0.03)] transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:border-emerald-200">
                        <div class="relative h-44 overflow-hidden bg-slate-100">
                            <img :src="item.foto || 'https://images.unsplash.com/photo-1584467735815-f778f274e296?auto=format&fit=crop&w=600&q=80'"
                                 :alt="item.judul"
                                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                 onerror="this.onerror=null;this.src='https://placehold.co/600x400/e2e8f0/64748b?text=Tidak+Ada+Foto'">
                            <span class="absolute left-4 top-4 rounded-full px-3 py-1 text-[10px] font-black uppercase shadow-sm" :class="getStatusBadgeClass(item.status)" x-text="item.status"></span>
                        </div>
                        <div class="p-5">
                            <div class="flex items-center justify-between gap-3">
                                <span class="font-mono text-[10px] font-bold text-emerald-700" x-text="item.id"></span>
                                <span class="text-[10px] font-bold text-slate-400" x-text="item.tanggal"></span>
                            </div>
                            <h3 class="mt-3 line-clamp-1 text-sm font-black text-slate-900" x-text="item.judul"></h3>
                            <p class="mt-2 line-clamp-2 text-xs leading-5 text-slate-500" x-text="item.deskripsi"></p>
                            <div class="mt-4 flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                                <span class="truncate text-[11px] font-bold text-slate-500" x-text="item.kategori"></span>
                                <button type="button" @click="viewDetail(item)" class="shrink-0 rounded-xl bg-[#0b2118] px-3.5 py-2 text-[11px] font-bold text-white transition hover:bg-[#153a2c]">Kelola</button>
                            </div>
                        </div>
                    </article>
                </template>
            </div>
        </section>
    </div>
</section>
