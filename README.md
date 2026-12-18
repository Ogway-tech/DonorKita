# DonorKita — Temukan Pendonor, Selamatkan Nyawa.

DonorKita adalah aplikasi web berbasis Laravel MVC untuk membantu pasien dan keluarga menemukan pendonor darah. Pengguna yang sudah login dapat membuat dan mengelola permintaan darah, melihat detail kontak pemohon, menghubungi via WhatsApp, serta mendaftarkan profil pendonor. Administrator mengelola seluruh permintaan darah, pengguna, dan data pendonor dari dashboard khusus admin.

Aplikasi ini dibuat untuk memenuhi tugas UAS Pemrograman dengan cakupan materi Laravel: routing, controller, model Eloquent, relasi, migration, factory, seeder, validasi, Blade, middleware, policy/otorisasi, dan pengujian fitur.

---

## Fitur Utama

### Halaman Publik
- Beranda dengan navbar, logo DonorKita, tautan Beranda / Login / Register, hero tagline **"Temukan Pendonor, Selamatkan Nyawa."**, penjelasan cara kerja, statistik publik yang aman, ringkasan permintaan aktif terbaru, dan CTA.
- Data sensitif (kontak, nomor telepon, nama pasien, nama pemohon) **tidak pernah ditampilkan** ke publik.
- Login dan registrasi dengan validasi lengkap serta pesan error berbahasa Indonesia.

### Autentikasi & Otorisasi
- Autentikasi manual di `AuthController` (`Auth::attempt()`, regenerasi sesi saat login/register, invalidasi sesi saat logout).
- Logout hanya melalui `POST /logout` (`@csrf`, tanpa route GET).
- Role disimpan di `users.role` (`admin` / `user`, default `user`).
- Kolom `role` **tidak termasuk `$fillable`** dan tidak pernah diambil dari input form publik; akun admin hanya dibuat lewat seeder.
- Redirect setelah login ditentukan oleh role:
  - **Admin** → `/admin` (Dashboard Admin).
  - **User biasa** → `/dashboard` (Dashboard Pengguna).
- Pengguna biasa yang mencoba mengakses halaman admin mendapat **HTTP 403** melalui middleware `EnsureUserIsAdmin` (alias `admin`).
- Halaman detail permintaan hanya dapat diakses setelah login.

### Dashboard Pengguna
- Statistik: permintaan aktif, terpenuhi, milik sendiri, dan mendesak.
- Daftar permintaan mendesak, permintaan terbaru, dan ringkasan aktivitas permintaan milik pengguna.
- Tautan cepat ke daftar permintaan, `+ Tambah Permintaan`, dan "Permintaan Saya".

### Permintaan Darah
- CRUD permintaan darah: `patient_name`, `blood_type` (A/B/AB/O), `rhesus` (+/-), `bags_needed`, `hospital_name`, `hospital_address` (opsional), `deadline`, `urgency` (`normal`/`urgent`), `contact_name`, `contact_phone`, `notes` (opsional), `status` (`needed`/`fulfilled`).
- `user_id` selalu diambil dari akun yang login dan `status` awal selalu `needed` — keduanya tidak pernah diambil dari input form.
- Daftar permintaan dengan pencarian `q` (nama pasien / rumah sakit), filter golongan darah, rhesus, rumah sakit, status, urgensi, serta urutan `latest` atau `deadline`.
- Paginasi 10 item per halaman dengan `withQueryString()`.
- Detail permintaan: data lengkap, status efektif (Dibutuhkan / Terpenuhi / Kedaluwarsa), tombol WhatsApp (`https://wa.me/...`) dengan nomor yang dinormalisasi, serta tombol Edit/Hapus hanya untuk pemilik atau admin.
- Halaman **Permintaan Saya** (`/permintaan-saya`) hanya menampilkan permintaan milik pengguna login.
- Perubahan status cepat via `PATCH` dengan validasi.
- Hapus hanya via `DELETE` (`@method('DELETE')`) disertai konfirmasi JavaScript.
- Otorisasi server-side melalui `BloodRequestPolicy` — pengguna lain mendapat **403**.

### Kedaluwarsa Otomatis (Opsional)
- Permintaan dengan `status = needed` dan `deadline` sudah lewat otomatis dihitung berstatus efektif **Kedaluwarsa** tanpa menghapus data historis.
- Scope Eloquent: `active()`, `fulfilled()`, `expired()`, `urgent()`.
- Atribut terhitung: `blood_label`, `effective_status`, `effective_status_label`.

### Profil Pendonor (Opsional)
- Satu akun maksimal memiliki satu profil pendonor (unik di database dan dijaga `DonorPolicy::create`).
- Data: `blood_type`, `rhesus`, `contact_phone`, `city`, `availability` (`available`/`unavailable`), `notes`.
- Daftar pendonor dengan pencarian dan filter, tautan WhatsApp, serta pengurutan pendonor "Bersedia Donor" lebih dahulu.
- Pemilik atau admin dapat mengedit/menghapus profil pendonor; pengguna lain mendapat **403**.

### Area Admin (`/admin`, middleware `auth` + `admin`)
- **Dashboard Admin**: total pengguna, total permintaan, permintaan aktif, terpenuhi, kedaluwarsa, mendesak, total pendonor, pendonor tersedia; daftar permintaan terbaru, permintaan mendesak aktif, dan pengguna terbaru.
- **Kelola Permintaan Darah** (`/admin/blood-requests`): lihat seluruh permintaan semua pengguna, filter/pencarian, detail, tambah, edit, ubah status, hapus.
- **Kelola Pengguna** (`/admin/users`): daftar pengguna dengan pencarian dan paginasi; menghapus pengguna biasa (permintaan darah dan profil pendonor ikut terhapus via cascade). Menghapus akun sendiri atau akun admin lain **ditolak**.
- **Kelola Pendonor** (`/admin/donors`): statistik pendonor, filter, edit, dan hapus data pendonor.

### Keamanan
- `BloodRequestPolicy` dan `DonorPolicy` terdaftar eksplisit di `AppServiceProvider`.
- `$fillable` dibatasi; `users.role`, `blood_requests.user_id`, dan `donors.user_id` tidak dapat diisi lewat mass assignment dari form publik.
- Semua form memakai `@csrf`; method spoofing memakai `@method(...)`.
- Validasi server-side di setiap create/update (pesan error berbahasa Indonesia) dan error ditampilkan di form.
- Nomor telepon divalidasi format seluler Indonesia dan dinormalisasi untuk tautan WhatsApp.
- Password di-hash (bcrypt) melalui cast `hashed` / `Hash::make`.
- `.env` tidak di-commit; tidak ada kredensial database yang disimpan di repositori.

---

## Teknologi

- **PHP** 8.3+ (diuji pada PHP 8.5)
- **Laravel** 13
- **Database**: SQLite (default pengembangan) — dapat diganti MySQL/PostgreSQL melalui `.env`
- **Frontend**: Blade + Tailwind CSS v4
- **Asset build**: skrip khusus `scripts/build-assets.mjs` (lihat catatan di bawah)
- **Pengujian**: PHPUnit (`php artisan test`)

### Catatan Build Asset

Build bawaan Vite 8 (`rolldown` native) diblokir oleh Smart App Control di mesin pengembangan ini. Karena itu proyek memakai `scripts/build-assets.mjs` yang mengompilasi `resources/css/app.css` dengan `@tailwindcss/node` + `@tailwindcss/oxide` dan menyalin `resources/js/app.js` ke `public/build/assets/`, lalu menulis `public/build/manifest.json` yang kompatibel dengan direktif `@vite` Laravel.

- `npm run build` → build produksi sekali jalan.
- `npm run dev` → mode watch (membangun ulang saat file berubah).

Folder `public/build` termasuk `.gitignore`, sehingga setelah clone/install Anda perlu menjalankan `npm run build` agar CSS/JS tersedia.

---

## Persyaratan

- PHP >= 8.3 dengan ekstensi `pdo_sqlite`, `mbstring`, `openssl`, `xml`, `ctype`, `fileinfo`, `tokenizer`
- Composer
- Node.js >= 20 dan npm

---

## Cara Instalasi & Menjalankan

```bash
# 1. Install dependensi PHP
composer install

# 2. Salin konfigurasi lingkungan
cp .env.example .env
# Windows PowerShell: Copy-Item .env.example .env

# 3. Buat application key
php artisan key:generate

# 4. Siapkan database SQLite (jika belum ada file database/database.sqlite)
# Windows PowerShell: New-Item database/database.sqlite -ItemType File
# Git Bash/Linux: touch database/database.sqlite

# 5. Buat ulang tabel dan isi data awal (admin, 5 user, 15 permintaan, 4 pendonor)
php artisan migrate:fresh --seed

# 6. Install dependensi frontend dan build asset
npm install
npm run build

# 7. Jalankan server pengembangan
php artisan serve
```

Buka `http://127.0.0.1:8000` di browser.

> **Jika `npm run build` gagal karena Node tidak dikenali di PowerShell**, tambahkan Node ke PATH sesi tersebut terlebih dahulu, contoh:
> `$env:Path = "<lokasi-node>;" + $env:Path`
>
> **Jika mengubah konfigurasi `.env`**, bersihkan cache dengan `php artisan optimize:clear` bila tampilan belum berubah.

### Menggunakan MySQL / PostgreSQL (Opsional)

Ubah bagian berikut di `.env` lalu jalankan `php artisan migrate:fresh --seed`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=donorkita
DB_USERNAME=root
DB_PASSWORD=
```

---

## Akses Login Admin

Halaman login admin **sama dengan halaman login pengguna biasa**, yaitu `/login`. Sistem akan memeriksa role akun dan mengarahkan admin ke dashboard admin.

### 1. Pastikan seeder sudah dijalankan

`AdminSeeder` (dipanggil oleh `DatabaseSeeder`) membuat satu akun administrator dengan kredensial dari `.env`:

```bash
php artisan migrate:fresh --seed
```

### 2. Kredensial admin default

| Peran | Email | Password | URL setelah login |
|---|---|---|---|
| Administrator | `admin@donorkita.test` | `Admin12345` | `http://127.0.0.1:8000/admin` |

### 3. Langkah login admin

1. Jalankan `php artisan serve`, buka `http://127.0.0.1:8000/login`.
2. Masukkan email `admin@donorkita.test` dan password `Admin12345`.
3. Klik **Masuk**. Sistem otomatis mengarahkan ke `/admin` (Dashboard Admin) dan menampilkan pesan *"Login berhasil. Selamat datang kembali, Administrator DonorKita!"*.
4. Menu admin yang tersedia:
   - Dasbor: `/admin`
   - Kelola permintaan: `/admin/blood-requests`
   - Kelola pengguna: `/admin/users`
   - Kelola pendonor: `/admin/donors`
5. Logout melalui tombol **Keluar** di sidebar/navbar (mengirim `POST /logout`).

Jika akun biasa (`role = user`) mencoba membuka `/admin`, aplikasi mengembalikan **HTTP 403** ("Akses ditolak. Halaman ini hanya untuk administrator.").

### 4. Mengubah kredensial admin

Atur variabel berikut di `.env` sebelum menjalankan seeder, lalu jalankan `php artisan migrate:fresh --seed` (atau `php artisan db:seed --class=AdminSeeder`):

```env
DONORKITA_ADMIN_NAME="Administrator DonorKita"
DONORKITA_ADMIN_EMAIL=admin@donorkita.test
DONORKITA_ADMIN_PASSWORD=Admin12345
```

Nilai default juga tersedia di `config/donorkita.php`.

> **Penting untuk produksi:** ganti password default di atas, gunakan password yang kuat, dan atur `APP_ENV=production` serta `APP_DEBUG=false`. Jangan pernah menambahkan akun admin melalui form registrasi publik.

### 5. Akun pengguna demo

| Email | Password | Role |
|---|---|---|
| `user1@donorkita.test` s/d `user5@donorkita.test` | `password` | `user` |

Pengguna demo dapat login di `/login` dan akan diarahkan ke `/dashboard`.

### 6. Akun lain untuk mencoba fitur

- Registrasi akun baru di `/register` → otomatis login sebagai `user` dan diarahkan ke `/dashboard`.
- Setelah login sebagai user, coba akses `/admin` untuk memastikan mendapat 403.
- Untuk menguji kelola admin atas data milik pengguna, login sebagai admin lalu buka menu **Kelola Permintaan**, **Kelola Pengguna**, dan **Kelola Pendonor**.

---

## Ringkasan Route

| Method | URI | Nama Route | Akses |
|---|---|---|---|
| GET | `/` | `home` | Publik |
| GET/POST | `/login` | `login`, `login.submit` | Guest |
| GET/POST | `/register` | `register`, `register.submit` | Guest |
| POST | `/logout` | `logout` | Auth |
| GET | `/dashboard` | `dashboard` | Auth |
| GET/POST | `/blood-requests` | `blood-requests.index`, `.store` | Auth |
| GET | `/blood-requests/create` | `blood-requests.create` | Auth |
| GET | `/blood-requests/{blood_request}` | `blood-requests.show` | Auth |
| GET/PUT/DELETE | `/blood-requests/{blood_request}/edit` & detail | `blood-requests.edit`, `.update`, `.destroy` | Auth + pemilik/admin |
| PATCH | `/blood-requests/{bloodRequest}/status` | `blood-requests.status` | Auth + pemilik/admin |
| GET | `/permintaan-saya` | `blood-requests.my` | Auth |
| GET/POST/PUT/DELETE | `/donors...` | `donors.*` | Auth (profil sendiri; admin boleh kelola) |
| GET | `/admin` | `admin.dashboard` | Auth + admin |
| GET/POST/PUT/DELETE | `/admin/blood-requests...` | `admin.blood-requests.*` | Auth + admin |
| GET/DELETE | `/admin/users...` | `admin.users.*` | Auth + admin |
| GET/PUT/DELETE | `/admin/donors...` | `admin.donors.*` | Auth + admin |

Total: 37 route terdaftar (lihat `php artisan route:list --except-vendor`).

---

## Struktur Penting Proyek

```
app/
  Http/
    Controllers/
      AuthController.php
      HomeController.php
      DashboardController.php
      BloodRequestController.php
      DonorController.php
      Concerns/ValidatesBloodRequests.php
      Concerns/ValidatesDonors.php
      Admin/DashboardController.php
      Admin/BloodRequestController.php
      Admin/UserController.php
      Admin/DonorController.php
    Middleware/EnsureUserIsAdmin.php
  Models/User.php, BloodRequest.php, Donor.php
  Policies/BloodRequestPolicy.php, DonorPolicy.php
  Providers/AppServiceProvider.php
config/donorkita.php
database/
  migrations/  (users + role, blood_requests, donors + index)
  factories/   (UserFactory, BloodRequestFactory, DonorFactory)
  seeders/     (AdminSeeder, UserSeeder, BloodRequestSeeder, DonorSeeder, DatabaseSeeder)
resources/
  css/app.css
  js/app.js
  views/ (home, auth, dashboard, blood-requests, donors, admin, layouts, components, partials)
routes/web.php
scripts/build-assets.mjs
tests/Feature/
  PublicAndAuthTest.php
  BloodRequestTest.php
  DonorTest.php
  AdminManagementTest.php
  SeederTest.php
```

### Skema Database Singkat

- **users**: `id`, `name`, `email` (unik), `email_verified_at`, `password`, `role` (default `user`), `remember_token`, timestamps.
- **blood_requests**: `id`, `user_id` (FK → `users.id`, cascade), `patient_name`, `blood_type`, `rhesus`, `bags_needed`, `hospital_name`, `hospital_address` (nullable), `deadline`, `urgency`, `contact_name`, `contact_phone`, `notes` (nullable), `status` (default `needed`), timestamps. Index pada `blood_type`, `status`, `urgency`, `deadline`.
- **donors**: `id`, `user_id` (FK unik → `users.id`, cascade), `blood_type`, `rhesus`, `contact_phone`, `city`, `availability`, `notes` (nullable), timestamps.

### Data Seeder

`php artisan migrate:fresh --seed` menghasilkan:

- 1 akun admin (`admin@donorkita.test`)
- 5 akun user (`user1@donorkita.test` – `user5@donorkita.test`, password `password`)
- 15 permintaan darah bervariasi (A/B/AB/O, rhesus +/-), 10 aktif (4 mendesak), 3 terpenuhi, 2 kedaluwarsa
- 4 profil pendonor (3 bersedia, 1 tidak bersedia)

Seeder aman dijalankan ulang tanpa menggandakan data.

---

## Pengujian

Jalankan seluruh test fitur dan unit:

```bash
php artisan test
```

Hasil terakhir pada proyek ini: **39 test lulus, 632 assertion** (PHPUnit dengan SQLite in-memory, `RefreshDatabase`).

Cakupan pengujian:

- `tests/Feature/PublicAndAuthTest.php` — halaman publik tanpa data sensitif, redirect guest, registrasi (role injection ditolak), login/logout, redirect berdasarkan role, error validasi.
- `tests/Feature/BloodRequestTest.php` — CRUD, validasi, filter/pencarian/urutan, paginasi + query string, kepemilikan & 403, halaman Permintaan Saya, ubah status, detail + kontak + tautan WhatsApp, logika kedaluwarsa.
- `tests/Feature/DonorTest.php` — satu profil per akun, validasi, filter & tautan WhatsApp, otorisasi pemilik/admin, pengelolaan admin, cascade hapus akun.
- `tests/Feature/AdminManagementTest.php` — login admin + redirect ke `/admin`, 403 untuk user biasa di seluruh area admin, admin CRUD permintaan darah, kelola pengguna (pencarian, statistik, larangan hapus diri/admin lain, cascade), dashboard admin.
- `tests/Feature/SeederTest.php` — kolom & tabel, `$fillable`, jumlah data seeder, password ter-hash, idempotensi seeder, akun demo dapat login, statistik dashboard.
- `tests/Unit/ExampleTest.php` — smoke test unit bawaan.

Pemeriksaan HTTP langsung (server berjalan) juga diverifikasi: halaman publik, CSS/JS dari manifest, CSRF 419 tanpa token, login admin → `/admin`, seluruh halaman admin & user mengembalikan 200, detail permintaan + WhatsApp, logout, login user → `/dashboard`, dan 403 untuk user biasa di `/admin`.

---

## Catatan Pengembangan

- Zona waktu aplikasi `Asia/Jakarta`, locale `id`, faker locale `id_ID`.
- Tanggal deadline di form menggunakan format `Y-m-d\TH:i` dan ditampilkan dengan label WIB.
- Untuk uji coba database bersih: `php artisan migrate:fresh --seed`.
- Untuk membersihkan cache: `php artisan optimize:clear`.
- Jika `php artisan view:cache` dijalankan, bersihkan dengan `php artisan view:clear` setelah mengubah Blade.
- Jangan menjalankan `git init` atau perintah Git dari folder induk pengguna; repositori proyek berada di folder `UAS-Pemrograman` ini.
# DonorKita
