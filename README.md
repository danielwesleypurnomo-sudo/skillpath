# SkillPath V3 (Laravel)

Platform web eksplorasi profesi digital, asesmen kompetensi dasar, *gap analysis*, rencana belajar mandiri, dan asisten belajar **Pathy AI** — dikembangkan dengan **Laravel 13** (PHP 8.3) oleh Tim SkillPath UMN.

- **Live Production:** https://skillpath-career.vercel.app
- **Kualitas Audit (Google PageSpeed Insights):** Accessibility **100** · Best Practices **100** · SEO **100** · Performance **89–91**
- **SEO & Indexing:** Terverifikasi di Google Search Console (`sitemap.xml` 40 URL, `robots.txt` dinamis, `<link rel="canonical">`, Open Graph, JSON-LD `WebApplication`), dan sudah terindeks di Google (`site:skillpath-career.vercel.app`).

---

## Arsitektur & Teknologi

| Lapisan | Teknologi |
|---|---|
| Backend Framework | Laravel 13.42 (PHP 8.3, Blade, MVC) |
| Hosting Produksi | Vercel Serverless (`vercel-php@0.7.4`) |
| Database Produksi | TiDB Cloud Serverless (MySQL-compatible, AWS Singapore, TLS SSL) |
| AI Assistant (Pathy AI) | Google Gemini (`gemini-2.5-flash` + fallback `gemini-3.5-flash-lite`) via OpenAI-compatible API |
| Frontend | Bootstrap 5.3, Bootstrap Icons, Light & Dark Mode, Responsive Desktop & Mobile |
| Kurikulum & Bank Soal | 5 Profesi Aktif, 15 Kompetensi, 30 Materi Belajar, 240 Soal (Paket A & B), acuan terbuka SkillsCommons (CC BY) |

---

## Fitur Utama

1. **Jelajahi & Bandingkan Profesi:** 5 profesi aktif (*Business Analyst*, *Data Analyst*, *UX Designer*, *Software QA Analyst*, *Web Developer*), filter kategori, bookmark, dan perbandingan 2 profesi berdampingan.
2. **Asesmen Kompetensi & Gap Analysis:** Asesmen Awal & Tes Ulang (24 soal dengan pengacakan, *auto-save draft*, dan *submit guard*), skor per kompetensi, pembahasan 24 soal, serta **Catatan Pathy AI**.
3. **Rencana Belajar & Pathy AI Tutor:** 30 materi terstruktur sesuai gap kompetensi, latihan mandiri, pelacakan progres persisten, dan widget Q&A kontekstual **Tanya Pathy AI**.
4. **Profil, Pengalaman & Gamifikasi:** Upload foto profil (dukungan disk lokal & Data URI terkompresi 256×256 untuk serverless), pencatatan riwayat pengalaman, pemetaan keterampilan, dan sistem lencana (*achievements*).
5. **Panel Administrator (`/admin`):** Dashboard metrik, manajemen pengguna, profesi, master data, bank soal & materi, hasil ujian, analitik, dan achievement (dilindungi RBAC `is_admin`).

---

## Akun Demo (Live & Lokal)

| Peran | Nama | Email | Password |
|---|---|---|---|
| **Admin** | SkillPath Admin | `admin@skillpath.local` | `AdminSkillPath123` |
| **User Demo Utama** | Dimas Pratama (Business Analyst · `60,32/100`) | `dimas.pratama.demo@gmail.com` | `SkillPath2026!` |
| Dummy Pemula | Clara Wijaya (Data Analyst · `24,60/100`) | `clara.wijaya.sp@gmail.com` | `SkillPath2026!` |
| Dummy Mahir | Reza Mahendra (UX Designer · `88,73/100`) | `reza.mahendra.sp@gmail.com` | `SkillPath2026!` |
| Dummy Menengah | Salsabila Putri (Software QA · `62,48/100`) | `salsabila.putri.sp@gmail.com` | `SkillPath2026!` |
| Dummy Pemula–Menengah | Bagas Kurniawan (Web Developer · `47,03/100`) | `bagas.kurniawan.sp@gmail.com` | `SkillPath2026!` |

---

## Instalasi Lokal (XAMPP, Windows)

1. Nyalakan Apache & MySQL di XAMPP, pastikan PHP **8.3+** tersedia.
2. Install dependensi:
   ```bash
   composer install
   ```
3. Salin `.env.example` menjadi `.env`, sesuaikan koneksi MySQL & `INFERHUB_*` (atau Gemini OpenAI-compatible), lalu jalankan:
   ```bash
   php artisan key:generate
   php artisan migrate --force
   php artisan db:seed --class=NativeDataSeeder --force
   php artisan serve
   ```
4. Buka `http://127.0.0.1:8000`.

## Pengujian Otomatis

```bash
php artisan test --testsuite=Unit
```
