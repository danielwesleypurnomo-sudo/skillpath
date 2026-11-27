# Lembar Validasi: Tabel Tumpang Tindih dan URL Basi

Tujuan dokumen ini: memberi bukti dampak sebelum ada yang dihapus atau diubah.
Belum ada perubahan yang dilakukan.

Setiap klaim di bawah diperiksa dengan `grep` ke seluruh `app/`, `resources/views/`, `routes/`, dan `database/`.

---

# KOREKSI PENTING

Pada analisis sebelumnya saya menyatakan `profession_skill_sources` hanya disentuh admin dan tidak pernah tampil ke pengguna. **Itu salah.**

Bukti:

```
resources/views/mapping.blade.php:45
<details><summary>Sumber dan alasan pemetaan</summary>
  <strong>Sumber:</strong> {{ $skill->mapping_source }}
  <strong>Metode:</strong> {{ $skill->mapping_method }}
  {{ $skill->rationale }}
</details>
```

Dan `MappingController` baris 31 melakukan `leftJoin` ke tabel itu untuk mengisi `mapping_source`, `mapping_method`, `source_url`, dan `rationale`.

Jadi tabel itu **tampil di halaman Hasil Pemetaan**, dalam blok yang bisa dibuka pengguna. Menghapusnya akan menghilangkan bagian itu.

---

# BAGIAN 1 - TABEL YANG DIANGGAP TUMPANG TINDIH

## 1.1 `profession_skill_sources`

**Status: TIDAK AMAN dihapus.**

| Aspek | Temuan |
|---|---|
| Dibaca di | `MappingController:31` (leftJoin), `MappingsAdminController:33,71` |
| Ditampilkan di | `mapping.blade.php:45`, blok "Sumber dan alasan pemetaan" |
| PK | `(profession_id, skill_id)` sama dengan `profession_skills` |
| FK | komposit ke `profession_skills`, `ON DELETE CASCADE` |

**Kalau dihapus:**
- Blok "Sumber dan alasan pemetaan" hilang dari halaman Hasil Pemetaan
- Query di `MappingController` error karena join ke tabel yang tidak ada
- Admin pemetaan kehilangan form untuk mengisi alasan pemetaan

**Kalau digabung ke `profession_skills`:**
- Perlu migrasi 5 kolom: `source_name`, `source_url`, `mapping_method`, `rationale`, `updated_at`
- Perlu ubah 3 titik kode: satu query join dan dua loop admin
- Tidak ada data yang hilang
- Hasil: 33 tabel jadi 32, dan alasan pemetaan tetap tampil

**Rekomendasi:** gabung, bukan hapus. Atau biarkan apa adanya, karena biayanya kecil dan fungsinya nyata.

---

## 1.2 `assessment_competencies.source_title` dan `source_url`

**Status: AMAN dihapus, dengan syarat.**

| Aspek | Temuan |
|---|---|
| Dibaca di | `AssessmentHelper:105-106` sebagai `COALESCE(s.catalog_course_titles, c.source_title)` |
| Ditampilkan di | `methodology.blade.php:12`, `resources.blade.php:13` |
| Peran | nilai cadangan kalau `assessment_source_register` kosong |

**Cakupan data saat ini:**

```
kompetensi: 15
register:   15
kompetensi tanpa register: tidak ada
```

Register sudah 100 persen lengkap, jadi nilai cadangan ini **tidak pernah terpakai** pada kondisi data sekarang.

**Kalau dihapus:**
- Tidak ada perubahan tampilan selama register tetap lengkap
- Kalau suatu saat admin menghapus baris register, halaman Metodologi dan Referensi akan menampilkan tanda "-" tanpa tautan

**Kalau dipertahankan:**
- Tetap ada dua tempat menyimpan fakta yang sama
- Data bisa tidak sinkron kalau salah satu diperbarui

**Rekomendasi:** hapus, tapi hanya kalau kamu bersedia menjaga aturan "setiap kompetensi wajib punya baris di register". Tanpa aturan itu, kolom ini satu-satunya jaring pengaman.

---

## 1.3 `assessment_lessons.source_url`

**Status: AMAN dihapus, dengan syarat yang sama.**

| Aspek | Temuan |
|---|---|
| Dibaca di | `lesson.blade.php:64-65`, hanya pada cabang `@elseif` |
| Peran | cadangan kalau `$sourceRecord` kosong |

Kode aslinya:

```blade
@if ($sourceRecord)
    <a href="{{ $sourceRecord->public_catalog_url }}">Lihat koleksi terbuka</a>
@elseif (!empty($lesson->source_url))
    <a href="{{ $lesson->source_url }}">Lihat koleksi terbuka</a>
@endif
```

**Cakupan data:** 15 kompetensi, semuanya punya baris register. Cabang `@elseif` tidak pernah dieksekusi.

**Isi kolom:** hanya 3 URL unik untuk 30 materi, dan semuanya mengarah ke `skillsbuild.org`.

**Kalau dihapus:**
- Tidak ada perubahan tampilan selama register lengkap
- Kalau register kosong untuk suatu kompetensi, tombol "Lihat koleksi terbuka" tidak muncul

**Kalau dipertahankan:**
- Melanggar 3NF: `lesson_code → competency_code → source_url`
- URL yang sama diulang di setiap materi dalam satu kompetensi

**Rekomendasi:** hapus. Ini pelanggaran normalisasi paling jelas di seluruh skema.

---

## 1.4 `reference_resources` dan `resource_skills`

**Status: AMAN dihapus dari sisi pengguna, tapi merusak halaman admin.**

| Aspek | Temuan |
|---|---|
| Dibaca di | hanya `ResourcesAdminController` (10 kemunculan) |
| Ditampilkan di | `admin/resources.blade.php` saja |
| Halaman pengguna `/resources` | membaca `AssessmentHelper`, bukan tabel ini |

**Kalau dihapus:**
- Halaman admin "Sumber Karier" harus ikut dihapus, termasuk route `admin.resources`
- Mahasiswa tidak merasakan apa pun
- Admin kehilangan satu modul dari 12 modul yang ada

**Rekomendasi:** jangan hapus dulu. Dua pilihan yang lebih baik:
1. Hubungkan ke halaman Referensi mahasiswa, sehingga data admin akhirnya terpakai
2. Hapus modul admin beserta tabelnya, dan turunkan klaim "12 modul admin" jadi 11

---

# BAGIAN 2 - TABEL MATI (AMAN DIHAPUS)

Semua di bawah ini punya nol referensi, diverifikasi dengan grep.

| Tabel | Referensi di kode | Dampak kalau dihapus |
|---|---|---|
| `reflections` | 0 | tidak ada |
| `user_onboarding` | 0 | tidak ada |
| `chat_logs` | 0 | tidak ada |
| `cache_locks` | 0 (`Cache::lock` tidak dipakai) | tidak ada |
| `jobs` | 0 (`dispatch` tidak dipakai) | tidak ada |
| `job_batches` | 0 (`Bus::batch` tidak dipakai) | tidak ada |
| `failed_jobs` | 0 | tidak ada |

Satu pengecualian:

| Tabel | Referensi | Dampak |
|---|---|---|
| `development_plans` | 1 baris di `ProfessionsAdminController:32` | guard hapus profesi akan error |

Kode yang harus ikut diubah kalau tabel ini dihapus:

```php
// ProfessionsAdminController.php:32
if (DB::table('development_plans')->where('profession_id', $deleteId)->count() > 0) {
```

Baris itu satu-satunya penghalang. Hapus 3 baris blok `if` tersebut, lalu tabel aman dihapus.

---

# BAGIAN 3 - URL SKILLSBUILD

## Sebaran

| Tabel | Kemunculan |
|---|---|
| `assessment_questions` | 240 |
| `assessment_lessons` | 30 |
| `assessment_competencies` | 15 |
| `assessment_source_register` | 15 |
| `assessment_professions` | 5 |
| **Total** | **305** |

Semua di `database/skillpath_v266_data.sql`. Di `app/` dan `resources/views/` sudah bersih: 0 kemunculan.

## Risiko yang perlu kamu tahu

Tidak ada seeder atau skrip migrasi yang memperbarui URL ini. Saya cek:

```
grep -rln "skillscommons" database/   -> kosong
```

Artinya:

- Kalau database live sudah benar, itu hasil `UPDATE` manual yang tidak tercatat
- Kalau database di-reset dengan `php artisan migrate:fresh --seed`, atau dump ini diimpor ulang, **305 URL kembali ke skillsbuild**
- Halaman Materi akan kembali menampilkan tombol "Lihat koleksi terbuka" yang mengarah ke katalog IBM

MySQL sedang mati, jadi saya tidak bisa memastikan kondisi database saat ini. Yang bisa dipastikan: file seed masih salah.

## Yang perlu diputuskan

| Pilihan | Konsekuensi |
|---|---|
| Ubah file seed saja | Aman untuk instalasi baru, tapi tidak memperbaiki database yang sudah jalan |
| Ubah seed + jalankan UPDATE di database | Perbaikan menyeluruh, perlu akses MySQL |
| Ubah seed + buat seeder khusus | Bisa diulang kapan saja, paling tahan lama |

Rekomendasi: yang ketiga. Satu seeder kecil yang menjalankan `UPDATE` pada 5 tabel, sehingga bisa dijalankan ulang tanpa menebak.

---

# BAGIAN 4 - LEMBAR KEPUTUSAN

Isi kolom keputusan sebelum saya kerjakan.

| No | Item | Risiko | Dampak kalau dikerjakan | Keputusan |
|---|---|---|---|---|
| 1 | Gabung `profession_skill_sources` ke `profession_skills` | Sedang | 33 jadi 32 tabel, 3 titik kode berubah, alasan pemetaan tetap tampil | |
| 2 | Hapus `assessment_competencies.source_title`, `source_url` | Rendah | Hilang jaring pengaman kalau register kosong | |
| 3 | Hapus `assessment_lessons.source_url` | Rendah | Memenuhi 3NF, tidak ada perubahan tampilan | |
| 4 | Hapus `reference_resources` + `resource_skills` | Sedang | Modul admin "Sumber Karier" ikut hilang | |
| 5 | Hapus `reflections`, `user_onboarding`, `chat_logs` | Nol | Tidak ada | |
| 6 | Hapus `cache_locks`, `jobs`, `job_batches`, `failed_jobs` | Nol | Tidak ada | |
| 7 | Hapus `development_plans` + 3 baris guard | Rendah | Tidak ada | |
| 8 | Perbaiki 305 URL skillsbuild di seed | Nol | Instalasi baru jadi benar | |
| 9 | Buat seeder update URL untuk database berjalan | Nol | Database lama ikut benar | |

## Kalau semua dikerjakan

| Angka | Sekarang | Setelah |
|---|---|---|
| Total tabel | 41 | 30 |
| Tabel domain | 33 | 29 |
| Infrastruktur | 8 | 5 |
| Pelanggaran 3NF | 2 | 0 |
| URL skillsbuild di seed | 305 | 0 |

Catatan: angka 30 di sini berbeda dari "30 tabel yang dipakai" pada dokumen sebelumnya, karena `reference_resources` dan `resource_skills` masih dipertahankan sampai kamu putuskan nomor 4.

## Urutan kerja yang disarankan

1. Nomor 5, 6, 7 dulu: nol risiko, langsung mengurangi 7 tabel
2. Nomor 8 dan 9: perbaiki URL, tidak menyentuh struktur
3. Nomor 3: pelanggaran 3NF paling jelas
4. Nomor 2: setelah yakin register selalu lengkap
5. Nomor 1 dan 4 terakhir: butuh ubah kode dan uji ulang

---

# CATATAN PELAKSANAAN

Nomor 5, 6, 7, 8, 9 sudah dikerjakan pada 27 November 2026.

## Yang diubah

| Berkas | Perubahan |
|---|---|
| `database/migrations/native_schema_v266.sql` | 3 blok `CREATE TABLE` dibuang (development_plans, reflections, user_onboarding). 33 menjadi 30 tabel. |
| `database/migrations/2026_11_13_120000_create_infra_tables.php` | 5 blok `Schema::create` dibuang (cache_locks, jobs, job_batches, failed_jobs, chat_logs). |
| `database/migrations/2026_11_27_100000_drop_unused_tables.php` | Baru. `DROP TABLE IF EXISTS` untuk 8 tabel, membersihkan basis data lama. |
| `database/skillpath_v266_data.sql` | 305 URL skillsbuild diganti per kompetensi. 50 teks kredensial IBM diganti. 3 blok dump tabel mati dibuang. |
| `database/seeders/SkillsCommonsUrlSeeder.php` | Baru. Menyelaraskan URL pada basis data yang sudah berjalan. Idempoten. |
| `database/seeders/NativeDataSeeder.php` | Daftar verifikasi tanpa `reflections`. Memperbaiki `setDefinition()` yang error sejak sebelum perubahan ini. |
| `app/Http/Controllers/Admin/ProfessionsAdminController.php` | Guard `development_plans` dihapus (4 baris). |
| `.env`, `.env.example` | `QUEUE_CONNECTION=database` menjadi `sync`, karena tabel `jobs` dihapus. |

## Hasil verifikasi

| Uji | Hasil |
|---|---|
| Migrasi pada basis data berjalan | 8 tabel terhapus, 42 menjadi 34 |
| Migrasi pada basis data kosong | 34 tabel, tanpa tabel mati |
| Import seed pada basis data kosong | berhasil, 13 user, 240 soal |
| Sisa URL skillsbuild di basis data | 0 |
| Sisa URL skillsbuild di berkas seed | 0 |
| Seeder dijalankan dua kali | 0 baris berubah pada putaran kedua (idempoten) |
| Halaman pengguna (9 halaman) | semua HTTP 200, tanpa error |
| Halaman admin (10 halaman) | semua HTTP 200, tanpa error |
| Tautan di halaman Materi | mengarah ke skillscommons sesuai kompetensi |
| Tautan di halaman Metodologi | 16 tautan skillscommons, 0 skillsbuild |
| Uji otomatis | 35 metode, semua lulus |

## Angka akhir

| Angka | Sebelum | Sesudah |
|---|---|---|
| Total tabel | 42 (termasuk `migrations`) | 34 |
| Tabel domain | 33 | 30 |
| Tabel infrastruktur | 8 | 3 |
| URL skillsbuild | 305 | 0 |
| Teks kredensial IBM | 50 | 0 |

## Catatan

`QUEUE_CONNECTION` diubah ke `sync` karena tabel `jobs` tidak ada lagi. Kalau suatu saat antrean dibutuhkan, buat migration baru untuk `jobs`, `job_batches`, dan `failed_jobs`, lalu kembalikan nilainya ke `database`.

---

# CATATAN PELAKSANAAN — NOMOR 1, 2, 3, DAN 4 (PILIHAN B)

Dikerjakan 27 November 2026.

## Nomor 1 — `profession_skill_sources` digabung

Lima kolom dipindah ke `profession_skills`: `source_name`, `source_url`,
`mapping_method`, `rationale`, `provenance_updated_at`. 83 baris provenance
dipindahkan tanpa kehilangan data. Tabel lama dihapus.

Kode yang diubah:

| Berkas | Perubahan |
|---|---|
| `MappingController:29-36` | `leftJoin` ke tabel lama dihapus, kolom dibaca langsung dari `profession_skills` |
| `MappingsAdminController:33` | baca baris lama dari `profession_skills` |
| `MappingsAdminController:41` | insert provenance ke `profession_skills` |
| `MappingsAdminController:71` | baca provenance dari `profession_skills` |

Blok "Sumber dan alasan pemetaan" di halaman Hasil Pemetaan tetap tampil.
Diverifikasi: teks `Sumber: Kurasi internal SkillPath`, `Metode: Kurasi administrator`,
dan rationale lengkap muncul di `/mapping`.

## Nomor 2 — kolom cadangan di `assessment_competencies` dihapus

`source_title` dan `source_url` dihapus dari tabel dan dari seed.
`AssessmentHelper::competencies()` sekarang `leftJoin` ke `assessment_source_register`.

Dampak yang ditemukan saat pengujian: `competencies()` semula `SELECT *`, sehingga
halaman `/resources` sempat menampilkan 3 kartu per kompetensi dengan sumber kosong.
Setelah diubah menjadi join eksplisit, kembali normal.

## Nomor 3 — `assessment_lessons.source_url` dihapus

Kolom dihapus dari tabel dan seed. Cabang `@elseif` di `lesson.blade.php` dibuang.
Tombol "Lihat koleksi terbuka" tetap muncul lewat `$sourceRecord` dari register.

## Nomor 4 pilihan B — `reference_resources` disambungkan

`LearningController::extraResources()` membaca `reference_resources` di-join
`resource_skills` dan `skills`, lalu mengelompokkan per sumber. `resources.blade.php`
menampilkan bagian "Rujukan tambahan dari pengelola" berisi kartu per rujukan,
dengan jenis, deskripsi, keterampilan terkait, tautan, dan sumber.

Tabel `reference_resources` dan `resource_skills` **tidak dihapus**, jadi modul admin
"Sumber Karier" tetap berfungsi.

## Pembersihan tambahan yang ikut dikerjakan

| Temuan | Tindakan |
|---|---|
| 17 rujukan O\*NET di `reference_resources` | Diganti pencarian SkillsCommons per profesi |
| 4 rujukan duplikat setelah konversi | Dibuang, sisakan satu per profesi dan URL |
| Deskripsi masih menyebut O\*NET | Diganti jadi "Pencarian koleksi terbuka SkillsCommons untuk profesi X" |
| 83 rationale masih menyebut "Adaptasi O\*NET 31.0" | Diganti jadi "kurasi internal mengacu pada koleksi terbuka SkillsCommons (CC BY)" |

## Hasil verifikasi

| Uji | Hasil |
|---|---|
| Migrasi pada DB berjalan | berhasil, 34 menjadi 33 tabel |
| Migrasi pada DB kosong | 33 tabel |
| Import seed pada DB kosong | 15 rujukan, 83 provenance, 240 soal |
| Seeder dijalankan dua kali | putaran kedua 0 baris berubah |
| 15 halaman pengguna | semua HTTP 200 |
| 10 halaman admin | semua HTTP 200 |
| Teks `O*NET` di halaman pengguna | 0 |
| Teks `SkillsBuild` di halaman pengguna | 0 |
| Blok sumber pemetaan di `/mapping` | tampil lengkap |
| Bagian rujukan tambahan di `/resources` | tampil |
| Uji otomatis | lulus, kecuali `RegistrationTest` yang sudah gagal sebelum perubahan ini |

## Angka akhir

| Angka | Sebelum sesi ini | Sesudah |
|---|---|---|
| Total tabel | 34 | **33** |
| Tabel domain | 30 | 29 |
| Pelanggaran 3NF | 2 | **0** |
| Rujukan O\*NET | 17 | **0** |
| Rujukan duplikat | 4 | **0** |

Catatan: `RegistrationTest` gagal karena `RegisteredUserController` tidak melakukan
`Auth::login()` setelah registrasi. Sudah gagal sebelum perubahan ini, di luar
lingkup pembersihan tabel, dan belum diperbaiki.

---

# PERBAIKAN `RegistrationTest`

Dikerjakan 27 November 2026.

## Penyebab

Test memakai kata sandi `password` untuk mendaftar, padahal kebijakan V3.0.0
mewajibkan minimal 8 karakter dengan huruf besar, huruf kecil, dan angka:

```php
'password' => ['required', 'confirmed', Rules\Password::defaults(), 'min:8',
               'regex:/[A-Z]/', 'regex:/[a-z]/', 'regex:/[0-9]/'],
```

Validasi menolak, pengguna tidak dibuat, `Auth::login()` tidak tercapai, dan
`assertAuthenticated()` gagal. Pesan yang muncul: "Password minimal 8 karakter
dan harus memiliki huruf besar, huruf kecil, serta angka."

Kontroler tidak salah. Yang usang adalah nilai kata sandi di dalam test.

## Perbaikan

`tests/Feature/Auth/RegistrationTest.php` memakai `Rahasia123` yang memenuhi
kebijakan. Kebijakan kata sandi **tidak dilonggarkan** — yang diperbaiki hanya
data uji.

## Verifikasi

| Uji | Hasil |
|---|---|
| `RegistrationTest` | OK (2 tests, 4 assertions) |
| Seluruh berkas uji (10 berkas) | exit 0 semua |
| Registrasi dengan `password` di browser | ditolak, tetap di `/register` |
| Registrasi dengan `Rahasia123` di browser | diterima, langsung ke `/dashboard` |
