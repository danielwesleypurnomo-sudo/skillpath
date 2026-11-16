# HANDOFF — SkillPath V3 (Laravel): Konteks Laporan IS556

> **File ini untuk session berikutnya.** Kirim/attach file ini saja di awal sesi baru,
> lalu sesi baru cukup membaca file-path di bawah untuk menyusun laporan tanpa mengulang QA.

---

## 1. identitas project

| | |
|---|---|
| Nama | SkillPath V3 (migrasi native PHP V2.6.6 → Laravel 13.42) |
| Mata kuliah | IS556 Web Design and Development — Proyek kelompok |
| Anggota | Daniel Wesley Purnomo (00000142063) + kelompok |
| Framework | Laravel 13.42 · PHP 8.3.36 · MySQL/MariaDB 10.4 (XAMPP) |
| Branch | `upgrade/laravel-13` (aktif) — `laravel-migration` = Laravel 11 lama |
| Total commit | 78 (terstruktur M0–M5 + QA + fitur) |
| Server demo | `http://127.0.0.1:8002` — jalankan `C:\xampp\php83\php.exe artisan serve --port=8002` dari folder project |

## 2. AKUN DEMO (untuk screenshot jika perlu)

| Email | Password | Peran |
|---|---|---|
| `alex@gmail.com` | `alex12345` | Mahasiswa — punya data (2 pengalaman, riwayat asesmen, badge) |
| `skillpath.demo01@gmail.com` | `SkillPathDemo2026!` | Mahasiswa baru (untuk demo onboarding dari nol) |
| `admin@skillpath.local` | `AdminSkillPath123` | Administrator (panel admin 12 modul) |

## 3. SEMUA FILEPATH PENTING (bahan laporan)

### A. Source code aplikasi
- Root: `C:\xampp\htdocs\skillpath-v3\`
- Controllers: `C:\xampp\htdocs\skillpath-v3\app\Http\Controllers\` (25 file, termasuk `Admin/` 8 file)
- Views: `C:\xampp\htdocs\skillpath-v3\resources\views\` (19 user + 14 admin Blade)
- Routes: `C:\xampp\htdocs\skillpath-v3\routes\web.php` (53+ route) + `routes/auth.php`
- Services: `C:\xampp\htdocs\skillpath-v3\app\Services\` — `InferHubService.php` (AI), `GamificationService.php` (badge), `AssessmentHelper.php`, `AssessmentService.php`
- CSS native V2.6.6 dipertahankan: `C:\xampp\htdocs\skillpath-v3\public\assets\css\styles.css`
- Database schema native: `C:\xampp\htdocs\skillpath-v3\database\migrations\native_schema_v266.sql`
- Dump data demo: `C:\xampp\htdocs\skillpath-v3\database\skillpath_v266_data.sql` (13 user, 240 soal, 30 materi, 15 kompetensi)

### B. Dokumentasi project (siap jadi bab/bagian laporan)
- `C:\xampp\htdocs\skillpath-v3\documentation\GAP_ANALYSIS_M12_M13.md` — mapping materi W12 (Framework/Yii) & W13 (SEO) → implementasi; checklist SEO 10/10
- `C:\xampp\htdocs\skillpath-v3\documentation\QA_FULL_AUDIT_V3.md` — laporan audit 5 skill, skor 8.3/10
- `C:\xampp\htdocs\skillpath-v3\documentation\USER_TESTING_GUIDELINE_M0.md` — panduan user testing
- `C:\xampp\htdocs\skillpath-v3\deployment\DEPLOYMENT_GUIDE.md` — hosting + Google Search Console
- `C:\xampp\htdocs\skillpath-v3\README.md` — instalasi (bahan bab "Lingkungan Pengembangan")

### C. Bukti QA & screenshot (folder luar project)
- **Audit terbaru (18 screenshot + laporan):** `C:\SPQA\reports\SkillPath_QA_FullAudit\`
  - `00_LAPORAN_AUDIT_MENYELURUH.md` — laporan utama
  - `evidence\` — 18 screenshot desktop/mobile/dark
- **QA V3 awal:** `C:\SPQA\reports\SkillPath_QA_V3_2026-11-15\` — smoke test 25/25, bug backlog
- **QA native pembanding:** `C:\SPQA\reports\SkillPath_QA_V265_2026-11-11\` + `SkillPath_QA_V266_Laporan_Revisi_2026-11-12.zip`
- **Screenshot native V2.6.6 (pembanding porting):** `C:\SPQA\evidence_v266\` (desktop/mobile/dark/error — 33 halaman)
- **Screenshot sesi QA terakhir (fresh, termasuk chat AI):** `C:\SPQA\reports\SkillPath_QA_FullAudit\evidence\`

### D. Laporan UTS lama (referensi bab & gaya penulisan)
- `C:\Kuliah\Semester 3\IS 556 Web Design and Development\LEC\UTS\SkillPath_Report_DanielWesleyPurnomo_Group1.pdf`

### E. Materi kelas yang jadi acuan gap analysis
- `C:\Kuliah\Semester 3\IS 556 Web Design and Development\LEC\WEEK 12\Materi-IS556-M12-Web Development Framework(3)-Gsl2025-2026.pptx` (Framework — Yii, dipetakan ke Laravel)
- `C:\Kuliah\Semester 3\IS 556 Web Design and Development\LEC\WEEK 13\Materi-IS556-M13-Web Promotion-Gsl2025-2026.pptx` (SEO — checklist 10/10)

## 4. STATUS FINAL (fakta untuk laporan — semua terverifikasi)

### Fitur yang LIVE
- 21 halaman user + 12 halaman admin (porting 1:1 dari native V2.6.6)
- Auth lengkap: login/register/logout/reset password (Breeze diadaptasi kolom native)
- Alur inti: pilih profesi → asesmen 24 soal (snapshot anti-cheat) → skor per kompetensi → **15 tugas belajar otomatis** → Tes Ulang Paket B (24 soal berbeda)
- Materi + tandai selesai (update `assessment_assignments` status)
- **Pathy AI (fitur baru, via API InferHub):**
  - Chat tutor di halaman materi — jawab dari isi materi, anti-XSS, throttle 10/menit
  - Catatan Pathy di hasil asesmen — rekomendasi dari skor kompetensi terlemah
  - Fail-silent: API gagal → pesan ramah, alur utama tak terpengaruh
- Badge otomatis 5 aktif (Langkah Pertama, Peneroka, Tiga Arah, Kolektor Konteks, Jembatan) + grid "Perjalananmu" earned/locked di profil
- Onboarding tutorial gaya game (modal lintas halaman, spotlight sidebar, resumable)
- Dark mode menyeluruh (169 rule CSS native), mobile responsif (390×844)
- SEO sesuai materi M13: sitemap.xml 40 URL, robots.txt, meta description, og tags, title unik 19 halaman, alt text 7/7
- Admin panel 12 modul (profesi, master data, bank soal, editor, hasil, analitik, mapping+provenance, referensi, badge, legacy)
- Error page native Pathy (404/403/419/500/503) via exception handler

### Angka-angka QA (untuk bab pengujian)
- Test suite Laravel: **15/15 lulus**
- Smoke test endpoint: **25/25 PASS**
- Audit aksesibilitas axe: **0 serious** setelah fix (badge kontras 3.85→7:1)
- OWASP A01–A05: lulus (IDOR, CSRF, SQLi, rate-limit, debug endpoints teruji)
- Performa: FCP 388–788ms, TTFB 358–453ms
- Bug alur ditemukan & diperbaiki: 4 (asesmen kosong, badge tak terpicu, badge tak tampil, modal mengganggu ujian)
- Desain visual 8.5/10 · Copywriting 8/10 · Keamanan 9/10

### Keputusan desain yang bisa dijelaskan ke dosen
- **Laravel 13.42 vs Yii (materi W12)**: konsep sama (MVC/ORM/auth/testing); Laravel dipilih karena ekosistem Breeze + komunitas + sudah live di 13.42
- **Refleksi dihapus dari konsep**: disetujui dosen (dianggap bias); badge PERENUNG & RITME_REFLEKSI dinonaktifkan, data dibersihkan
- **AI tidak mengerjakan ujian**: hanya menjelaskan & mengarahkan; skor dari soal internal berbobot
- **Fail-silent AI**: InferHub gagal → pesan ramah, alur utama tak terhenti

## 5. SISA BACKLOG (untuk bab "Future Development")

1. Deploy production: security headers (CSP/X-Frame-Options), `APP_DEBUG=false`, `expose_php=Off` — snippet siap di `QA_FULL_AUDIT_V3.md` §6.3
2. Domain + submit sitemap ke Google Search Console — panduan di `DEPLOYMENT_GUIDE.md`
3. Isi soal untuk 5 profesi lain (Systems Analyst, BI Analyst, DB Admin, Software Developer, InfoSec Analyst, IT PM, Data Warehousing, Network Admin) — via admin panel
4. RESTful API endpoint (materi W12 menyebut; belum wajib untuk web app)
5. Web Analytics (materi W13 slide 32–37) — butuh domain publik
6. Multi-turn AI chat lintas materi — `lessonTutor()` backend siap, perlu riwayat session

## 6. HAL YANG JANGAN DILUPAKAN SAAT MENULIS LAPORAN

1. **Screenshot wajib** (semua ada di `C:\SPQA\reports\SkillPath_QA_FullAudit\evidence\` + screenshot user selama sesi: dashboard dark, chat Pathy AI, AI card hasil asesmen, tutor panel)
2. **Tabel teknologi update**: Laravel 13.42 · PHP 8.3.36 · MySQL/MariaDB 10.4 · Bootstrap 5.3.8/5.3.3 · jQuery 3.7.1
3. **Kaitkan ke laporan UTS**: struktur bab sama (analisis → perancangan → implementasi → pengujian), traceability table 4.2/4.3 tinggal diupdate dengan path Laravel baru
4. **Anggota kelompok**: kontribusi per orang (Wireframe — Benaya, PPT — Joseph, sisanya Daniel) mengikuti format Lampiran B laporan UTS
5. **Jangan sebut "refleksi"** sebagai fitur aktif — sudah dihapus dari konsep (disetujui dosen); sisa sebutan sudah dibersihkan dari UI
6. **Jangan sebut "Coming Soon" untuk AI** — ketiga fitur AI di slide sudah live

## 7. CARA MENJALANKAN (bila perlu bukti live saat menyusun laporan)

```bash
# MySQL: XAMPP Control Panel → Start MySQL
# (atau: C:\xampp\mysql_start.bat)

# Server (PHP 8.3 + Laravel 13):
cd C:\xampp\htdocs\skillpath-v3
C:\xampp\php83\php.exe artisan serve --port=8002

# Buka: http://127.0.0.1:8002
```

## 8. PATH KERJA SESSION INI (temp file yang mungkin masih ada)

- `C:\SPQA\mig\backup\v266_data_fixed.sql` — dump sumber
- `C:\SPQA\serve13*.log` — log server Laravel 13
- Screenshot terbaru di `C:\Users\<user>\AppData\Local\Temp\omp-sshots-*.png` (salinan terkurasi sudah dipindah ke folder evidence di atas)
