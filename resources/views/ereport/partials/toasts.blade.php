<div class="fixed top-20 right-4 sm:right-6 z-50 flex flex-col space-y-3 max-w-sm w-full pointer-events-none" aria-live="polite">
    <template x-for="toast in toasts" :key="toast.id">
        <div class="pointer-events-auto p-4 rounded-2xl shadow-2xl border flex items-center gap-3 transition-all duration-300"
             :class="{
                 'bg-emerald-900 text-white border-emerald-700': toast.type === 'success',
                 'bg-amber-900 text-white border-amber-700': toast.type === 'warning',
                 'bg-emerald-950 text-white border-emerald-800': toast.type === 'info',
                 'bg-red-900 text-white border-red-700': toast.type === 'error'
             }">
            <i :data-lucide="toast.icon" class="w-5 h-5 shrink-0"></i>
            <div class="grow text-xs font-semibold leading-snug" x-text="toast.message"></div>
            <button @click="removeToast(toast.id)" class="text-white/60 hover:text-white transition p-1 rounded-lg" aria-label="Tutup notifikasi">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
    </template>
</div>
