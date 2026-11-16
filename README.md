# SkillPath V3 (Laravel)

Pengembangan ulang aplikasi web SkillPath (porting 1:1 dari versi native PHP V2.6.6) ke framework Laravel 13.42 (PHP 8.3). Fungsi, halaman, dan perilaku identik dengan versi asli — lihat laporan kelompok untuk detail fitur.

## Persyaratan

| Komponen | Versi |
|---|---|
| PHP | 8.3+ (project memakai 8.3.36 side-by-side di C:/xampp/php83) |
| MySQL / MariaDB | 8.x / MariaDB (XAMPP) |
| Composer | 2.x |
| Browser | modern (desktop / mobile) |

## Langkah instalasi (XAMPP, Windows)

1. **Nyalakan Apache & MySQL** melalui XAMPP Control Panel.

2. **Letakkan project** di mana saja, misal `C:\xampp\htdocs\skillpath-v3`.

3. **Install dependensi:**
   ```bash
   composer install
   ```

4. **Buat file `.env`** (salin dari contoh):
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
   Sesuaikan bagian database bila perlu:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=skillpath_v3_laravel
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Buat database kosong** melalui phpMyAdmin atau CLI:
   ```sql
   CREATE DATABASE skillpath_v3_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

6. **Buat struktur tabel + isi data demo:**
   ```bash
   php artisan migrate          --force
   php artisan db:seed --class=NativeDataSeeder --force
   ```
   `NativeDataSeeder` mengisi seluruh data demo native V2.6.6 (13 akun, 240 soal, 30 materi, 15 kompetensi, riwayat pengalaman/refleksi/ujian, achievements, notifikasi). Seeder ini idempoten — aman dijalankan ulang.

7. **Jalankan server:**
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000`.

## Akun demo

| Email | Password | Peran |
|---|---|---|
| `admin@skillpath.local` | `AdminSkillPath123` | Administrator |
| `skillpath.demo01@gmail.com` | `SkillPathDemo2026!` | Mahasiswa (profil kosong — mulai dari awal) |
| `skillpath.demo02@gmail.com` | `SkillPathDemo2026!` | Mahasiswa (Data Analyst — punya riwayat) |
| `alex@gmail.com` | `alex12345` | Mahasiswa (akun lama) |

10 akun demo berpola `skillpath.demoNN@gmail.com` (NN=01..10), password sama `SkillPathDemo2026!`.

## Struktur penting

```
app/Http/Controllers/          25 controller (user + Auth + Admin/)
resources/views/               19 view user + 14 view admin + layout
routes/web.php                 semua route (group auth + is_admin)
database/migrations/           skema native V2.6.6 sebagai sumber kebenaran
database/skillpath_v266_data.sql   dump data demo (dipakai NativeDataSeeder)
database/seeders/NativeDataSeeder.php
public/assets/css/styles.css   CSS asli V2.6.6 (tidak diubah)
public/assets/js/              app.js, intro-loader.js, onboarding.js, feedback.js
```

## Pengujian

```bash
php artisan test
```
Test suite menggunakan database terpisah `skillpath_v3_test` (lihat `phpunit.xml`) sehingga data dev tidak terganggu. Pastikan database tersebut ada:
```sql
CREATE DATABASE IF NOT EXISTS skillpath_v3_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

## Catatan teknis

- Skema database **persis sama** dengan native V2.6.6 (PK `user_id`, kolom `password_hash`, `role` enum) — bukan skema default Laravel.
- Login/logout, registrasi, reset password memakai Breeze yang diadaptasi ke kolom native.
- Panel admin dilindungi middleware `is_admin` (pengganti `require_admin()`).
- Halaman error (400/403/404/405/419/500/503) memakai tampilan Pathy native (`app/support/sp_error_pages.php`).
- Intro animasi Pathy 8,5 detik tampil sekali per sesi di landing, menghormati `prefers-reduced-motion`.
