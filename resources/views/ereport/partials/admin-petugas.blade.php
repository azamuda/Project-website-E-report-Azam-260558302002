<section x-cloak x-show="currentPage === 'admin-petugas'" class="min-h-screen bg-slate-50/70 px-4 py-6 sm:px-8 lg:px-10">
    <div class="mx-auto max-w-[1440px]">
        <header class="mb-7 flex flex-col justify-between gap-4 md:flex-row md:items-center">
            <div>
                <p class="mb-1 text-[10px] font-black uppercase tracking-[0.2em] text-emerald-700">Sumber Daya Lapangan</p>
                <h1 class="text-2xl font-black tracking-tight text-slate-900">Data Petugas</h1>
                <p class="mt-1 text-xs text-slate-400">Kelola status petugas dan penugasan laporan secara real-time.</p>
            </div>
            <button type="button" @click="showOfficerForm = !showOfficerForm" class="flex h-11 items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 text-xs font-bold text-white shadow-md shadow-emerald-600/20 hover:bg-emerald-700 transition">
                <i data-lucide="user-plus" class="h-4 w-4"></i>
                <span x-text="showOfficerForm ? 'Tutup Form' : 'Tambah Petugas'"></span>
            </button>
        </header>

        <form x-show="showOfficerForm" @submit.prevent="addOfficer()" class="mb-5 rounded-[24px] border border-slate-200 bg-white p-5 shadow-sm">
            <div class="grid gap-3 md:grid-cols-[1fr_1fr_180px_auto]">
                <input x-model="officerForm.nama" required minlength="3" placeholder="Nama lengkap petugas" class="rounded-xl border border-slate-200 px-4 py-3 text-xs outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/10">
                <select x-model="officerForm.bidang" required class="rounded-xl border border-slate-200 px-4 py-3 text-xs font-semibold text-slate-700">
                    <option value="Infrastruktur">Infrastruktur</option>
                    <option value="Kebersihan">Kebersihan</option>
                    <option value="Fasilitas Publik">Fasilitas Publik</option>
                    <option value="Keamanan">Keamanan</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
                <select x-model="officerForm.status" class="rounded-xl border border-slate-200 px-4 py-3 text-xs font-semibold text-slate-700">
                    <option value="Aktif">Aktif</option>
                    <option value="Nonaktif">Nonaktif</option>
                </select>
                <button type="submit" :disabled="isSubmitting" class="rounded-xl bg-[#0b2118] px-5 py-3 text-xs font-bold text-white hover:bg-emerald-800 transition disabled:opacity-60">Simpan</button>
            </div>
        </form>

        <div class="overflow-hidden rounded-[24px] border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full min-w-[900px] text-left text-xs">
                    <thead class="bg-slate-50 text-[10px] font-black uppercase tracking-wider text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Petugas</th>
                            <th class="px-6 py-4">Bidang</th>
                            <th class="px-6 py-4">Tugas Aktif</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Penugasan Laporan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <template x-for="officer in officers" :key="officer.id">
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-6 py-5">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#0b2118] text-xs font-black text-white" x-text="officer.initials"></div>
                                        <div>
                                            <p class="font-bold text-slate-900" x-text="officer.nama"></p>
                                            <p class="mt-1 text-[10px] text-slate-400" x-text="officer.email"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 font-semibold text-slate-600" x-text="officer.bidang"></td>
                                <td class="px-6 py-5">
                                    <span class="rounded-lg bg-teal-50 px-2.5 py-1 font-black text-teal-700" x-text="officer.tugas + ' laporan'"></span>
                                </td>
                                <td class="px-6 py-5">
                                    <button type="button" @click="toggleOfficerStatus(officer)" class="inline-flex items-center gap-2 rounded-full px-3 py-1.5 font-black transition" :class="officer.status === 'Aktif' ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-slate-100 text-slate-500 hover:bg-slate-200'">
                                        <span class="h-1.5 w-1.5 rounded-full" :class="officer.status === 'Aktif' ? 'bg-emerald-500' : 'bg-slate-400'"></span>
                                        <span x-text="officer.status"></span>
                                    </button>
                                </td>
                                <td class="px-6 py-5 text-right">
                                    <select @change="assignOfficer(officer, $event.target.value, $event.target)" class="rounded-xl border border-slate-200 px-3 py-2 text-[11px] font-semibold text-slate-600 max-w-xs">
                                        <option value="">Atur tugas laporan...</option>
                                        <template x-for="report in reports.filter(r => r.status !== 'Selesai' && r.status !== 'Ditolak')" :key="'opt-' + officer.id + '-' + report.id">
                                            <option :value="report.dbId" x-text="report.id + ' - ' + report.judul"></option>
                                        </template>
                                    </select>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div x-show="officers.length === 0" class="px-6 py-12 text-center text-xs text-slate-400">Belum ada data petugas.</div>
        </div>
    </div>
</section>
