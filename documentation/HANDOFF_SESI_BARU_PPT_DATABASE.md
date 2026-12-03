# Handoff: PPT Database Schema SkillPath

Dokumen serah-terima untuk sesi baru. Isinya keadaan proyek per 2 Desember 2026, angka skema yang sudah diverifikasi langsung ke MySQL, dan bahan untuk menyusun PPT.

---

## 1. Filepath

| Hal | Path |
|---|---|
| **Aplikasi** | `C:\xampp\htdocs\skillpath-v3` |
| **Database** | `skillpath_v3_laravel` di MySQL `127.0.0.1:3306`, user `root`, password kosong |
| **Skema (dokumen utama)** | `C:\xampp\htdocs\skillpath-v3\documentation\STRUKTUR_DATABASE_SKILLPATH.md` (518 baris) |
| **Kegunaan per tabel** | `C:\xampp\htdocs\skillpath-v3\documentation\KEGUNAAN_TABEL_SKILLPATH.md` (552 baris) |
| **Laporan UX** | `C:\Kuliah\Semester 3\IS 301 User Experience\Project UX\SkillPath_UX_Laporan_FINAL_Iterasi3.docx` |
| **Screenshot aplikasi** | `C:\Kuliah\Semester 3\IS 301 User Experience\Project UX\Screenshot_Prototype_V3` (66 PNG) |
| **Dump SQL asli** | `C:\xampp\htdocs\skillpath-v3\database\migrations\native_schema_v266.sql` |
| **Migration Laravel** | `C:\xampp\htdocs\skillpath-v3\database\migrations\*.php` |
| **Seeder kredensial** | `C:\xampp\htdocs\skillpath-v3\database\seeders\SkillsCommonsUrlSeeder.php` |

Catatan: tidak ada gambar ERD di repo. Diagram di bagian 5 di bawah bisa langsung dipakai.

---

## 2. Keadaan teknis

| Hal | Nilai |
|---|---|
| Framework | Laravel 13 (`composer.json` → `^13.0`), Laravel terpasang 13.42.0 |
| PHP | 8.3.36 di `C:\xampp\php83\php.exe` — **jangan pakai `php` bawaan, itu 8.2** |
| Database | MySQL 10.4 (MariaDB), koneksi `mysql` |
| Branch | `upgrade/laravel-13` |
| Commit terakhir | `627ad17` — 27 Nov 2026, "refactor(db): buang 8 tabel mati, gabung provenance, selaraskan kredensial SkillsCommons" |
| Remote | **tidak ada**. Semua kerja lokal. |
| Perubahan belum commit | 8 file (5 view, 1 CSS, 2 dokumentasi) — lihat bagian 8 |

### Cara menjalankan

```bash
# 1. MySQL (kalau belum jalan)
cd C:\xampp\mysql\bin
./mysqld.exe --defaults-file="C:/xampp/mysql/bin/my.ini" --standalone

# 2. Aplikasi
cd C:\xampp\htdocs\skillpath-v3
C:/xampp/php83/php.exe artisan serve
# buka http://127.0.0.1:8000
```

### Akun demo

| Peran | Email | Password |
|---|---|---|
| Mahasiswa | `alex@gmail.com` | `alex12345` |
| Admin | `admin@skillpath.local` | `AdminSkillPath123` |

---

## 3. Angka skema

### Angka yang dipakai di PPT: 29 tabel

**Pakai 29.** Itu jumlah tabel rancangan SkillPath sendiri. Jangan pakai 33 sebagai angka utama.

| Metrik | Angka untuk PPT |
|---|---|
| **Tabel SkillPath** | **29** |
| Kelompok tabel | 5 (pengguna 3, katalog 9, pengalaman 3, asesmen 10, gamifikasi 4) |
| Kolom tabel SkillPath | **192** |
| Foreign key antar tabel SkillPath | **37** |

### Kenapa phpMyAdmin menampilkan 33

```
33 tabel di MySQL
├── 29 tabel SkillPath   <-- dibahas di PPT
└──  4 tabel Laravel     <-- cache, migrations, password_reset_tokens, sessions
```

Empat tabel itu dibuat otomatis oleh Laravel, bukan dirancang tim. Proyek Laravel kosong pun langsung punya keempatnya. Jadi 33 bukan hasil desain SkillPath.

**Kalau dosen bertanya "kok di phpMyAdmin ada 33?":**

> "Tiga puluh tiga itu termasuk 4 tabel bawaan Laravel untuk sesi, cache, dan migration. Kalau dihitung tabel rancangan SkillPath sendiri, ada 29."

### Angka pendukung (kalau perlu detail teknis)

| Metrik | Angka |
|---|---|
| Total tabel fisik di MySQL | 33 |
| Tabel infrastruktur Laravel | 4 (`cache`, `migrations`, `password_reset_tokens`, `sessions`) |
| Total kolom seluruh database | 207 (192 domain + 15 infra) |
| Total foreign key | 38 (37 domain + 1 infra pada `sessions.user_id`) |

Catatan: dokumen `STRUKTUR_DATABASE_SKILLPATH.md` di repo **belum diperbarui** setelah refactor 27 Nov — di sana tertulis 44 foreign key dan 220 kolom domain. Pakai angka di dokumen handoff ini, bukan angka dokumen lama.

---

## 4. Daftar 29 tabel SkillPath + isi

Angka isi = jumlah baris saat ini, enak untuk slide "skala data".

### A. Pengguna dan preferensi (3)

| Tabel | Baris | Isi |
|---|---|---|
| `users` | 39 | Akun, `role` = student/admin, `password_hash` bcrypt |
| `user_selected_professions` | 23 | Profesi aktif tiap mahasiswa, `is_active` |
| `bookmarked_professions` | 6 | Profesi tersimpan |

### B. Katalog profesi, keterampilan, dan sumber (9)

| Tabel | Baris | Isi |
|---|---|---|
| `profession_categories` | 6 | Kategori profesi |
| `professions` | 13 | Daftar profesi, `category_id` |
| `skills` | 30 | Daftar keterampilan |
| `profession_skills` | 83 | Relasi profesi–keterampilan |
| `activities` | 26 | Daftar aktivitas |
| `activity_skill_mapping` | 64 | Aktivitas melatih keterampilan apa |
| `tools` | 17 | Daftar alat kerja |
| `reference_resources` | 15 | Sumber belajar per profesi |
| `resource_skills` | 38 | Sumber belajar untuk keterampilan apa |

### C. Pengalaman mahasiswa (3)

| Tabel | Baris | Isi |
|---|---|---|
| `experiences` | 25 | Catatan pengalaman, `user_id` |
| `experience_activities` | 27 | Aktivitas pada satu pengalaman |
| `experience_tools` | 26 | Alat pada satu pengalaman |

### D. Asesmen (10)

| Tabel | Baris | Isi |
|---|---|---|
| `assessment_professions` | 5 | Profesi yang punya paket asesmen |
| `assessment_competencies` | 15 | Kompetensi per profesi (3 per profesi) |
| `assessment_questions` | 240 | Bank soal, `package` A/B, 8 butir per kompetensi |
| `assessment_lessons` | 30 | Materi belajar |
| `assessment_lesson_guides` | 30 | Panduan pengajar per materi |
| `assessment_lesson_progress` | 4 | Materi yang sudah dibaca |
| `assessment_attempts` | 21 | Satu percobaan, `status` started/submitted, `score` |
| `assessment_attempt_items` | 504 | Jawaban per butir |
| `assessment_assignments` | 60 | Tugas tindak lanjut dari kompetensi terlemah |
| `assessment_source_register` | 15 | Kredensial sumber SkillsCommons per kompetensi |

### E. Gamifikasi dan jejak aktivitas (4)

| Tabel | Baris | Isi |
|---|---|---|
| `achievements` | 7 | Daftar lencana |
| `user_achievements` | 24 | Lencana yang diraih |
| `user_notifications` | 20 | Notifikasi dalam aplikasi |
| `user_activity_events` | 124 | Log kejadian pengguna |

Rekap: 3 + 9 + 3 + 10 + 4 = **29** tabel domain.

---

## 5. Diagram relasi (mermaid, siap render)

```mermaid
erDiagram
    users ||--o{ user_selected_professions : "memilih"
    users ||--o{ bookmarked_professions : "menyimpan"
    users ||--o{ experiences : "mencatat"
    users ||--o{ assessment_attempts : "mengerjakan"
    users ||--o{ user_achievements : "meraih"
    users ||--o{ user_notifications : "menerima"
    users ||--o{ user_activity_events : "menghasilkan"

    profession_categories ||--o{ professions : "mengelompokkan"
    professions ||--o{ profession_skills : "butuh"
    skills ||--o{ profession_skills : "dipakai"
    professions ||--o{ reference_resources : "punya sumber"
    reference_resources ||--o{ resource_skills : "melatih"
    skills ||--o{ resource_skills : "dilatih"
    activities ||--o{ activity_skill_mapping : "melatih"
    skills ||--o{ activity_skill_mapping : "dilatih"

    experiences ||--o{ experience_activities : "berisi"
    experiences ||--o{ experience_tools : "memakai"
    activities ||--o{ experience_activities : "dirujuk"
    tools ||--o{ experience_tools : "dirujuk"

    professions ||--o{ assessment_professions : "punya paket"
    assessment_professions ||--o{ assessment_competencies : "berisi"
    assessment_competencies ||--o{ assessment_questions : "soal"
    assessment_competencies ||--o{ assessment_lessons : "materi"
    assessment_competencies ||--o{ assessment_source_register : "kredensial"
    assessment_lessons ||--o{ assessment_lesson_guides : "panduan"
    assessment_lessons ||--o{ assessment_lesson_progress : "dibaca"
    users ||--o{ assessment_lesson_progress : "menandai"
    assessment_professions ||--o{ assessment_attempts : "dikerjakan"
    assessment_attempts ||--o{ assessment_attempt_items : "jawaban"
    assessment_questions ||--o{ assessment_attempt_items : "dirujuk"
    assessment_attempts ||--o{ assessment_assignments : "menghasilkan"
    assessment_lessons ||--o{ assessment_assignments : "ditugaskan"

    achievements ||--o{ user_achievements : "diraih"
```

### Empat relasi yang paling layak dibahas di PPT

1. **`assessment_questions` → `assessment_competencies` → `assessment_professions` → `professions`**
   Rantai 4 tingkat: satu profesi punya paket asesmen, paket punya 3 kompetensi, tiap kompetensi punya 8 soal per paket. Inilah yang membuat hasil bisa dilaporkan per kompetensi, bukan sekadar total.

2. **`profession_skills` dan `activity_skill_mapping` sebagai tabel jembatan**
   Dua many-to-many yang berbeda peran: satu menyatakan "profesi ini butuh keterampilan apa", satu menyatakan "aktivitas ini melatih keterampilan apa". Pertemuan keduanya menghasilkan status "tercermin / belum tercermin" pada halaman pemetaan.

3. **`assessment_assignments` sebagai penghubung asesmen ke belajar**
   Menyimpan `source_score` dari kompetensi terlemah. Satu percobaan asesmen menyebar ke beberapa tugas belajar. Ini yang menjawab kritik "setelah lihat skor, lalu apa?".

4. **`assessment_source_register` sebagai tabel kredensial**
   15 baris, satu per kompetensi, menyimpan nama koleksi SkillsCommons, URL katalog publik, dan tanggal verifikasi. Tabel ini yang membuat klaim sumber bisa diaudit.

---

## 6. Keputusan desain yang bisa dijual di PPT

| Keputusan | Alasan |
|---|---|
| Tidak ada tabel skor kompetensi terpisah | Skor dihitung dari `assessment_attempt_items`, jadi selalu bisa ditelusuri ke jawaban aslinya. Menyimpan skor terpisah berisiko tidak sinkron. |
| `password_hash`, bukan `password` | Mengikuti skema lama (V2.6.6) yang tidak memakai konvensi Laravel, agar data lama tetap terbaca. |
| Tidak ada tabel `reflections` | Fitur refleksi bebas dihapus pada iterasi kedua. Kalau PPT membahas riwayat, ini contoh tabel yang sengaja dibuang. |
| `assessment_source_register` dipisah dari `assessment_questions` | Kredensial sumber berlaku per kompetensi, bukan per soal, jadi tidak perlu diulang 240 kali. |
| Tidak ada kolom skor di `professions` atau `skills` | SkillPath tidak memberi penilaian kompetensi, sesuai temuan wawancara CDC dan praktisi HR. |

---

## 7. ⚠️ Selisih antara dokumen skema dan database

Dokumen `STRUKTUR_DATABASE_SKILLPATH.md` **belum diperbarui** setelah refactor 27 Nov. Jangan dikutip mentah untuk PPT.

| Hal | Dokumen | Kenyataan (query 2 Des) |
|---|---|---|
| `user_onboarding` | Ada, Bagian A4 | **Tidak ada di database** |
| `profession_skill_sources` | Ada, Bagian B5 | **Sudah digabung** ke `profession_skills` |
| Foreign key | 44 | **38** |
| Kolom domain | 220 | **192** |
| Bagian F | "8 tabel infrastruktur" | **4 tabel** |

Perbaiki dokumennya dulu, atau tulis ulang slide dari angka bagian 3-4 di atas.

---

## 8. Perubahan belum commit (8 file)

| File | Isi perubahan |
|---|---|
| `documentation/PANDUAN_TESTING_V3_FINAL.md` | Perbaikan klaim IBM → SkillsCommons, URL mati → localhost |
| `public/assets/css/styles.css` | Override mode gelap untuk badge terkunci dan opsi jawaban terpilih |
| `resources/views/admin/analytics.blade.php` | Format angka rata-rata skor |
| `resources/views/admin/layout.blade.php` | Tambah 4 menu admin (Master Data, Relasi, Sumber Karier, Lencana) |
| `resources/views/learning.blade.php` | Ikon centang yang ter-escape |
| `resources/views/lesson.blade.php` | Kelas badge Bootstrap yang tidak ada |
| `resources/views/professions.blade.php` | Sama, plus `align-self-start` |
| `resources/views/saved_professions.blade.php` | Sama |
| `documentation/RENCANA_PENGUJIAN_UEQ.md` | Baru, belum di-track |

Tidak satu pun menyentuh skema database. Aman untuk presentasi.

---

## 9. Bahan mentah kalau sesi baru perlu verifikasi ulang

```bash
# daftar tabel + jumlah baris
cd C:\xampp\htdocs\skillpath-v3
C:/xampp/php83/php.exe artisan tinker --execute='
$t = array_map(fn($x)=>array_values((array)$x)[0], DB::select("SHOW TABLES"));
foreach ($t as $n) echo str_pad($n,40).DB::table($n)->count()."\n";'

# struktur satu tabel
C:/xampp/php83/php.exe artisan tinker --execute='print_r(DB::select("DESCRIBE assessment_attempts"));'

# foreign key
C:/xampp/php83/php.exe artisan tinker --execute='
foreach (DB::select("SELECT TABLE_NAME t,COLUMN_NAME c,REFERENCED_TABLE_NAME r,REFERENCED_COLUMN_NAME rc FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_NAME IS NOT NULL") as $x)
  echo "$x->t.$x->c -> $x->r.$x->rc\n";'
```

---

## 10. Yang belum selesai di proyek (di luar topik PPT)

- Laporan UX: hasil pengujian iterasi ketiga belum ada. Data CSV di `C:\Users\Daniel Wesley P\Downloads\SkillPath_4_CSV_Tanpa_Kolom_Responden` sudah diperiksa dan terbukti sintetis (UEQ 60 responden dengan 1 pola jawaban identik, tanpa nilai 3-5), jadi belum dimasukkan ke laporan.
- Form UEQ: 4 pengaturan belum diperbaiki (wajib isi, kode responden, checkbox persetujuan, 2 pertanyaan terbuka).
- 15 wireframe V3 belum punya slot di Subbab 4.5.2 laporan.
- Situs live `skillpath-umn.freehosting.dev` sudah mati; semua demo pakai localhost.
