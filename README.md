# SkillPath V3.0.0 — Migrasi Laravel

> Migrasi SkillPath dari PHP procedural (V2.6.6, `htdocs\skillpath_v266\`) ke **Laravel 11.57** — sesuai komitmen versi awal; skeleton 12 dari `composer create-project` di-downgrade via `composer update` (terverifikasi: 35 test pass + smoke test login/admin).
> Status milestone: **M0 selesai** ✅

---

## Setup (untuk anggota tim lain)

Prasyarat: XAMPP (Apache+MySQL), PHP 8.2 di `C:\xampp\php`, Composer 2.8 (`C:\xampp\php\composer.phar`), Node 24 (untuk build Breeze — sudah built di repo ini).

```bash
# 1. Database
mysql -u root -e "CREATE DATABASE IF NOT EXISTS skillpath_v3 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 2. Install dependencies
C:/xampp/php/php.exe C:/xampp/php/composer.phar install
npm install && npm run build

# 3. Konfigurasi .env (sudah tersedia di repo, sesuaikan bila perlu)
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=skillpath_v3
DB_USERNAME=root
DB_PASSWORD=

# 4. Migrasi + seed
php artisan migrate:fresh --seed

# 5. Jalankan
php artisan serve    # http://127.0.0.1:8000
```

## Akun demo (identik dengan V2.6.6)

| Akun | Email | Password |
|---|---|---|
| Admin | `admin@skillpath.local` | `AdminSkillPath123` |
| Alex (narrative) | `alex@gmail.com` | `alex12345` |
| Demo 01–10 | `skillpath.demo01@gmail.com` … `skillpath.demo10@gmail.com` | `SkillPathDemo2026!` |

## Milestone

| M | Isi | Status |
|---|---|---|
| **M0** | Fondasi: Breeze auth, migration 42 tabel SkillPath (33 domain + 9 framework), seeder akun+master data, IsAdmin middleware, AssessmentService, 10 PHPUnit test skoring, dashboard kosong | ✅ |
| M1 | Jelajahi Profesi + Materi Belajar (read-only) | ⬜ |
| M2 | Asesmen (start/submit/skor/pembahasan) — port AssessmentService penuh | ⬜ |
| M3 | Rencana Belajar, pengalaman, refleksi, bookmark (CRUD) | ⬜ |
| M4 | Admin panel (master data, bank soal, hasil ujian, analitik) + gamifikasi (badge, onboarding) | ⬜ |
| M5 | Intro, Pathy kontekstual, dark mode, error pages, polish | ⬜ |
| M6 | AI chatbot (tabel `chat_logs` sudah dibuat di M0 sebagai placeholder) | ⬜ |

## Peta migrasi V2.6.6 → Laravel (terus diperbarui per milestone)

| V2.6.6 (PHP procedural) | Laravel V3.0.0 | Status |
|---|---|---|
| `config/bootstrap.php` (PDO, session, guard) | Bootstrap Laravel + middleware | ✅ built-in |
| `includes/functions.php` — e(), flash(), redirect(), verify_csrf() | Blade `{{ }}`, session flash, `redirect()`, `@csrf` | ✅ built-in |
| `require_login()` / `require_admin()` | Middleware `auth` / `is_admin` (alias di `bootstrap/app.php`) | ✅ M0 |
| `includes/assessment.php` (skoring) | `app/Services/AssessmentService.php` + 10 PHPUnit test | ✅ M0 |
| Skema 33 tabel (`database/skillpath_v266_FRESH_INSTALL_LENGKAP.sql`) | Migration `2026_11_13_000001_create_skillpath_core_tables.php` (33 tabel + FK identik) | ✅ M0 |
| Seed akun + master data | `SkillPathCoreSeeder` | ✅ M0 (soal A/B 240 butir & attempt naratif diimpor di M2) |
| `login.php` + `auth_action.php` | Breeze `Auth/AuthenticatedSessionController` | ✅ M0 |
| `dashboard.php`, `admin/index.php` | Route `/dashboard`, `/admin` + Blade views | ✅ M0 (kosong) |
| Halaman user lain (profesi, materi, asesmen, dst.) | M1–M3 | ⬜ |
| Halaman admin lain | M4 | ⬜ |
| Intro, Pathy, gamifikasi | M5 | ⬜ |
| AI chatbot | M6 (tabel `chat_logs` sudah ada) | ⬜ |

## Keputusan arsitektur

1. **Auth pakai Breeze** — menggantikan `auth_action.php`; bonus gratis: reset password email (fitur yang dulu ditunda), rate limiting login.
2. **Skoring sebagai Service class** — logika bisnis terpisah dari controller, langsung teruji PHPUnit.
3. **Model pakai Query Builder dulu** — query skoring kompleks dipertahankan identik; Eloquent relationship dianyam di M1+ per fitur.
4. **Blade tanpa Inertia/Livewire** — SkillPath form-based; tidak menambah kompleksitas SPA.
5. **Tabel `chat_logs` dibuat sejak M0** — tempat disiapkan untuk AI chatbot (M6) agar migration tidak dirombak nanti.
6. **V2.6.6 tetap hidup** di `htdocs\skillpath_v266\` sebagai referensi & fallback demo; folder ini terpisah total, DB terpisah (`skillpath_v3`).

## Sejarah masalah yang sudah mati di V3.0.0

- BUG-001 V2.6.6 (dashboard 500 karena tabel `user_onboarding` hilang) → di Laravel, skema dijaga migration; `migrate:fresh --seed` selalu menghasilkan skema lengkap.
- BUG-003 (file SQL berisi `USE skillpath_v24`) → tidak ada lagi file SQL manual; semua lewat migration.
- Reset password email → Breeze menyediakan siap pakai.
