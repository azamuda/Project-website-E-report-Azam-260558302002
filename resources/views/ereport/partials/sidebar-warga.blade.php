<!-- Mobile Top Bar for Warga Portal -->
<div x-cloak x-show="isLoggedIn && role === 'warga' && currentPage !== 'landing'"
     class="lg:hidden sticky top-0 z-30 flex items-center justify-between border-b border-slate-200/80 bg-white/95 backdrop-blur-md px-4 h-16">
    <div class="flex items-center gap-3">
        <button type="button" @click="mobileSidebarOpen = true" class="p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50" aria-label="Buka menu warga">
            <i data-lucide="menu" class="w-5 h-5"></i>
        </button>
        <div class="flex items-center gap-2">
            <div class="flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-600 text-white">
                <i data-lucide="shield-check" class="w-4 h-4"></i>
            </div>
            <div>
                <p class="text-sm font-black tracking-tight text-slate-900 leading-none">E-REPORT</p>
                <p class="text-[9px] font-bold uppercase tracking-widest text-emerald-700">Portal Warga</p>
            </div>
        </div>
    </div>
    <div class="flex items-center gap-2">
        <button type="button" @click="openNewReportForm()" class="px-3 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-bold flex items-center gap-1">
            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
            <span>Lapor</span>
        </button>
        <button type="button" @click="navigateToProfile()" class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#0b2118] text-xs font-black text-emerald-300 overflow-hidden">
            <img x-show="currentUser.avatar" :src="currentUser.avatar" alt="Avatar" class="w-full h-full object-cover">
            <span x-show="!currentUser.avatar" x-text="currentUser.initial"></span>
        </button>
    </div>
</div>

<!-- Mobile Backdrop Overlay -->
<div x-cloak x-show="isLoggedIn && role === 'warga' && currentPage !== 'landing' && mobileSidebarOpen"
     @click="mobileSidebarOpen = false"
     class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-xs lg:hidden"></div>

<!-- Resident Sidebar Drawer / Desktop Fixed Sidebar -->
<aside x-cloak x-show="isLoggedIn && role === 'warga' && currentPage !== 'landing'"
       :class="mobileSidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
       class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col border-r border-[#153427] bg-[#0b2118] shadow-2xl shadow-emerald-950/40 transition-transform duration-300">
    <div class="flex h-20 items-center justify-between border-b border-white/5 px-6">
        <button type="button" @click="navigate('landing')" class="flex items-center gap-3 cursor-pointer group text-left" title="Ke Beranda Publik">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-700 text-white shadow-lg shadow-emerald-900/40 transition group-hover:scale-105">
                <i data-lucide="shield-check" class="h-5 w-5"></i>
            </div>
            <div>
                <p class="text-lg font-black tracking-tight text-white">E-REPORT</p>
                <p class="text-[9px] font-bold uppercase tracking-[0.24em] text-emerald-400/70">Portal Warga</p>
            </div>
        </button>
        <button type="button" @click="mobileSidebarOpen = false" class="lg:hidden p-2 rounded-xl text-slate-400 hover:text-white hover:bg-white/10" aria-label="Tutup menu">
            <i data-lucide="x" class="h-5 w-5"></i>
        </button>
    </div>

    <div class="px-4 pt-5 pb-2">
        <div class="relative">
            <i data-lucide="search" class="absolute left-3.5 top-3 h-3.5 w-3.5 text-emerald-300/40"></i>
            <input type="text"
                   x-model="wargaSearch"
                   @keydown.enter="navigate('warga-dashboard')"
                   placeholder="Cari laporan saya..."
                   class="w-full rounded-xl bg-white/5 border border-white/10 py-2.5 pl-9 pr-3 text-xs text-white placeholder:text-emerald-200/40 focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500/50 transition">
        </div>
    </div>

    <nav class="flex-1 px-4 py-4 overflow-y-auto">
        <p class="px-4 pb-3 text-[10px] font-black uppercase tracking-[0.2em] text-emerald-400/60">Menu Utama</p>
        <div class="space-y-1.5">
            <button type="button" @click="navigate('warga-dashboard')"
                    :class="currentPage === 'warga-dashboard' ? 'bg-[#163a2c] text-emerald-300 border border-emerald-500/20 shadow-md shadow-emerald-950/20 font-bold' : 'text-slate-300 hover:bg-white/5 hover:text-white font-medium'"
                    class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-sm transition-all duration-200">
                <i data-lucide="layout-dashboard" class="h-5 w-5 shrink-0"></i>
                <span>Dashboard Warga</span>
            </button>
            <button type="button" @click="openNewReportForm()"
                    :class="currentPage === 'warga-buat' ? 'bg-[#163a2c] text-emerald-300 border border-emerald-500/20 shadow-md shadow-emerald-950/20 font-bold' : 'text-slate-300 hover:bg-white/5 hover:text-white font-medium'"
                    class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-sm transition-all duration-200">
                <i data-lucide="circle-plus" class="h-5 w-5 shrink-0"></i>
                <span>Buat Pengaduan Baru</span>
            </button>
            <button type="button" @click="wargaFilterStatus = 'all'; navigate('warga-dashboard')"
                    class="flex w-full items-center justify-between rounded-2xl px-4 py-3 text-sm font-medium text-slate-300 transition-all duration-200 hover:bg-white/5 hover:text-white">
                <span class="flex items-center gap-3">
                    <i data-lucide="history" class="h-5 w-5 shrink-0"></i>
                    <span>Riwayat Laporan Saya</span>
                </span>
                <span class="rounded-full bg-white/10 px-2 py-0.5 text-[10px] font-bold text-emerald-200" x-text="myReports.length"></span>
            </button>
            <button type="button" @click="showHelpModal = true; mobileSidebarOpen = false"
                    class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-300 transition-all duration-200 hover:bg-white/5 hover:text-white">
                <i data-lucide="circle-help" class="h-5 w-5 shrink-0"></i>
                <span>Bantuan &amp; Panduan</span>
            </button>
            <button type="button" @click="navigateToProfile()"
                    :class="currentPage === 'warga-profil' ? 'bg-[#163a2c] text-emerald-300 border border-emerald-500/20 shadow-md shadow-emerald-950/20 font-bold' : 'text-slate-300 hover:bg-white/5 hover:text-white font-medium'"
                    class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-sm transition-all duration-200">
                <i data-lucide="settings" class="h-5 w-5 shrink-0"></i>
                <span>Pengaturan Profil</span>
            </button>
            <button type="button" @click="navigate('landing')"
                    class="flex w-full items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-300 transition-all duration-200 hover:bg-white/5 hover:text-white">
                <i data-lucide="home" class="h-5 w-5 shrink-0"></i>
                <span>Beranda Publik</span>
            </button>
        </div>
    </nav>

    <div class="border-t border-white/5 p-4">
        <button type="button" @click="navigateToProfile()" class="flex w-full items-center gap-3 rounded-2xl bg-white/[0.06] border border-white/5 p-3 text-left hover:bg-white/10 transition">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-teal-700 text-sm font-black text-white shadow-sm overflow-hidden">
                <img x-show="currentUser.avatar" :src="currentUser.avatar" alt="Avatar" class="w-full h-full object-cover">
                <span x-show="!currentUser.avatar" x-text="currentUser.initial"></span>
            </div>
            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-bold text-white" x-text="currentUser.nama"></p>
                <p class="text-[11px] font-medium text-emerald-400/80">Warga Terdaftar</p>
            </div>
            <i data-lucide="chevron-right" class="h-4 w-4 text-emerald-300/50"></i>
        </button>
        <button type="button" @click="logout()" class="mt-2.5 flex w-full items-center justify-center gap-3 rounded-xl px-4 py-2.5 text-xs font-bold text-slate-400 transition hover:bg-red-500/10 hover:text-red-300">
            <i data-lucide="log-out" class="h-4 w-4"></i>
            <span>Keluar</span>
        </button>
    </div>
</aside>
