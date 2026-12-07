<header x-cloak
        x-show="!(isLoggedIn && (role === 'admin' || role === 'warga')) || currentPage === 'landing'"
        class="glass-header border-b border-slate-200/80 sticky top-0 z-40 transition-all">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4">
        <button type="button" @click="navigate('landing')" class="flex items-center space-x-3 cursor-pointer group shrink-0 text-left">
            <div class="relative">
                <div class="absolute -inset-1 bg-gradient-to-r from-emerald-600 to-teal-400 rounded-2xl blur opacity-30 group-hover:opacity-75 transition duration-300"></div>
                <div class="relative bg-gradient-to-tr from-emerald-700 via-emerald-600 to-teal-500 text-white p-3 rounded-2xl shadow-lg shadow-emerald-700/20 group-hover:scale-105 transition-transform">
                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                </div>
            </div>
            <div>
                <span class="text-xl font-black tracking-tight text-slate-900 block leading-none">E-REPORT</span>
                <span class="hidden sm:block text-[10px] font-bold text-slate-400 tracking-wider uppercase mt-1">Layanan Pengaduan &amp; Aspirasi Publik</span>
            </div>
        </button>

        <nav x-show="currentPage === 'landing'" class="hidden md:flex items-center space-x-6 text-xs font-bold text-slate-600" aria-label="Navigasi landing page">
            <a href="#statistik" class="hover:text-emerald-700 transition">Statistik</a>
            <a href="#laporan-publik" class="hover:text-emerald-700 transition">Laporan Publik</a>
            <a href="#alur-kerja" class="hover:text-emerald-700 transition">Cara Kerja</a>
        </nav>

        <div class="flex items-center space-x-2 sm:space-x-3">
            <!-- Quick Demo Switcher (visible on md+) -->
            <div class="hidden md:flex items-center bg-slate-100/90 p-1 rounded-2xl border border-slate-200/80 shadow-inner">
                <span class="hidden xl:inline text-[10px] font-extrabold text-slate-400 uppercase tracking-widest px-2">Mode Demo:</span>
                <button type="button" @click="setRole('warga')"
                        :class="isLoggedIn && role === 'warga' ? 'bg-white shadow-sm text-emerald-800 font-extrabold' : 'text-slate-500 hover:text-slate-800 font-semibold'"
                        class="px-3 py-1.5 rounded-xl text-xs transition duration-200 flex items-center gap-1.5">
                    <i data-lucide="users" class="w-3.5 h-3.5"></i>
                    <span>Warga</span>
                </button>
                <button type="button" @click="setRole('admin')"
                        :class="isLoggedIn && role === 'admin' ? 'bg-[#0b2118] shadow-sm text-emerald-300 font-extrabold' : 'text-slate-500 hover:text-slate-800 font-semibold'"
                        class="px-3 py-1.5 rounded-xl text-xs transition duration-200 flex items-center gap-1.5">
                    <i data-lucide="shield-alert" class="w-3.5 h-3.5"></i>
                    <span>Admin</span>
                </button>
            </div>

            <template x-if="isLoggedIn">
                <div class="flex items-center space-x-2 sm:space-x-3">
                    <button type="button" @click="navigate(role === 'admin' ? 'admin-dashboard' : 'warga-dashboard')"
                            :class="currentPage.includes('dashboard') ? 'bg-emerald-50 text-emerald-800 font-bold border border-emerald-200/60' : 'text-slate-600 hover:text-slate-900'"
                            class="px-3.5 py-2 rounded-xl text-xs font-semibold transition flex items-center space-x-1.5">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <span class="hidden sm:inline">Dashboard</span>
                    </button>

                    <template x-if="role === 'warga'">
                        <button type="button" @click="openNewReportForm()" class="hidden sm:flex bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white px-4 py-2 rounded-xl text-xs font-extrabold items-center space-x-1.5 shadow-md shadow-emerald-600/20 transition">
                            <i data-lucide="plus-circle" class="w-4 h-4"></i>
                            <span>Buat Pengaduan</span>
                        </button>
                    </template>

                    <div class="h-6 w-px bg-slate-200 hidden sm:block"></div>

                    <button type="button" @click="navigateToProfile()" class="flex items-center space-x-2 p-1.5 rounded-xl hover:bg-slate-100 transition">
                        <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-emerald-700 to-[#0b2118] text-white flex items-center justify-center font-bold text-xs shadow-sm overflow-hidden">
                            <img x-show="currentUser.avatar" :src="currentUser.avatar" alt="Avatar" class="w-full h-full object-cover">
                            <span x-show="!currentUser.avatar" x-text="currentUser.initial"></span>
                        </div>
                        <div class="text-left hidden lg:block">
                            <span class="block text-xs font-bold text-slate-800" x-text="currentUser.nama"></span>
                            <span class="block text-[10px] text-slate-400 capitalize" x-text="role"></span>
                        </div>
                    </button>

                    <button type="button" @click="logout()" class="p-2 text-slate-400 hover:text-red-600 hover:bg-red-50 rounded-xl transition" title="Keluar">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </div>
            </template>

            <template x-if="!isLoggedIn">
                <div class="hidden sm:flex items-center space-x-2">
                    <button type="button" @click="navigate('login')" class="px-4 py-2.5 text-xs font-bold text-slate-700 hover:text-emerald-700 rounded-xl transition">Masuk</button>
                    <button type="button" @click="navigate('register')" class="bg-[#0b2118] hover:bg-[#133527] text-white px-5 py-2.5 rounded-xl text-xs font-bold shadow-md hover:shadow-lg transition">Daftar Akun</button>
                </div>
            </template>

            <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 transition" aria-label="Menu navigasi">
                <span x-show="!mobileMenuOpen"><i data-lucide="menu" class="w-5 h-5"></i></span>
                <span x-show="mobileMenuOpen" x-cloak><i data-lucide="x" class="w-5 h-5"></i></span>
            </button>
        </div>
    </div>

    <!-- Mobile Dropdown Drawer -->
    <div x-cloak x-show="mobileMenuOpen" @click.outside="mobileMenuOpen = false" class="md:hidden border-t border-slate-200/80 bg-white px-4 py-4 space-y-3 shadow-xl">
        <div x-show="currentPage === 'landing'" class="grid grid-cols-3 gap-2 pb-2 border-b border-slate-100">
            <a href="#statistik" @click="mobileMenuOpen = false" class="text-center py-2 rounded-xl bg-slate-50 text-xs font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">Statistik</a>
            <a href="#laporan-publik" @click="mobileMenuOpen = false" class="text-center py-2 rounded-xl bg-slate-50 text-xs font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">Laporan</a>
            <a href="#alur-kerja" @click="mobileMenuOpen = false" class="text-center py-2 rounded-xl bg-slate-50 text-xs font-bold text-slate-700 hover:bg-emerald-50 hover:text-emerald-700">Cara Kerja</a>
        </div>
        <div class="space-y-1.5">
            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400 px-1">Simulasi Mode Akses</p>
            <div class="grid grid-cols-2 gap-2">
                <button type="button" @click="setRole('warga'); mobileMenuOpen = false" class="py-2.5 px-3 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 hover:border-emerald-300 hover:bg-emerald-50">Mode Warga</button>
                <button type="button" @click="setRole('admin'); mobileMenuOpen = false" class="py-2.5 px-3 rounded-xl bg-[#0b2118] text-xs font-bold text-emerald-300 hover:bg-[#153a2c]">Mode Admin</button>
            </div>
        </div>
        <template x-if="!isLoggedIn">
            <div class="grid grid-cols-2 gap-2 pt-2 border-t border-slate-100">
                <button type="button" @click="navigate('login'); mobileMenuOpen = false" class="py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700">Masuk</button>
                <button type="button" @click="navigate('register'); mobileMenuOpen = false" class="py-2.5 rounded-xl bg-emerald-600 text-xs font-bold text-white">Daftar Akun</button>
            </div>
        </template>
    </div>
</header>
