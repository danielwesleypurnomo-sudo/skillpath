# QA FINAL REGRESI — SkillPath V3 (21 November 2026)

## Hasil QA menyeluruh pasca semua revisi (randomize, kredensial SkillsCommons, sidebar baru, hapus fitur, a11y kontras, floating Pathy AI, progress bar)

### 1. E2E Alur Utama (Playwright, POV user baru) — LULUS
| Cek | Hasil |
|---|---|
| Registrasi user baru + login otomatis | ✅ |
| Pilih profesi aktif via detail | ✅ |
| Asesmen: mulai → randomize (urutan tercampur) → 24 soal | ✅ |
| Submit + dialog konfirmasi → hasil tersimpan | ✅ |
| Hasil: skor per kompetensi + Catatan Pathy berbasis skor terlemah | ✅ |
| Tombol Lihat Hasil Pemetaan → halaman pemetaan | ✅ |
| Materi + FAB Tanya Pathy + reading progress bar | ✅ |

### 2. Aksesibilitas (axe-core) — 0 SERIOUS
| Halaman | Jenis violation | Serious |
|---|---|---|
| Dashboard | 1 | 0 |
| Jelajahi Profesi | 1 | 0 |
| Asesmen & Hasil | 1 | 0 |
| Hasil Pemetaan | 1 | 0 |
| Materi Belajar | 1 | 0 |
| Profil & Riwayat | 1 | 0 |
| Pusat Bantuan | 1 | 0 |

### 3. Lighthouse (landing) — skor naik dari QA sebelumnya
| Kategori | Skor |
|---|---|
| Performance | 91 (sebelumnya 80) |
| Accessibility | 100 |
| SEO | 100 |
| Total Blocking Time | 0 ms |
| Cumulative Layout Shift | 0.002 |

### 4. Fitur AI Pathy (QA khusus) — LULUS
- Respons berbasis isi materi (bukan halusinasi bebas) — pertanyaan tentang
  data cleaning dijawab dengan konteks lesson DA01
- Anti-XSS: payload `<script>alert(1)</script>` tidak dieksekusi
- Throttle 10 req/menit aktif
- Panel floating terbuka/tutup via FAB & tombol X

### 5. Verifikasi Live InfinityFree (post-sync) — LULUS
- Login alex → dashboard ✅
- Methodology: kredensial SkillsCommons (CC BY), tanpa IBM ✅
- Sidebar 8 menu tanpa Rencana Pribadi ✅
- Sisa IBM SkillsBuild di UI: 0 ✅

### 6. Verifikasi Porting Native → Laravel
- CSS native V2.6.6 100% termuat di styles.css Laravel (278 selector, 0 hilang)
- 20 selector berubah nilainya — semua perbaikan terdokumentasi (a11y kontras,
  layout mobile, fitur V3)
- Gambar native bytes-identik di Laravel
- Halaman native semua ada di Laravel kecuali 2 yang dihapus terdokumentasi
  (refleksi, rencana pribadi)
