# Tutorial InfinityFree — Setup Hosting SkillPath V3 (untuk pemula)

> **Panduan ini untuk kamu yang belum pernah pakai hosting.** Ikuti berurutan.
> Estimasi: 15–20 menit sampai dapat semua credentials yang dibutuhkan untuk deploy.

---

## Bagian 1 — Membuat Akun InfinityFree

### Langkah 1.1 — Buka situs & daftar

1. Buka browser → **https://app.infinityfree.com/register**
2. Isi form:
   - **Username** — bebas, misal `skillpathumn` (akan jadi identitas akunmu)
   - **Email** — pakai email aktif (verifikasi dikirim ke sini)
   - **Password** — simpan baik-baik, ini login dashboard InfinityFree
3. Klik **Sign Up**
4. **Cek inbox email** → klik link verifikasi dari InfinityFree
   *(kalau tidak ada di Inbox, cek folder Spam/Promotions)*

### Langkah 1.2 — Buat Akun Hosting (Client Area)

1. Setelah verifikasi, kamu masuk ke **Client Area** (daftar semua hosting-mu)
2. Klik tombol **Create Account** (biasanya hijau, di tengah)
3. Pilih **InfinityFree** ( gratis, bukan premium trial)
4. Form **Create Account**:

   | Field | Isi dengan |
   |---|---|
   | **Domain** | Pilih **Subdomain** (tab pertama) |
   | **Subdomain name** | `skillpath` (atau bebas: `skillpath-team1`, dst) |
   | **Extension** | pilih salah satu dari daftar (mis. `infinityfreeapp.com`) |

   → Hasilnya nanti: **`skillpath.infinityfreeapp.com`** — ini URL situsmu
5. Isi form tambahan yang diminta (nama, dsb — bebas)
6. Klik **Create Account**
7. ⏳ **Tunggu 1–5 menit** — status akun berubah dari *Pending* → *Active*
   (refresh halaman sampai muncul badge hijau **Active**)

---

## Bagian 2 — Mengambil Credentials (PENTING — catat semua!)

Setelah status **Active**, klik nama hosting-mu di Client Area → masuk ke
**Control Panel / Account Details**. Kamu akan melihat beberapa bagian info.
**Catat 7 nilai berikut** — semua dibutuhkan untuk deploy:

### 2.1 — FTP Credentials

Masuk menu: **FTP Accounts** (atau **FTP Details**)

| Nilai | Contoh format | Dipakai untuk |
|---|---|---|
| **FTP Hostname** | `ftpupload.net` | Upload file via FTP |
| **FTP Username** | `if0_38471234` | Login FTP |
| **FTP Password** | (password yang kamu set / auto-generated) | Login FTP |
| **FTP Port** | `21` | Default |

### 2.2 — MySQL Database Credentials

Masuk menu: **MySQL Databases**

1. Klik **Create Database** (atau langsung ada 1 database bawaan)
2. Isi **Database Name**: `skillpath` (nanti jadi `if0_38471234_skillpath`)
3. Klik **Create**
4. **Catat dari halaman yang muncul:**

| Nilai | Contoh format | Dipakai untuk |
|---|---|---|
| **MySQL Hostname** | `sql102.infinityfree.com` (bukan localhost!) | `.env` → `DB_HOST` |
| **Database Name** | `if0_38471234_skillpath` | `.env` → `DB_DATABASE` |
| **MySQL Username** | `if0_38471234` | `.env` → `DB_USERNAME` |
| **MySQL Password** | (dari tombol **Show Passwords**) | `.env` → `DB_PASSWORD` |

> ⚠️ **Username & password MySQL biasanya sama dengan FTP** di InfinityFree —
> tapi klik **Show** untuk memastikan.

### 2.3 — cPanel / VistaPanel (Control Panel hosting)

- **Control Panel URL** — mis. `https://app.infinityfree.com/accounts/if0_xxx/cpanel`
  (klik tombol **Control Panel** di halaman akun — buka di tab baru)
- Password control panel biasanya **sama dengan password akun InfinityFree**

---

## Bagian 3 — Info yang akan dikirim ke saya (untuk deploy otomatis)

Setelah Bagian 2 selesai, kirim ke saya dalam format ini (atau screenshot panel):

```
FTP:
  host:     ftpupload.net
  user:     if0_XXXXXXXX
  pass:     (isi sendiri)
  port:     21

MySQL:
  host:     sqlXXX.infinityfree.com
  database: if0_XXXXXXXX_skillpath
  user:     if0_XXXXXXXX
  pass:     (isi sendiri)

Domain: https://skillpath.infinityfreeapp.com
```

> ⚠️ **Tips keamanan:** kalau tidak nyaman mengirim password langsung,
> set password sementara khusus untuk proses deploy ini, lalu **ganti lagi
> setelah situs live**. Saya hanya butuh akses selama deploy berlangsung.

---

## Bagian 4 — Hal yang di-disable InfinityFree (biar tidak kaget)

| Fitur | Status di InfinityFree | Alternatif |
|---|---|---|
| `mail()` / SMTP email | ❌ Dinonaktifkan | Tidak masalah — SkillPath pakai `MAIL_MAILER=log` |
| **`artisan` command** | ❌ Tidak bisa SSH/CLI | **Deploy pakai zip** (semua file jadi) — panduan sudah disiapkan |
| Cron job | Terbatas | Tidak dibutuhkan |
| Inode limit | ~30.000 file | Vendor Laravel ~8–10rb file — **masuk, tapi mepet** |
| Iklan | Ada iklan kecil di situs gratis | Tidak mengganggu fungsi |

---

## Bagian 5 — Masalah umum & solusi

| Masalah | Penyebab | Solusi |
|---|---|---|
| Akun stuck "Pending" > 10 menit | Verifikasi email belum di-klik | Cek email + spam, klik link verifikasi |
| FTP login gagal | Host salah (jangan pakai domain, pakai `ftpupload.net`) | Pastikan hostname = `ftpupload.net` |
| MySQL "connection refused" | Host diisi `localhost` | **Harus** `sqlXXX.infinityfree.com` dari panel |
| Database name error | Lupa prefix `if0_XXXXX_` | Copy persis dari panel, prefix wajib |
| Situs "403 Forbidden" | Index belum ada | Normal sebelum deploy — file index datang dari zip |
| Situs "500" setelah deploy | `.env` salah / `APP_KEY` kosong | Cek `.env` — jangan commit lama; panduan deploy akan mengatasi |

---

## Bagian 6 — Checklist "Sudah punya apa belum"

Sebelum lanjut ke **deploy otomatis oleh saya**, pastikan kamu sudah:

- [ ] Akun InfinityFree terverifikasi email
- [ ] Hosting account status **Active**
- [ ] Subdomain dipilih (mis. `skillpath.infinityfreeapp.com`)
- [ ] MySQL database dibuat
- [ ] 7 credentials dicatat (FTP×4 + MySQL×4 — FTP pass & MySQL pass bisa sama)

**Setelah semua tercentang** → kirim credentials (format Bagian 3) →
saya kerjakan: upload zip → extract → import database → buat `.env` →
verifikasi situs live → panduan Cloudflare + Search Console.
