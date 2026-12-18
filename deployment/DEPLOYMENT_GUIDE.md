# Panduan Deploy SkillPath V3 + Google Search Console

## Opsi Hosting (pilih satu)

### Opsi A — Gratis: InfinityFree (subdomain gratis)
1. Daftar di infinityfree.com (butuh email aktif)
2. Create Account → pilih subdomain (mis. skillpath.infinityfreeapp.com)
3. Catat: FTP host/user/password + MySQL host/name/user/password dari panel
4. Ikuti "Langkah Deploy" di bawah

### Opsi B — Domain sendiri murah: my.id / .web.id (~Rp15-20rb/thn)
1. Beli domain (RAID/NIAGAHOSTER/Porkbun) + hosting PHP gratis InfinityFree
2. Arahkan nameserver domain ke hosting
3. Addon domain di panel hosting
4. Ikuti "Langkah Deploy" di bawah — keuntungan: Search Console pakai property "Domain"

## Langkah Deploy (kedua opsi sama)

1. **Package**: gunakan `deployment/skillpath-deploy.zip` (vendor + app + public, TANPA .env)
2. Upload via **File Manager hosting** atau FTP → extract di folder `htdocs/`
3. Buat **MySQL database** di panel → import `deployment/skillpath_v3_latest.sql` via phpMyAdmin hosting (sudah termasuk struktur 33 tabel + data terbaru)
4. Rename `.env.production.example` → `.env`:
   - isi `APP_URL=https://domainmu`
   - isi DB_* dari panel hosting
   - paste `AI_API_KEY`, `AI_BASE_URL`, `AI_MODEL`, `AI_FALLBACK_MODEL`
5. `APP_KEY`: generate via local PHP (buka tinker di lokal, jalankan
   `php artisan key:generate --show` dengan APP_ENV=local) → paste
6. Set permission folder `storage/` → 775 (via FTP client klik kanan)
7. Buka domain → login admin → ganti password semua akun demo (13 akun!)
   *atau hapus akun demo kecuali 2-3 untuk demo*

## Google Search Console (setelah situs online)

1. Buka search.google.com/search-console → login akun Google kamu
2. Add Property → pilih **URL prefix** (paling mudah) → masukkan https://domainmu
3. Verifikasi → **HTML file**: download `googleXXXX.html` → upload ke folder `public/` via FTP → Verify
4. Sitemaps → ketik `sitemap.xml` → Submit
5. Selesai — Google mulai crawl ( beberapa hari)

## Verifikasi SEO setelah live (dari audit ini)
- buat domain/sitemap.xml muncul di browser (40 URL)
- page source: ada meta description + og:title di landing
- robots.txt: https://domainmu/robots.txt menampilkan Sitemap pointer
