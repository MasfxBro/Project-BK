# Sistem Informasi Reward & Punishment BK

Aplikasi web prototype untuk mengelola data reward dan punishment siswa pada lingkungan BK sekolah. Project ini dibuat dengan Laravel 12, Blade, Tailwind CSS v4, dan database MySQL pada konfigurasi lokal saat ini.

Fokus aplikasi adalah sederhana, modern, responsif, dan nyaman dipakai untuk demo internal sekolah.

## Deskripsi

Sistem ini membantu Guru BK dan petugas OSIS/MPK mencatat reward serta punishment siswa. Data yang masuk langsung tersimpan tanpa approval dan dapat dilihat oleh publik melalui halaman pencarian tanpa login.

Perhitungan poin:

- Total Reward dihitung dari seluruh transaksi reward siswa.
- Total Punishment dihitung dari seluruh transaksi punishment siswa.
- Total Akhir = Total Reward + Total Punishment.

## Fitur

- Dashboard Super Admin dan Admin.
- Statistik jumlah siswa aktif, total reward, total punishment, dan grafik reward vs punishment.
- Login role Super Admin dan Admin.
- Admin wajib mengisi identitas petugas saat login.
- Halaman publik Guest tanpa login.
- Search dan filter data siswa berdasarkan nama, kelas, jurusan, dan angkatan.
- Detail publik siswa tanpa data sensitif.
- CRUD data siswa.
- CRUD master kelas dan jurusan.
- CRUD master jenis reward.
- CRUD master jenis punishment.
- Input transaksi reward dan punishment dalam satu form.
- Riwayat reward dan punishment siswa.
- Export PDF dan Excel.
- Audit log aktivitas Admin dan Super Admin.
- Seeder data demo realistis.
- Notifikasi berhasil, error message, loading state, dan empty state.

## Role

### Guest

- Tidak perlu login.
- Dapat melihat halaman publik.
- Dapat menggunakan search dan filter.
- Dapat membuka detail siswa.
- Tidak dapat melihat data pribadi sensitif.

### Admin

- Login menggunakan akun Admin bersama.
- Saat login wajib mengisi identitas petugas:
  - Nama petugas
  - Kelas petugas
  - NIS petugas
- Hanya dapat input transaksi reward dan punishment.
- Aktivitas dicatat pada audit log.
- Tidak memiliki akses kelola master data.

### Super Admin

- Login sebagai Guru BK.
- Memiliki akses penuh ke sistem.
- Mengelola master data.
- Mengelola data siswa.
- Mengelola reward dan punishment.
- Melihat audit log.
- Melakukan export laporan.

## Struktur Project

Struktur utama yang digunakan:

```text
app/
  Http/
    Controllers/
      Admin/
      Auth/
      Public/
    Middleware/
    Requests/
      Admin/
      Auth/
      Public/
  Models/
  Services/
    Audit/
    Auth/
    Input/
  Support/
    Filters/

database/
  factories/
  migrations/
  seeders/

resources/
  css/
  js/
  views/
    admin/
    auth/
    components/
    exports/
    layouts/
    public/

routes/
  web.php
```

Komponen penting:

- `app/Models/Student.php`
- `app/Models/RewardType.php`
- `app/Models/PunishmentType.php`
- `app/Models/RewardRecord.php`
- `app/Models/PunishmentRecord.php`
- `app/Models/AuditLog.php`
- `app/Services/Input/RewardPunishmentInputService.php`
- `app/Services/Audit/AuditLogger.php`
- `app/Services/Auth/AdminOfficerSession.php`
- `app/Support/Filters/StudentFilter.php`
- `app/Support/Filters/TransactionRecordFilter.php`

## Cara Install

Pastikan environment tersedia:

- PHP 8.2 atau lebih baru
- Composer
- Node.js dan npm
- MySQL/MariaDB
- Web server lokal seperti Laragon

Langkah instalasi:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bk20_prototype
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan migration dan seeder:

```bash
php artisan migrate --seed
```

Jalankan frontend development:

```bash
npm run dev
```

Jalankan server Laravel jika tidak menggunakan virtual host Laragon:

```bash
php artisan serve
```

Build asset production:

```bash
npm run build
```

## Cara Login

Seeder membuat akun demo berikut:

### Super Admin

```text
Email    : superadmin@example.com
Password : password
```

### Admin

```text
Email    : admin@example.com
Password : password
```

Saat login sebagai Admin, isi juga identitas petugas pada form login. Identitas ini hanya digunakan untuk audit log dan tidak disimpan sebagai data master.

## Seeder

Seeder utama berada di:

```text
database/seeders/DatabaseSeeder.php
```

Data demo yang dibuat:

- 300 siswa
- 12 kelas
- 3 angkatan aktif
- 20 jenis reward atau lebih
- 20 jenis punishment
- 1000 transaksi reward
- 700 transaksi punishment
- Audit log demo
- Akun Super Admin dan Admin

Menjalankan ulang seeder:

```bash
php artisan db:seed
```

Jika ingin reset database dari awal:

```bash
php artisan migrate:fresh --seed
```

Perhatian: `migrate:fresh` akan menghapus seluruh data yang ada.

## Export

Export tersedia untuk Super Admin melalui halaman data terkait.

Format export:

- PDF menggunakan DomPDF.
- Excel menggunakan Laravel Excel.

Jenis export:

- Export data siswa.
- Export data reward.
- Export data punishment.
- Export dapat mengikuti filter kelas, jurusan, angkatan, dan jenis transaksi sesuai halaman.

View export berada di:

```text
resources/views/exports/
```

Controller export:

```text
app/Http/Controllers/Admin/ReportExportController.php
```

## Library yang Digunakan

Backend:

- Laravel 12
- Laravel Breeze
- DomPDF (`barryvdh/laravel-dompdf`)
- Laravel Excel (`maatwebsite/excel`)
- Carbon

Frontend:

- Blade
- Tailwind CSS v4
- Alpine.js
- ApexCharts
- Lucide Icons
- SweetAlert2
- Vite

Development:

- Faker
- Laravel Pint
- PHPUnit
- Laravel Pail

## Konfigurasi

Konfigurasi utama:

- `.env` untuk environment, database, session, cache, dan mail.
- `config/bk.php` untuk konfigurasi khusus aplikasi BK.
- `routes/web.php` untuk seluruh route web.
- `vite.config.js` untuk build asset frontend.

Rekomendasi local:

```env
APP_ENV=local
APP_DEBUG=true
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Rekomendasi production:

```env
APP_ENV=production
APP_DEBUG=false
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

Setelah mengubah konfigurasi production, jalankan:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Database

Database lokal saat ini dikonfigurasi menggunakan MySQL:

```env
DB_CONNECTION=mysql
DB_DATABASE=bk20_prototype
```

Tabel utama:

- `users`
- `students`
- `majors`
- `classrooms`
- `reward_types`
- `punishment_types`
- `reward_records`
- `punishment_records`
- `audit_logs`
- `settings`

Relasi utama:

- Satu jurusan memiliki banyak kelas.
- Satu kelas memiliki banyak siswa.
- Satu siswa memiliki banyak reward record.
- Satu siswa memiliki banyak punishment record.
- Satu reward record mengacu ke satu reward type.
- Satu punishment record mengacu ke satu punishment type.
- Audit log dapat terkait ke user.

Index performa tersedia pada migration:

```text
database/migrations/2026_07_06_000001_add_performance_indexes.php
```

## Route Utama

Public:

- `GET /`
- `GET /students/{student}`

Auth:

- `GET /login`
- `POST /login`
- `POST /logout`

Dashboard:

- `GET /dashboard`

Input Admin/Super Admin:

- `GET /input`
- `POST /input`

Super Admin:

- `admin/students`
- `admin/classrooms`
- `admin/majors`
- `admin/reward-types`
- `admin/punishment-types`
- `admin/rewards`
- `admin/punishments`
- `admin/audit-logs`
- `admin/exports/*`

## Deployment

Checklist deployment:

1. Upload source code ke server.
2. Pastikan PHP, Composer, Node.js, dan database tersedia.
3. Copy `.env.example` menjadi `.env`.
4. Atur `APP_URL`, database, session, cache, dan mail.
5. Install dependency:

```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
```

6. Generate app key jika belum ada:

```bash
php artisan key:generate
```

7. Jalankan migration:

```bash
php artisan migrate --force
```

8. Jalankan seeder jika butuh data demo:

```bash
php artisan db:seed --force
```

9. Cache konfigurasi:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

10. Arahkan document root web server ke folder:

```text
public/
```

11. Pastikan permission storage dan cache dapat ditulis:

```text
storage/
bootstrap/cache/
```

## Catatan

- Aplikasi menggunakan hard delete sesuai requirement.
- Tidak ada approval transaksi.
- Data Admin OSIS/MPK yang diisi saat login hanya digunakan untuk audit log.
- Guest hanya melihat data publik yang sudah disaring dari informasi sensitif.
- Prototype ini sudah disiapkan dengan dummy data, dashboard statistik, notifikasi, loading, empty state, dan export untuk kebutuhan demo.
#   P r o j e c t - B K  
 