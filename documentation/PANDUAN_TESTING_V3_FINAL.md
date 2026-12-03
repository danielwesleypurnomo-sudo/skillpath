# PANDUAN TESTING SKILLPATH — V3 Final (Live InfinityFree)
**Untuk: (1) kamu yang testing sendiri sebelum presentasi, (2) moderator yang memandu responden user testing Milestone 4**

Situs: **http://127.0.0.1:8000** (situs live lama sudah tidak aktif)
Semua skenario di bawah mencerminkan kondisi aplikasi **V3 final** — kredensial SkillsCommons (CC BY), soal ter-randomize, tanpa fitur refleksi/rencana pribadi.

---

## BAGIAN A — TESTING SENDIRI (checklist sebelum presentasi)

Lakukan berurutan, ± 20 menit. Centang yang lulus.

### A1. Buka situs & halaman publik
- [ ] Buka http://127.0.0.1:8000 — landing tampil lengkap (hero, katalog, FAQ)
- [ ] FAQ menyebut SkillsCommons (CC BY), **tidak ada lagi klaim IBM**
- [ ] Coba buka dari HP (WiFi sama atau data) — tampilan mobile rapi
- **Lulus jika**: semua tampil tanpa error; **Gagal jika**: 404/500/tampilan rusak

### A2. Login mahasiswa (data lengkap)
- [ ] Login: alex@gmail.com / alex12345
- [ ] Dashboard tampil: sapaan "Halo, Alex", statistik asesmen, kartu Langkah Berikutnya, Pathy focus GIF
- **Lulus jika**: masuk tanpa error dan semua elemen tampil

### A3. Randomize soal (fitur baru — masukan dosen)
- [ ] Buka Asesmen & Hasil → mulai Tes Ulang (atau Asesmen Awal jika belum)
- [ ] Perhatikan urutan soal: **tidak mengelompok per kompetensi** (DA01 semua dulu, lalu DA02...) — soal harus tercampur
- [ ] Refresh halaman (F5) — urutan **tidak berubah** (terkunci per attempt, anti-cheat)
- **Lulus jika**: soal tercampur dan terkunci saat refresh

### A4. Selesaikan asesmen
- [ ] Jawab semua 24 soal (pilih opsi apa pun yang paling masuk akal)
- [ ] Klik Kirim Jawaban → dialog konfirmasi muncul → "Ya, Kirim Jawaban"
- [ ] Hasil tampil: skor keseluruhan + **skor per kompetensi** + Catatan Pathy + **tombol Lihat Hasil Pemetaan** (baru)
- **Lulus jika**: halaman hasil muncul tanpa error, tiga kompetensi punya skor, ada Catatan Pathy

### A5. Lihat Hasil Pemetaan (fitur baru)
- [ ] Dari halaman hasil, klik **Lihat Hasil Pemetaan**
- [ ] Halaman pemetaan tampil: bagian **Sudah Tercermin** (dari pengalamanmu) dan **Belum Tercermin**
- [ ] Ada disclaimer: hasil pemetaan informasional, bukan penilaian
- **Lulus jika**: dua kelompok tampil dengan keterampilan yang benar

### A6. Kredensial SkillsCommons
- [ ] Buka Materi Belajar → label "Kompetensi mengacu pada koleksi terbuka SkillsCommons (CC BY)" tampil
- [ ] Buka salah satu materi → footer menyebut keterlacakan SkillsCommons + **tidak ada klaim IBM**
- [ ] Buka Metodologi & Sumber → tabel 15 kompetensi dengan tautan koleksi terbuka bisa diklik
- **Lulus jika**: tiga-tiganya sesuai

### A7. Fitur AI — Pathy Tutor
- [ ] Buka materi mana pun → panel "Pathy AI" tampil di samping
- [ ] Ketik pertanyaan tentang materi (contoh: "Jelaskan lagi tujuan data cleaning") → kirim
- [ ] Respons Pathy muncul dan **merujuk isi materi** (bukan jawaban generik)
- [ ] Coba kirim `<script>alert(1)</script>` → **tidak ada popup** yang muncul (aman)
- **Lulus jika**: respons muncul ≤ 15 detik, tidak ada popup XSS

### A8. Sidebar & navigasi
- [ ] Sidebar: Beranda, Jelajahi Profesi, Asesmen & Hasil, **Hasil Pemetaan**, Rencana Belajar, Materi Belajar, Profil & Riwayat, Pusat Bantuan
- [ ] **Tidak ada** menu "Rencana Pribadi" (dihapus)
- [ ] Semua item klik → halaman tujuan benar
- **Lulus jika**: 8 menu sesuai daftar

### A9. Admin panel
- [ ] Login admin@skillpath.local / AdminSkillPath123
- [ ] /admin tampil: 6 menu utama **tanpa "Data Lama"**
- [ ] Daftar Pengguna: 14 akun dengan email nama asli (nadia.putri@gmail.com, dst.)
- **Lulus jika**: panel tampil dan email baru terlihat

### A10. Responsivitas cepat
- [ ] Refresh dashboard 3× cepat — selalu 200, tidak ada error intermittently
- [ ] Buka dari HP — login & dashboard tampil, tidak ada scroll horizontal

---

## BAGIAN B — USER TESTING 49 RESPONDEN (Milestone 4, skenario tugas)

Berikan responden akun demo: `skillpath.demo01@gmail.com` / `SkillPathDemo2026!`
*(akun ini sudah punya profesi aktif + data supaya responden fokus ke tugas, bukan setup)*

### Skenario tugas (dibacakan moderator, satu per satu)

**T1 — Jelajahi profesi (±3 menit)**
> "Kamu penasaran dengan profesi di bidang data. Coba cari tahu profesi apa saja yang tersedia di SkillPath dan pilih satu yang menarik buatmu."

Observasi: apakah responden menemukan filter/pencarian tanpa dibantu? Apakah membaca kompetensi dasar di detail profesi?

**T2 — Mengerjakan asesmen (±15 menit)**
> "Sekarang ikuti Asesmen Awal untuk profesi yang kamu pilih. Kerjakan semua 24 soal sampai selesai."

Observasi: apakah indikator kemajuan (X/24) dipahami? Apakah urutan soal yang tercampur mengganggu atau justru terasa wajar?

**T3 — Menafsirkan hasil (±5 menit, kunci)**
> "Lihat hasil asesmenmu. Jelaskan dengan kata-katamu sendiri: apa arti angka di tiap kompetensi, dan apa yang menurutmu harus kamu lakukan selanjutnya?"

⚠️ **Jangan menjawab.** Kalau responden menyimpulkan skor = ukuran kemampuan keseluruhan atau "nilai kelulusan", itu temuan penting (label perlu diperbaiki). Yang diharapkan: skor per kompetensi = area yang perlu diperkuat.

**T4 — Mengikuti rekomendasi materi (±5 menit)**
> "Berdasarkan hasil tadi, buka satu materi yang direkomendasikan dan tandai selesai setelah membacanya."

Observasi: apakah responden menghubungkan materi dengan skor kompetensi terendahnya?

**T5 — Melihat hasil pemetaan (±4 menit, kunci)**
> "Buka menu Hasil Pemetaan. Jelaskan apa arti 'Sudah Tercermin' dan 'Belum Tercermin' menurutmu."

⚠️ Sama seperti T3: jika responden menyimpulkan "belum tercermin = aku tidak punya skill itu", catat sebagai temuan — itu risiko misinterpretasi yang sudah diidentifikasi di laporan.

**T6 — Sumber karier (±2 menit)**
> "Buka menu Referensi dan lihat sumber karier yang tersedia."

Observasi: apakah responden memahami ini referensi eksplorasi mandiri, bukan lowongan kerja?

### Formulir setelah sesi
1. **SUS** (10 pernyataan, skala 1–5) → salin ke spreadsheet data
2. **Kuesioner pasca tugas** (kejelasan navigasi, capaian alur, kualitas asisten AI)
3. **Pertanyaan terbuka**: hal apa yang membingungkan, fitur apa yang paling membantu

---

## CATATAN MODERATOR (penting)

1. **Jangan menjawab sebelum responden mencoba** — tugas yang gagal adalah data, bukan kegagalan moderator
2. **Rekam layar** (OBS/Win+Alt+R) — bukti untuk laporan & video lampiran
3. **Jangan klaim kredensial** — kalau responden bertanya "ini sertifikat?", jawab: *"Bukan. Ini asesmen internal SkillPath. Topik soalnya mengacu pada koleksi terbuka SkillsCommons dengan lisensi CC BY, bukan sertifikasi resmi."*
4. **Kalau responden bilang "Belum Tercermin berarti aku tidak bisa"** — itu temuan emas untuk Bab 5 (saran perbaikan label), tidak perlu dikoreksi saat sesi
5. **Error 419 Page Expired** kalau halaman dibiarkan lama → refresh, ulangi langkah terakhir; catat kalau terjadi > 2×
6. **Throttle AI** — maksimal 10 pertanyaan/menit per pengguna; kalau Pathy lambat menjawab, itu normal (API eksternal)

---

## DATA YANG DIKUMPULKAN (per responden)

| Data | Alat |
|---|---|
| SUS (10 butir) | Formulir setelah sesi |
| Kuesioner pasca tugas | Formulir setelah sesi |
| Catatan observasi moderator | Tabel di bawah |
| Rekaman layar | OPS/Win+Alt+R (opsional tapi disarankan) |

Hasil 49 responden → dihitung di Milestone 4 → Bab 5 laporan.

---

## HAL YANG TIDAK PERLU DITES (sudah stabil / bukan fokus M4)

- Registrasi/login ulang berulang (sudah E2E lulus)
- Admin CRUD (sudah lulus)
- Mobile tampilan (sudah dicek)
- Aksesibilitas kontras (sudah lulus WCAG AA setelah fix)
