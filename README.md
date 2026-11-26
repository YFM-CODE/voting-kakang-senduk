# Sistem E-Voting Pemilihan Duta Wisata Kakang & Senduk

Aplikasi berbasis web untuk pemungutan suara elektronik (**E-Voting**) Pemilihan Duta Wisata **Kakang & Senduk** secara transparan, akurat, dan *real-time*. Dibangun menggunakan **Laravel 13**, **Inertia.js v2**, **Vue 3**, dan **Tailwind CSS** dengan pendekatan *Clean Architecture* (*Controller – Handler – Repository – Interface – Filter*).

---

## Fitur Utama

### 1. Portal Pemilih (Voter)
* **Landing Page Informasi Sesi:** Menampilkan status sesi pemilihan yang sedang berlangsung beserta jadwal waktu mulai dan selesai (WIB).
* **Registrasi & Autentikasi Pemilih:** Pendaftaran mandiri akun pemilih menggunakan nama lengkap, email, nomor HP, dan kata sandi.
* **Katalog & Pencarian Finalis:** Filter cepat berdasarkan kategori (**Kakang** / **Senduk**) serta pencarian *real-time* berdasarkan nama, nomor peserta, atau asal instansi.
* **Detail Profil Kontestan:** Menampilkan foto, tempat/tanggal lahir, asal sekolah/kampus/instansi, deskripsi singkat, visi, misi, dan prestasi.
* **Kuota Hak Suara Terproteksi:** Setiap pemilih berhak memberikan **1 suara untuk kategori Kakang** dan **1 suara untuk kategori Senduk** (dilindungi dengan transaksi database & *unique constraint* untuk mencegah *double voting* / *race condition*).
* **Klasemen Perolehan Suara Real-Time:** Menampilkan peringkat sementara, total suara masuk, dan persentase perolehan suara masing-masing finalis.

### 2. Panel Administrator
* **Dashboard Ringkasan & Statistik:** Menampilkan total kontestan, total pemilih terdaftar, total suara masuk per kategori, serta ringkasan peringkat Kakang & Senduk.
* **Manajemen Data Kontestan (CRUD):** Tambah, ubah, dan hapus data finalis lengkap dengan unggah foto yang otomatis dikompresi dan diubah ke format `.webp` agar ringan dimuat di browser.
* **Manajemen Periode Voting:** Mengatur jadwal waktu mulai & selesai pemilihan serta membuka/menutup sesi voting dengan aturan maksimal 1 periode aktif pada satu waktu.
* **Manajemen Akun Pemilih:** Memantau daftar pemilih terdaftar dengan paginasi, status pemakaian kuota suara (`0/2`, `1/2`, `2/2`), dan penghapusan akun pemilih.
* **Export Laporan Resmi (Excel & PDF):**
  * **Export Excel (`.xlsx`):** Mengunduh rekapitulasi klasemen Kakang & Senduk menggunakan `Maatwebsite/Excel`.
  * **Export PDF (`.pdf`):** Mencetak laporan resmi perolehan suara berukuran A4 Portrait menggunakan `Barryvdh/Laravel-DomPDF`.

---

## Teknologi yang Digunakan

| Komponen | Teknologi |
| :--- | :--- |
| **Backend Framework** | Laravel 13 (PHP 8.3+) |
| **Frontend Stack** | Vue 3 (Composition API) + Inertia.js v2 |
| **Styling** | Tailwind CSS + Vite |
| **Database** | MySQL / MariaDB (mendukung SQLite untuk pengujian) |
| **Export Laporan** | `maatwebsite/excel` v4.0 & `barryvdh/laravel-dompdf` v3.1 |
| **Routing Frontend** | Ziggy (`tightenco/ziggy`) |

---

## Struktur Arsitektur Proyek

Proyek ini memisahkan tanggung jawab kode ke dalam beberapa lapisan agar mudah dipelihara dan diuji:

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

### Prasyarat
* **PHP** >= 8.3 (dengan ekstensi `gd`, `zip`, `pdo_mysql`, `mbstring`, `xml`)
* **Composer** >= 2.x
* **Node.js** >= 20.x & **NPM**
* **MySQL** / **MariaDB**

### Langkah-langkah Instalasi

1. **Clone repositori ini:**
   ```bash
   git clone https://github.com/username/voting-kakang-senduk.git
   cd voting-kakang-senduk
   ```

2. **Instal dependensi PHP dan JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Salin konfigurasi environment dan buat Application Key:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi koneksi database di file `.env`:**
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

5. **Jalankan migrasi database beserta data awal (Seeder):**
   ```bash
   php artisan migrate --seed
   ```

6. **Buat symbolic link untuk penyimpanan foto kontestan:**
   ```bash
   php artisan storage:link
   ```

7. **Build aset frontend dan jalankan server aplikasi:**
   ```bash
   # Mode produksi / build statis
   npm run build
   php artisan serve

   # Atau mode pengembangan (menjalankan server Laravel, Queue, dan Vite secara bersamaan)
   composer run dev
   ```

8. Buka aplikasi di browser melalui alamat: `http://localhost:8000`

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
