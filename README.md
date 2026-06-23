# SIMMAGANG Diskominfo

Sistem Informasi Manajemen Magang berbasis Laravel Breeze, Spatie Permission, Blade, dan Tailwind CSS.

## Fitur

- Authentication Laravel Breeze
- Role berbasis Spatie Permission:
  - admin
  - mahasiswa
  - dosen_pembimbing
  - pembimbing_lapangan
- Dashboard operasional per role
- Master data admin:
  - divisi
  - periode
  - lokasi magang
- Pengajuan magang mahasiswa
- Approval pengajuan oleh admin
- Penempatan magang
- Absensi GPS dengan validasi radius lokasi
- Logbook harian
- Upload dan review laporan akhir
- Penilaian dosen dan pembimbing lapangan
- Notifikasi user
- Audit log admin

## Setup Lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
npm run build
```

Jalankan aplikasi:

```bash
php artisan serve
```

## Akun Demo

| Role | Email | Password |
| --- | --- | --- |
| Admin | admin@simmagang.test | password |
| Mahasiswa | mahasiswa@simmagang.test | password |
| Mahasiswa Dummy | budi@simmagang.test | password |
| Dosen Pembimbing | dosen@simmagang.test | password |
| Pembimbing Lapangan | pembimbing@simmagang.test | password |

## Verifikasi

```bash
vendor/bin/pint --test
php artisan test
php artisan route:list --except-vendor
php artisan view:cache
php artisan optimize:clear
```

## Catatan

- Seeder aman dijalankan berkali-kali.
- Upload file menggunakan disk `public`, pastikan `php artisan storage:link` sudah dijalankan.
- Absensi GPS membutuhkan izin lokasi browser dan data lokasi magang aktif.
