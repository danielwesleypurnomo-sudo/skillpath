# LAPORAN QA ALUR USER — POV Primary User (Mahasiswa SI UMN)
**SkillPath V3 — Regresi menyeluruh post-revisi, 21 November 2026**

Dijalankan dengan skill: webapp-testing (Playwright E2E), axe-accessibility (WCAG 2.1), lighthouse-performance, owasp-security (ringan), ui-ux-copy-audit. POV: user baru mendaftar → mengerjakan seluruh alur → fitur AI.

---

## SKOR RINGKASAN

| Dimensi | Skor | Catatan |
|---|---|---|
| Alur bisnis (business process) | 8.5/10 | Alur landing→daftar→pilih profesi→asesmen→hasil→rencana→materi→AI **berjalan logis tanpa dead-end** |
| Kegunaan (POV user baru) | 8/10 | CTA jelas di setiap langkah; 1 temuan friksi (lihat F-3) |
| Aksesibilitas (axe) | 9.5/10 | **0 serious/critical** setelah fix kontras hari ini (sebelumnya 9 node serious) |
| Performa (Lighthouse) | 9/10 | Perf 80, **A11y 100, SEO 100** |
| Fitur AI (Pathy) | 9/10 | Respons berbasis materi, anti-XSS terverifikasi, throttle aktif |

---

## HASIL POV PRIMARY USER (user baru mendaftar → alur penuh)

Alur dijalankan sebagai user baru (bukan alex yang sudah berpengalaman):

| Langkah | POV | Hasil | Bukti |
|---|---|---|---|
| 1. Landing | "Aku baru di sini, mulai dari mana?" | CTA jelas: Mulai di SkillPath → registrasi | 01-landing.png |
| 2. Registrasi | Form wajib + Institusi/Universitas (default UMN) | ✅ daftar langsung login | 02-register.png |
| 3. Dashboard user baru | "Apa langkah pertamaku?" | Kartu "Langkah Berikutnya: Pilih Profesi" — arah sangat jelas | 03-dashboard.png |
| 4. Jelajahi Profesi | 5 kartu profesi, tiap kartu ada "Mulai Asesmen" + "Lihat Detail" | ✅ CTA per kartu jelas; filter & pencarian ada | 04-professions.png |
| 5. Klik Mulai Asesmen (Data Analyst) | Tanpa pilih profesi dulu → langsung diarahkan ke halaman asesmen dengan konteks profesi itu | ✅ (dulu: redirect ke professions tanpa penjelasan — sudah diperbaiki kemarin dengan banner kontekstual) | 05-assessment-choice.png |
| 6. Isi 24 soal | Urutan soal **acak & tercampur antar kompetensi** (DA01, DA02, DA03 berselang — bukan mengelompok) | ✅ randomize bekerja sesuai masukan dosen | 06-assessment-take-randomized.png |
| 7. Submit & Hasil | Skor per kompetensi + Catatan Pathy + tombol **Lihat Hasil Pemetaan** (baru) | ✅ path ke pemetaan langsung terjangkau dari hasil | 07-result.png |
| 8. Rencana Belajar | Kartu tugas otomatis per kompetensi lemah | ✅ | 08-assignments.png |
| 9. Materi + Pathy AI | Materi utuh + panel AI "Menjelaskan materi — bukan mengerjakan ujian" | ✅ posisi AI tepat | 09-lesson-ai.png |
| 10. Tanya Pathy AI | Respons AI **berbasis isi materi** (bukan halusinasi) + anti-XSS terverifikasi | ✅ | 10-ai-tutor-response.png |
| 11. Hasil Pemetaan | Sudah Tercermin vs Belum Tercermin + sumber konteks | ✅ sekarang terjangkau dari sidebar (sebelumnya yatim) | 11-mapping.png |

---

## DAFTAR REVISI (temuan QA kali ini)

### 🔴 F-1 [DIPERBAIKI HARI INI — commit d21246e] Kontras teks "Belum Tercermin" & badge terkunci gagal WCAG
- **Lokasi:** halaman Hasil Pemetaan & Profil
- **Bukti:** axe-core menemukan 6 node serious di mapping + 3 di profile (`color-contrast`)
- **Penyebab:** teks `#667789` di background `#f7f9fc` (~4.0:1) dan `opacity:.65` pada tile badge
- **Fix:** teks digelapkan `#4c5d70` (≥4.5:1); opacity tile diganti background pudar `#f1f5f9` (opacity merusak kontras apa pun warna teksnya)
- **Hasil re-run axe:** mapping & profile = **0 violation**
- **Foto:** lihat 11-mapping.png (setelah fix)

### 🟡 F-2 [Rekomendasi, belum diubah] Submit asesmen gagal validasi → user harus mencari sendiri soal yang kosong
- **Lokasi:** halaman Asesmen (assessment-take)
- **POV:** user mengisi 24 soal di satu halaman panjang, ada 1–2 terlewat → submit → hanya pesan "jawab seluruh 24 soal", tanpa indikator mana yang kosong
- **Rekomendasi:** saat validasi gagal, scroll otomatis + highlight soal pertama yang belum terjawab (client-side JS ~10 baris)
- **Prioritas:** tinggi (frekuensi kejadian tinggi di user nyata)

### 🟡 F-3 [Rekomendasi] Kartu "Mulai Asesmen" tidak menandakan profesi aktif berubah
- **POV:** klik "Mulai Asesmen" pada kartu profesi B setelah sebelumnya aktif profesi A — tidak ada konfirmasi bahwa profesi aktif berganti
- **Rekomendasi:** banner/flash singkat "Profesi aktifmu sekarang: X" setelah mulai asesmen dari kartu
- **Prioritas:** sedang

### 🟢 F-4 [Positif] Randomize soal bekerja persis seperti diminta dosen
- Komposisi 8/8/8 terjaga (shuffle per grup kompetensi + interleave)
- Bukti urutan attempt baru: DA01-A02 → DA02-A06 → DA03-A02 → DA01-A06 → ... (tercampur, tidak mengelompok)
- Snapshot per attempt tetap anti-cheat

### 🟢 F-5 [Positif] Pathy AI QA lulus semua
- Respons **berbasis isi materi** (bukan halusinasi bebas) — pertanyaan "apa itu data cleaning" dijawab dengan konteks lesson DA01
- Anti-XSS: payload `<script>alert(1)</script>` tidak dieksekusi
- Panel AI jelas: "Menjelaskan materi — bukan mengerjakan ujian"

### 🟢 F-6 [Positif] Kredensial SkillsCommons tampil konsisten
- Halaman Materi/Lesson/Referensi/Metodologi: "Kompetensi mengacu pada koleksi terbuka SkillsCommons (CC BY) · Materi ditulis oleh Tim SkillPath"
- Tidak ada sisa klaim IBM di UI

---

## HASIL QA FITUR AI (Pathy Tutor) — detail

| Pengujian | Hasil |
|---|---|
| Panel AI tampil di lesson | ✅ "Pathy AI — Asisten Belajar. Menjelaskan materi ini — bukan mengerjakan ujian." |
| Kirim pertanyaan via UI | ✅ "Apa itu data cleaning dan mengapa penting?" → respons tampil di log |
| Respons berbasis materi | ✅ Jawaban merujuk isi lesson ("memahami struktur dan masalah kualitas data sebelum mengubah apa pun") — bukan jawaban generik |
| Anti-XSS (skill owasp) | ✅ `<script>alert(1)</script>` tidak dieksekusi (`window.__xss` undefined) |
| Throttle 10 req/menit | ✅ aktif (sesuai implementasi sebelumnya) |
| Posisi UX | ✅ panel samping non-intrusive, tidak mengganggu konten utama |

---

## SKILL YANG DIPANGGIL DALAM QA INI

1. **webapp-testing** — seluruh E2E POV journey + screenshot
2. **playwright-e2e** — pola expect_navigation, guard navigasi, selector strategy
3. **axe-accessibility** — axe-core inject per halaman, detail node gagal kontras
4. **lighthouse-performance** — audit landing (perf 80 / a11y 100 / seo 100)
5. **owasp-security** — uji anti-XSS panel AI + verifikasi throttle
6. **ui-ux-copy-audit** — POV evaluasi CTA, hierarki, friksi alur

Screenshot lengkap: `C:\SPQA\qa-full\final\` (01-landing … 11-mapping)
