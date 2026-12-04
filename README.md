# E-Report — Sistem Layanan Pengaduan & Aspirasi Warga

**E-Report** adalah aplikasi web berbasis **Laravel** yang dirancang untuk memfasilitasi masyarakat dalam menyampaikan pengaduan permasalahan lingkungan secara digital, transparan, dan terstruktur, serta memudahkan petugas atau administrator dalam memverifikasi, memantau progres, dan menindaklanjuti setiap laporan.

Project ini disusun sebagai pemenuhan tugas akhir mata kuliah pada **Program Studi Teknologi Rekayasa Perangkat Lunak (TRPL) Semester 1**.

- **Repository GitHub Publik**: [https://github.com/azamuda/Project-website-E-report-Azam-260558302002](https://github.com/azamuda/Project-website-E-report-Azam-260558302002)
- **Live Demo (Vercel)**: [https://e-report-black.vercel.app](https://e-report-black.vercel.app)

---

## Fitur Utama

### 1. Halaman Publik (Landing Page)
- **Hero Section Modern 2-Kolom**: Menampilkan informasi layanan 24/7, tombol CTA interaktif (*Buat Pengaduan Sekarang* dan *Lihat Laporan Warga*), trust indicators (`24/7 Layanan Aktif`, `1.500+ Aduan Terselesaikan`, `100% Transparan`), ilustrasi kota asri ramah lingkungan, serta *floating UI status cards*.
- **Statistik Publik Real-Time**: Menampilkan ringkasan total pengaduan, status *Pending*, *Proses*, *Selesai*, serta persentase tingkat penyelesaian.
- **Alur Kerja Transparan**: Penjelasan 3 tahapan pelaporan mulai dari unggah pengaduan, verifikasi & dispatch, hingga tindak lanjut selesai.

### 2. Portal Warga
- **Autentikasi & Registrasi**: Simulasi masuk dan pendaftaran akun warga dilengkapi validasi NIK 16 digit serta mode demo 1-klik.
- **Dashboard Warga**: Banner sambutan personal, ringkasan statistik pengaduan pribadi, notifikasi aktivitas terbaru, serta tabel riwayat laporan dengan pencarian cepat.
- **Manajemen Pengaduan**: Form buat pengaduan dengan kategori, tagging wilayah RT/RW, lokasi detail, dan unggah preview foto bukti; mendukung **Edit** dan **Hapus** untuk laporan berstatus `Pending`.
- **Detail & Linimasa Pengaduan**: Menampilkan histori penanganan langkah demi langkah, tanggapan resmi petugas, kolom diskusi warga, serta fitur **Cetak / Unduh PDF Bukti Pengaduan**.
- **Pengaturan Profil**: Pembaruan data diri, pasfoto profil, dan ganti kata sandi.

### 3. Control Center Admin / Petugas
- **Dashboard Administrator**: Statistik ringkasan status pengaduan, grafik tren pengaduan bulanan, tingkat penyelesaian keseluruhan, tabel daftar pengaduan, serta kartu laporan berfoto.
- **Kelola Pengaduan**: Filter berdasarkan status (`Semua`, `Pending`, `Proses`, `Selesai`), filter kategori, pencarian kata kunci, pembaruan status cepat, dan **Ekspor Data ke CSV**.
- **Panel Respon & Bukti Penanganan**: Admin dapat mengubah status workflow (`Pending`, `Proses`, `Selesai`, `Ditolak`), mengirim tanggapan resmi, serta mengunggah foto bukti penanganan selesai.
- **Data Petugas Lapangan**: Tambah data petugas baru, ubah status aktif/nonaktif, dan tugaskan laporan kepada petugas terkait.

### 4. Skema Database & Eloquent ORM
- Relasi `One-to-Many` antara `User` (`hasMany`) dan `Laporan` (`belongsTo`).
- Migrasi terstruktur (`users`, `laporans`, `sessions`, `cache`, `jobs`), `Factory`, dan `Seeder` untuk menghasilkan data uji secara otomatis.

---

## Teknologi yang Digunakan

| Kategori | Teknologi / Library |
| :--- | :--- |
| **Bahasa Pemrograman** | PHP `^8.3` (kompatibel PHP `8.4` / `8.5`) |
| **Framework Backend** | Laravel `^13.17` |
| **Komponen Reaktif** | Livewire `^4.4` (dependensi proyek) & Alpine.js `3.x` |
| **Styling & UI** | Tailwind CSS `^4.0` (`@tailwindcss/vite`), Lucide Icons, Plus Jakarta Sans |
| **Build Tool** | Vite `^8.0` & `laravel-vite-plugin` |
| **Database** | SQLite (default lokal & testing), MySQL / PostgreSQL (Supabase untuk produksi) |
| **Testing & Code Style** | Pest PHP `^5.3` & Laravel Pint `^1.27` |
| **Deployment** | Vercel (`vercel-php@0.8.0`) & Supabase PostgreSQL |

---

## Prasyarat Perangkat Lunak

Pastikan perangkat Anda telah terpasang:
- **PHP >= 8.3** (dengan ekstensi `pdo_sqlite`, `pdo_pgsql` / `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`)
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

3. **(Opsional) Isi data awal (Seeder):**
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
php artisan migrate --seed

# 5. Build aset frontend Tailwind CSS v4 dengan Vite
npm run build

# 6. Jalankan aplikasi di server lokal
php artisan serve
```

> **Catatan:** Jika menggunakan Windows PowerShell, ganti `cp .env.example .env` dengan `Copy-Item .env.example .env`. Pada konfigurasi default `.env.example`, aplikasi langsung menggunakan SQLite tanpa perlu instalasi server database tambahan.

---

## Menjalankan Pengujian (Testing) & Formatter

Project ini dilengkapi pengujian otomatis menggunakan **Pest PHP** (menggunakan database SQLite `:memory:` sesuai `phpunit.xml`):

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

| Method | URI | Nama Rute | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `home` | Halaman utama (Landing Page publik) |
| `GET` | `/login` | `login` | Halaman masuk warga & admin |
| `GET` | `/register` | `register` | Halaman pendaftaran warga |
| `GET` | `/warga/dashboard` | `warga.dashboard` | Portal dashboard warga |
| `GET` | `/admin/dashboard` | `admin.dashboard` | Control Center dashboard admin |

---

## Struktur Folder Project

Struktur direktori mengikuti standar arsitektur MVC Laravel:

```text
e-report/
├── api/
│   └── index.php                 # Entrypoint serverless PHP untuk deployment Vercel
├── app/
│   ├── Http/Controllers/         # Base controller Laravel
│   ├── Models/
│   │   ├── Laporan.php           # Model data pengaduan & relasi ke pelapor
│   │   └── User.php              # Model pengguna (warga & admin)
│   └── Providers/
│       └── AppServiceProvider.php
├── bootstrap/                    # Bootstrap aplikasi & konfigurasi path serverless
├── config/                       # File konfigurasi aplikasi Laravel
├── database/
│   ├── factories/                # Factory data dummy (UserFactory, LaporanFactory)
│   ├── migrations/               # Skema tabel users, cache, jobs, dan laporans
│   └── seeders/                  # Seeder akun admin, warga, dan data laporan
├── E-Report-View/                # Kumpulan prototipe halaman HTML statis & aset
├── public/
│   ├── build/                    # Hasil kompilasi aset Vite (CSS & JS)
│   ├── images/                   # Gambar ilustrasi Hero Section
│   ├── favicon.svg               # Ikon tab browser
│   └── index.php                 # Front controller standar Laravel
├── resources/
│   ├── css/app.css               # Konfigurasi Tailwind CSS v4 (@theme & utilitas custom)
│   ├── js/app.js                 # Entrypoint JavaScript Vite
│   └── views/welcome.blade.php   # Antarmuka utama SPA E-Report (Alpine.js + Tailwind)
├── routes/
│   ├── console.php               # Perintah Artisan console
│   └── web.php                   # Definisi rute web aplikasi
├── tests/
│   ├── Feature/                  # Pengujian fitur HTTP, rute, seeder, dan relasi model
│   └── Unit/                     # Pengujian unit dasar
├── .env.example                  # Template konfigurasi environment
├── composer.json                 # Dependensi & skrip Composer
├── package.json                  # Dependensi & skrip npm/Vite
├── phpunit.xml                   # Konfigurasi environment pengujian Pest/PHPUnit
├── vercel.json                   # Konfigurasi routing & runtime Vercel
└── vite.config.js                # Konfigurasi Vite & Laravel font plugin
```
