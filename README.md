# E-Report — Sistem Layanan Pengaduan & Aspirasi Warga

**E-Report** adalah aplikasi web full-stack berbasis **Laravel 13** yang dirancang untuk memfasilitasi masyarakat dalam menyampaikan pengaduan permasalahan lingkungan secara digital, transparan, dan terstruktur, serta memudahkan petugas atau administrator dalam memverifikasi, menugaskan tim lapangan, dan menindaklanjuti setiap laporan dengan persistensi database.

Project ini disusun sebagai pemenuhan tugas akhir mata kuliah pada **Program Studi Teknologi Rekayasa Perangkat Lunak (TRPL) Semester 1**.

- **Repository GitHub Publik**: [https://github.com/azamuda/Project-website-E-report-Azam-260558302002](https://github.com/azamuda/Project-website-E-report-Azam-260558302002)
- **Live Demo (Custom Domain / Vercel)**: [https://e-report.zamore.my.id](https://e-report.zamore.my.id)

---

## Fitur Utama

### 1. Halaman Publik & Transparansi (Landing Page)
- **Hero Section Modern 2-Kolom**: Informasi layanan aktif 24/7, tombol CTA interaktif (*Buat Pengaduan Sekarang* dan *Lihat Laporan Warga*), trust indicators (`24/7 Layanan Aktif`, `1.500+ Aduan Terselesaikan`, `100% Transparan`), ilustrasi kota asri, serta *floating UI status cards*.
- **Statistik Publik Real-Time**: Ringkasan jumlah total pengaduan, status *Pending*, *Proses*, *Selesai*, serta persentase tingkat penyelesaian langsung dari database.
- **Lacak Tiket & Feed Laporan Publik (`#laporan-publik`)**: Pencarian status pengaduan instan berdasarkan kode tiket (`REP-YYYY-XXX` melalui `GET /api/laporans/track/{kode}`) serta filter status/kata kunci tanpa perlu login.
- **Alur Kerja Transparan**: Penjelasan 3 tahapan pelaporan mulai dari unggah pengaduan, verifikasi & dispatch petugas, hingga tindak lanjut selesai.

### 2. Portal Warga
- **Autentikasi & Registrasi Terhubung Database**: Login menggunakan Email atau NIK 16 digit (dengan rate limiter), registrasi warga baru dengan validasi NIK 16 digit + konfirmasi kata sandi, serta mode demo 1-klik.
- **Dashboard Warga**: Banner sambutan personal, notifikasi aktivitas, kartu KPI yang dapat diklik untuk memfilter status, tabel & kartu mobile riwayat laporan pribadi dengan pencarian cepat.
- **Manajemen Pengaduan & Otorisasi**: Form buat/edit pengaduan dengan kategori, wilayah RT/RW, lokasi detail, unggah drag-and-drop foto bukti (dikonversi aman ke Data URI), serta otorisasi `LaporanPolicy` sehingga warga hanya dapat mengedit/menghapus laporan miliknya yang masih berstatus `Pending`.
- **Detail, Diskusi & Linimasa Pengaduan**: Progress stepper 4 tahap, lightbox zoom foto bukti, linimasa riwayat penanganan, tanggapan resmi petugas, diskusi berlabel role, serta fitur **Cetak / Unduh PDF Bukti Pengaduan**.
- **Pengaturan Profil**: Pembaruan data diri, pasfoto profil, dan ganti kata sandi dengan validasi kata sandi lama.

### 3. Control Center Admin / Petugas
- **Dashboard Administrator**: Statistik ringkasan status pengaduan yang dapat diklik, grafik tren 6 bulan terakhir yang dihitung dinamis dari database, distribusi kategori, tingkat penyelesaian, serta daftar laporan dan sorotan bukti visual terbaru.
- **Kelola Pengaduan**: Filter status (`Semua`, `Pending`, `Proses`, `Selesai`, `Ditolak`), filter 5 kategori, pencarian kata kunci, pembaruan status cepat, dan **Ekspor Data ke CSV** khusus administrator.
- **Panel Respon & Bukti Penanganan**: Admin dapat mengubah status workflow (`Pending`, `Proses`, `Selesai`, `Ditolak`), menugaskan petugas lapangan, mengirim tanggapan resmi, serta mengunggah foto bukti penanganan selesai.
- **Data Petugas Lapangan (`Petugas`)**: Tambah petugas baru, ubah status `Aktif`/`Nonaktif`, dan tugaskan laporan kepada petugas terkait dengan sinkronisasi otomatis jumlah tugas aktif (`tugas_aktif`).

### 4. Skema Database, Policy & Keamanan
- Relasi Eloquent `User` (`hasMany`) ↔ `Laporan` (`belongsTo`), serta tabel `petugas` untuk manajemen tim lapangan.
- Proteksi sesi Laravel + CSRF token rotation & recovery (`GET /api/auth/csrf`), validasi `FormRequest` di setiap endpoint, `LaporanPolicy` untuk kontrol kepemilikan/status/komentar, serta konfigurasi reverse-proxy HTTPS (`trustProxies` + `URL::forceScheme('https')`) dan normalisasi prefix `/api` CGI untuk Vercel.

---

## Akun Demo

Anda dapat mencoba langsung dengan tombol **Mode Warga / Admin** (1-klik) atau login manual pada `/login`:

| Role | Email / NIK | Kata Sandi |
| :--- | :--- | :--- |
| **Administrator** | `admin@gmail.com` | `Password123!` |
| **Warga** | `budi@warga.id` (atau NIK `3201982736450001`) | `Password123!` |

---

## Teknologi yang Digunakan

| Kategori | Teknologi / Library |
| :--- | :--- |
| **Bahasa Pemrograman** | PHP `^8.3` (kompatibel PHP `8.4` / `8.5`) |
| **Framework Backend** | Laravel `^13.17` |
| **Frontend & Interaktivitas** | Blade Partials, Alpine.js `3.x`, Livewire `^4.4` (dependensi proyek) |
| **Styling & Ikon** | Tailwind CSS `^4.0` (`@tailwindcss/vite`), Lucide Icons, Plus Jakarta Sans |
| **Build Tool** | Vite `^8.0` & `laravel-vite-plugin` |
| **Database** | SQLite (default lokal & testing), PostgreSQL (Supabase untuk produksi) |
| **Testing & Code Style** | Pest PHP `^5.3` & Laravel Pint `^1.27` |
| **Deployment** | Vercel (`vercel-php@0.8.0`) & Supabase PostgreSQL |

---

## Prasyarat Perangkat Lunak

Pastikan perangkat Anda telah terpasang:
- **PHP >= 8.3** (dengan ekstensi `pdo_sqlite`, `pdo_pgsql` / `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `gd`)
- **Composer**
- **Node.js >= 18** dan **npm**
- **Git**

---

## Langkah-Langkah Menjalankan Project

### Cara 1: Setup Otomatis (Direkomendasikan)

1. **Clone repository ini:**
   ```bash
   git clone https://github.com/azamuda/Project-website-E-report-Azam-260558302002.git
   cd Project-website-E-report-Azam-260558302002
   ```

2. **Jalankan skrip setup Composer:**
   ```bash
   composer run setup
   ```
   Perintah ini otomatis menginstal dependensi PHP, menyalin `.env.example` ke `.env`, membuat `APP_KEY`, menjalankan migrasi database SQLite, menginstal paket Node.js, dan membuild aset Vite.

3. **Isi data awal (Seeder):**
   ```bash
   php artisan db:seed
   ```

4. **Jalankan server pengembangan:**
   ```bash
   composer run dev
   ```
   Atau jalankan server Laravel saja:
   ```bash
   php artisan serve
   ```
   Buka browser dan akses **`http://127.0.0.1:8000`**.

---

### Cara 2: Setup Manual Langkah demi Langkah

```bash
# 1. Clone repository dan masuk ke direktori project
git clone https://github.com/azamuda/Project-website-E-report-Azam-260558302002.git
cd Project-website-E-report-Azam-260558302002

# 2. Instal dependensi PHP dan JavaScript
composer install
npm install

# 3. Salin konfigurasi environment dan generate application key
cp .env.example .env
php artisan key:generate

# 4. Jalankan migrasi & seeder database (default menggunakan SQLite)
php artisan migrate --force --seed

# 5. Build aset frontend Tailwind CSS v4 & JS dengan Vite
npm run build

# 6. Jalankan aplikasi di server lokal
php artisan serve
```

> **Catatan:** Jika menggunakan Windows PowerShell, ganti `cp .env.example .env` dengan `Copy-Item .env.example .env`. Pada konfigurasi default `.env.example`, aplikasi langsung menggunakan SQLite tanpa perlu instalasi server database tambahan.

---

## Menjalankan Pengujian (Testing) & Formatter

Project ini dilengkapi **32 skenario pengujian otomatis (133 assertions)** menggunakan **Pest PHP** (menggunakan SQLite `:memory:` sesuai `phpunit.xml`) yang mencakup rute, model, seeder, autentikasi, CSRF refresh, validasi email case-insensitive, policy otorisasi & komentar, CRUD pengaduan, manajemen petugas, profil/sandi, ekspor CSV, normalisasi CGI Vercel `/api`, pemrosesan gambar GD PHP 8.5, dan penanganan proxy HTTPS:

```bash
# Menjalankan seluruh unit & feature test
php artisan test --compact
```

Untuk memeriksa dan merapikan gaya penulisan kode PHP sesuai standar Laravel:

```bash
vendor/bin/pint
```

---

## Daftar Rute Aplikasi

### Rute Halaman Web
| Method | URI | Nama Rute | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | Halaman utama (Landing Page publik & Lacak Tiket) |
| `GET` | `/login` | `login` | Halaman masuk warga & admin |
| `GET` | `/register` | `register` | Halaman pendaftaran warga |
| `GET` | `/warga/dashboard` | `warga.dashboard` | Portal dashboard warga |
| `GET` | `/admin/dashboard` | `admin.dashboard` | Control Center dashboard admin |

### Endpoint API Berbasis Sesi (`/api/...`)
| Method | URI | Akses | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/laporans` | Publik | Daftar laporan dengan filter status, kategori, & pencarian |
| `GET` | `/api/laporans/track/{kode}` | Publik | Pelacakan status laporan berdasarkan kode tiket |
| `GET` | `/api/auth/csrf` | Publik | Mengambil / menyegarkan token CSRF sesi aktif |
| `POST` | `/api/auth/login`, `/register`, `/demo`, `/logout` | Publik / Sesi | Autentikasi Email/NIK, registrasi, mode demo, & logout |
| `POST/PUT/DELETE` | `/api/laporans`, `/api/laporans/{laporan}` | Auth | Buat, edit, & hapus pengaduan (dibatasi `LaporanPolicy`) |
| `POST` | `/api/laporans/{laporan}/respond` | Admin | Ubah status (`Pending`/`Proses`/`Selesai`/`Ditolak`), tanggapan, & bukti |
| `POST` | `/api/laporans/{laporan}/comments` | Auth (Pelapor / Admin) | Tambah komentar diskusi pada laporan |
| `GET` | `/api/laporans/export` | Admin | Unduh rekap seluruh laporan dalam format CSV |
| `POST/PATCH` | `/api/petugas`, `/api/petugas/{petugas}/toggle`, `/assign` | Admin | Kelola data petugas lapangan & penugasan laporan |
| `POST/PUT` | `/api/profile`, `/api/profile/password` | Auth | Perbarui profil, pasfoto, & kata sandi |

---

## Struktur Folder Project

Struktur direktori mengikuti standar arsitektur MVC Laravel:

```text
e-report/
├── api/
│   └── index.php                        # Entrypoint serverless PHP untuk deployment Vercel
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php       # Login, register, mode demo, CSRF, dan logout
│   │   │   ├── EreportPageController.php# Render halaman utama & bootstrap data SPA
│   │   │   ├── LaporanController.php    # CRUD laporan, tracking publik, respon admin, CSV
│   │   │   ├── PetugasController.php    # Manajemen petugas lapangan & penugasan
│   │   │   └── ProfileController.php    # Pembaruan profil & ganti kata sandi
│   │   └── Requests/                    # FormRequest validasi input & upload gambar
│   ├── Models/
│   │   ├── Laporan.php                  # Model data pengaduan, kode unik, & relasi pelapor
│   │   ├── Petugas.php                  # Model petugas lapangan & sinkronisasi tugas aktif
│   │   └── User.php                     # Model pengguna (warga & admin)
│   ├── Policies/
│   │   └── LaporanPolicy.php            # Kebijakan otorisasi update, delete, respon, & komentar laporan
│   ├── Providers/
│   │   └── AppServiceProvider.php       # HTTPS URL forcing & rate limiter login
│   └── Support/
│       └── ImageUploadHelper.php        # Kompresi & konversi upload gambar ke Data URI
├── bootstrap/                           # Bootstrap aplikasi, trustProxies, & path serverless
├── config/                              # File konfigurasi aplikasi Laravel
├── database/
│   ├── factories/                       # Factory data dummy (User, Laporan, Petugas)
│   ├── migrations/                      # Skema tabel users, laporans, petugas, cache, jobs
│   └── seeders/                         # Seeder akun admin, warga, petugas, & 20 laporan
├── E-Report-View/                       # Arsip prototipe halaman HTML statis awal
├── public/
│   ├── build/                           # Hasil kompilasi aset Vite (di-generate saat build)
│   ├── images/                          # Gambar ilustrasi Hero Section
│   ├── favicon.svg                      # Ikon tab browser
│   └── index.php                        # Front controller standar Laravel
├── resources/
│   ├── css/app.css                      # Konfigurasi Tailwind CSS v4 (@theme & utilitas)
│   ├── js/
│   │   ├── app.js                       # Entrypoint JavaScript Vite
│   │   └── ereport-app.js               # State & controller Alpine.js terintegrasi API
│   └── views/
│       ├── ereport/partials/            # 16 komponen Blade modular (header, sidebar, landing, dll.)
│       └── welcome.blade.php            # Shell utama aplikasi E-Report
├── routes/
│   ├── console.php                      # Perintah Artisan console
│   └── web.php                          # Definisi rute halaman web & endpoint API sesi
├── tests/
│   ├── Feature/
│   │   ├── EreportApplicationTest.php   # Pengujian rute utama, model, & database seeder
│   │   ├── EreportWorkflowTest.php      # Pengujian end-to-end auth, policy, CRUD, petugas, & HTTPS
│   │   └── ExampleTest.php              # Pengujian respons dasar aplikasi
│   └── Unit/                            # Pengujian unit dasar
├── .env.example                         # Template konfigurasi environment
├── composer.json                        # Dependensi & skrip Composer
├── package.json                         # Dependensi & skrip npm/Vite
├── phpunit.xml                          # Konfigurasi environment pengujian Pest/PHPUnit
├── vercel.json                          # Konfigurasi buildCommand, routing, & runtime Vercel
└── vite.config.js                       # Konfigurasi Vite, Tailwind v4, & font Plus Jakarta Sans
```
