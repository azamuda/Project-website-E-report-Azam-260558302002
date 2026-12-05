<section x-cloak x-show="currentPage === 'warga-dashboard'" class="min-h-screen bg-[#f8fafc] px-4 py-6 sm:px-8 lg:px-10">
    <div class="mx-auto max-w-[1440px]">

        <!-- Welcome Header -->
        <header class="mb-7 flex flex-col justify-between gap-5 rounded-[26px] border border-slate-200/80 bg-white px-6 py-5 sm:px-7 sm:py-6 shadow-[0_4px_25px_rgba(0,0,0,0.03)] md:flex-row md:items-center">
            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 sm:h-14 sm:w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-700 text-white shadow-lg shadow-emerald-600/20">
                    <i data-lucide="sparkles" class="h-6 w-6"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h1 class="text-xl sm:text-3xl font-black tracking-tight text-slate-900">Welcome <span x-text="currentUser.nama"></span> !</h1>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-200/70 px-3 py-1 text-[11px] font-bold text-emerald-700">
                            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Warga Aktif
                        </span>
                    </div>
                    <p class="mt-1 text-xs text-slate-500 font-medium">Selamat Datang di Portal Warga • Pantau perkembangan pengaduan Anda dalam satu tempat.</p>
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <div class="relative" @click.outside="showNotifications = false">
                    <button type="button" @click="showNotifications = !showNotifications; notificationsRead = true" class="relative flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 transition hover:border-emerald-300 hover:text-emerald-700 hover:bg-slate-50" title="Notifikasi">
                        <i data-lucide="bell" class="h-5 w-5"></i>
                        <span x-show="!notificationsRead && myReports.length > 0" class="absolute right-2.5 top-2.5 h-2 w-2 rounded-full border-2 border-white bg-red-500"></span>
                    </button>
                    <div x-cloak x-show="showNotifications" class="absolute right-0 mt-2 w-72 rounded-2xl border border-slate-200 bg-white p-3 shadow-xl z-30">
                        <p class="text-[10px] font-black uppercase tracking-wider text-slate-400 px-2 pb-2 border-b border-slate-100">Notifikasi Terbaru</p>
                        <div class="divide-y divide-slate-100 max-h-60 overflow-y-auto">
                            <template x-for="item in myReports.slice(0, 4)" :key="'notif-warga-' + item.id">
                                <button type="button" @click="viewDetail(item); showNotifications = false" class="w-full text-left px-2 py-2.5 hover:bg-emerald-50/50 rounded-xl transition">
                                    <p class="text-xs font-bold text-slate-800 truncate" x-text="item.judul"></p>
                                    <p class="text-[10px] text-slate-400 mt-0.5" x-text="item.id + ' • Status: ' + item.status"></p>
                                </button>
                            </template>
                            <p x-show="myReports.length === 0" class="px-2 py-4 text-center text-xs text-slate-400">Belum ada aktivitas laporan.</p>
                        </div>
                    </div>
                </div>
                <button type="button" @click="openNewReportForm()" class="flex h-11 items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-5 text-xs font-bold text-white shadow-md shadow-emerald-600/20 transition duration-200">
                    <i data-lucide="plus" class="h-4 w-4"></i>Buat Pengaduan
                </button>
            </div>
        </header>

        <!-- Clickable KPI Cards -->
        <div class="mb-8 grid grid-cols-1 gap-4 sm:gap-5 md:grid-cols-3">
            <button type="button" @click="wargaFilterStatus = wargaFilterStatus === 'Pending' ? 'all' : 'Pending'"
                    :class="wargaFilterStatus === 'Pending' ? 'ring-2 ring-amber-400 border-amber-300' : 'border-slate-200/80'"
                    class="text-left group rounded-[26px] border bg-white p-6 shadow-[0_4px_25px_rgba(0,0,0,0.03)] transition hover:-translate-y-1 hover:border-amber-200 hover:shadow-lg">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-black uppercase tracking-wider text-slate-400">Menunggu Verifikasi</p>
                        <p class="mt-3 text-4xl font-black text-slate-900 tracking-tight" x-text="myReports.filter(r => r.status === 'Pending').length"></p>
                        <p class="mt-2 text-xs font-semibold text-amber-600">Klik untuk filter Pending</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600"><i data-lucide="clock-3" class="h-5 w-5"></i></div>
                </div>
            </button>

            <button type="button" @click="wargaFilterStatus = wargaFilterStatus === 'Proses' ? 'all' : 'Proses'"
                    :class="wargaFilterStatus === 'Proses' ? 'ring-2 ring-teal-500 border-teal-300' : 'border-slate-200/80'"
                    class="text-left group rounded-[26px] border bg-white p-6 shadow-[0_4px_25px_rgba(0,0,0,0.03)] transition hover:-translate-y-1 hover:border-teal-200 hover:shadow-lg">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-black uppercase tracking-wider text-slate-400">Laporan Diproses</p>
                        <p class="mt-3 text-4xl font-black text-slate-900 tracking-tight" x-text="myReports.filter(r => r.status === 'Proses').length"></p>
                        <p class="mt-2 text-xs font-semibold text-teal-700">Klik untuk filter Proses</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-teal-50 text-teal-700"><i data-lucide="truck" class="h-5 w-5"></i></div>
                </div>
            </button>

            <button type="button" @click="wargaFilterStatus = wargaFilterStatus === 'Selesai' ? 'all' : 'Selesai'"
                    :class="wargaFilterStatus === 'Selesai' ? 'ring-2 ring-emerald-400' : ''"
                    class="text-left group rounded-[26px] border border-[#1b3d2f] bg-[#0c241b] text-white p-6 shadow-xl shadow-emerald-950/15 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl hover:border-emerald-500/40">
                <div class="flex items-start justify-between">
                    <div>
                        <p class="text-[11px] font-black uppercase tracking-wider text-emerald-300/80">Selesai Dituntaskan</p>
                        <p class="mt-3 text-4xl font-black text-emerald-400 tracking-tight" x-text="myReports.filter(r => r.status === 'Selesai').length"></p>
                        <p class="mt-2 text-xs font-semibold text-emerald-200/70">Klik untuk filter Selesai</p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-500/20 text-emerald-400"><i data-lucide="circle-check-big" class="h-5 w-5"></i></div>
                </div>
            </button>
        </div>

        <!-- History Table / Mobile Cards -->
        <div class="overflow-hidden rounded-[26px] border border-slate-200/80 bg-white shadow-[0_4px_25px_rgba(0,0,0,0.03)]">
            <div class="flex flex-col justify-between gap-4 border-b border-slate-100 px-6 py-5 lg:flex-row lg:items-center">
                <div>
                    <h2 class="text-base font-black text-slate-900">Riwayat Laporan Saya</h2>
                    <p class="mt-1 text-xs text-slate-400 font-medium">Daftar pengaduan yang telah Anda kirimkan.</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
                    <div class="flex flex-wrap gap-1.5">
                        <template x-for="st in ['all', 'Pending', 'Proses', 'Selesai', 'Ditolak']" :key="'w-tab-' + st">
                            <button type="button"
                                    @click="wargaFilterStatus = st"
                                    :class="wargaFilterStatus === st ? 'bg-[#0b2118] text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200/70'"
                                    class="px-3 py-1.5 rounded-xl text-[11px] font-bold transition"
                                    x-text="st === 'all' ? 'Semua' : st"></button>
                        </template>
                    </div>
                    <div class="relative w-full sm:w-64">
                        <i data-lucide="search" class="absolute left-3.5 top-3 h-4 w-4 text-slate-400"></i>
                        <input type="search" x-model="wargaSearch" placeholder="Cari kode atau judul..." class="w-full rounded-xl border border-slate-200 py-2.5 pl-10 pr-3 text-xs font-medium outline-none transition focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                    </div>
                </div>
            </div>

            <!-- Mobile Cards (< md) -->
            <div class="divide-y divide-slate-100 md:hidden">
                <template x-for="item in filteredMyReports" :key="'w-mob-' + item.id">
                    <div class="p-5 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-mono text-xs font-black text-emerald-700" x-text="item.id"></span>
                            <span class="inline-flex rounded-full px-3 py-1 text-[10px] font-black uppercase" :class="getStatusBadgeClass(item.status)" x-text="item.status"></span>
                        </div>
                        <h3 class="text-sm font-bold text-slate-900" x-text="item.judul"></h3>
                        <p class="text-[11px] text-slate-500" x-text="item.kategori + ' • ' + item.tanggal"></p>
                        <div class="flex flex-wrap gap-2 pt-1">
                            <button type="button" @click="viewDetail(item)" class="flex-1 rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 hover:border-emerald-300">Lihat Detail</button>
                            <button type="button" x-show="item.status === 'Pending'" @click="editReport(item)" class="rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-bold text-amber-700">Edit</button>
                            <button type="button" x-show="item.status === 'Pending'" @click="requestDeleteReport(item)" class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-xs font-bold text-red-600">Hapus</button>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Desktop Table (md+) -->
            <div class="hidden md:block overflow-x-auto custom-scrollbar">
                <table class="w-full min-w-[820px] text-left text-xs">
                    <thead class="bg-slate-50/80 text-[10px] font-black uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Kode Laporan</th>
                            <th class="px-6 py-4">Judul</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="item in filteredMyReports" :key="'w-desk-' + item.id">
                            <tr class="transition hover:bg-emerald-50/30">
                                <td class="whitespace-nowrap px-6 py-5 font-mono font-black text-emerald-700" x-text="item.id"></td>
                                <td class="max-w-xs px-6 py-5 font-bold text-slate-900"><p class="truncate" x-text="item.judul"></p></td>
                                <td class="px-6 py-5 text-slate-600" x-text="item.kategori"></td>
                                <td class="whitespace-nowrap px-6 py-5 text-slate-500" x-text="item.tanggal"></td>
                                <td class="px-6 py-5"><span class="inline-flex rounded-full px-3 py-1 text-[10px] font-black uppercase" :class="getStatusBadgeClass(item.status)" x-text="item.status"></span></td>
                                <td class="px-6 py-5 text-right">
                                    <div class="flex justify-end gap-2">
                                        <button type="button" x-show="item.status === 'Pending'" @click="editReport(item)" class="rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 font-bold text-amber-700 transition hover:bg-amber-100">Edit</button>
                                        <button type="button" x-show="item.status === 'Pending'" @click="requestDeleteReport(item)" class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 font-bold text-red-600 transition hover:bg-red-100">Hapus</button>
                                        <button type="button" @click="viewDetail(item)" class="rounded-xl border border-slate-200 px-3 py-2 font-bold text-slate-600 transition hover:border-emerald-300 hover:text-emerald-700">Lihat Detail</button>
                                    </div>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <div x-show="filteredMyReports.length === 0" class="px-6 py-14 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400"><i data-lucide="inbox" class="h-7 w-7"></i></div>
                <p class="mt-4 text-sm font-bold text-slate-700">Belum ada laporan yang ditemukan</p>
                <p class="mt-1 text-xs text-slate-400">Coba ubah kata kunci pencarian atau buat pengaduan baru.</p>
                <button type="button" @click="openNewReportForm()" class="mt-4 inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-bold text-white hover:bg-emerald-700 transition">
                    <i data-lucide="plus" class="w-4 h-4"></i> Buat Pengaduan Sekarang
                </button>
            </div>
        </div>
    </div>
</section>
