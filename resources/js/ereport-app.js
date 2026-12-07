const DEFAULT_CATEGORIES = ['Infrastruktur', 'Kebersihan', 'Fasilitas Publik', 'Keamanan', 'Lainnya'];

function readBootstrapData() {
    const element = document.getElementById('ereport-bootstrap');
    if (!element) {
        return {};
    }
    try {
        return JSON.parse(element.textContent || '{}');
    } catch {
        return {};
    }
}

export function createReportApp() {
    const boot = readBootstrapData();
    const initialUser = boot.user || {
        id: null,
        nama: 'Budi Santoso',
        nik: '3201982736450001',
        email: 'budi@warga.id',
        phone: '0812-3456-7890',
        kelurahan: 'Sukamaju',
        rtRw: 'RT 03 / RW 04',
        domisili: 'RT 03 / RW 04 Kelurahan Sukamaju',
        role: 'warga',
        initial: 'BS',
        avatar: '',
    };

    return {
        currentPage: boot.initialPage || 'landing',
        previousPage: 'landing',
        isLoggedIn: Boolean(boot.initialLoggedIn),
        authenticated: Boolean(boot.authenticated),
        role: boot.initialRole || 'warga',
        csrfToken: boot.csrfToken || document.querySelector('meta[name="csrf-token"]')?.content || '',
        routes: boot.routes || {
            home: '/',
            login: '/login',
            register: '/register',
            wargaDashboard: '/warga/dashboard',
            adminDashboard: '/admin/dashboard',
            exportCsv: '/api/laporans/export',
        },
        categories: Array.isArray(boot.categories) && boot.categories.length > 0 ? boot.categories : DEFAULT_CATEGORIES,

        // UI & Modals State
        mobileMenuOpen: false,
        mobileSidebarOpen: false,
        showNotifications: false,
        notificationsRead: false,
        showHelpModal: false,
        showPasswordLogin: false,
        showPasswordRegister: false,
        lightboxImage: '',
        lightboxCaption: '',
        confirmDeleteTarget: null,
        isSubmitting: false,
        isDragOver: false,
        formError: '',
        toasts: [],

        // Isolated View Filters
        publicFilterStatus: 'all',
        publicSearch: '',
        publicShowAll: false,
        wargaFilterStatus: 'all',
        wargaSearch: '',
        adminDashboardSearch: '',
        adminFilterStatus: 'all',
        adminFilterCategory: 'all',
        adminSearch: '',

        // Tracker State
        trackCode: '',
        trackLoading: false,
        trackError: '',
        trackedReport: null,

        // Detail & Forms State
        selectedReport: null,
        adminStatusDraft: 'Pending',
        adminTanggapan: '',
        adminResponderDraft: '',
        adminCompletionPhotoFile: null,
        adminCompletionPhotoPreview: '',
        removeCompletionPhoto: false,
        newComment: '',
        profileTab: 'personal',
        editingReportDbId: null,
        editingReportCode: null,
        showOfficerForm: false,

        currentUser: { ...initialUser },
        profileForm: {
            nama: initialUser.nama || '',
            phone: initialUser.phone || '',
            domisili: initialUser.domisili || '',
        },
        profileAvatarFile: null,
        profileAvatarPreview: initialUser.avatar || '',

        passwordForm: {
            currentPassword: '',
            newPassword: '',
            confirmPassword: '',
        },
        registration: {
            nik: '',
            nama: '',
            email: '',
            phone: '',
            password: '',
            passwordConfirmation: '',
            kelurahan: '',
            rtRw: '',
        },
        loginForm: {
            identifier: '',
            password: '',
        },
        newReport: {
            judul: '',
            kategori: 'Infrastruktur',
            rtRw: '',
            lokasi: '',
            deskripsi: '',
            fotoPreview: '',
            fotoFile: null,
            removeFoto: false,
        },
        officerForm: {
            nama: '',
            bidang: 'Infrastruktur',
            status: 'Aktif',
        },

        officers: Array.isArray(boot.officers) ? boot.officers : [],
        reports: Array.isArray(boot.reports) ? boot.reports : [],

        init() {
            this.setupIconObserver();
            this.refreshIcons();

            window.addEventListener('popstate', () => {
                const path = window.location.pathname;
                let targetPage = 'landing';
                if (path === '/login') {
                    targetPage = 'login';
                } else if (path === '/register') {
                    targetPage = 'register';
                } else if (path === '/warga/dashboard') {
                    targetPage = 'warga-dashboard';
                } else if (path === '/admin/dashboard') {
                    targetPage = 'admin-dashboard';
                }
                this.navigate(targetPage, false);
            });

            this.$watch('currentPage', () => {
                this.mobileMenuOpen = false;
                this.mobileSidebarOpen = false;
                this.showNotifications = false;
                this.formError = '';
                this.refreshIcons();
            });

            this.$watch('profileTab', () => {
                this.formError = '';
            });
        },

        setupIconObserver() {
            if (this._iconObserverAttached) return;
            this._iconObserverAttached = true;
            let scheduled = false;

            const observer = new MutationObserver(() => {
                if (scheduled) return;
                scheduled = true;
                requestAnimationFrame(() => {
                    scheduled = false;
                    if (window.lucide && typeof window.lucide.createIcons === 'function' && document.querySelector('[data-lucide]')) {
                        window.lucide.createIcons();
                    }
                });
            });

            observer.observe(document.body, { childList: true, subtree: true });
        },

        refreshIcons() {
            this.$nextTick(() => {
                if (window.lucide && typeof window.lucide.createIcons === 'function') {
                    window.lucide.createIcons();
                }
            });
        },

        navigate(page, syncHistory = true) {
            let targetPage = page;

            if (this.isLoggedIn && (targetPage === 'login' || targetPage === 'register')) {
                targetPage = this.role === 'admin' ? 'admin-dashboard' : 'warga-dashboard';
            } else if (this.isLoggedIn && this.role === 'warga' && targetPage.startsWith('admin-')) {
                targetPage = 'warga-dashboard';
            } else if (this.isLoggedIn && this.role === 'admin' && targetPage.startsWith('warga-')) {
                targetPage = 'admin-dashboard';
            } else if (!this.isLoggedIn && (targetPage.startsWith('warga-') || targetPage.startsWith('admin-'))) {
                targetPage = 'login';
            }

            if (this.currentPage !== targetPage && !targetPage.includes('detail-pengaduan')) {
                this.previousPage = this.currentPage;
            }
            this.currentPage = targetPage;

            if (syncHistory && window.history && typeof window.history.pushState === 'function') {
                const urlMap = {
                    landing: this.routes.home || '/',
                    login: this.routes.login || '/login',
                    register: this.routes.register || '/register',
                    'warga-dashboard': this.routes.wargaDashboard || '/warga/dashboard',
                    'admin-dashboard': this.routes.adminDashboard || '/admin/dashboard',
                };
                if (urlMap[targetPage] && window.location.pathname !== urlMap[targetPage]) {
                    window.history.pushState({ page: targetPage }, '', urlMap[targetPage]);
                }
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        goBackFromDetail() {
            const fallback = this.role === 'admin' ? 'admin-dashboard' : 'warga-dashboard';
            const target = this.previousPage && !this.previousPage.includes('detail') ? this.previousPage : fallback;
            this.navigate(target);
        },

        updateCsrf(token) {
            if (!token) return;
            this.csrfToken = token;
            const meta = document.querySelector('meta[name="csrf-token"]');
            if (meta) {
                meta.setAttribute('content', token);
            }
        },

        async apiFetch(url, { method = 'GET', body = null, isFormData = false, _retriedCsrf = false } = {}) {
            const headers = {
                Accept: 'application/json',
                'X-CSRF-TOKEN': this.csrfToken,
            };

            if (!isFormData && body !== null) {
                headers['Content-Type'] = 'application/json';
            }

            const response = await fetch(url, {
                method,
                headers,
                credentials: 'same-origin',
                body: body === null ? null : (isFormData ? body : JSON.stringify(body)),
            });

            if (response.status === 419 && !_retriedCsrf) {
                const csrfResponse = await fetch('/api/auth/csrf', {
                    headers: { Accept: 'application/json' },
                    credentials: 'same-origin',
                });
                if (csrfResponse.ok) {
                    const csrfPayload = await csrfResponse.json().catch(() => ({}));
                    if (csrfPayload.csrfToken) {
                        this.updateCsrf(csrfPayload.csrfToken);
                        return this.apiFetch(url, { method, body, isFormData, _retriedCsrf: true });
                    }
                }
            }

            let payload = {};
            const contentType = response.headers.get('content-type') || '';
            if (contentType.includes('application/json')) {
                payload = await response.json().catch(() => ({}));
            }

            if (response.status === 401) {
                this.authenticated = false;
                this.isLoggedIn = false;
                this.navigate('login');
                const error = new Error('Sesi login Anda telah berakhir. Silakan masuk kembali.');
                error.status = 401;
                error.payload = payload;
                throw error;
            }

            if (!response.ok) {
                const firstFieldError = payload.errors
                    ? Object.values(payload.errors).flat()[0]
                    : null;
                const message = firstFieldError || payload.message || 'Terjadi kesalahan saat memproses permintaan.';
                const error = new Error(message);
                error.status = response.status;
                error.payload = payload;
                throw error;
            }

            return payload;
        },

        async ensureAuthenticated(targetRole = null) {
            if (this.authenticated) {
                return true;
            }

            const desiredRole = targetRole || this.role || 'warga';
            const payload = await this.apiFetch('/api/auth/demo', {
                method: 'POST',
                body: { role: desiredRole },
            });
            this.applyAuthPayload(payload);
            return true;
        },

        applyAuthPayload(payload) {
            this.updateCsrf(payload.csrfToken);
            this.authenticated = Boolean(payload.authenticated);
            this.isLoggedIn = Boolean(payload.authenticated);
            this.role = payload.role || 'warga';
            this.notificationsRead = false;
            this.showNotifications = false;
            this.formError = '';
            if (payload.user) {
                this.currentUser = { ...payload.user };
                this.profileForm = {
                    nama: this.currentUser.nama || '',
                    phone: this.currentUser.phone || '',
                    domisili: this.currentUser.domisili || '',
                };
                this.profileAvatarPreview = this.currentUser.avatar || '';
            }
            if (Array.isArray(payload.reports)) {
                this.reports = payload.reports;
            }
            if (Array.isArray(payload.officers)) {
                this.officers = payload.officers;
            }
        },

        upsertReport(report) {
            if (!report) return;
            const index = this.reports.findIndex(item => item.dbId === report.dbId || item.id === report.id);
            if (index >= 0) {
                this.reports.splice(index, 1, report);
            } else {
                this.reports.unshift(report);
            }
            if (this.selectedReport && (this.selectedReport.dbId === report.dbId || this.selectedReport.id === report.id)) {
                this.selectedReport = report;
                this.syncAdminDetailDrafts(report);
            }
        },

        isOwnReport(report) {
            if (!report) return false;
            if (this.currentUser.id) {
                return report.pelaporId === this.currentUser.id;
            }
            return report.pelapor === this.currentUser.nama;
        },

        // Computed Getters
        get myReports() {
            return this.reports.filter(r => this.isOwnReport(r));
        },

        get filteredMyReports() {
            const query = this.wargaSearch.trim().toLowerCase();
            return this.myReports.filter(r => {
                const matchStatus = this.wargaFilterStatus === 'all' || r.status === this.wargaFilterStatus;
                const matchQuery = !query ||
                    r.judul.toLowerCase().includes(query) ||
                    r.id.toLowerCase().includes(query) ||
                    r.lokasi.toLowerCase().includes(query);
                return matchStatus && matchQuery;
            });
        },

        get publicReports() {
            const query = this.publicSearch.trim().toLowerCase();
            const list = this.reports.filter(r => {
                const matchStatus = this.publicFilterStatus === 'all' || r.status === this.publicFilterStatus;
                const matchQuery = !query ||
                    r.judul.toLowerCase().includes(query) ||
                    r.lokasi.toLowerCase().includes(query) ||
                    r.kategori.toLowerCase().includes(query) ||
                    r.id.toLowerCase().includes(query);
                return matchStatus && matchQuery;
            });
            return this.publicShowAll ? list : list.slice(0, 6);
        },

        get publicReportsTotalMatched() {
            const query = this.publicSearch.trim().toLowerCase();
            return this.reports.filter(r => {
                const matchStatus = this.publicFilterStatus === 'all' || r.status === this.publicFilterStatus;
                const matchQuery = !query ||
                    r.judul.toLowerCase().includes(query) ||
                    r.lokasi.toLowerCase().includes(query) ||
                    r.kategori.toLowerCase().includes(query) ||
                    r.id.toLowerCase().includes(query);
                return matchStatus && matchQuery;
            }).length;
        },

        get adminDashboardReports() {
            const query = this.adminDashboardSearch.trim().toLowerCase();
            const list = this.reports.filter(r => {
                if (!query) return true;
                return r.judul.toLowerCase().includes(query) ||
                    r.pelapor.toLowerCase().includes(query) ||
                    r.lokasi.toLowerCase().includes(query) ||
                    r.id.toLowerCase().includes(query);
            });
            return list.slice(0, 6);
        },

        get adminFilteredReports() {
            const query = this.adminSearch.trim().toLowerCase();
            return this.reports.filter(r => {
                const matchStatus = this.adminFilterStatus === 'all' || r.status === this.adminFilterStatus;
                const matchCategory = this.adminFilterCategory === 'all' || r.kategori === this.adminFilterCategory;
                const matchQuery = !query ||
                    r.judul.toLowerCase().includes(query) ||
                    r.lokasi.toLowerCase().includes(query) ||
                    r.pelapor.toLowerCase().includes(query) ||
                    r.id.toLowerCase().includes(query);
                return matchStatus && matchCategory && matchQuery;
            });
        },

        get pendingCount() {
            return this.reports.filter(r => r.status === 'Pending').length;
        },

        get completionRate() {
            if (this.reports.length === 0) return 0;
            const finished = this.reports.filter(r => r.status === 'Selesai').length;
            return Math.round((finished / this.reports.length) * 100);
        },

        get monthlyTrend() {
            const now = new Date();
            const buckets = [];
            const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];

            for (let i = 5; i >= 0; i--) {
                const d = new Date(now.getFullYear(), now.getMonth() - i, 1);
                const key = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`;
                buckets.push({
                    key,
                    name: monthNames[d.getMonth()],
                    count: 0,
                    heightPct: 10,
                });
            }

            this.reports.forEach(r => {
                const iso = (r.tanggalIso || '').slice(0, 7);
                const bucket = buckets.find(b => b.key === iso);
                if (bucket) {
                    bucket.count += 1;
                }
            });

            const maxCount = Math.max(1, ...buckets.map(b => b.count));
            return buckets.map(b => ({
                ...b,
                heightPct: b.count === 0 ? 8 : Math.max(18, Math.round((b.count / maxCount) * 100)),
            }));
        },

        get categoryBreakdown() {
            const total = Math.max(1, this.reports.length);
            return this.categories.map(cat => {
                const count = this.reports.filter(r => r.kategori === cat).length;
                return {
                    name: cat,
                    count,
                    pct: Math.round((count / total) * 100),
                };
            });
        },

        get detailStepIndex() {
            if (!this.selectedReport) return 0;
            switch (this.selectedReport.status) {
                case 'Pending': return 1;
                case 'Proses': return 2;
                case 'Selesai':
                case 'Ditolak': return 3;
                default: return 0;
            }
        },

        // Auth Actions
        async setRole(newRole) {
            if (this.isSubmitting) return;
            this.isSubmitting = true;
            try {
                const payload = await this.apiFetch('/api/auth/demo', {
                    method: 'POST',
                    body: { role: newRole },
                });
                this.applyAuthPayload(payload);
                this.navigate(newRole === 'admin' ? 'admin-dashboard' : 'warga-dashboard');
                this.showToast(payload.message || `Mode ${newRole.toUpperCase()} aktif.`, 'info', 'refresh-cw');
            } catch (error) {
                this.showToast(error.message, 'error', 'circle-alert');
            } finally {
                this.isSubmitting = false;
            }
        },

        async login() {
            this.formError = '';
            if (!this.loginForm.identifier.trim() || !this.loginForm.password) {
                this.formError = 'Email/NIK dan kata sandi wajib diisi.';
                return;
            }

            this.isSubmitting = true;
            try {
                const payload = await this.apiFetch('/api/auth/login', {
                    method: 'POST',
                    body: {
                        identifier: this.loginForm.identifier.trim(),
                        password: this.loginForm.password,
                    },
                });
                this.applyAuthPayload(payload);
                this.loginForm = { identifier: '', password: '' };
                this.navigate(this.role === 'admin' ? 'admin-dashboard' : 'warga-dashboard');
                this.showToast(payload.message, 'success', 'circle-check-big');
            } catch (error) {
                this.formError = error.message;
                this.showToast(error.message, 'error', 'circle-alert');
            } finally {
                this.isSubmitting = false;
            }
        },

        async registerCitizen() {
            this.formError = '';
            if (!/^\d{16}$/.test(this.registration.nik)) {
                this.formError = 'NIK harus terdiri dari tepat 16 digit angka.';
                return;
            }
            if (this.registration.password.length < 8) {
                this.formError = 'Kata sandi minimal 8 karakter.';
                return;
            }
            if (this.registration.password !== this.registration.passwordConfirmation) {
                this.formError = 'Konfirmasi kata sandi tidak cocok.';
                return;
            }

            this.isSubmitting = true;
            try {
                const payload = await this.apiFetch('/api/auth/register', {
                    method: 'POST',
                    body: {
                        nik: this.registration.nik,
                        nama: this.registration.nama.trim(),
                        email: this.registration.email.trim(),
                        phone: this.registration.phone.trim(),
                        password: this.registration.password,
                        password_confirmation: this.registration.passwordConfirmation,
                        kelurahan: this.registration.kelurahan,
                        rt_rw: this.registration.rtRw.trim(),
                    },
                });
                this.applyAuthPayload(payload);
                this.registration = {
                    nik: '',
                    nama: '',
                    email: '',
                    phone: '',
                    password: '',
                    passwordConfirmation: '',
                    kelurahan: '',
                    rtRw: '',
                };
                this.navigate('warga-dashboard');
                this.showToast(payload.message, 'success', 'user-check');
            } catch (error) {
                this.formError = error.message;
                this.showToast(error.message, 'error', 'circle-alert');
            } finally {
                this.isSubmitting = false;
            }
        },

        async logout() {
            try {
                const payload = await this.apiFetch('/api/auth/logout', { method: 'POST' });
                this.updateCsrf(payload.csrfToken);
            } catch {
                // Ignore if session already expired
            }
            this.authenticated = false;
            this.isLoggedIn = false;
            this.role = 'warga';
            this.selectedReport = null;
            this.confirmDeleteTarget = null;
            this.editingReportDbId = null;
            this.editingReportCode = null;
            this.notificationsRead = false;
            this.showNotifications = false;
            this.formError = '';
            this.wargaSearch = '';
            this.adminSearch = '';
            this.adminDashboardSearch = '';
            this.currentUser = {
                id: null,
                nama: '',
                nik: '',
                email: '',
                phone: '',
                kelurahan: '',
                rtRw: '',
                domisili: '',
                role: 'warga',
                initial: 'WG',
                avatar: '',
            };
            this.profileForm = { nama: '', phone: '', domisili: '' };
            this.passwordForm = { currentPassword: '', newPassword: '', confirmPassword: '' };
            this.profileAvatarPreview = '';
            this.profileAvatarFile = null;
            this.navigate('landing');
            this.showToast('Sesi akun telah selesai.', 'info', 'log-out');
        },

        // Public Tracker
        async trackPublicReport() {
            const kode = this.trackCode.trim();
            if (!kode) {
                this.trackError = 'Masukkan nomor tiket laporan (contoh: REP-2026-001).';
                return;
            }
            this.trackError = '';
            this.trackLoading = true;
            try {
                const payload = await this.apiFetch(`/api/laporans/track/${encodeURIComponent(kode)}`);
                this.trackedReport = payload.report;
            } catch (error) {
                this.trackedReport = null;
                this.trackError = error.message;
            } finally {
                this.trackLoading = false;
            }
        },

        // Report CRUD & Workflow
        openNewReportForm() {
            this.editingReportDbId = null;
            this.editingReportCode = null;
            this.formError = '';
            this.newReport = {
                judul: '',
                kategori: 'Infrastruktur',
                rtRw: this.currentUser.rtRw || '',
                lokasi: '',
                deskripsi: '',
                fotoPreview: '',
                fotoFile: null,
                removeFoto: false,
            };
            if (this.$refs?.reportPhotoInput) {
                this.$refs.reportPhotoInput.value = '';
            }
            this.navigate('warga-buat');
        },

        cancelReportForm() {
            this.editingReportDbId = null;
            this.editingReportCode = null;
            this.formError = '';
            this.navigate(this.role === 'admin' ? 'admin-dashboard' : 'warga-dashboard');
        },

        handleReportPhotoFile(file) {
            if (!file) return;
            if (!file.type.startsWith('image/')) {
                this.showToast('File bukti harus berupa gambar (JPG, PNG, WEBP).', 'error', 'circle-alert');
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                this.showToast('Ukuran foto maksimal 5MB.', 'error', 'circle-alert');
                return;
            }
            this.newReport.fotoFile = file;
            this.newReport.removeFoto = false;
            const reader = new FileReader();
            reader.onload = e => {
                this.newReport.fotoPreview = e.target.result;
            };
            reader.readAsDataURL(file);
        },

        handleFileUpload(e) {
            const file = e.target.files?.[0];
            this.handleReportPhotoFile(file);
        },

        handleDropFile(e) {
            this.isDragOver = false;
            const file = e.dataTransfer?.files?.[0];
            this.handleReportPhotoFile(file);
        },

        clearReportPhoto() {
            this.newReport.fotoPreview = '';
            this.newReport.fotoFile = null;
            this.newReport.removeFoto = true;
            if (this.$refs?.reportPhotoInput) {
                this.$refs.reportPhotoInput.value = '';
            }
        },

        editReport(report) {
            if (report.status !== 'Pending') {
                this.showToast('Hanya laporan berstatus Pending yang dapat diedit.', 'warning', 'circle-alert');
                return;
            }
            this.editingReportDbId = report.dbId;
            this.editingReportCode = report.id;
            this.formError = '';
            this.newReport = {
                judul: report.judul,
                kategori: report.kategori,
                rtRw: report.rtRw,
                lokasi: report.lokasi,
                deskripsi: report.deskripsi,
                fotoPreview: report.foto || '',
                fotoFile: null,
                removeFoto: false,
            };
            if (this.$refs?.reportPhotoInput) {
                this.$refs.reportPhotoInput.value = '';
            }
            this.navigate('warga-buat');
        },

        async submitReport() {
            this.formError = '';
            this.isSubmitting = true;
            try {
                await this.ensureAuthenticated('warga');
                const formData = new FormData();
                formData.append('judul', this.newReport.judul.trim());
                formData.append('kategori', this.newReport.kategori);
                formData.append('rt_rw', this.newReport.rtRw.trim() || 'RT 01 / RW 01');
                formData.append('lokasi', this.newReport.lokasi.trim());
                formData.append('deskripsi', this.newReport.deskripsi.trim());

                if (this.newReport.fotoFile) {
                    formData.append('foto', this.newReport.fotoFile);
                }
                if (this.newReport.removeFoto) {
                    formData.append('remove_foto', '1');
                }

                let payload;
                if (this.editingReportDbId) {
                    payload = await this.apiFetch(`/api/laporans/${this.editingReportDbId}`, {
                        method: 'POST',
                        body: formData,
                        isFormData: true,
                    });
                } else {
                    payload = await this.apiFetch('/api/laporans', {
                        method: 'POST',
                        body: formData,
                        isFormData: true,
                    });
                }

                this.upsertReport(payload.report);
                this.editingReportDbId = null;
                this.editingReportCode = null;
                this.navigate('warga-dashboard');
                this.showToast(payload.message, 'success', 'circle-check-big');
            } catch (error) {
                this.formError = error.message;
                this.showToast(error.message, 'error', 'circle-alert');
            } finally {
                this.isSubmitting = false;
            }
        },

        requestDeleteReport(report) {
            if (report.status !== 'Pending') {
                this.showToast('Hanya laporan berstatus Pending yang dapat dihapus.', 'warning', 'circle-alert');
                return;
            }
            this.confirmDeleteTarget = report;
        },

        async confirmDeleteReport() {
            if (!this.confirmDeleteTarget) return;
            const target = this.confirmDeleteTarget;
            this.isSubmitting = true;
            try {
                await this.ensureAuthenticated(this.role);
                const payload = await this.apiFetch(`/api/laporans/${target.dbId}`, {
                    method: 'DELETE',
                });
                this.reports = this.reports.filter(item => item.dbId !== target.dbId);
                if (Array.isArray(payload.officers)) {
                    this.officers = payload.officers;
                }
                this.confirmDeleteTarget = null;
                if (this.selectedReport?.dbId === target.dbId) {
                    this.selectedReport = null;
                    this.navigate('warga-dashboard');
                }
                this.showToast(payload.message, 'success', 'trash-2');
            } catch (error) {
                this.showToast(error.message, 'error', 'circle-alert');
            } finally {
                this.isSubmitting = false;
            }
        },

        syncAdminDetailDrafts(report) {
            this.adminStatusDraft = report.status || 'Pending';
            this.adminTanggapan = report.tanggapan || '';
            this.adminResponderDraft = report.petugasResponder || 'Petugas Admin Wilayah';
            this.adminCompletionPhotoFile = null;
            this.adminCompletionPhotoPreview = report.fotoSelesai || '';
            this.removeCompletionPhoto = false;
            if (this.$refs?.completionPhotoInput) {
                this.$refs.completionPhotoInput.value = '';
            }
        },

        viewDetail(report) {
            this.selectedReport = report;
            this.syncAdminDetailDrafts(report);
            this.navigate(this.role === 'admin' ? 'admin-detail-pengaduan' : 'warga-detail-pengaduan');
        },

        async updateQuickStatus(report, status) {
            this.isSubmitting = true;
            try {
                await this.ensureAuthenticated('admin');
                const formData = new FormData();
                formData.append('status', status.toLowerCase());
                if (report.tanggapan) {
                    formData.append('tanggapan', report.tanggapan);
                }
                if (report.petugasResponder) {
                    formData.append('petugas_responder', report.petugasResponder);
                }
                const payload = await this.apiFetch(`/api/laporans/${report.dbId}/respond`, {
                    method: 'POST',
                    body: formData,
                    isFormData: true,
                });
                this.upsertReport(payload.report);
                if (Array.isArray(payload.officers)) {
                    this.officers = payload.officers;
                }
                this.showToast(`Pengaduan ${report.id} diperbarui menjadi ${status}.`, 'success', 'circle-check-big');
            } catch (error) {
                this.showToast(error.message, 'error', 'circle-alert');
            } finally {
                this.isSubmitting = false;
            }
        },

        handleCompletionPhoto(event) {
            const file = event.target.files?.[0];
            if (!file) return;
            if (!file.type.startsWith('image/')) {
                this.showToast('File bukti harus berupa gambar.', 'error', 'circle-alert');
                return;
            }
            if (file.size > 5 * 1024 * 1024) {
                this.showToast('Ukuran foto maksimal 5MB.', 'error', 'circle-alert');
                return;
            }
            this.adminCompletionPhotoFile = file;
            this.removeCompletionPhoto = false;
            const reader = new FileReader();
            reader.onload = e => {
                this.adminCompletionPhotoPreview = e.target.result;
            };
            reader.readAsDataURL(file);
        },

        clearCompletionPhoto() {
            this.adminCompletionPhotoFile = null;
            this.adminCompletionPhotoPreview = '';
            this.removeCompletionPhoto = true;
            if (this.$refs?.completionPhotoInput) {
                this.$refs.completionPhotoInput.value = '';
            }
        },

        async saveAdminResponse() {
            if (!this.selectedReport) return;
            this.isSubmitting = true;
            try {
                await this.ensureAuthenticated('admin');
                const formData = new FormData();
                formData.append('status', this.adminStatusDraft.toLowerCase());
                formData.append('tanggapan', this.adminTanggapan.trim());
                formData.append('petugas_responder', this.adminResponderDraft || 'Petugas Admin Wilayah');
                if (this.adminCompletionPhotoFile) {
                    formData.append('foto_selesai', this.adminCompletionPhotoFile);
                }
                if (this.removeCompletionPhoto) {
                    formData.append('remove_foto_selesai', '1');
                }

                const payload = await this.apiFetch(`/api/laporans/${this.selectedReport.dbId}/respond`, {
                    method: 'POST',
                    body: formData,
                    isFormData: true,
                });

                this.upsertReport(payload.report);
                if (Array.isArray(payload.officers)) {
                    this.officers = payload.officers;
                }
                this.showToast(payload.message, 'success', 'check-check');
            } catch (error) {
                this.showToast(error.message, 'error', 'circle-alert');
            } finally {
                this.isSubmitting = false;
            }
        },

        async addComment() {
            const message = this.newComment.trim();
            if (!this.selectedReport || !message) return;
            this.isSubmitting = true;
            try {
                await this.ensureAuthenticated(this.role);
                const payload = await this.apiFetch(`/api/laporans/${this.selectedReport.dbId}/comments`, {
                    method: 'POST',
                    body: { message },
                });
                this.upsertReport(payload.report);
                this.newComment = '';
                this.showToast('Komentar berhasil dikirim.', 'success', 'message-square');
            } catch (error) {
                this.showToast(error.message, 'error', 'circle-alert');
            } finally {
                this.isSubmitting = false;
            }
        },

        // Officers
        async addOfficer() {
            if (!this.officerForm.nama.trim() || !this.officerForm.bidang.trim()) {
                this.showToast('Lengkapi nama dan bidang petugas.', 'warning', 'triangle-alert');
                return;
            }
            this.isSubmitting = true;
            try {
                await this.ensureAuthenticated('admin');
                const payload = await this.apiFetch('/api/petugas', {
                    method: 'POST',
                    body: {
                        nama: this.officerForm.nama.trim(),
                        bidang: this.officerForm.bidang.trim(),
                        status: this.officerForm.status,
                    },
                });
                this.officers.push(payload.officer);
                this.officerForm = { nama: '', bidang: 'Infrastruktur', status: 'Aktif' };
                this.showOfficerForm = false;
                this.showToast(payload.message, 'success', 'user-plus');
            } catch (error) {
                this.showToast(error.message, 'error', 'circle-alert');
            } finally {
                this.isSubmitting = false;
            }
        },

        async toggleOfficerStatus(officer) {
            try {
                await this.ensureAuthenticated('admin');
                const payload = await this.apiFetch(`/api/petugas/${officer.id}/toggle`, {
                    method: 'PATCH',
                });
                const idx = this.officers.findIndex(o => o.id === officer.id);
                if (idx >= 0) {
                    this.officers.splice(idx, 1, payload.officer);
                }
                this.showToast(payload.message, 'info', 'refresh-cw');
            } catch (error) {
                this.showToast(error.message, 'error', 'circle-alert');
            }
        },

        async assignOfficer(officer, reportDbId, selectEl) {
            if (!reportDbId) return;
            try {
                await this.ensureAuthenticated('admin');
                const payload = await this.apiFetch(`/api/petugas/${officer.id}/assign`, {
                    method: 'POST',
                    body: { laporan_id: Number(reportDbId) },
                });
                this.upsertReport(payload.report);
                if (Array.isArray(payload.officers)) {
                    this.officers = payload.officers;
                }
                this.showToast(payload.message, 'success', 'clipboard-check');
            } catch (error) {
                this.showToast(error.message, 'error', 'circle-alert');
            } finally {
                if (selectEl) {
                    selectEl.value = '';
                }
            }
        },

        // Profile
        navigateToProfile() {
            this.profileForm = {
                nama: this.currentUser.nama || '',
                phone: this.currentUser.phone || '',
                domisili: this.currentUser.domisili || '',
            };
            this.profileAvatarPreview = this.currentUser.avatar || '';
            this.profileAvatarFile = null;
            this.profileTab = 'personal';
            this.navigate(this.role === 'admin' ? 'admin-profil' : 'warga-profil');
        },

        handleProfilePhoto(event) {
            const file = event.target.files?.[0];
            if (!file || !file.type.startsWith('image/')) {
                this.showToast('File pasfoto harus berupa gambar.', 'error', 'circle-alert');
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                this.showToast('Ukuran pasfoto maksimal 2MB.', 'error', 'circle-alert');
                return;
            }
            this.profileAvatarFile = file;
            const reader = new FileReader();
            reader.onload = e => {
                this.profileAvatarPreview = e.target.result;
                this.showToast('Pasfoto profil siap disimpan.', 'info', 'image');
            };
            reader.readAsDataURL(file);
        },

        async saveProfile() {
            this.formError = '';
            this.isSubmitting = true;
            try {
                await this.ensureAuthenticated(this.role);
                const formData = new FormData();
                formData.append('nama', this.profileForm.nama.trim());
                formData.append('phone', this.profileForm.phone.trim());
                formData.append('domisili', this.profileForm.domisili.trim());
                if (this.profileAvatarFile) {
                    formData.append('avatar', this.profileAvatarFile);
                }

                const payload = await this.apiFetch('/api/profile', {
                    method: 'POST',
                    body: formData,
                    isFormData: true,
                });
                this.currentUser = { ...payload.user };
                this.profileAvatarPreview = this.currentUser.avatar || '';
                this.profileAvatarFile = null;
                if (this.$refs?.profileAvatarInput) {
                    this.$refs.profileAvatarInput.value = '';
                }
                if (Array.isArray(payload.reports)) {
                    this.reports = payload.reports;
                }
                this.showToast(payload.message, 'success', 'circle-check-big');
            } catch (error) {
                this.formError = error.message;
                this.showToast(error.message, 'error', 'circle-alert');
            } finally {
                this.isSubmitting = false;
            }
        },

        async changePassword() {
            this.formError = '';
            if (this.passwordForm.newPassword.length < 8) {
                this.formError = 'Kata sandi baru minimal 8 karakter.';
                return;
            }
            if (this.passwordForm.newPassword !== this.passwordForm.confirmPassword) {
                this.formError = 'Konfirmasi kata sandi baru tidak cocok.';
                return;
            }

            this.isSubmitting = true;
            try {
                await this.ensureAuthenticated(this.role);
                const payload = await this.apiFetch('/api/profile/password', {
                    method: 'PUT',
                    body: {
                        current_password: this.passwordForm.currentPassword,
                        new_password: this.passwordForm.newPassword,
                        new_password_confirmation: this.passwordForm.confirmPassword,
                    },
                });
                this.passwordForm = { currentPassword: '', newPassword: '', confirmPassword: '' };
                this.showToast(payload.message, 'success', 'shield-check');
            } catch (error) {
                this.formError = error.message;
                this.showToast(error.message, 'error', 'key-round');
            } finally {
                this.isSubmitting = false;
            }
        },

        async exportReportsCsv() {
            try {
                await this.ensureAuthenticated('admin');
                window.location.href = this.routes.exportCsv || '/api/laporans/export';
                this.showToast('Mengunduh rekap pengaduan CSV...', 'success', 'download');
            } catch (error) {
                this.showToast(error.message, 'error', 'circle-alert');
            }
        },

        printReport() {
            if (!this.selectedReport) return;
            window.print();
        },

        openLightbox(src, caption = '') {
            if (!src) return;
            this.lightboxImage = src;
            this.lightboxCaption = caption;
        },

        showToast(message, type = 'info', icon = 'info') {
            const id = Date.now() + Math.floor(Math.random() * 1000);
            this.toasts.push({ id, message, type, icon });
            this.refreshIcons();
            setTimeout(() => this.removeToast(id), 3800);
        },

        removeToast(id) {
            this.toasts = this.toasts.filter(t => t.id !== id);
        },

        getStatusBadgeClass(status) {
            switch (status) {
                case 'Pending':
                    return 'bg-amber-50 text-amber-700 border border-amber-200/80 font-bold';
                case 'Proses':
                    return 'bg-teal-50 text-teal-800 border border-teal-200/80 font-bold';
                case 'Selesai':
                    return 'bg-emerald-50 text-emerald-700 border border-emerald-200/80 font-bold';
                case 'Ditolak':
                    return 'bg-rose-50 text-rose-700 border border-rose-200/80 font-bold';
                default:
                    return 'bg-slate-50 text-slate-700 border border-slate-200 font-bold';
            }
        },
    };
}
