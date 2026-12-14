# Sistem Manajemen Tugas Tim

Proyek UAS Pemrograman Web Lanjut: aplikasi manajemen tugas/proyek tim berbasis **Laravel 12**,
**Laravel Breeze** (Blade + Alpine) untuk otentikasi, **RoleMiddleware** untuk otorisasi peran
`manager` & `staff`, dan **barryvdh/laravel-dompdf** untuk laporan PDF.

## Arsitektur 2 Tabel

| Tabel   | Keterangan                                                   |
|---------|--------------------------------------------------------------|
| `users` | Akun pengguna + kolom `role` (`manager` / `staff`)           |
| `tasks` | Data tugas; `user_id` → `users.id` (ON UPDATE CASCADE, ON DELETE RESTRICT) |

## Hak Akses

| Fitur                                   | manager | staff               |
|-----------------------------------------|:-------:|:-------------------:|
| Dashboard ringkasan                     | Semua tugas tim + beban kerja staff | Tugas miliknya |
| Daftar tugas & filter status            | Semua   | Milik sendiri       |
| Tambah / hapus tugas                    | ✔       | ✘ (403)             |
| Edit tugas                              | Semua kolom | Hanya status tugas sendiri |
| Cetak laporan PDF                       | Rekap tim | Tugas sendiri     |

## Instalasi

```bash
composer install
npm install && npm run build
cp .env.example .env        # sesuaikan DB_DATABASE=uas_manajemen_tugas
php artisan key:generate
php artisan migrate --seed  # buat database uas_manajemen_tugas terlebih dahulu
php artisan serve
```

## Akun Uji (password: `password123`)

| Email              | Role    |
|--------------------|---------|
| manager@tim.test   | manager |
| dimas@tim.test     | staff   |
| siti@tim.test      | staff   |

## Pengujian

```bash
php artisan test
```
