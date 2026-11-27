# Struktur Basis Data SkillPath V3

Sumber: `database/migrations/native_schema_v266.sql` (29 tabel) + `2026_11_13_120000_create_infra_tables.php` (3 tabel).
Dokumen ini mencerminkan keadaan **sesudah** pembersihan 27 November 2026: 8 tabel tidak dipakai dihapus, `profession_skill_sources` digabung ke `profession_skills`.
Pemakaian diverifikasi dengan melacak `DB::table()`, `->from()`, `->join()` di seluruh `app/`.

| Angka | Jumlah |
|---|---|
| Total tabel di MySQL | 33 (29 domain + 3 infrastruktur + 1 migrations) |
| Tabel domain SkillPath | 29 |
| Tabel infrastruktur Laravel | 3 |
| Tabel benar-benar dipakai | 29 |
| Tabel tidak dipakai (hanya admin) | 0 |
| Total kolom domain | 220 |
| Total foreign key domain | 44 |

Keterangan status:

- **Aktif** - dibaca atau ditulis pada alur yang berjalan.
- **Admin saja** - hanya disentuh panel admin, datanya tidak sampai ke mahasiswa.
- **Mati** - tidak ada query sama sekali.

---

# BAGIAN A - PENGGUNA DAN PREFERENSI (4 tabel)

## A1. `users` - Akun pengguna

**Aktif.** Inti otentikasi dan profil.

| Kolom | Isi |
|---|---|
| `user_id` | primary key |
| `name`, `email`, `password_hash` | identitas dan kredensial (bcrypt) |
| `university`, `study_program` | data akademik, diisi saat registrasi |
| `about_me`, `profile_photo` | profil opsional |
| `role` | `student` atau `admin`, dipakai middleware `IsAdmin` |
| `created_at`, `updated_at` | jejak waktu |

Ditambah dua kolom oleh migration infrastruktur: `email_verified_at`, `remember_token`.

Dipakai: `DashboardController`, `MappingController`, `ProfileViewController`, `GamificationService`.

## A2. `user_selected_professions` - Profesi aktif mahasiswa

**Aktif.** Menyimpan profesi yang sedang dijadikan target. Satu user bisa punya riwayat pilihan, tapi hanya satu `is_active = 1`.

| Kolom | Isi |
|---|---|
| `selection_id` | primary key |
| `user_id` | FK ke `users` |
| `profession_id` | FK ke `professions` |
| `selected_at`, `is_active` | kapan dipilih, mana yang aktif |

Dipakai: `ProfessionsController`, `GamificationService`, `ProfessionsAdminController`.

Peran di produk: seluruh alur asesmen, pemetaan, dan materi bergantung pada profesi aktif ini. Tanpa baris di tabel ini, pengguna diarahkan memilih profesi dulu.

## A3. `bookmarked_professions` - Profesi tersimpan

**Aktif.** Fitur "simpan profesi" agar bisa dibuka lagi tanpa mencari ulang.

| Kolom | Isi |
|---|---|
| `user_id`, `profession_id` | pasangan unik |
| `created_at` | waktu simpan |

Dipakai: `BookmarkController`.

## A4. `user_onboarding` - Status tur awal

**Mati.** Tidak ada query di seluruh `app/`. Kolomnya lengkap (`status`, `current_step`, `started_at`, `completed_at`, `dismissed_at`, `last_seen_at`), tapi alur onboarding yang memakainya tidak pernah dibangun.

---

# BAGIAN B - KATALOG PROFESI DAN KOMPETENSI (10 tabel)

Ini kelompok terbesar. Bentuknya katalog berjenjang: kategori → profesi → keterampilan, dengan tabel penghubung dan jejak sumber.

## B1. `profession_categories` - Kategori profesi

**Aktif.** Pengelompokan tingkat atas.

| Kolom | Isi |
|---|---|
| `category_id`, `name`, `description` | nama kategori, misal Data, Business, Software |

Dipakai: `ProfessionsController` (filter), `CompareController`, `SavedProfessionsController`.

## B2. `professions` - Daftar profesi

**Aktif.** 13 profesi Sistem Informasi.

| Kolom | Isi |
|---|---|
| `profession_id`, `title`, `description` | identitas profesi |
| `category_id` | FK ke `profession_categories` |
| `onet_code` | kode okupasi, warisan era O*NET |
| `source`, `last_updated` | asal data dan kapan diperbarui |

Dipakai: `ProfessionsController`, `CompareController`, `SavedProfessionsController`, tiga controller admin.

Catatan: nilai default `source` di panel admin masih `'O*NET'` dan label form masih "O*NET Code". Ini sisa sebelum kredensial diganti ke SkillsCommons.

## B3. `skills` - Daftar keterampilan

**Aktif.** 15 kompetensi dasar yang dipakai asesmen dan pemetaan.

| Kolom | Isi |
|---|---|
| `skill_id`, `name`, `description` | nama keterampilan |
| `onet_code` | kode okupasi, warisan yang sama |

Dipakai: `ProfessionsController`, `MappingController`, `MappingsAdminController`.

## B4. `profession_skills` - Profesi butuh keterampilan apa

**Aktif.** Tabel penghubung banyak-ke-banyak antara profesi dan keterampilan.

| Kolom | Isi |
|---|---|
| `profession_id`, `skill_id` | pasangan unik |
| `is_core` | penanda keterampilan inti |

Dipakai: `ProfessionsController`, `MappingController`, `MappingsAdminController`, `ResourcesAdminController`.

Peran di produk: inilah dasar halaman Detail Profesi dan perhitungan "belum tercermin" pada pemetaan.

## B5. `profession_skill_sources` - Jejak sumber tiap pemetaan

**Admin saja.** Menyimpan alasan dan sumber untuk setiap pasangan profesi-keterampilan.

| Kolom | Isi |
|---|---|
| `profession_id`, `skill_id` | pasangan yang dijelaskan |
| `source_name`, `source_url` | rujukan |
| `mapping_method`, `rationale` | cara pemetaan dan alasannya |
| `updated_at` | kapan diubah |

Dipakai: hanya `MappingsAdminController`.

Catatan: isinya bisa diisi admin, tapi tidak pernah dirender di halaman mana pun. Nilai `rationale` seharusnya bisa memperkuat klaim ketertelusuran di laporan, sayangnya belum ditampilkan ke pengguna.

## B6. `activities` - Daftar aktivitas

**Aktif.** Jenis kegiatan yang bisa dicatat mahasiswa, misal magang, organisasi, proyek.

| Kolom | Isi |
|---|---|
| `activity_id`, `name`, `description` | nama dan penjelasan aktivitas |

Dipakai: `ExperienceController` (pilihan saat mengisi pengalaman), `MappingController`, `MappingsAdminController`.

## B7. `activity_skill_mapping` - Aktivitas melatih keterampilan apa

**Aktif.** Tabel penghubung aktivitas ke keterampilan. Ini mesin di balik pemetaan keterampilan.

| Kolom | Isi |
|---|---|
| `activity_id`, `skill_id` | pasangan unik |

Dipakai: `MappingController` (join saat menghitung "sudah tercermin"), `MappingsAdminController`.

Peran di produk: saat mahasiswa mencatat pengalaman dengan aktivitas tertentu, tabel ini menentukan keterampilan mana yang dianggap tercermin.

## B8. `tools` - Daftar alat

**Aktif.** Perangkat atau teknologi yang dipakai dalam pengalaman, misal Excel, Figma.

| Kolom | Isi |
|---|---|
| `tool_id`, `name`, `description` | nama alat |

Dipakai: `ExperienceController`.

## B9. `reference_resources` - Sumber belajar per profesi

**Admin saja.** Daftar tautan belajar yang dikaitkan ke profesi.

| Kolom | Isi |
|---|---|
| `resource_id`, `profession_id` | identitas dan profesi terkait |
| `title`, `type`, `description`, `url`, `source` | isi rujukan |

Dipakai: hanya `ResourcesAdminController` (CRUD).

Catatan: halaman Referensi milik mahasiswa membaca data dari `AssessmentHelper`, bukan dari tabel ini. Jadi admin mengisi, mahasiswa tidak melihat.

## B10. `resource_skills` - Sumber belajar untuk keterampilan apa

**Admin saja.** Penghubung `reference_resources` ke `skills`.

| Kolom | Isi |
|---|---|
| `resource_id`, `skill_id` | pasangan unik |

Dipakai: hanya `ResourcesAdminController`. Tidak pernah dibaca untuk tampilan.

---

# BAGIAN C - PENGALAMAN MAHASISWA (3 tabel)

## C1. `experiences` - Catatan pengalaman

**Aktif.** Inti fitur "catat pengalaman": magang, proyek, organisasi.

| Kolom | Isi |
|---|---|
| `experience_id`, `user_id` | identitas dan pemilik |
| `title`, `description` | judul dan uraian |
| `experience_type` | jenis, misal magang atau proyek |
| `institution` | tempat pelaksanaan |
| `start_date`, `end_date` | rentang waktu |
| `project_url` | tautan opsional |
| `created_at`, `updated_at` | jejak waktu |

Dipakai: `ExperienceController`, `GamificationService` (memicu badge).

## C2. `experience_activities` - Aktivitas pada satu pengalaman

**Aktif.** Penghubung `experiences` ke `activities`.

| Kolom | Isi |
|---|---|
| `experience_id`, `activity_id` | pasangan |

Dipakai: `ExperienceController`.

## C3. `experience_tools` - Alat pada satu pengalaman

**Aktif.** Penghubung `experiences` ke `tools`.

| Kolom | Isi |
|---|---|
| `experience_id`, `tool_id` | pasangan |

Dipakai: `ExperienceController`.

---

# BAGIAN D - ASESMEN (10 tabel)

Kelompok paling rumit. Sepuluh tabel ini menangani bank soal, materi, pengerjaan, penilaian, dan penugasan tindak lanjut.

## D1. `assessment_professions` - Profesi yang punya paket asesmen

**Aktif.** Gerbang: hanya profesi yang terdaftar di sini yang bisa diasesmen.

| Kolom | Isi |
|---|---|
| `profession_id` | FK ke `professions` |
| `is_active` | penanda paket dibuka |
| `curriculum_provider`, `curriculum_url` | kredensial kurikulum acuan |

Dipakai: `AssessmentController`, `BookmarkController`, dua controller admin.

Catatan: kolom `curriculum_provider` dan `curriculum_url` adalah tempat kredensial SkillsCommons seharusnya mengalir ke tampilan.

## D2. `assessment_competencies` - Kompetensi dalam satu paket

**Aktif.** Tiga kompetensi per profesi (misal DA01, DA02, DA03).

| Kolom | Isi |
|---|---|
| `competency_code` | kode, misal DA01 |
| `profession_id` | FK ke `assessment_professions` |
| `title`, `objective`, `indicator` | rumusan kompetensi |
| `source_title`, `source_url` | rujukan |
| `sort_order` | urutan tampil |

Dipakai: enam berkas termasuk `AssessmentHelper`, `CompareController`, `ProfessionsController`.

## D3. `assessment_questions` - Bank soal

**Aktif.** 240 butir soal (Paket A dan B).

| Kolom | Isi |
|---|---|
| `question_code` | kode unik, misal DA01-A03 |
| `competency_code` | FK ke `assessment_competencies` |
| `package` | A atau B |
| `question_type`, `indicator` | bentuk soal dan indikator |
| `points` | bobot butir |
| `stem`, `option_a` sampai `option_d` | isi soal dan pilihan |
| `correct_option`, `explanation` | kunci dan pembahasan |
| `source_title`, `source_url` | rujukan |
| `review_status` | status telaah |

Dipakai: `AssessmentHelper` (pemilihan butir acak), empat controller termasuk admin.

## D4. `assessment_lessons` - Materi belajar

**Aktif.** 30 unit materi, tiga per kompetensi.

| Kolom | Isi |
|---|---|
| `lesson_code` | kode, misal DA01-L1 |
| `competency_code` | FK ke `assessment_competencies` |
| `sequence_no` | urutan dalam kompetensi |
| `title`, `content` | judul dan isi materi |
| `worked_example`, `practice_prompt`, `practice_guidance` | contoh dan latihan |
| `source_url` | rujukan |

Dipakai: `LearningController`, `LessonController`, tiga controller admin.

## D5. `assessment_lesson_guides` - Panduan pengajar per materi

**Aktif.** Catatan pendamping untuk tiap materi: target belajar, kesalahan umum, kuis cepat.

| Kolom | Isi |
|---|---|
| `lesson_code` | FK ke `assessment_lessons` |
| `learning_target`, `guided_activity` | target dan aktivitas terbimbing |
| `common_mistake` | kesalahan yang sering terjadi |
| `quick_check`, `quick_answer` | pertanyaan pemastian dan jawabannya |
| `authoring_note` | catatan penulis materi |

Dipakai: `LearningController`, `LessonController`.

## D6. `assessment_lesson_progress` - Materi yang sudah dibaca

**Aktif.** Penanda penyelesaian materi per pengguna.

| Kolom | Isi |
|---|---|
| `user_id` | FK ke `users` |
| `lesson_code` | FK ke `assessment_lessons` |
| `completed_at` | kapan selesai |

Dipakai: `LearningController`, `LessonController`, `DashboardController`.

## D7. `assessment_attempts` - Satu percobaan asesmen

**Aktif.** Satu baris per percobaan pengerjaan.

| Kolom | Isi |
|---|---|
| `attempt_id` | primary key |
| `user_id`, `profession_id` | pemilik dan profesi |
| `package` | A atau B |
| `status` | `started` atau `submitted` |
| `started_at`, `submitted_at` | waktu mulai dan kirim |
| `earned_points`, `available_points`, `score` | hasil akhir |

Dipakai: enam berkas termasuk `AssessmentController`, `DashboardController`, `AssessmentHelper`, tiga controller admin.

## D8. `assessment_attempt_items` - Jawaban per butir

**Aktif.** Satu baris per soal dalam satu percobaan.

| Kolom | Isi |
|---|---|
| `attempt_id` | FK ke `assessment_attempts` |
| `question_code` | FK ke `assessment_questions` |
| `competency_code` | kompetensi butir |
| `display_order` | urutan tampil hasil pengacakan |
| `stem_snapshot`, `option_*_snapshot`, `correct_option_snapshot`, `explanation_snapshot` | salinan soal saat dikerjakan |
| `points_max`, `chosen_option`, `is_correct`, `points_awarded` | penilaian |

Dipakai: `AssessmentController`, `DashboardController`.

Catatan desain: kolom `*_snapshot` menyimpan salinan isi soal pada saat pengerjaan. Artinya kalau bank soal diedit admin setelahnya, riwayat nilai lama tetap bisa dipertanggungjawabkan. Ini praktik yang benar.

## D9. `assessment_assignments` - Tugas tindak lanjut

**Aktif.** Rekomendasi materi setelah asesmen, berdasarkan kompetensi terlemah.

| Kolom | Isi |
|---|---|
| `assignment_id` | primary key |
| `user_id`, `attempt_id` | pemilik dan percobaan asal |
| `competency_code`, `lesson_code` | sasaran tindak lanjut |
| `recommendation_type`, `priority_rank` | jenis dan prioritas |
| `source_score` | skor yang memicu rekomendasi |
| `status`, `assigned_at`, `completed_at` | status pengerjaan |

Dipakai: `AssessmentController`, `LearningController`, `LessonController`, dua controller admin.

Peran di produk: inilah yang membuat hasil asesmen punya arahan, bukan hanya angka. Catatan Pathy mengambil data dari sini.

## D10. `assessment_source_register` - Daftar sumber per kompetensi

**Aktif.** Registri ketertelusuran: koleksi terbuka mana yang menjadi acuan tiap kompetensi.

| Kolom | Isi |
|---|---|
| `competency_code` | FK ke `assessment_competencies` |
| `catalog_course_titles` | judul koleksi acuan |
| `public_catalog_url` | tautan katalog publik |
| `reference_scope` | cakupan rujukan |
| `verification_level`, `verified_on` | tingkat dan tanggal verifikasi |

Dipakai: `LessonController`, `AssessmentHelper`.

Peran di produk: tabel kecil tapi paling penting untuk klaim kredensial. Di sini bukti bahwa acuan bisa diperiksa publik disimpan.

---

# BAGIAN E - GAMIFIKASI DAN NOTIFIKASI (4 tabel)

## E1. `achievements` - Daftar badge

**Aktif.** Katalog pencapaian yang bisa diraih.

| Kolom | Isi |
|---|---|
| `achievement_id`, `code` | identitas |
| `title`, `description` | nama dan penjelasan |
| `category` | kelompok badge |
| `icon` | ikon |
| `is_active` | penanda badge dipakai |
| `created_at` | waktu dibuat |

Dipakai: `GamificationService`, `ProfileViewController`, `AchievementsAdminController`.

## E2. `user_achievements` - Badge yang sudah diraih

**Aktif.** Penghubung pengguna ke badge.

| Kolom | Isi |
|---|---|
| `user_id`, `achievement_id` | pasangan unik |
| `earned_at` | kapan diraih |

Dipakai: `GamificationService` (memberi badge), `ProfileViewController` (menampilkan).

## E3. `user_notifications` - Notifikasi dalam aplikasi

**Aktif.** Pemberitahuan untuk pengguna.

| Kolom | Isi |
|---|---|
| `notification_id`, `user_id` | identitas dan penerima |
| `type`, `title`, `message` | isi notifikasi |
| `entity_type`, `entity_id` | objek terkait |
| `read_at`, `created_at` | status baca dan waktu |

Dipakai: `GamificationService`, `BookmarkController`, `ProfessionsController`, `HelpController`.

## E4. `user_activity_events` - Log kejadian pengguna

**Aktif.** Catatan kejadian untuk analitik internal.

| Kolom | Isi |
|---|---|
| `event_id`, `user_id` | identitas dan pelaku |
| `event_name` | nama kejadian |
| `entity_type`, `entity_id` | objek terkait |
| `metadata` | data tambahan |
| `occurred_at` | waktu |

Dipakai: `MappingController`, `ProfessionsController`, `BookmarkController`, `AssessmentsExtraAdminController`.

---

# BAGIAN F - INFRASTRUKTUR LARAVEL (8 tabel)

Delapan tabel ini bukan rancangan SkillPath, melainkan bawaan framework. Tetap dihitung MySQL.

| Tabel | Status | Fungsi | Alasan ada |
|---|---|---|---|
| `sessions` | **Aktif** | Menyimpan sesi login | `SESSION_DRIVER=database` |
| `cache` | **Aktif** | Cache aplikasi | `CACHE_STORE=database` |
| `password_reset_tokens` | **Aktif** | Token reset kata sandi | Route lupa password aktif |
| `cache_locks` | Mati | Kunci cache | Tidak ada pemakaian `Cache::lock` |
| `jobs` | Mati | Antrean pekerjaan latar | Tidak ada `dispatch`, tidak ada folder `app/Jobs` |
| `job_batches` | Mati | Batch pekerjaan | Tidak ada `Bus::batch` |
| `failed_jobs` | Mati | Pekerjaan gagal | Ikut `jobs`, tidak pernah terisi |
| `chat_logs` | Mati | Riwayat percakapan Pathy | Endpoint AI tidak menyimpan log |

Catatan: `chat_logs` sebenarnya rancangan SkillPath, bukan bawaan Laravel, tapi dibuat di migration infrastruktur. Isinya kolom `user_id`, `role`, `message`, `created_at`. Tidak pernah ditulis karena tutor Pathy menjawab langsung tanpa menyimpan riwayat.

---

# BAGIAN G - TIDAK DIPAKAI (2 tabel)

| Tabel | Kolom | Alasan tidak dipakai |
|---|---|---|
| `reflections` | 8 kolom: `user_id`, `profession_id`, `title`, `content`, `development_note`, waktu | Fitur refleksi bebas dihapus pada iterasi kedua karena berisiko bias penilaian diri |
| `development_plans` | 10 kolom: `user_id`, `profession_id`, `skill_id`, `title`, `action_note`, `target_date`, `status` | Fitur rencana pengembangan pribadi dihapus. Hanya tersisa satu pengecekan di guard hapus profesi |

---

# REKAP

## Per bagian

| Bagian | Tabel | Aktif | Admin saja | Mati |
|---|---|---|---|---|
| A. Pengguna dan preferensi | 4 | 3 | 0 | 1 |
| B. Katalog profesi dan kompetensi | 10 | 7 | 3 | 0 |
| C. Pengalaman mahasiswa | 3 | 3 | 0 | 0 |
| D. Asesmen | 10 | 10 | 0 | 0 |
| E. Gamifikasi dan notifikasi | 4 | 4 | 0 | 0 |
| F. Infrastruktur | 8 | 3 | 0 | 5 |
| G. Tidak dipakai | 2 | 0 | 0 | 2 |
| **Total** | **41** | **30** | **3** | **8** |

33 tabel domain = A (4) + B (10) + C (3) + D (10) + E (4) + G (2).
8 tabel infrastruktur = bagian F.
30 + 3 + 8 = 41.

## Angka yang aman dikutip

| Klaim | Angka |
|---|---|
| Tabel rancangan SkillPath | 33 |
| Tabel yang benar-benar dipakai | 30 |
| Total tabel di MySQL | 33 (29 domain + 3 infrastruktur + 1 migrations) |
| Foreign key | 44 |
| Total kolom | 220 |

## Temuan yang perlu ditindaklanjuti

1. **`reflections`, `development_plans`, `user_onboarding`** - tiga tabel sisa fitur yang dihapus. Menghapusnya membuat angka turun dari 33 ke 30 tanpa kehilangan fungsi apa pun.
2. **`profession_skill_sources`, `reference_resources`, `resource_skills`** - tiga tabel yang hanya bisa diisi admin tapi tidak pernah ditampilkan. Bisa dihubungkan ke tampilan mahasiswa, atau dihapus.
3. **`onet_code` dan default `source = 'O*NET'`** - masih ada di tabel `professions` dan `skills`, dan masih muncul sebagai label "O*NET Code" di panel admin. Bertentangan dengan kredensial SkillsCommons yang dipakai di laporan dan halaman publik.
4. **`chat_logs`** - sudah ada tabelnya tapi tidak dipakai. Kalau riwayat Pathy mau disimpan untuk evaluasi, tabel ini siap dipakai.
