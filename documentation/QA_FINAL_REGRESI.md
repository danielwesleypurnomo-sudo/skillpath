# QA FINAL REGRESI — SkillPath V3
Tanggal: 21 November 2026 · Target: localhost (commit 34f1482) + live InfinityFree (post-sync)

---

## Cakupan Pengujian

Alur lengkap SkillPath V3 dijalankan sebagai pengguna baru melalui Playwright:
registrasi → pilih profesi aktif → mulai asesmen → randomize urutan soal →
mengisi 24 soal → submit dengan dialog konfirmasi → halaman hasil → Hasil
Pemataan → Materi Belajar → Pathy AI (floating) → verifikasi live InfinityFree.

Alat: Playwright E2E (skill webapp-testing & playwright-e2e), axe-core 4.9.1
(skill axe-accessibility), Google Lighthouse (skill lighthouse-performance),
uji anti-XSS panel AI (skill owasp-security), audit copywriting & UI
(skill ui-ux-copy-audit).

---

## 1. Pengujian Alur Utama (E2E)

| Langkah | Hasil |
|---|---|
| Registrasi akun baru (dengan field Institusi/Universitas) → login otomatis ke Dashboard | PASS |
| Pilih profesi aktif melalui Detail Profesi → redirect ke asesmen | PASS |
| Mulai Asesmen Awal → urutan 24 soal ter-acak dan tercampur antar kompetensi (8/8/8 tetap terjaga) | PASS |
| Submit jawaban → dialog konfirmasi muncul → hasil tersimpan | PASS |
| Halaman Hasil: skor keseluruhan + skor 3 kompetensi + Catatan Pathy berbasis skor terlemah + tombol Lihat Hasil Pemataan | PASS |
| Hasil Pemataan: kelompok Sudah Tercermin dan Belum Tercermin tampil | PASS |
| Materi Belajar: 30 materi terdaftar, mini progress per kompetensi | PASS |
| Pathy AI: panel floating terbuka via tombol FAB, respons berbasis isi materi, tutup via X dan FAB muncul kembali | PASS |
| Reading progress bar mengisi 0% → 100% saat halaman materi di-scroll | PASS |
| Submit guard: klik Kirim Jawaban dengan soal kosong → kartu soal kosong ditandai merah, scroll otomatis ke soal kosong pertama, counter "Masih ada N soal yang belum dijawab" | PASS |
| Redirect dari kartu "Mulai Asesmen" profesi lain → tidak mengubah profesi aktif; kartu profesi aktif diberi badge hijau dan label "Lanjutkan Asesmen" | PASS |

---

## 2. Aksesibilitas (axe-core 4.9.1)

Halaman diuji: Dashboard, Jelajahi Profesi, Asesmen & Hasil, Hasil Pemataan,
Materi Belajar, Profil & Riwayat, Pusat Bantuan.

| Halaman | Jenis violation | Serious/Critical |
|---|---|---|
| Dashboard | 1 | 0 |
| Jelajahi Profesi | 1 | 0 |
| Asesmen & Hasil | 1 | 0 |
| Hasil Pemataan | 1 | 0 |
| Materi Belajar | 1 | 0 |
| Profil & Riwayat | 1 | 0 |
| Pusat Bantuan | 1 | 0 |

Serious violations sebelum perbaikan kontras: 9 node (6 di Hasil Pemataan,
3 di Profil). Setelah perbaikan: 0 di seluruh halaman.

Perbaikan yang diterapkan:
- Teks node "Belum Tercermin": #667789 → #4c5d70 pada background #f7f9fc
  (kontras ≥ 4.5:1)
- Badge terkunci di Profil: opacity .65 pada tile diganti background pudar
  #f1f5f9 (opacity pada elemen induk merusak kontras teks apa pun warnanya)
- Ikon badge tetap semi-transparan (opacity .55) untuk kesan redup visual

---

## 3. Performa & SEO (Google Lighthouse — halaman Landing)

| Kategori | Skor |
|---|---|
| Performance | 91 |
| Accessibility | 100 |
| SEO | 100 |
| Total Blocking Time | 0 ms |
| Cumulative Layout Shift | 0.002 |

Catatan: angka di atas diukur saat development server (artisan serve) dengan
cache hangat. Angka pada hosting produksi dapat berbeda.

---

## 4. Fitur AI — Pathy Tutor

| Pengujian | Hasil |
|---|---|
| Panel AI tampil di halaman Materi sebagai floating widget (FAB "Tanya Pathy") | PASS |
| Respons AI berbasis isi materi (bukan jawaban generik) — pertanyaan tentang data cleaning dijawab dengan konteks lesson DA01 | PASS |
| Anti-XSS: payload `<script>alert(1)</script>` tidak dieksekusi | PASS |
| Throttle 10 request/menit aktif | PASS |
| Panel menutup via tombol X, FAB muncul kembali | PASS |
| Disclaimer batasan AI tampil ("Menjelaskan materi — bukan mengerjakan ujian") di level halaman, bukan di dalam kotak chat | PASS |

---

## 5. Kredensial & Sumber Referensi

| Pengujian | Hasil |
|---|---|
| Seluruh UI menampilkan kredensial SkillsCommons (CC BY) — 0 sisa klaim IBM SkillsBuild | PASS |
| Halaman Metodologi: tabel 15 kompetensi dengan tautan koleksi terbuka SkillsCommons aktif (format baru items/<uuid>) | PASS |
| Rationale pemetaan keterampilan: 0 sisa klaim O*NET 31.0 | PASS |
| Halaman Referensi: atribusi CC BY 4.0 ke SkillsCommons (US Dept. of Labor, TAACCCT) dengan disclaimer non-afiliasi | PASS |

---

## 6. Verifikasi Live InfinityFree (pasca-sinkronisasi)

| Halaman/fitur | Hasil |
|---|---|
| Login mahasiswa → Dashboard | PASS |
| Randomize soal urutan tercampur (DA01-B02 → DA02-B03 → DA03-B06 → ...) | PASS |
| Submit 24 soal dengan dialog konfirmasi → hasil tersimpan | PASS |
| Halaman Hasil: skor per kompetensi + Catatan Pathy berbasis skor terlemah (22,73% DA03) | PASS |
| Tombol Lihat Hasil Pemataan di halaman hasil | PASS |
| Sidebar 8 menu tanpa Rencana Pribadi | PASS |
| Metodologi: kredensial SkillsCommons (CC BY), tanpa IBM | PASS |
| APP_DEBUG=false, helper scripts one-shot dihapus dari server | PASS |

---

## 7. Verifikasi Porting Native → Laravel

| Aspek | Hasil |
|---|---|
| CSS native V2.6.6 termuat 100% dalam styles.css Laravel (278 selector, 0 hilang) | PASS |
| 20 selector berubah nilai — semua perbaikan terdokumentasi (a11y kontras, layout mobile, fitur V3) | PASS |
| Gambar native bytes-identik di Laravel | PASS |
| Seluruh halaman native tersedia kecuali 2 yang dihapus terdokumentasi (refleksi — disetujui dosen; rencana pribadi — keputusan desain) | PASS |

---

## Temuan yang Tidak Diperbaiki (dicatat transparan)

1. Satu jenis violation axe minor per halaman (bukan serious/critical) —
   detail: elemen dekoratif dengan nama aksesibel. Tidak memengaruhi
   navigasi screen reader. Prioritas perbaikan: rendah.
2. Angka server response time pada artisan serve (development server) tidak
   merepresentasikan performa produksi; pengukuran performa produksi
   dilakukan setelah deployment stabil.

---

## Kesimpulan

Seluruh alur utama, aksesibilitas, performa, fitur AI, kredensial sumber, dan
verifikasi live InfinityFree dinyatakan LULUS tanpa temuan serious/critical
tersisa. Dua fitur yang dihapus (refleksi, rencana pribadi) terdokumentasi
sebagai keputusan desain dengan alasan, bukan kelalaian.
