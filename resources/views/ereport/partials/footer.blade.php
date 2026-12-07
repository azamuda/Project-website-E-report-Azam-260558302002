<footer x-cloak
        x-show="!(isLoggedIn && (role === 'admin' || role === 'warga')) || currentPage === 'landing'"
        class="bg-white border-t border-slate-200/80 py-10 mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8 items-center text-xs text-slate-500">
        <div class="flex items-center space-x-3">
            <div class="w-8 h-8 bg-emerald-600 text-white rounded-xl flex items-center justify-center text-xs font-black shadow-sm">E</div>
            <div>
                <p class="font-extrabold text-slate-800">E-Report</p>
                <p class="text-[11px] text-slate-400">Sistem Pengaduan &amp; Aspirasi Warga</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-start md:justify-center gap-5 font-semibold text-slate-600">
            <a href="#statistik" @click="navigate('landing')" class="hover:text-emerald-700 transition">Statistik</a>
            <a href="#laporan-publik" @click="navigate('landing')" class="hover:text-emerald-700 transition">Lacak Tiket</a>
            <button type="button" x-show="!isLoggedIn" @click="navigate('login')" class="hover:text-emerald-700 transition">Portal Masuk</button>
            <button type="button" x-show="isLoggedIn" x-cloak @click="navigate(role === 'admin' ? 'admin-dashboard' : 'warga-dashboard')" class="hover:text-emerald-700 transition">Dashboard</button>
            <button type="button" @click="showHelpModal = true" class="hover:text-emerald-700 transition">Panduan</button>
        </div>

        <div class="md:text-right text-[11px] text-slate-400 font-medium">
            &copy; 2026 E-Report. Layanan Pengaduan Publik Terpadu.
        </div>
    </div>
</footer>
