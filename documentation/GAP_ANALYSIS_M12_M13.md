# SkillPath V3 — Gap Analysis Materi IS556 Week 12 & 13

**Tanggal:** 16 November 2026
**Materi:** M12 Web Development Framework (3) · M13 Web Promotion
**Target:** SkillPath V3 (Laravel 13.42 / PHP 8.3.36)

---

## Week 12 — Web Development Framework (3): Yii

Materi memakai **Yii** sebagai contoh framework. SkillPath memilih Laravel — konsepnya setara. Mapping lengkap:

| Konsep di materi (Yii) | Implementasi di SkillPath V3 (Laravel) | Status |
|---|---|---|
| MVC architectural pattern | Model (Eloquent/DB) · View (33 Blade) · Controller (25) | ✅ |
| Entry script | `public/index.php` | ✅ |
| Application object | Laravel Application container | ✅ |
| Application components | Service providers, `config/services.php` | ✅ |
| Modules | Admin panel terpisah (`/admin`) | ✅ |
| Filters | Middleware (`auth`, `is_admin`, `throttle:10,1`) | ✅ |
| Widgets | Blade components (`<x-guest-layout>` dll) | ✅ |
| Authentication | Breeze login/register/session | ✅ |
| Authorization | `is_admin` middleware (role guard) | ✅ |
| Working with Passwords | bcrypt (`password_hash`), rule kompleksitas | ✅ |
| Cryptography | CSRF token, cookie encrypted | ✅ |
| Views security | Blade auto-escaping (`e()`/`{{ }}`) | ✅ |
| Best Practices | Audit OWASP lulus (A01–A05) | ✅ |
| Testing (automated) | PHPUnit/Pest — **15/15 test** | ✅ |
| Installing via Composer | `composer install` di README | ✅ |
| Built-in PHP web server | `php artisan serve` | ✅ |
| Query builders | Query Builder Laravel di semua controller | ✅ |
| **RESTful API** | ⚠️ Tidak ada endpoint REST publik — semua UI-based | Gap kecil |

**Kesimpulan W12:** sub-CLO 11 terpenuhi. Satu-satunya gap adalah RESTful API — relevan hanya kalau mau mobile app; untuk web app ini tidak wajib.

---

## Week 13 — Web Promotion (SEO)

### ✅ Sudah terimplementasi

| Poin materi | Buktinya |
|---|---|
| **Page Titles** unik per halaman, berisi nama + tujuan | `<title>@yield('page_title')</title>` — 19 halaman berbeda ("Beranda \| SkillPath", "Materi Belajar \| SkillPath", …) |
| **Heading Tags** (`<h1>`, struktur) | 1 `<h1>` per halaman, hierarki `<h2>/<h3>` konsisten (audit axe: 0 violation) |
| **Description Meta Tag** | Ditambahkan di kedua layout: deskripsi unik SkillPath + default per-halaman via `@yield('meta_description')` |
| **Linking** — hyperlink deskriptif | 0 link "Click here"/"klik di sini" (audit grep) |
| **Image & Multimedia — alt text** | 7/7 `<img>` punya `alt` deskriptif (audit grep) |
| **Valid Code** | Test suite 15/15; axe a11y scan; render Blade konsisten |
| **Content of Value** | 30 materi + 240 soal + 13 profesi — konten riil, bukan lorem |
| **Robots meta / noindex** | Halaman error: header `X-Robots-Tag: noindex, nofollow`; `robots.txt` blokir admin/login/take |
| **Map Your Site — XML Sitemap** | **`/sitemap.xml` baru**: 40 URL (landing, 5 profesi, 30 materi) + changefreq + priority — XML valid |
| **Sitemap pointer di robots.txt** | `Sitemap: http://.../sitemap.xml` |
| **HTML site map untuk visitor** | Sidebar navigasi + footer (sudah ada sejak awal) |

### 🆕 Ditambahkan dalam audit ini (gap yang ditemukan)

| Temuan | Fix |
|---|---|
| Tidak ada `<meta name="description">` | Ditambahkan di 2 layout |
| Tidak ada XML Sitemap | `/sitemap.xml` dinamis (40 URL) + pointer di robots.txt |
| Tidak ada Open Graph tags | `og:title`, `og:description`, `og:type` di landing — preview rapi saat di-share ke media sosial (material slide 26: promosi via sosial media) |
| `robots.txt` hanya `Disallow:` kosong | Diperkaya: blokir admin/login/form ujian (halaman privat) + Sitemap pointer |

### ⬜ Belum/tidak berlaku

| Poin materi | Alasan |
|---|---|
| Web Analytics (Google Analytics, log analysis) | Butuh domain publik + traffic nyata; untuk project lokal tidak bermakna. Bisa ditambah sebagai "Future Development" di slide |
| Submit ke search engine | Butuh hosting publik |
| Paid inclusion / sponsoring | Tidak relevan untuk project akademik |
| Open Directory Project / alliances | Sudah tidak ada dmoz (mati 2017); materi tertinggal zaman |

---

## Rekomendasi untuk Presentasi

1. **Tampilkan tabel mapping ini** — membuktikan materi kelas diterapkan penuh, bukan abaikan
2. Sebutkan pilihan **Laravel 13 vs Yii**: konsep sama (MVC, ORM, auth, testing), pilihan jatuh ke Laravel karena ekosistem Breeze + komunitas lebih besar
3. Gap RESTful API dan Web Analytics sebut sebagai **Future Development** (bersama multi-turn AI chat) — jujur dan menunjukkan pemahaman
4. Live demo `/sitemap.xml` langsung di browser — hasil XML 40 URL mengesankan dan cepat

## Perbaikan yang di-commit sesi ini

```text
- bootstrap/app.php: sitemap.xml via withRouting('then:')
- public/robots.txt: disallow privat + Sitemap pointer
- layouts/skillpath: meta description (yield per-halaman)
- layouts/landing: meta description + og:title/og:description/og:type
- landing.blade.php: FAQ refleksi → pemetaan keterampilan (konsistensi konsep V3)
```
