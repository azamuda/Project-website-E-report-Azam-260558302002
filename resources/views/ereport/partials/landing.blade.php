<section x-cloak x-show="currentPage === 'landing'" class="relative overflow-hidden py-12 sm:py-16 lg:py-20">
    <!-- Ambient Background Enhancements -->
    <div class="pointer-events-none absolute -top-20 left-1/2 -translate-x-1/2 w-[900px] h-[480px] bg-gradient-to-b from-emerald-100/40 via-teal-50/30 to-transparent blur-3xl -z-10 rounded-full"></div>
    <div class="pointer-events-none absolute top-1/4 -left-32 w-80 h-80 bg-emerald-200/25 blur-3xl -z-10 rounded-full"></div>
    <div class="pointer-events-none absolute top-1/3 -right-32 w-80 h-80 bg-teal-200/25 blur-3xl -z-10 rounded-full"></div>
    <div class="pointer-events-none absolute inset-0 bg-dot-pattern opacity-40 -z-10"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- HERO SECTION: 2-COLUMN SPLIT LAYOUT -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            <div class="lg:col-span-7 text-left">
                <div class="inline-flex items-center px-4 py-2 rounded-full text-xs font-extrabold bg-emerald-50 text-emerald-800 mb-6 border border-emerald-200/80 shadow-sm animate-pulse-ring">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 mr-2 text-emerald-600"></i> Platform Resmi Penanganan Pengaduan Terpadu 24/7
                </div>

                <h1 class="text-4xl sm:text-5xl lg:text-[54px] font-black text-slate-900 tracking-tight leading-[1.15] sm:leading-[1.12]">
                    Lapor Kendala <span class="relative inline-block text-emerald-600">Lingkungan<svg class="absolute -bottom-1.5 left-0 w-full h-3 text-emerald-400/70" viewBox="0 0 200 12" fill="none" preserveAspectRatio="none" aria-hidden="true"><path d="M2 9C55 2 145 2 198 9" stroke="currentColor" stroke-width="4" stroke-linecap="round"/></svg></span><br class="hidden sm:inline">
                    Lebih Transparan &amp; <span class="bg-clip-text text-transparent bg-gradient-to-r from-emerald-700 via-emerald-500 to-teal-600">Cepat Ditangani</span>
                </h1>

                <p class="mt-6 text-base sm:text-lg text-slate-600 max-w-xl leading-relaxed font-normal">
                    Sistem informasi pengaduan masyarakat berbasis digital. Pantau progres tindak lanjut petugas lapangan secara langsung dengan transparansi penuh.
                </p>

                <!-- CTA BUTTONS -->
                <div class="mt-8 flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                    <button type="button"
                            x-show="!(isLoggedIn && role === 'admin')"
                            @click="isLoggedIn ? openNewReportForm() : navigate('register')"
                            class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white px-7 py-4 rounded-2xl font-black text-sm shadow-xl shadow-emerald-600/25 hover:shadow-2xl hover:scale-[1.02] transition duration-200 flex items-center justify-center space-x-2">
                        <span>Buat Pengaduan Sekarang</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 ml-1"></i>
                    </button>
                    <button type="button"
                            x-show="isLoggedIn && role === 'admin'"
                            x-cloak
                            @click="navigate('admin-pengaduan')"
                            class="bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white px-7 py-4 rounded-2xl font-black text-sm shadow-xl shadow-emerald-600/25 hover:shadow-2xl hover:scale-[1.02] transition duration-200 flex items-center justify-center space-x-2">
                        <span>Kelola Pengaduan Masuk</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 ml-1"></i>
                    </button>
                    <a href="#laporan-publik"
                       x-show="!isLoggedIn"
                       class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-200/90 px-7 py-4 rounded-2xl font-bold text-sm shadow-sm hover:shadow-md hover:border-slate-300 transition duration-200 flex items-center justify-center space-x-2">
                        <i data-lucide="search" class="w-4 h-4 text-emerald-600"></i>
                        <span>Lihat Laporan Warga</span>
                    </a>
                    <button type="button"
                            x-show="isLoggedIn"
                            @click="navigate(role === 'admin' ? 'admin-dashboard' : 'warga-dashboard')"
                            class="bg-white hover:bg-slate-50 text-slate-700 border border-slate-200/90 px-7 py-4 rounded-2xl font-bold text-sm shadow-sm hover:shadow-md hover:border-slate-300 transition duration-200 flex items-center justify-center space-x-2">
                        <i data-lucide="layout-dashboard" class="w-4 h-4 text-emerald-600"></i>
                        <span>Buka Dashboard Saya</span>
                    </button>
                </div>

                <!-- 3 MICRO-STATS TRUST INDICATORS -->
                <div class="mt-10 pt-7 border-t border-slate-200/70 grid grid-cols-3 gap-3 sm:gap-6 max-w-lg">
                    <div class="flex items-center gap-2.5 sm:gap-3">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-100 shadow-sm">
                            <i data-lucide="clock" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                        </div>
                        <div>
                            <p class="text-sm sm:text-base font-black text-slate-900 tracking-tight leading-none">24/7</p>
                            <p class="text-[11px] font-semibold text-slate-500 mt-1">Layanan Aktif</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5 sm:gap-3">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-100 shadow-sm">
                            <i data-lucide="circle-check-big" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                        </div>
                        <div>
                            <p class="text-sm sm:text-base font-black text-slate-900 tracking-tight leading-none">1.500+</p>
                            <p class="text-[11px] font-semibold text-slate-500 mt-1">Aduan Terselesaikan</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5 sm:gap-3">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0 border border-emerald-100 shadow-sm">
                            <i data-lucide="shield-check" class="w-4 h-4 sm:w-5 sm:h-5"></i>
                        </div>
                        <div>
                            <p class="text-sm sm:text-base font-black text-slate-900 tracking-tight leading-none">100%</p>
                            <p class="text-[11px] font-semibold text-slate-500 mt-1">Transparan</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Visual Illustration + Floating Status Cards -->
            <div class="lg:col-span-5 relative mt-4 lg:mt-0 py-6 sm:py-8">
                <div class="relative mx-auto w-full max-w-lg lg:max-w-none">
                    <div class="absolute -inset-4 rounded-[40px] bg-gradient-to-tr from-emerald-400/20 via-teal-300/15 to-emerald-200/30 blur-2xl -z-10"></div>

                    <div class="relative overflow-hidden rounded-[32px] border border-white/80 bg-white/70 p-2.5 shadow-[0_20px_50px_rgba(16,185,129,0.14)] backdrop-blur-md">
                        <div class="overflow-hidden rounded-[24px] bg-gradient-to-br from-emerald-50 via-slate-50 to-teal-50 aspect-[4/3] sm:aspect-[16/12]">
                            <img src="/images/hero-illustration.jpg"
                                 alt="Pelayanan Pengaduan Lingkungan E-Report"
                                 class="h-full w-full object-cover object-center transition duration-700 hover:scale-105"
                                 onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=900&q=80'">
                        </div>
                    </div>

                    <!-- Floating Card 1 -->
                    <div class="hidden sm:flex absolute -top-5 -left-4 z-20 backdrop-blur-md bg-white/95 border border-emerald-100/90 shadow-[0_12px_32px_rgba(16,185,129,0.16)] rounded-2xl p-3.5 items-center gap-3 animate-float-slow max-w-[270px]">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-md shadow-emerald-500/25">
                            <i data-lucide="circle-check-big" class="h-5 w-5"></i>
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center gap-1.5">
                                <span class="inline-block h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                <p class="text-[10px] font-black uppercase tracking-wider text-emerald-700">Selesai Ditangani</p>
                            </div>
                            <p class="truncate text-xs font-bold text-slate-800 mt-0.5">Lampu Jalan Mati</p>
                            <p class="text-[10px] text-slate-400 font-medium">12 mnt lalu • RT 03/RW 04</p>
                        </div>
                    </div>

                    <!-- Floating Card 2 -->
                    <div class="hidden sm:block absolute -bottom-6 -right-4 z-20 backdrop-blur-md bg-white/95 border border-emerald-100/90 shadow-[0_16px_36px_rgba(16,185,129,0.16)] rounded-2xl p-4 animate-float-reverse w-[260px]">
                        <div class="flex items-center justify-between mb-2.5">
                            <div class="flex items-center gap-2">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-teal-50 text-teal-700 border border-teal-100">
                                    <i data-lucide="map-pin" class="h-4 w-4"></i>
                                </div>
                                <div>
                                    <p class="text-[11px] font-black text-slate-900 leading-tight">Pelacakan Langsung</p>
                                    <p class="text-[9px] text-emerald-600 font-bold flex items-center gap-1 mt-0.5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                                        Petugas Lapangan
                                    </p>
                                </div>
                            </div>
                            <span class="text-[10px] font-black font-mono text-teal-700 bg-teal-50 px-2 py-0.5 rounded-md border border-teal-100">85%</span>
                        </div>
                        <div class="space-y-1.5">
                            <div class="flex justify-between text-[10px] text-slate-500 font-medium">
                                <span class="truncate pr-2">Perbaikan Saluran Air</span>
                                <span class="text-emerald-700 font-bold shrink-0">Proses</span>
                            </div>
                            <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-emerald-500 to-teal-500" style="width: 85%"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Card 3 -->
                    <div class="hidden md:flex absolute top-1/2 -left-6 -translate-y-1/2 z-20 backdrop-blur-md bg-white/95 border border-emerald-100/90 shadow-lg shadow-emerald-950/5 rounded-2xl px-3.5 py-2.5 items-center gap-2.5">
                        <div class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                            <i data-lucide="zap" class="h-4 w-4"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-900 leading-none">Respon Cepat</p>
                            <p class="text-[9px] text-slate-400 font-medium mt-0.5">&lt; 15 mnt diverifikasi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- INTERACTIVE PUBLIC STATS BAR -->
        <div id="statistik" class="grid grid-cols-2 md:grid-cols-5 gap-4 sm:gap-6 mt-16 max-w-6xl mx-auto scroll-mt-24">
            <div class="rounded-[26px] bg-white border border-slate-200/80 p-6 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:shadow-[0_12px_30px_rgba(0,0,0,0.06)] hover:-translate-y-1 hover:border-emerald-200 transition-all duration-300 text-left">
                <div class="w-11 h-11 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-3.5 shadow-sm">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                </div>
                <div class="text-3xl font-black text-slate-900 tracking-tight" x-text="reports.length"></div>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-1.5">Total Pengaduan</div>
            </div>

            <div class="rounded-[26px] bg-white border border-slate-200/80 p-6 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:shadow-[0_12px_30px_rgba(0,0,0,0.06)] hover:-translate-y-1 hover:border-amber-200 transition-all duration-300 text-left">
                <div class="w-11 h-11 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center mb-3.5 shadow-sm">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
                <div class="text-3xl font-black text-amber-600 tracking-tight" x-text="reports.filter(r => r.status === 'Pending').length"></div>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-1.5">Verifikasi (Pending)</div>
            </div>

            <div class="rounded-[26px] bg-white border border-slate-200/80 p-6 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:shadow-[0_12px_30px_rgba(0,0,0,0.06)] hover:-translate-y-1 hover:border-teal-200 transition-all duration-300 text-left">
                <div class="w-11 h-11 bg-teal-50 text-teal-700 rounded-2xl flex items-center justify-center mb-3.5 shadow-sm">
                    <i data-lucide="loader-2" class="w-5 h-5"></i>
                </div>
                <div class="text-3xl font-black text-teal-700 tracking-tight" x-text="reports.filter(r => r.status === 'Proses').length"></div>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-1.5">Dalam Penanganan</div>
            </div>

            <div class="rounded-[26px] bg-white border border-slate-200/80 p-6 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:shadow-[0_12px_30px_rgba(0,0,0,0.06)] hover:-translate-y-1 hover:border-emerald-200 transition-all duration-300 text-left">
                <div class="w-11 h-11 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mb-3.5 shadow-sm">
                    <i data-lucide="check-check" class="w-5 h-5"></i>
                </div>
                <div class="text-3xl font-black text-emerald-600 tracking-tight" x-text="reports.filter(r => r.status === 'Selesai').length"></div>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-1.5">Telah Dituntaskan</div>
            </div>

            <div class="rounded-[26px] bg-white border border-slate-200/80 p-6 shadow-[0_4px_20px_rgba(0,0,0,0.03)] hover:shadow-[0_12px_30px_rgba(0,0,0,0.06)] hover:-translate-y-1 hover:border-emerald-200 transition-all duration-300 col-span-2 md:col-span-1 text-left">
                <div class="w-11 h-11 bg-emerald-50 text-emerald-700 rounded-2xl flex items-center justify-center mb-3.5 shadow-sm">
                    <i data-lucide="percent" class="w-5 h-5"></i>
                </div>
                <div class="text-3xl font-black text-emerald-700 tracking-tight" x-text="completionRate + '%'"></div>
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mt-1.5">Tingkat Penyelesaian</div>
            </div>
        </div>

        <!-- NEW: PUBLIC REPORT FEED & QUICK TICKET TRACKER -->
        <div id="laporan-publik" class="mt-20 border-t border-slate-200/60 pt-16 scroll-mt-24">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-8">
                <div>
                    <p class="text-xs font-extrabold text-emerald-700 uppercase tracking-widest mb-2">Transparansi Publik</p>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Lacak &amp; Pantau Laporan Warga</h2>
                    <p class="mt-2 text-xs sm:text-sm text-slate-500 max-w-2xl">Masukkan kode tiket pengaduan untuk melacak progres penanganan secara instan atau jelajahi laporan warga terbaru.</p>
                </div>

                <!-- Quick Ticket ID Tracker -->
                <form @submit.prevent="trackPublicReport()" class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto">
                    <div class="relative flex-1 sm:w-64">
                        <i data-lucide="ticket" class="absolute left-3.5 top-3.5 w-4 h-4 text-slate-400"></i>
                        <input type="text"
                               x-model="trackCode"
                               placeholder="Lacak tiket (misal: REP-2026-001)"
                               class="w-full rounded-xl border border-slate-200 bg-white py-3 pl-10 pr-3 text-xs font-semibold text-slate-800 outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                    </div>
                    <button type="submit"
                            :disabled="trackLoading"
                            class="px-5 py-3 rounded-xl bg-[#0b2118] hover:bg-emerald-800 text-white text-xs font-bold transition flex items-center justify-center gap-2 shrink-0 disabled:opacity-60">
                        <i data-lucide="search" class="w-4 h-4"></i>
                        <span x-text="trackLoading ? 'Mencari...' : 'Lacak Tiket'"></span>
                    </button>
                </form>
            </div>

            <div x-show="trackError" class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs font-semibold text-rose-700 flex items-center justify-between gap-3">
                <span x-text="trackError"></span>
                <button type="button" @click="trackError = ''" class="text-rose-500 hover:text-rose-700"><i data-lucide="x" class="w-4 h-4"></i></button>
            </div>

            <!-- Public Filter Bar -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div class="flex flex-wrap gap-2">
                    <template x-for="st in ['all', 'Pending', 'Proses', 'Selesai']" :key="'pub-filter-' + st">
                        <button type="button"
                                @click="publicFilterStatus = st"
                                :class="publicFilterStatus === st ? 'bg-[#0b2118] text-white border-[#0b2118]' : 'bg-white text-slate-600 border-slate-200 hover:border-emerald-300'"
                                class="px-4 py-2 rounded-xl border text-xs font-bold transition"
                                x-text="st === 'all' ? 'Semua Status' : st"></button>
                    </template>
                </div>
                <div class="relative w-full sm:w-72">
                    <i data-lucide="search" class="absolute left-3.5 top-3 w-4 h-4 text-slate-400"></i>
                    <input type="search"
                           x-model="publicSearch"
                           placeholder="Cari judul, kategori, atau lokasi..."
                           class="w-full rounded-xl border border-slate-200 bg-white py-2.5 pl-10 pr-3 text-xs font-medium outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                </div>
            </div>

            <!-- Public Reports Grid -->
            <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                <template x-for="item in publicReports" :key="'pub-' + item.id">
                    <article @click="trackedReport = item"
                             class="group cursor-pointer overflow-hidden rounded-[24px] border border-slate-200/80 bg-white shadow-[0_4px_20px_rgba(0,0,0,0.03)] transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:border-emerald-200 flex flex-col">
                        <div class="relative h-40 overflow-hidden bg-slate-100">
                            <img :src="item.foto || 'https://images.unsplash.com/photo-1584467735815-f778f274e296?auto=format&fit=crop&w=600&q=80'"
                                 :alt="item.judul"
                                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                 onerror="this.onerror=null;this.src='https://placehold.co/600x400/e2e8f0/64748b?text=E-Report'">
                            <span class="absolute left-3.5 top-3.5 rounded-full px-3 py-1 text-[10px] font-black uppercase shadow-sm" :class="getStatusBadgeClass(item.status)" x-text="item.status"></span>
                            <span class="absolute right-3.5 bottom-3.5 rounded-lg bg-slate-900/75 backdrop-blur-xs px-2.5 py-1 text-[10px] font-mono font-bold text-white" x-text="item.id"></span>
                        </div>
                        <div class="p-5 flex-1 flex flex-col">
                            <div class="flex items-center justify-between gap-2 text-[10px] font-bold text-slate-400">
                                <span class="text-emerald-700 uppercase tracking-wider" x-text="item.kategori"></span>
                                <span x-text="item.tanggal"></span>
                            </div>
                            <h3 class="mt-2 line-clamp-1 text-sm font-black text-slate-900 group-hover:text-emerald-700 transition" x-text="item.judul"></h3>
                            <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-slate-500 flex-1" x-text="item.deskripsi"></p>
                            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] font-semibold text-slate-500">
                                <span class="truncate flex items-center gap-1.5">
                                    <i data-lucide="map-pin" class="w-3.5 h-3.5 text-emerald-600 shrink-0"></i>
                                    <span class="truncate" x-text="item.lokasi"></span>
                                </span>
                                <span class="text-emerald-700 font-bold shrink-0 ml-2">Detail &rarr;</span>
                            </div>
                        </div>
                    </article>
                </template>
            </div>

            <div x-show="publicReports.length === 0" class="rounded-3xl border border-slate-200 bg-white px-6 py-12 text-center">
                <i data-lucide="inbox" class="mx-auto h-8 w-8 text-slate-300"></i>
                <p class="mt-3 text-sm font-bold text-slate-600">Belum ada pengaduan yang sesuai filter.</p>
            </div>

            <div x-show="publicReportsTotalMatched > 6" class="mt-8 text-center">
                <button type="button"
                        @click="publicShowAll = !publicShowAll"
                        class="px-6 py-3 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-xs font-extrabold text-slate-700 shadow-xs transition">
                    <span x-text="publicShowAll ? 'Tampilkan Lebih Sedikit' : 'Tampilkan Semua (' + publicReportsTotalMatched + ' Laporan)'"></span>
                </button>
            </div>
        </div>

        <!-- WORKFLOW CARDS -->
        <div id="alur-kerja" class="mt-20 border-t border-slate-200/60 pt-16 text-center scroll-mt-24">
            <h2 class="text-xs font-extrabold text-emerald-700 uppercase tracking-widest mb-3">Cara Kerja Sistem</h2>
            <h3 class="text-2xl sm:text-3xl font-black text-slate-900 mb-10 tracking-tight">Alur Penyelesaian Laporan</h3>

            <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto text-left">
                <div class="bg-white p-7 rounded-[28px] border border-slate-200/80 shadow-[0_4px_25px_rgba(0,0,0,0.03)] hover:shadow-xl hover:-translate-y-1.5 hover:border-emerald-200/80 transition-all duration-300 relative group">
                    <div class="w-11 h-11 bg-[#0b2118] text-white rounded-2xl flex items-center justify-center font-black text-sm mb-5 shadow-sm">1</div>
                    <h4 class="font-extrabold text-slate-900 text-lg mb-2">Unggah Pengaduan</h4>
                    <p class="text-xs text-slate-500 leading-relaxed font-normal">Tulis rincian masalah lingkungan beserta lokasi dan foto bukti lampiran pendukung.</p>
                </div>
                <div class="bg-white p-7 rounded-[28px] border border-slate-200/80 shadow-[0_4px_25px_rgba(0,0,0,0.03)] hover:shadow-xl hover:-translate-y-1.5 hover:border-emerald-200/80 transition-all duration-300 relative group">
                    <div class="w-11 h-11 bg-emerald-600 text-white rounded-2xl flex items-center justify-center font-black text-sm mb-5 shadow-sm">2</div>
                    <h4 class="font-extrabold text-slate-900 text-lg mb-2">Verifikasi &amp; Dispatch</h4>
                    <p class="text-xs text-slate-500 leading-relaxed font-normal">Petugas admin memverifikasi laporan lalu menugaskan tim teknis di lapangan.</p>
                </div>
                <div class="bg-white p-7 rounded-[28px] border border-slate-200/80 shadow-[0_4px_25px_rgba(0,0,0,0.03)] hover:shadow-xl hover:-translate-y-1.5 hover:border-emerald-200/80 transition-all duration-300 relative group">
                    <div class="w-11 h-11 bg-teal-600 text-white rounded-2xl flex items-center justify-center font-black text-sm mb-5 shadow-sm">3</div>
                    <h4 class="font-extrabold text-slate-900 text-lg mb-2">Tindak Lanjut &amp; Selesai</h4>
                    <p class="text-xs text-slate-500 leading-relaxed font-normal">Masalah diselesaikan oleh petugas dan hasil penanganan diunggah ke sistem secara publik.</p>
                </div>
            </div>
        </div>
    </div>
</section>
