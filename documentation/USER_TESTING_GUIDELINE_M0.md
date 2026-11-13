# User Testing Guideline — SkillPath V3.0.0 (M0)

> **Untuk**: moderator testing (kamu) yang memandu user
> **Konteks**: M0 fondasi Laravel — yang sedang diuji adalah **autentikasi, guard role, profile, dan stabilitas**, BUKAN fitur V2.6.6 (profesi/asesmen/materi belum di-port — itu M1–M4).
> **Penting dibacakan ke user di awal**: *"Aplikasi ini sedang dipindahkan ke framework baru. Yang bisa dites sekarang adalah akses akun dan proteksi halaman. Fitur pembelajarannya menyusul."* — biar user tidak bingung mencari fitur yang belum ada.

---

## A. Informasi Sesi

| Item | Nilai |
|---|---|
| URL | `http://127.0.0.1:8000` |
| Prasyarat | XAMPP Control Panel: **MySQL & Apache jalan** + server Laravel aktif (`php artisan serve` di folder `skillpath-v3`) — cek dulu sebelum sesi |
| Browser | Chrome/Edge (desktop), laptop dengan viewport normal |

## B. Akun Testing

| No. User | Email | Password | Role | Tujuan akun ini |
|---|---|---|---|---|
| U01 | skillpath.demo01@gmail.com | SkillPathDemo2026! | user | Alur utama user biasa |
| U02 | skillpath.demo02@gmail.com | SkillPathDemo2026! | user | Variasi akun kedua (cek data terpisah) |
| Adm | admin@skillpath.local | AdminSkillPath123 | admin | Akses panel admin |
| Baru | *(registrasi sendiri)* | min. 8 karakter | user | Alur pendaftaran |

---

## Skenario Testing (jalankan berurutan, catat hasil tiap skenario)

### SK-01 — Landing & Halaman Publik (tanpa login)
1. Buka `http://127.0.0.1:8000` — halaman welcome Laravel muncul.
2. Cari & klik link **"Log in"** → halaman login tampil.
3. **Cek**: tidak ada error, form login terlihat lengkap (email + password + tombol).
4. Kembali, buka halaman **Register** → form registrasi lengkap (name, email, password, confirmation).
- **PASS jika**: kedua halaman tampil tanpa error; **FAIL jika**: error 500/blank.

### SK-02 — Login Gagal (validasi)
1. Dari halaman login, isi email `skillpath.demo01@gmail.com` + password **salah** (mis. `salah123`).
2. Klik Log in.
- **PASS jika**: kembali ke halaman login **tanpa masuk**, ada pesan kesalahan yang jelas (bukan error teknis).
- **Perhatian**: tidak boleh muncul halaman "unknown status" — kalau muncul 419/500, catat sebagai bug.

### SK-03 — Login Berhasil (user biasa)
1. Login: `skillpath.demo01@gmail.com` / `SkillPathDemo2026!`.
- **PASS jika**: diarahkan ke **Dashboard**, nama "Nadia Putri" terlihat, ada badge "M0 · FONDASI LARAVEL".
2. Amati dashboard: nama user & role (user) tampil.

### SK-04 — Dashboard & Profile
1. Dari dashboard, buka menu **Profile** (pojok kanan atas → Profile).
2. Coba ubah **Name** → Save → cek nama baru tampil di header.
3. Ubah kembali ke nama asli.
- **PASS jika**: perubahan tersimpan dan muncul kembali setelah halaman dimuat ulang (refresh).

### SK-05 — Proteksi Halaman Admin (user biasa)
1. Masih login sebagai U01, ketik manual di address bar: `http://127.0.0.1:8000/admin`.
- **PASS jika**: **diarahkan ke Dashboard** (bukan 403, bukan 500, bukan halaman admin) — perilaku identik dengan V2.6.6.
- Catat: apakah ada pesan "hanya administrator" atau langsung redirect tanpa pesan (dua-duanya diterima, tapi dicatatt).

### SK-06 — Logout & Proteksi Sesudah Logout
1. Klik **Log out** (dropdown pojok kanan atas).
- **PASS jika**: kembali ke halaman publik.
2. Setelah logout, ketik manual `http://127.0.0.1:8000/dashboard`.
- **PASS jika**: diarahkan ke halaman **login** (data tidak terlihat).

### SK-07 — Registrasi Akun Baru
1. Dari halaman publik, buka **Register**.
2. Isi: nama, email baru (bebas, mis. `tester1@mail.com`), password yang memenuhi aturan (min 8 karakter), confirmation.
3. Submit.
- **PASS jika**: langsung login & masuk dashboard dengan nama barumu.
4. Logout, login ulang dengan akun baru itu.
- **PASS jika**: login berhasil.

### SK-08 — Registrasi Gagal (validasi)
1. Register lagi dengan **email yang sama** dengan SK-07.
- **PASS jika**: ditolak dengan pesan "email sudah digunakan" (bukan crash).
2. Register dengan password < 8 karakter.
- **PASS jika**: ditolak dengan pesan validasi.

### SK-09 — Panel Admin (role admin)
1. Logout, login `admin@skillpath.local` / `AdminSkillPath123`.
- **PASS jika**: bisa buka `http://127.0.0.1:8000/admin` → "Beranda Admin" + badge PANEL ADMIN.
2. Isi halaman menyebut konten admin menyusul di M4 — itu normal.

### SK-10 — Logout Admin & Login Ulang U01
1. Logout dari admin.
2. Login lagi sebagai U01 → buka `/admin`.
- **PASS jika**: tetap ditolak (redirect) — memastikan guard tidak macet setelah ganti akun.

### SK-11 — Reset Password (opsional, tapi fitur baru vs V2.6.6)
1. Dari halaman login, klik **"Forgot your password?"**.
2. Isi email `skillpath.demo01@gmail.com` → kirim.
- **Catatan**: tanpa konfigurasi mail server, email TIDAK benar-benar terkirim. Yang dites hanya: **halaman berjalan tanpa error** + tampil pesan konfirmasi terkirim.
- **PASS jika**: tidak crash, pesan status tampil.

### SK-12 — Stabilitas & Responsivitas (penutup)
1. Ulangi buka dashboard 3× dengan cepat.
- **PASS jika**: konsisten 200, tanpa error intermittently.
2. (Mobile) Buka `http://[IP-komputer]:8000` dari HP di jaringan WiFi sama — login & dashboard tampil, tidak ada overflow horizontal. *(Kalau IP tidak terjangkau, lewati — tidak wajib.)*

---

## Template Catatan Hasil (isi saat testing)

| Skenario | Status (PASS/FAIL) | Catatan user |
|---|---|---|
| SK-01 Landing & halaman publik | | |
| SK-02 Login gagal | | |
| SK-03 Login berhasil | | |
| SK-04 Dashboard & Profile | | |
| SK-05 Proteksi admin (user) | | |
| SK-06 Logout & proteksi | | |
| SK-07 Registrasi baru | | |
| SK-08 Registrasi gagal | | |
| SK-09 Panel admin | | |
| SK-10 Guard setelah ganti akun | | |
| SK-11 Reset password | | |
| SK-12 Stabilitas | | |

## Hal yang DI LUAR cakupan sesi ini (jangan dimintakan ke user)

- ❌ Jelajahi Profesi / Asesmen / Rencana Belajar / Materi (M1–M3)
- ❌ Panel admin mengelola konten (M4)
- ❌ Pathy, gamifikasi, intro (M5)
- ❌ AI Chatbot (M6)

Kalau user menanyakan fitur itu, jawaban moderator: *"Fitur tersebut ada di versi sebelumnya dan sedang dipindahkan ke framework baru — sesi ini menguji fondasinya dulu."*

## Bug yang sering muncul di skenario seperti ini (waspadai)

1. **419 Page Expired** saat submit form — token CSRF kadaluarsa kalau halaman login dibiarkan terbuka lama → refresh halaman lalu ulangi; kalau sering, catat.
2. Redirect tidak konsisten setelah logout (masih bisa buka dashboard dari back button cache) — itu perilaku cache browser, bukan bug server; cek dengan hard refresh.
3. Email verification — Breeze bisa meminta verifikasi email; di M0 verifikasi dimatikan, kalau muncul halaman "verify your email", catat sebagai bug.
