# Kegunaan Setiap Tabel di Aplikasi SkillPath V3

Dokumen ini menjelaskan peran fungsional tiap tabel: halaman mana yang memakainya, apa yang terjadi kalau kosong, dan kode mana yang menyentuhnya.
Pelengkap dari `STRUKTUR_DATABASE_SKILLPATH.md` yang memuat kolom dan foreign key.

Halaman pengguna yang dirujuk:

| Rute | Halaman |
|---|---|
| `/dashboard` | Beranda |
| `/professions` | Jelajahi Profesi |
| `/saved-professions` | Profesi Tersimpan |
| `/compare` | Bandingkan Profesi |
| `/assessment` | Pilih Paket Asesmen |
| `/assessment-take` | Kerjakan Asesmen |
| `/assessment-result` | Hasil Asesmen |
| `/mapping` | Hasil Pemetaan |
| `/learning` | Materi Belajar |
| `/lesson/{id}` | Detail Materi |
| `/assignments` | Tugas Belajar |
| `/resources` | Referensi Pembelajaran |
| `/experience-form` | Form Pengalaman |
| `/profile` | Profil dan Riwayat |
| `/notifications` | Notifikasi |
| `/help` | Pusat Bantuan |

---

# BAGIAN A - PENGGUNA DAN PREFERENSI

## A1. `users`

**Fungsi:** menyimpan akun, kredensial, dan profil mahasiswa maupun admin.

**Dipakai di:**
- Registrasi dan login (Breeze)
- Beranda: menyapa pengguna dengan nama
- Profil: menampilkan dan menyunting data diri
- Middleware `IsAdmin`: memutuskan boleh masuk `/admin` atau tidak lewat kolom `role`
- Seluruh halaman: `auth()->id()` menjadi kunci filter data per pengguna

**Kalau kosong:** tidak ada yang bisa login. Seluruh aplikasi berhenti.

**Kode:** `DashboardController`, `MappingController`, `ProfileViewController`, `AssessmentHelper`, `GamificationService`.

---

## A2. `user_selected_professions`

**Fungsi:** menyimpan profesi yang sedang dijadikan target mahasiswa. Ini kunci yang mengikat hampir semua halaman.

**Dipakai di:**
- Jelajahi Profesi: tombol "Pilih Profesi" menulis baris baru dan menonaktifkan pilihan lama
- Beranda: menentukan profesi mana yang ditampilkan sebagai konteks
- Materi Belajar, Tugas Belajar, Hasil Pemetaan, Hasil Asesmen: semua membaca profesi aktif dari sini
- Gamifikasi: menghitung badge "Tiga Arah" kalau pengguna pernah memilih tiga profesi berbeda

**Kalau kosong:** pengguna baru selalu diarahkan ke Jelajahi Profesi dulu. Halaman asesmen, materi, dan pemetaan menolak jalan karena tidak tahu profesi mana yang harus dipakai. Ini perilaku yang disengaja, bukan bug.

**Kode:** `ProfessionsController`, `MappingController`, `DashboardController`, `AssessmentController`, `GamificationService`, `ProfessionsAdminController`.

---

## A3. `bookmarked_professions`

**Fungsi:** menyimpan profesi yang ditandai agar bisa dibuka lagi.

**Dipakai di:**
- Jelajahi Profesi dan Detail Profesi: tombol simpan
- Profesi Tersimpan: daftar hasil simpanan
- Gamifikasi: memicu notifikasi saat profesi disimpan

**Kalau kosong:** halaman Profesi Tersimpan tampil dengan keadaan kosong ("belum ada profesi disimpan"). Aplikasi tetap jalan, hanya fitur simpan yang tidak punya isi.

**Kode:** `BookmarkController`.

---

## A4. `user_onboarding`

**Fungsi:** rencana menyimpan status tur pengenalan aplikasi.

**Dipakai di:** tidak ada. Nol query di seluruh `app/`.

**Kalau kosong:** tidak ada efek apa pun, karena tidak ada kode yang membacanya. Tabel ini sisa rancangan alur onboarding yang tidak pernah dibangun.

---

# BAGIAN B - KATALOG PROFESI DAN KOMPETENSI

## B1. `profession_categories`

**Fungsi:** mengelompokkan profesi agar daftar tidak tampil sebagai satu tumpukan panjang.

**Dipakai di:**
- Jelajahi Profesi: filter kategori
- Bandingkan Profesi: pengelompokan
- Profesi Tersimpan: label kategori di tiap kartu
- Admin: CRUD master data kategori

**Kalau kosong:** daftar profesi tetap tampil, tapi filter kategori hilang dan setiap profesi kehilangan label kelompok. Karena `professions.category_id` adalah foreign key, menghapus kategori akan gagal selama masih ada profesi yang memakainya.

**Kode:** `ProfessionsController`, `CompareController`, `SavedProfessionsController`, `ProfessionsAdminController`.

---

## B2. `professions`

**Fungsi:** katalog 13 profesi Sistem Informasi. Ini pusat seluruh alur.

**Dipakai di:**
- Jelajahi Profesi: daftar dan kartu
- Detail Profesi: judul, deskripsi, sumber
- Bandingkan Profesi: dua profesi berdampingan
- Profesi Tersimpan
- Pilih Paket Asesmen: hanya profesi yang punya paket asesmen bisa dikerjakan
- Hasil Pemetaan: nama profesi target
- Admin: CRUD profesi

**Kalau kosong:** tidak ada yang bisa dipilih, sehingga asesmen, pemetaan, dan materi tidak punya konteks. Aplikasi praktis tidak bisa dipakai.

**Kode:** `ProfessionsController`, `CompareController`, `SavedProfessionsController`, `ProfessionsAdminController`, `MappingsAdminController`, `ResourcesAdminController`, `AssessmentHelper`, `LearningController`, `AssignmentController`, `ProfileViewController`.

---

## B3. `skills`

**Fungsi:** daftar 15 kompetensi dasar. Menjadi penghubung antara profesi, aktivitas, dan asesmen.

**Dipakai di:**
- Detail Profesi: daftar keterampilan yang dibutuhkan
- Hasil Pemetaan: nama keterampilan yang tercermin dan belum tercermin
- Admin: CRUD master keterampilan
- Relasi ke `profession_skills`, `activity_skill_mapping`, `resource_skills`

**Kalau kosong:** Detail Profesi tampil tanpa daftar keterampilan, dan Hasil Pemetaan tidak punya apa pun untuk dibandingkan. Fitur inti aplikasi hilang.

**Kode:** `ProfessionsController`, `MappingController`, `MappingsAdminController`, `MasterDataAdminController`.

---

## B4. `profession_skills`

**Fungsi:** menjawab "profesi ini butuh keterampilan apa". Tabel penghubung banyak-ke-banyak dengan penanda inti.

**Dipakai di:**
- Detail Profesi: daftar keterampilan yang dibutuhkan
- Hasil Pemetaan: daftar acuan yang dibandingkan dengan pengalaman pengguna
- Admin pemetaan: mengatur pasangan profesi dan keterampilan
- Admin sumber: memvalidasi bahwa keterampilan yang dipilih memang milik profesi itu

**Kalau kosong:** Hasil Pemetaan tidak bisa menghitung apa pun. Semua keterampilan akan tampil "belum tercermin" karena tidak ada acuan. Ini kegagalan paling terasa dari seluruh skema.

**Kode:** `ProfessionsController`, `MappingController`, `MappingsAdminController`, `ResourcesAdminController`.

---

## B5. `profession_skill_sources`

**Fungsi:** menyimpan alasan dan sumber untuk setiap pasangan profesi-keterampilan, termasuk `mapping_method` dan `rationale`.

**Dipakai di:** hanya `MappingsAdminController`, untuk CRUD. Tidak dirender di halaman pengguna mana pun.

**Kalau kosong:** tidak ada yang berubah di sisi mahasiswa. Tapi klaim ketertelusuran kehilangan buktinya, karena alasan pemetaan tidak tersimpan.

**Catatan:** ini tabel yang paling sayang. Datanya bagus untuk laporan, tapi belum dipakai untuk tampilan.

---

## B6. `activities`

**Fungsi:** daftar jenis kegiatan yang bisa dicatat mahasiswa, misal magang, organisasi, proyek, lomba.

**Dipakai di:**
- Form Pengalaman: pilihan aktivitas yang dilakukan
- Hasil Pemetaan: nama aktivitas sebagai konteks tiap keterampilan
- Admin pemetaan: mengatur aktivitas mana melatih keterampilan apa

**Kalau kosong:** Form Pengalaman tidak punya pilihan aktivitas, sehingga pemetaan tidak punya bahan untuk menghubungkan pengalaman dengan keterampilan.

**Kode:** `ExperienceController`, `MappingController`, `MappingsAdminController`.

---

## B7. `activity_skill_mapping`

**Fungsi:** menjawab "aktivitas ini melatih keterampilan apa". Ini mesin di balik fitur pemetaan.

**Dipakai di:**
- Hasil Pemetaan: join utama saat menghitung keterampilan yang sudah tercermin
- Admin pemetaan: CRUD pasangan

**Kalau kosong:** semua keterampilan tampil "belum tercermin" walaupun mahasiswa sudah mencatat banyak pengalaman. Fitur pembeda SkillPath mati total, sementara sisa aplikasi tetap jalan normal. Ini kegagalan yang paling sulit terlihat, karena tidak ada pesan error.

**Kode:** `MappingController`, `MappingsAdminController`.

---

## B8. `tools`

**Fungsi:** daftar alat atau perangkat lunak yang dipakai dalam pengalaman, misal Excel, SQL, Figma.

**Dipakai di:**
- Form Pengalaman: pilihan alat
- Detail pengalaman pada Profil dan Riwayat

**Kalau kosong:** Form Pengalaman tidak punya pilihan alat. Pengalaman tetap bisa disimpan, hanya kehilangan detail perangkat.

**Kode:** `ExperienceController`.

---

## B9. `reference_resources`

**Fungsi:** daftar tautan belajar yang dikaitkan ke profesi, dikelola admin.

**Dipakai di:** hanya `ResourcesAdminController` untuk CRUD.

**Kalau kosong:** tidak ada efek di sisi mahasiswa. Halaman Referensi Pembelajaran membaca data dari `AssessmentHelper`, bukan dari tabel ini.

**Catatan:** admin bisa mengisi ratusan tautan, dan tidak satu pun akan tampil. Kalau mau diaktifkan, `LearningController::resources()` perlu diubah untuk membaca tabel ini.

---

## B10. `resource_skills`

**Fungsi:** menghubungkan sumber belajar dengan keterampilan yang dilatihnya.

**Dipakai di:** hanya `ResourcesAdminController`, saat menyimpan dan menghapus relasi.

**Kalau kosong:** tidak ada efek di sisi mahasiswa, karena `reference_resources` juga tidak ditampilkan.

---

# BAGIAN C - PENGALAMAN MAHASISWA

## C1. `experiences`

**Fungsi:** catatan pengalaman mahasiswa: magang, proyek, organisasi, lomba. Ini bahan mentah fitur pemetaan.

**Dipakai di:**
- Form Pengalaman: menyimpan catatan baru
- Profil dan Riwayat: daftar pengalaman, termasuk sunting dan hapus
- Hasil Pemetaan: setiap keterampilan "tercermin" selalu disertai keterangan pengalaman mana yang membuktikannya
- Gamifikasi: menghitung badge "Langkah Pertama" (minimal satu pengalaman) dan "Kolektor Konteks" (lima pengalaman)

**Kalau kosong:** Hasil Pemetaan menampilkan seluruh keterampilan sebagai "belum tercermin", karena tidak ada pengalaman untuk dipetakan. Halaman menampilkan keadaan kosong yang mengarahkan pengguna mengisi pengalaman dulu.

**Kode:** `ExperienceController`, `MappingController`, `GamificationService`, `DashboardController`.

---

## C2. `experience_activities`

**Fungsi:** mencatat aktivitas apa saja yang dilakukan dalam satu pengalaman.

**Dipakai di:**
- Form Pengalaman: menyimpan pilihan aktivitas per pengalaman
- Hasil Pemetaan: join dari pengalaman ke aktivitas, lalu ke keterampilan

**Kalau kosong:** pengalaman tetap tersimpan, tapi tidak bisa menghasilkan keterampilan apa pun. Pemetaan akan kosong walaupun pengalaman ada. Ini titik putus paling sering terjadi kalau form tidak menyimpan relasi.

**Kode:** `ExperienceController`, `MappingController`.

---

## C3. `experience_tools`

**Fungsi:** mencatat alat yang dipakai dalam satu pengalaman.

**Dipakai di:** Form Pengalaman dan tampilan riwayat. Tidak ikut perhitungan pemetaan.

**Kalau kosong:** pengalaman tetap lengkap secara fungsional, hanya informasi alat yang hilang. Ini tabel pelengkap, bukan penentu.

---

# BAGIAN D - ASESMEN

## D1. `assessment_professions`

**Fungsi:** gerbang paket asesmen. Hanya profesi yang terdaftar di sini yang bisa diasesmen, dan di sini juga kredensial kurikulum disimpan.

**Dipakai di:**
- Pilih Paket Asesmen: menentukan profesi mana yang tombolnya aktif
- Jelajahi Profesi: penanda bahwa profesi punya asesmen
- Bandingkan Profesi dan Profesi Tersimpan: label ketersediaan asesmen
- Admin: mengaktifkan atau menonaktifkan paket

**Kalau kosong:** tidak ada profesi yang bisa diasesmen. Tombol asesmen tidak muncul di mana pun.

**Kode:** `AssessmentController`, `BookmarkController`, `CompareController`, `SavedProfessionsController`, `ProfessionsController`, `AssessmentHelper`, `AssessmentsAdminController`, `AssessmentsExtraAdminController`.

---

## D2. `assessment_competencies`

**Fungsi:** tiga kompetensi per profesi, misal DA01 Data Preparation, DA02 Basic Data Analysis, DA03 Data Visualization. Menjadi poros antara soal, materi, dan hasil.

**Dipakai di:**
- Kerjakan Asesmen: pengelompokan butir
- Hasil Asesmen: skor per kompetensi, plus catatan untuk kompetensi terlemah
- Detail Profesi dan Bandingkan Profesi: daftar kompetensi yang diuji
- Materi Belajar: pengelompokan unit materi
- Admin: CRUD kompetensi

**Kalau kosong:** asesmen tidak bisa dijalankan karena soal tidak punya induk. Materi juga tidak bisa dikelompokkan.

**Kode:** `AssessmentController`, `AssessmentHelper`, `LearningController`, `LessonController`, `CompareController`, `ProfessionsController`, `SavedProfessionsController`, `AssignmentController`.

---

## D3. `assessment_questions`

**Fungsi:** bank 240 butir soal untuk Paket A dan B.

**Dipakai di:**
- Kerjakan Asesmen: `AssessmentHelper` mengambil butir secara acak, delapan per kompetensi, lalu menyimpannya ke `assessment_attempt_items`
- Admin: CRUD soal, termasuk `review_status` untuk status telaah

**Kalau kosong:** asesmen tidak bisa dimulai. Ini satu-satunya tabel yang isinya wajib ada sebelum fitur asesmen bisa dipakai.

**Kode:** `AssessmentHelper`, `AssessmentController`, `AssessmentsAdminController`, `AssessmentsExtraAdminController`, `AdminController`.

---

## D4. `assessment_lessons`

**Fungsi:** 30 unit materi belajar, tiga per kompetensi.

**Dipakai di:**
- Materi Belajar: daftar unit per kompetensi dengan progres
- Detail Materi: isi materi, contoh, latihan
- Hasil Asesmen: tautan ke materi yang disarankan
- Tugas Belajar: judul materi yang ditugaskan
- Admin: menyunting isi materi

**Kalau kosong:** halaman Materi Belajar kosong, dan rekomendasi setelah asesmen tidak punya tujuan. Fitur tindak lanjut hilang.

**Kode:** `LearningController`, `LessonController`, `AssessmentController`, `AssignmentController`, `AssessmentsAdminController`, `AssessmentsExtraAdminController`, `AdminController`.

---

## D5. `assessment_lesson_guides`

**Fungsi:** catatan pendamping per materi: target belajar, aktivitas terbimbing, kesalahan umum, kuis cepat beserta jawabannya.

**Dipakai di:** Detail Materi, sebagai panel panduan di samping isi materi.

**Kalau kosong:** materi tetap bisa dibaca, tapi kehilangan bagian panduan. Ini tabel pengaya, bukan penentu.

**Kode:** `LearningController`, `LessonController`.

---

## D6. `assessment_lesson_progress`

**Fungsi:** mencatat materi mana yang sudah diselesaikan tiap pengguna.

**Dipakai di:**
- Detail Materi: tombol "Tandai Selesai"
- Materi Belajar: indikator progres per kompetensi
- Beranda: jumlah materi selesai

**Kalau kosong:** semua materi tampil belum selesai. Progres selalu nol, dan badge penyelesaian tidak pernah diberikan.

**Kode:** `LearningController`, `LessonController`, `DashboardController`.

---

## D7. `assessment_attempts`

**Fungsi:** satu baris per percobaan asesmen, menyimpan status dan skor akhir.

**Dipakai di:**
- Kerjakan Asesmen: membuat baris `started` saat mulai, mengubah ke `submitted` saat kirim
- Beranda: menampilkan percobaan terakhir dan percobaan yang belum selesai
- Hasil Asesmen: membaca skor dan waktu
- Tugas Belajar: menghubungkan tugas ke percobaan asalnya
- Admin: daftar hasil dan analitik

**Kalau kosong:** tidak ada riwayat asesmen. Beranda menampilkan keadaan kosong, dan Hasil Asesmen tidak bisa dibuka.

**Kode:** `AssessmentController`, `DashboardController`, `AssignmentController`, `AssessmentHelper`, `AssessmentsAdminController`, `AssessmentsExtraAdminController`, `AdminController`.

---

## D8. `assessment_attempt_items`

**Fungsi:** satu baris per butir soal dalam satu percobaan, termasuk salinan isi soal saat dikerjakan.

**Dipakai di:**
- Kerjakan Asesmen: menyimpan butir terpilih beserta urutan tampil hasil pengacakan
- Kirim jawaban: menyimpan pilihan, menandai benar atau salah, menghitung poin
- Hasil Asesmen: rincian per butir
- Beranda: menghitung jumlah butir yang dikerjakan

**Kalau kosong:** asesmen bisa dimulai tapi tidak bisa dinilai, karena tidak ada butir untuk dijawab.

**Catatan desain:** kolom `stem_snapshot`, `option_*_snapshot`, dan `explanation_snapshot` menyalin soal pada saat pengerjaan. Kalau admin menyunting bank soal setelahnya, nilai lama tetap bisa dipertanggungjawabkan. Ini praktik yang benar untuk integritas riwayat.

**Kode:** `AssessmentController`, `DashboardController`.

---

## D9. `assessment_assignments`

**Fungsi:** tugas tindak lanjut setelah asesmen, menunjuk materi tertentu berdasarkan kompetensi terlemah.

**Dipakai di:**
- Kirim jawaban: membuat tugas otomatis untuk kompetensi dengan skor terendah
- Hasil Asesmen: daftar rekomendasi beserta alasan skornya
- Tugas Belajar: daftar tugas yang harus diselesaikan
- Beranda: jumlah tugas yang belum selesai
- Detail Materi: penanda bahwa materi ini hasil penugasan

**Kalau kosong:** hasil asesmen hanya menampilkan angka tanpa arahan. Fitur "apa yang harus dilakukan setelah ini" hilang, dan itulah yang membedakan SkillPath dari sekadar kuis.

**Kode:** `AssessmentController`, `DashboardController`, `LearningController`, `LessonController`, `AssessmentsExtraAdminController`, `AssessmentsAdminController`.

---

## D10. `assessment_source_register`

**Fungsi:** registri ketertelusuran. Mencatat koleksi terbuka mana yang menjadi acuan tiap kompetensi, beserta tautan katalog publik dan tanggal verifikasi.

**Dipakai di:**
- Detail Materi: menampilkan sumber acuan materi
- `AssessmentHelper`: join saat menampilkan konteks kompetensi

**Kalau kosong:** materi dan asesmen tetap jalan, tapi klaim kredensial kehilangan buktinya. Untuk laporan dan presentasi, tabel kecil ini yang menopang jawaban ketika dosen bertanya "sumber kurikulumnya dari mana".

**Kode:** `LessonController`, `AssessmentHelper`.

---

# BAGIAN E - GAMIFIKASI DAN NOTIFIKASI

## E1. `achievements`

**Fungsi:** katalog badge yang bisa diraih, misal Langkah Pertama, Kolektor Konteks, Tiga Arah.

**Dipakai di:**
- `GamificationService`: mencari badge berdasarkan kode dan status aktif
- Profil dan Riwayat: daftar badge, termasuk yang belum diraih
- Admin: CRUD badge

**Kalau kosong:** tidak ada badge yang bisa diberikan. Profil tampil tanpa bagian pencapaian.

**Kode:** `GamificationService`, `ProfileViewController`, `AchievementsAdminController`.

---

## E2. `user_achievements`

**Fungsi:** mencatat badge mana yang sudah diraih tiap pengguna dan kapan.

**Dipakai di:**
- `GamificationService`: mencegah badge ganda, lalu menyimpan yang baru
- Profil dan Riwayat: membedakan badge yang sudah dan belum diraih

**Kalau kosong:** semua badge tampil terkunci, dan setiap kali sinkronisasi dijalankan badge akan diberikan ulang tanpa pengecekan duplikat.

**Kode:** `GamificationService`, `ProfileViewController`.

---

## E3. `user_notifications`

**Fungsi:** pemberitahuan dalam aplikasi, misal "badge baru diraih" atau "profesi berhasil disimpan".

**Dipakai di:**
- `GamificationService`: membuat notifikasi saat badge diberikan
- Jelajahi Profesi dan Simpan Profesi: notifikasi setelah aksi
- Halaman Notifikasi: daftar dan penanda sudah dibaca
- Pusat Bantuan: ringkasan notifikasi terbaru

**Kalau kosong:** tidak ada pemberitahuan. Aksi tetap berhasil, hanya umpan baliknya hilang.

**Kode:** `GamificationService`, `BookmarkController`, `ProfessionsController`, `HelpController`.

---

## E4. `user_activity_events`

**Fungsi:** log kejadian pengguna untuk analitik internal, misal membuka pemetaan atau memilih profesi.

**Dipakai di:**
- Hasil Pemetaan: mencatat kunjungan
- Jelajahi Profesi dan Simpan Profesi: mencatat aksi
- Admin analitik: bahan laporan penggunaan

**Kalau kosong:** tidak ada yang rusak. Aplikasi berjalan penuh, hanya kehilangan jejak analitik.

**Kode:** `MappingController`, `ProfessionsController`, `BookmarkController`, `AssessmentsExtraAdminController`.

---

# BAGIAN F - INFRASTRUKTUR LARAVEL

| Tabel | Fungsi di aplikasi | Kalau kosong |
|---|---|---|
| `sessions` | Menyimpan sesi login karena `SESSION_DRIVER=database` | Pengguna terlempar keluar setiap pindah halaman |
| `cache` | Menyimpan cache aplikasi karena `CACHE_STORE=database` | Aplikasi tetap jalan, hanya lebih lambat |
| `password_reset_tokens` | Token reset kata sandi | Fitur lupa password gagal |
| `cache_locks` | Kunci cache | Tidak terpakai, aman dihapus |
| `jobs` | Antrean pekerjaan latar | Tidak terpakai, aman dihapus |
| `job_batches` | Batch pekerjaan | Tidak terpakai, aman dihapus |
| `failed_jobs` | Pekerjaan gagal | Tidak terpakai, aman dihapus |
| `chat_logs` | Rencana riwayat percakapan Pathy | Tidak terpakai. Tutor menjawab langsung tanpa menyimpan riwayat |

---

# BAGIAN G - TIDAK DIPAKAI

## G1. `reflections`

**Fungsi asal:** mencatat refleksi bebas mahasiswa atas profesi yang dieksplorasi.

**Status:** dihapus dari konsep pada iterasi kedua karena berisiko menimbulkan bias penilaian diri. Fiturnya sudah tidak ada di navigasi, route, dan view. Tabelnya tertinggal.

**Kalau kosong:** tidak ada efek.

---

## G2. `development_plans`

**Fungsi asal:** rencana pengembangan pribadi per keterampilan, lengkap dengan target tanggal dan status.

**Status:** dihapus dari konsep. Sisa pemakaian hanya satu pengecekan di `ProfessionsAdminController`, yaitu mencegah admin menghapus profesi yang masih dipakai rencana. Karena tabelnya selalu kosong, pengecekan itu tidak pernah menghalangi apa pun.

**Kalau kosong:** tidak ada efek.

---

# RINGKASAN DAMPAK

Kalau harus memilih tabel mana yang paling menentukan, urutannya begini:

| Prioritas | Tabel | Kalau hilang |
|---|---|---|
| 1 | `users` | Aplikasi tidak bisa dipakai sama sekali |
| 2 | `professions`, `skills`, `profession_skills` | Katalog dan pemetaan tidak punya acuan |
| 3 | `activities`, `activity_skill_mapping` | Pemetaan selalu kosong, fitur pembeda mati |
| 4 | `experiences`, `experience_activities` | Tidak ada bahan untuk dipetakan |
| 5 | `assessment_questions`, `assessment_competencies` | Asesmen tidak bisa dijalankan |
| 6 | `assessment_attempts`, `assessment_attempt_items` | Asesmen tidak bisa dinilai |
| 7 | `assessment_assignments` | Hasil asesmen kehilangan arahan |
| 8 | `assessment_lessons` | Materi dan tindak lanjut kosong |
| 9 | `user_selected_professions` | Semua alur kehilangan konteks profesi |
| 10 | `achievements`, `user_achievements` | Gamifikasi hilang, fitur inti tetap jalan |
| 11 | `reference_resources`, `resource_skills`, `profession_skill_sources` | Tidak ada efek ke pengguna |
| 12 | `reflections`, `development_plans`, `user_onboarding` | Tidak ada efek, tabel sisa |
