<div align="center">

# Sistem E-Voting Pemilihan Duta Wisata Kakang & Senduk

**Platform Pemungutan Suara Elektronik (E-Voting) Real-Time, Transparan, dan Terproteksi untuk Pemilihan Duta Wisata Kakang & Senduk**

<p align="center">
  <img src="https://img.shields.io/badge/PHP-8.5-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.5" />
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13.x" />
  <img src="https://img.shields.io/badge/Vue_3_+_Inertia-SPA-4FC08D?style=for-the-badge&logo=vuedotjs&logoColor=white" alt="Vue 3 + Inertia SPA" />
  <img src="https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind CSS v4" />
  <br />
  <img src="https://img.shields.io/badge/MySQL_/_MariaDB-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL / MariaDB" />
  <img src="https://img.shields.io/badge/Excel_&_PDF-Export_Ready-10B981?style=for-the-badge" alt="Excel & PDF Export Ready" />
  <img src="https://img.shields.io/badge/Clean_Architecture-Repository_&_Handler-F59E0B?style=for-the-badge" alt="Clean Architecture" />
</p>

</div>

---

## Ringkasan Proyek

Aplikasi **E-Voting Pemilihan Duta Wisata Kakang & Senduk** dirancang untuk menyelenggarakan pemilihan finalis kategori **Kakang** dan **Senduk** secara modern menggunakan arsitektur **Single Page Application (SPA)** berbasis **Laravel**, **Inertia.js v2**, dan **Vue 3**.

Setiap pemilih terdaftar memiliki hak suara terproteksi (**1 suara untuk Kakang** dan **1 suara untuk Senduk**) yang divalidasi menggunakan *Database Transaction* dan *Unique Constraint* untuk mencegah duplikasi suara (*double voting*) maupun *race condition*.

---

## Fitur Utama

### 1. Portal Pemilih (Voter)
* **Landing Page Informasi Sesi:** Menampilkan status sesi pemilihan yang sedang berlangsung beserta jadwal waktu mulai dan selesai (WIB).
* **Registrasi & Autentikasi Pemilih:** Pendaftaran mandiri akun pemilih menggunakan nama lengkap, email, nomor HP, dan kata sandi.
* **Katalog & Pencarian Finalis:** Filter cepat berdasarkan kategori (**Kakang** / **Senduk**) serta pencarian *real-time* berdasarkan nama, nomor peserta, atau asal instansi.
* **Detail Profil Kontestan:** Menampilkan foto, tempat/tanggal lahir, asal sekolah/kampus/instansi, deskripsi singkat, visi, misi, dan prestasi.
* **Kuota Hak Suara Terproteksi:** Setiap pemilih berhak memberikan **1 suara untuk kategori Kakang** dan **1 suara untuk kategori Senduk**, dengan pembeda visual antara kontestan pilihan user (`✓ Pilihan Anda`) dan kontestan lain di kategori yang sama (`Hak Suara Terpakai`).
* **Klasemen Perolehan Suara Real-Time:** Menampilkan peringkat sementara, total suara masuk, dan persentase *progress bar* perolehan suara masing-masing finalis.

### 2. Panel Administrator
* **Dashboard Ringkasan & Statistik:** Menampilkan total kontestan, total pemilih terdaftar, total suara masuk per kategori, serta ringkasan peringkat Kakang & Senduk.
* **Manajemen Data Kontestan (CRUD):** Tambah, ubah, dan hapus data finalis lengkap dengan unggah foto yang otomatis dikompresi dan dikonversi ke format `.webp` agar hemat bandwidth.
* **Manajemen Periode Voting:** Mengatur jadwal waktu mulai & selesai pemilihan serta membuka/menutup sesi voting dengan aturan maksimal 1 periode aktif pada satu waktu.
* **Manajemen Akun Pemilih:** Memantau daftar pemilih terdaftar dengan paginasi, status pemakaian kuota suara (`0/2`, `1/2`, `2/2`), dan penghapusan akun pemilih.
* **Export Laporan Resmi (Excel & PDF):**
  * **Export Excel (`.xlsx`):** Mengunduh rekapitulasi klasemen Kakang & Senduk menggunakan `Maatwebsite/Excel`.
  * **Export PDF (`.pdf`):** Mencetak laporan resmi perolehan suara berukuran A4 Portrait menggunakan `Barryvdh/Laravel-DomPDF`.

---

## Teknologi yang Digunakan

| Komponen | Teknologi |
| :--- | :--- |
| **Backend Framework** | PHP 8.5 + Laravel 13.x |
| **Frontend Stack** | Vue 3 (Composition API) + Inertia.js v2 (SPA) |
| **Styling & Bundler** | Tailwind CSS + Vite 8 |
| **Database** | MySQL / MariaDB |
| **Export Laporan** | `maatwebsite/excel` v4.0 & `barryvdh/laravel-dompdf` v3.1 |
| **Routing Frontend** | Ziggy (`tightenco/ziggy`) |

---

## Struktur Arsitektur Proyek

Proyek ini memisahkan tanggung jawab kode ke dalam pola **Controller – Handler – Repository – Interface – Filter**:

```text
app/
├── Enums/               # Enum Role Pengguna (admin, pemilih) & Kategori (Kakang, Senduk)
├── Exports/             # Class Export laporan Excel (HasilVotingExport)
├── Filters/             # Query Filter pencarian dan kategori kontestan (KontestanFilter)
├── Handlers/            # Business Logic & transaksi (VotingHandler, KontestanHandler, PeriodeVotingHandler)
├── Http/
│   ├── Controllers/
│   │   ├── Admin/       # Controller Panel Administrator (Dashboard, Kontestan, Pemilih, Periode, Laporan)
│   │   └── Pemilih/     # Controller Halaman Pemilih (Home, Voting, Klasemen)
│   ├── Middleware/      # RoleMiddleware & HandleInertiaRequests
│   └── Requests/        # Form Request Validation
├── Interfaces/          # Kontrak Repository (KontestanInterface, VotingInterface, PeriodeVotingInterface)
├── Models/              # Eloquent Models (User, Kontestan, Voting, PeriodeVoting)
├── Repositories/        # Implementasi query database (KontestanRepository, VotingRepository, PeriodeVotingRepository)
└── Traits/              # Trait pemeriksaan role pengguna (HasRole)

resources/
├── js/
│   ├── Components/      # Komponen UI reusable (Button, Modal, Input, Dropdown)
│   ├── Layouts/         # Layout halaman (AdminLayout, PemilihLayout, GuestLayout)
│   └── Pages/           # Halaman Inertia Vue (Welcome, Admin/*, Pemilih/*, Auth/*, Profile/*)
└── views/
    └── exports/         # Template Blade untuk cetak laporan PDF (laporan_voting.blade.php)
```

---

## Panduan Instalasi & Menjalankan Proyek

### 1. Clone Repositori
```bash
git clone https://github.com/username/voting-kakang-senduk.git
cd voting-kakang-senduk
```

### 2. Instal Dependensi PHP & JavaScript
```bash
composer install
npm install
```

### 3. Konfigurasi Environment (`.env`)
```bash
cp .env.example .env
php artisan key:generate
```
Sesuaikan pengaturan database dan zona waktu di dalam file `.env`:
```env
APP_NAME="Voting Kakang Senduk"
APP_TIMEZONE=Asia/Jakarta
APP_LOCALE=id

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_voting_kakang_senduk
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Migrasi Database, Seeder, & Storage Link
```bash
php artisan migrate --seed
php artisan storage:link
```

### 5. Build Aset & Jalankan Server
```bash
# Build produksi & jalankan server Laravel
npm run build
php artisan serve

# Atau jalankan mode pengembangan (Server + Queue + Vite secara bersamaan)
composer run dev
```
Akses aplikasi melalui browser di: **`http://localhost:8000`**

---

## Akun Bawaan (Database Seeder)

Setelah menjalankan `php artisan migrate --seed`, Anda dapat masuk menggunakan akun simulasi berikut:

| Peran (Role) | Email | Kata Sandi |
| :--- | :--- | :--- |
| **Administrator** | `admin@voting.com` | `password123` |
| **Pemilih 1** | `pemilih1@voting.com` | `password123` |
| **Pemilih 2** | `pemilih2@voting.com` | `password123` |

---

## Lisensi

Proyek ini dilisensikan di bawah [MIT License](https://opensource.org/licenses/MIT).
