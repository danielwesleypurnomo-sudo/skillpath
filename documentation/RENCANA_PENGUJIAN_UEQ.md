# Rencana dan Instrumen Pengujian SkillPath - dengan UEQ

Basis: SkillPath V3 (Laravel 13, commit `627ad17`).
Dokumen ini melengkapi `PANDUAN_TESTING_V3_FINAL.md`. Skenario tugas tidak diulang di sini, cukup dirujuk.

**Cara pakai:** Bagian 1 sampai 7 diisi sebelum sesi. Bagian 8 dan 9 diisi setelah data terkumpul.
Semua tabel kosong di Bagian 9 sengaja disiapkan supaya hasil UEQ tinggal dimasukkan.

---

# 1. Ringkasan Rancangan

| Aspek | Rencana |
|---|---|
| Jenis | Pengujian usability formatif, metode campuran |
| Pendekatan | Task-based testing, moderator memandu satu responden per sesi |
| Instrumen kuantitatif | **SUS** (10 butir, skala 1-5) dan **UEQ** (26 butir, skala 1-7) |
| Instrumen kualitatif | Observasi moderator, kuesioner pasca tugas, pertanyaan terbuka |
| Target responden | 49 sampai 60 mahasiswa Sistem Informasi |
| Durasi per sesi | 25 sampai 35 menit |
| Lingkungan | Localhost `http://127.0.0.1:8000` (lihat catatan di Bagian 10) |

## Kenapa dua instrumen, bukan satu

SUS dan UEQ mengukur hal berbeda, jadi tidak tumpang tindih:

| Instrumen | Yang diukur | Skala | Keluaran |
|---|---|---|---|
| SUS | Kegunaan secara umum | 1-5, 10 butir | Satu skor 0-100 |
| UEQ | Pengalaman pengguna, enam dimensi | 1-7, 26 butir | Enam nilai skala -3 sampai +3 |

SUS menjawab "apakah aplikasi ini mudah dipakai". UEQ menjawab "dimensi mana yang lemah", misalnya daya tarik tinggi tetapi kebaruan rendah. Untuk laporan, UEQ memberi bahan pembahasan yang lebih kaya karena hasilnya tidak berupa satu angka.

**Argumen untuk dosen:** "SUS memberi satu angka untuk dibandingkan dengan acuan industri. UEQ memberi enam dimensi untuk menjelaskan angka itu. Dua-duanya dipakai karena menjawab pertanyaan berbeda."

---

# 2. Responden

## 2.1 Kriteria

| Kriteria | Ketentuan |
|---|---|
| Inklusi | Mahasiswa aktif Sistem Informasi, pernah atau sedang mencari informasi profesi dan keterampilan |
| Inklusi | Bersedia mengikuti sesi 25 sampai 35 menit |
| Eksklusi | Pernah menjadi responden uji SkillPath sebelumnya |
| Eksklusi | Anggota kelompok penyusun |

## 2.2 Jumlah

| Angka | Keterangan |
|---|---|
| Minimum | 20 responden, batas bawah agar UEQ cukup stabil |
| Target | 49 responden, melanjutkan jumlah pada iterasi sebelumnya |
| Ideal | 60 responden, memberi interval kepercayaan lebih sempit |

**Kalau ditanya kenapa minimal 20:** UEQ dirancang untuk pengukuran kelompok, bukan individu. Dengan responden di bawah 20, satu jawaban ekstrem bisa menggeser nilai skala, dan interval kepercayaan menjadi terlalu lebar untuk disimpulkan.

## 2.3 Rekrutmen

Gunakan `TEMPLATE_PESAN_WHATSAPP_USER_TESTING.md`. Tambahan yang perlu disisipkan: sesi kini memakan waktu 25 sampai 35 menit karena ada UEQ.

---

# 3. Skenario Tugas

Rujuk `PANDUAN_TESTING_V3_FINAL.md` Bagian B (T1 sampai T6). Tidak diubah, supaya hasil iterasi ini bisa dibandingkan dengan iterasi sebelumnya.

Ringkasan supaya mudah dibaca saat sesi:

| Kode | Tugas | Perkiraan |
|---|---|---|
| T1 | Registrasi dan login | 4 menit |
| T2 | Jelajahi profesi dan pilih profesi aktif | 4 menit |
| T3 | Kerjakan asesmen 24 butir | 8 menit |
| T4 | Baca hasil dan ikuti rekomendasi materi | 5 menit |
| T5 | Buka Hasil Pemetaan dan jelaskan artinya | 4 menit |
| T6 | Buka Referensi dan jelaskan kegunaannya | 2 menit |

Satu aturan tambahan: **jangan menyebut kata "UEQ" atau "kuesioner" di awal sesi.** Kalau responden tahu akan ada kuesioner, ia cenderung mengamati aplikasi secara berbeda.

---

# 4. Instrumen 1 - SUS

Tetap seperti iterasi sebelumnya. 10 pernyataan, skala Likert 1 sampai 5.

| No | Pernyataan | Ganjil/Genap |
|---|---|---|
| 1 | Saya ingin sering menggunakan sistem ini | Ganjil |
| 2 | Saya merasa sistem ini terlalu rumit | Genap |
| 3 | Saya merasa sistem ini mudah digunakan | Ganjil |
| 4 | Saya membutuhkan bantuan teknis untuk bisa menggunakan sistem ini | Genap |
| 5 | Saya merasa berbagai fungsi dalam sistem ini berjalan dengan baik | Ganjil |
| 6 | Saya merasa terlalu banyak ketidakkonsistenan dalam sistem ini | Genap |
| 7 | Saya membayangkan sebagian besar orang akan cepat belajar sistem ini | Ganjil |
| 8 | Saya merasa sistem ini sangat membingungkan | Genap |
| 9 | Saya merasa percaya diri saat menggunakan sistem ini | Ganjil |
| 10 | Saya perlu belajar banyak hal sebelum bisa menggunakan sistem ini | Genap |

**Rumus:** butir ganjil memakai `skor - 1`, butir genap memakai `5 - skor`. Jumlahkan, kalikan 2,5. Rentang 0 sampai 100.

---

# 5. Instrumen 2 - UEQ

## 5.1 Tentang UEQ

User Experience Questionnaire dikembangkan Laugwitz, Held, dan Schrepp (2008). Berisi 26 pasangan kata sifat berlawanan, dinilai pada skala 7 titik.

Keenam skala:

| Skala | Butir | Mengukur apa |
|---|---|---|
| **Daya Tarik** (Attractiveness) | 6 | kesan keseluruhan, suka atau tidak |
| **Kejelasan** (Perspicuity) | 4 | mudah dipahami dan dipelajari |
| **Efisiensi** (Efficiency) | 4 | cepat dan terorganisasi |
| **Ketepatan** (Dependability) | 4 | dapat diandalkan dan terkendali |
| **Stimulasi** (Stimulation) | 4 | memotivasi dan menarik minat |
| **Kebaruan** (Novelty) | 4 | kreatif dan inovatif |

Dua kelompok besar:

- **Kualitas Pragmatis** = Kejelasan + Efisiensi + Ketepatan. Berkaitan dengan kemudahan mencapai tujuan.
- **Kualitas Hedonis** = Stimulasi + Kebaruan. Berkaitan dengan kesenangan memakai.

## 5.2 Daftar 26 Butir

Ini yang dimasukkan ke Google Form atau dicetak. Perhatikan kolom terakhir, karena menentukan cara menghitung.

| No | Kutub kiri (nilai 1) | Kutub kanan (nilai 7) | Skala | Kutub positif di |
|---|---|---|---|---|
| 1 | menjengkelkan | menyenangkan | Daya Tarik | kanan |
| 2 | tidak dapat dipahami | dapat dipahami | Kejelasan | kanan |
| 3 | kreatif | monoton | Kebaruan | **kiri** |
| 4 | mudah dipelajari | sulit dipelajari | Kejelasan | **kiri** |
| 5 | berharga | tidak berharga | Stimulasi | **kiri** |
| 6 | membosankan | menggairahkan | Stimulasi | kanan |
| 7 | tidak menarik | menarik | Stimulasi | kanan |
| 8 | tidak dapat diprediksi | dapat diprediksi | Ketepatan | kanan |
| 9 | cepat | lambat | Efisiensi | **kiri** |
| 10 | inventif | konvensional | Kebaruan | **kiri** |
| 11 | menghambat | mendukung | Ketepatan | kanan |
| 12 | baik | buruk | Daya Tarik | **kiri** |
| 13 | rumit | sederhana | Kejelasan | kanan |
| 14 | tidak suka | suka | Daya Tarik | kanan |
| 15 | biasa | mutakhir | Kebaruan | kanan |
| 16 | tidak menyenangkan | menyenangkan | Daya Tarik | kanan |
| 17 | aman | tidak aman | Ketepatan | **kiri** |
| 18 | memotivasi | tidak memotivasi | Stimulasi | **kiri** |
| 19 | sesuai harapan | tidak sesuai harapan | Ketepatan | **kiri** |
| 20 | tidak efisien | efisien | Efisiensi | kanan |
| 21 | jelas | membingungkan | Kejelasan | **kiri** |
| 22 | tidak praktis | praktis | Efisiensi | kanan |
| 23 | teratur | berantakan | Efisiensi | **kiri** |
| 24 | menarik | tidak menarik | Daya Tarik | **kiri** |
| 25 | ramah | tidak ramah | Daya Tarik | **kiri** |
| 26 | konservatif | inovatif | Kebaruan | kanan |

**13 butir kutub positif di kiri, 13 butir di kanan.** Ini disengaja oleh penulis UEQ untuk mencegah responden menjawab asal-asalan. Konsekuensinya, saat menghitung wajib ada langkah pembalikan. Kalau lupa, hasilnya salah total.

**Catatan terjemahan:** cek `ueq-online.org` apakah tersedia versi bahasa Indonesia resmi. Kalau memakai terjemahan sendiri, laporkan proses penerjemahan di bagian keterbatasan penelitian.

## 5.3 Bentuk di Google Form

| Pengaturan | Nilai |
|---|---|
| Jenis pertanyaan | Skala linier 1 sampai 7 |
| Label kiri | kutub kiri dari tabel di atas |
| Label kanan | kutub kanan dari tabel di atas |
| Label tengah | kosongkan, jangan diberi nama |
| Wajib diisi | ya, semua 26 |

Contoh butir 1: label kiri "menjengkelkan", label kanan "menyenangkan", angka 1 di kiri sampai 7 di kanan.

**Jangan memberi label teks pada angka 1 sampai 7.** UEQ hanya mendefinisikan dua kutub, titik tengah netral. Menambahkan label seperti "sangat setuju" mengubah sifat instrumen.

## 5.4 Cara Menghitung

Tiga langkah, urutannya tidak boleh dibalik.

**Langkah 1 - ubah skala 1-7 menjadi -3 sampai +3**

```
nilai = jawaban - 4
```

Jawaban 1 menjadi -3, jawaban 4 menjadi 0, jawaban 7 menjadi +3.

**Langkah 2 - balik butir yang kutub positifnya di kiri**

```
nilai = nilai x -1
```

Butir yang perlu dibalik: **3, 4, 5, 9, 10, 12, 17, 18, 19, 21, 23, 24, 25**.

**Langkah 3 - rata-rata per skala**

| Skala | Butir yang dirata-rata |
|---|---|
| Daya Tarik | 1, 12, 14, 16, 24, 25 |
| Kejelasan | 2, 4, 13, 21 |
| Efisiensi | 9, 20, 22, 23 |
| Ketepatan | 8, 11, 17, 19 |
| Stimulasi | 5, 6, 7, 18 |
| Kebaruan | 3, 10, 15, 26 |

Hasil tiap skala berada di rentang -3 sampai +3.

**Contoh perhitungan satu responden, butir 3 (kreatif - monoton):**

Responden menjawab 2, artinya dekat ke "kreatif". Langkah 1: `2 - 4 = -2`. Langkah 2, karena butir 3 positif di kiri: `-2 x -1 = +2`. Nilai positif berarti penilaian baik. Tanpa langkah 2, hasilnya akan terbaca negatif padahal jawabannya positif.

## 5.5 Cara Membaca Hasil

| Rentang nilai skala | Arti |
|---|---|
| di atas +0,8 | penilaian positif |
| -0,8 sampai +0,8 | netral, belum ada sikap jelas |
| di bawah -0,8 | penilaian negatif |

Batas 0,8 berasal dari handbook UEQ, bukan angka pilihan sendiri.

Untuk membandingkan dengan produk lain, gunakan alat resmi di `ueq-online.org`. Alat itu membandingkan nilai skala dengan basis data pembanding dan mengelompokkan hasil ke lima kategori: Excellent, Good, Above Average, Below Average, Bad.

## 5.6 Alat Analisis

Unduh berkas Excel resmi dari `ueq-online.org`. Format masukan yang diharapkan:

| Kolom | Isi |
|---|---|
| Satu baris | satu responden |
| 26 kolom | `item01` sampai `item26` |
| Nilai | 1 sampai 7, apa adanya dari formulir |

Alat itu yang melakukan pembalikan butir dan perhitungan skala. Kalau menghitung manual, gunakan tiga langkah di Bagian 5.4 sebagai pemeriksaan silang.

Alat resmi juga menghitung Cronbach's alpha per skala. Laporkan nilainya. Handbook UEQ menyebut alpha berkisar sekitar 0,73 sampai 0,85 untuk keenam skala, jadi nilai di bawah 0,70 perlu dibahas sebagai keterbatasan.

---

# 6. Instrumen 3 - Kuesioner Pasca Tugas

Tiga butir, skala 1 sampai 5, diisi setelah UEQ.

| No | Pernyataan |
|---|---|
| 1 | Saya memahami apa yang harus saya lakukan di setiap langkah |
| 2 | Saya berhasil menyelesaikan seluruh tugas tanpa bantuan |
| 3 | Penjelasan dari asisten Pathy membantu saya memahami materi |

Ditambah tiga pertanyaan terbuka:

1. Bagian mana yang paling membingungkan?
2. Fitur mana yang paling membantu?
3. Kalau boleh mengubah satu hal, apa yang akan diubah?

---

# 7. Prosedur Sesi

| Menit | Kegiatan | Catatan |
|---|---|---|
| 0-3 | Pembukaan, lembar persetujuan | Jangan sebut kata "kuesioner" |
| 3-7 | T1 dan T2 | Mulai rekam layar |
| 7-15 | T3 asesmen 24 butir | Jangan membantu, catat kebingungan |
| 15-20 | T4 dan T5 | T5 paling penting, catat interpretasi responden |
| 20-22 | T6 | |
| 22-25 | SUS | 10 butir |
| 25-30 | **UEQ** | 26 butir, beri waktu tanpa tergesa |
| 30-33 | Kuesioner pasca tugas dan pertanyaan terbuka | |
| 33-35 | Penutup, ucapan terima kasih | |

**Urutan SUS lalu UEQ disengaja.** SUS lebih dekat ke pengalaman menyelesaikan tugas, UEQ lebih dekat ke kesan keseluruhan. Urutan ini harus sama untuk semua responden, supaya data bisa dibandingkan.

Kalau responden tampak lelah di menit 25, beri jeda satu menit sebelum UEQ. Jawaban UEQ yang terburu-buru merusak data lebih banyak daripada waktu yang dihemat.

---

# 8. Pembersihan Data

Sebelum analisis, periksa lima hal ini dan catat berapa responden yang dikeluarkan beserta alasannya.

| Pemeriksaan | Aturan | Tindakan |
|---|---|---|
| Jawaban seragam | Semua 26 butir UEQ dijawab angka yang sama | keluarkan |
| Terlalu cepat | UEQ selesai di bawah 60 detik | keluarkan, catat |
| Pola zigzag | Jawaban membentuk pola berulang yang jelas | keluarkan |
| Data tidak lengkap | Ada butir UEQ kosong | keluarkan baris itu |
| SUS tidak konsisten | Skor SUS di bawah 20 padahal semua tugas berhasil | periksa ulang, tanyakan ke moderator |

Laporkan di laporan: jumlah responden terkumpul, jumlah dikeluarkan, jumlah dianalisis.

---

# 9. Template Pelaporan

Isi setelah data terkumpul.

## 9.1 Profil Responden

| Kategori | Jumlah | Persentase |
|---|---|---|
| Total terkumpul | | |
| Dikeluarkan | | |
| Dianalisis | | |
| Angkatan 2023 | | |
| Angkatan 2024 | | |
| Angkatan 2025 | | |
| Pernah memakai aplikasi serupa | | |

## 9.2 Hasil SUS

| Statistik | Nilai |
|---|---|
| Rata-rata | |
| Median | |
| Simpangan baku | |
| Nilai terendah | |
| Nilai tertinggi | |
| Kategori (Acceptable / Marginal / Not Acceptable) | |

## 9.3 Hasil UEQ per Skala

| Skala | Rata-rata | Simpangan baku | Kategori | Interpretasi |
|---|---|---|---|---|
| Daya Tarik | | | | |
| Kejelasan | | | | |
| Efisiensi | | | | |
| Ketepatan | | | | |
| Stimulasi | | | | |
| Kebaruan | | | | |

## 9.4 Hasil UEQ per Kelompok

| Kelompok | Skala penyusun | Rata-rata |
|---|---|---|
| Kualitas Pragmatis | Kejelasan, Efisiensi, Ketepatan | |
| Kualitas Hedonis | Stimulasi, Kebaruan | |

## 9.5 Reliabilitas

| Skala | Cronbach's alpha | Status |
|---|---|---|
| Daya Tarik | | |
| Kejelasan | | |
| Efisiensi | | |
| Ketepatan | | |
| Stimulasi | | |
| Kebaruan | | |

## 9.6 Perbandingan dengan Iterasi Sebelumnya

| Ukuran | Iterasi sebelumnya | Iterasi ini | Selisih |
|---|---|---|---|
| Jumlah responden | | | |
| Rata-rata SUS | | | |
| Skala UEQ terendah | belum diukur | | |
| Skala UEQ tertinggi | belum diukur | | |

## 9.7 Temuan Kualitatif

| Kode | Temuan | Frekuensi | Instrumen asal | Usulan perbaikan |
|---|---|---|---|---|
| F-01 | | | observasi / terbuka | |
| F-02 | | | | |
| F-03 | | | | |

---

# 10. Catatan Sebelum Sesi

**Alamat pengujian.** Situs live `skillpath-umn.freehosting.dev` sudah tidak aktif. Pengujian dilakukan di `http://127.0.0.1:8000`, jadi:

- Responden harus datang ke komputer yang menjalankan server, atau
- Deploy ulang dulu kalau pengujian dilakukan jarak jauh

Jangan menjadwalkan sesi sebelum memastikan dua hal ini jalan:

```
MySQL hidup
php artisan serve --host=127.0.0.1 --port=8000
```

**Akun demo.**

| Peran | Email | Password |
|---|---|---|
| Mahasiswa dengan data lengkap | `alex@gmail.com` | `alex12345` |
| Administrator | `admin@skillpath.local` | `AdminSkillPath123` |

**Dokumen lama perlu diperbarui.** `PANDUAN_TESTING_V3_FINAL.md` baris 121 masih berisi instruksi moderator untuk menjawab:

> "Ini asesmen internal SkillPath yang topiknya mengacu pada kurikulum IBM SkillsBuild."

Itu sudah tidak berlaku. Kredensial sekarang SkillsCommons (CC BY 4.0). Ganti jadi:

> "Ini asesmen internal SkillPath yang topiknya mengacu pada koleksi terbuka SkillsCommons dengan lisensi CC BY."

Kalau tidak diperbaiki, moderator bisa menyampaikan klaim yang salah kepada responden, dan itu tercatat di rekaman.

---

# 11. Lampiran - UEQ-S (opsional)

Kalau waktu sesi terlalu panjang atau responden sulit dikumpulkan, UEQ-S adalah versi pendek 8 butir.

| No | Kutub kiri | Kutub kanan | Kelompok |
|---|---|---|---|
| 1 | menghambat | mendukung | Pragmatis |
| 2 | rumit | sederhana | Pragmatis |
| 3 | tidak efisien | efisien | Pragmatis |
| 4 | membingungkan | jelas | Pragmatis |
| 5 | membosankan | menggairahkan | Hedonis |
| 6 | tidak menarik | menarik | Hedonis |
| 7 | konvensional | inventif | Hedonis |
| 8 | biasa | mutakhir | Hedonis |

Kekurangan: hanya menghasilkan dua nilai, bukan enam. Untuk laporan yang butuh pembahasan per dimensi, versi 26 butir lebih berguna.

**Rekomendasi:** pakai versi 26 butir. Sesi 35 menit masih wajar untuk mahasiswa, dan hasilnya lebih kaya untuk Bab 5.

---

# 12. Rujukan

- Laugwitz, B., Held, T., Schrepp, M. (2008). Construction and Evaluation of a User Experience Questionnaire. USAB 2008.
- Schrepp, M., Hinderks, A., Thomaschewski, J. (2017). Design and Evaluation of a Short Version of the User Experience Questionnaire (UEQ-S).
- UEQ Online, alat analisis resmi: `https://www.ueq-online.org`
- Brooke, J. (1996). SUS: A Quick and Dirty Usability Scale.
