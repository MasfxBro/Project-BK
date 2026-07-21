# Prototype Checklist

## Scope
- [x] Guest publik tanpa login.
- [x] Guest search dan filter data siswa.
- [x] Detail Guest tanpa data pribadi sensitif.
- [x] Role internal `super_admin` dan `admin`.
- [x] Admin hanya input data.
- [x] Super Admin mengelola master dan transaksi.
- [x] Form input gabungan reward/punishment.
- [x] Tidak ada approval.
- [x] Hard delete.
- [x] Log dasar aktivitas internal.
- [x] Export PDF/Excel untuk rekap siswa, reward, dan punishment.

## Validation
- [ ] Isi kredensial PostgreSQL di `.env`.
- [ ] Jalankan `php artisan migrate --seed`.
- [ ] Login Super Admin.
- [ ] Buat jurusan, kelas, siswa.
- [ ] Buat master reward dan punishment.
- [ ] Login Admin dengan identitas petugas.
- [ ] Input reward/punishment.
- [ ] Cek halaman Guest.
- [ ] Cek export PDF/Excel.
- [ ] Jalankan `php artisan test` dengan `pdo_sqlite` aktif atau koneksi test PostgreSQL.
- [ ] Jalankan `npm.cmd run build`.
