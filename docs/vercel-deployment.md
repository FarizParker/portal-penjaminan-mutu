# Panduan Deployment Vercel (Docker + FrankenPHP) — Project 30

Panduan ini mengikuti **Vercel Container Runtime** (dokumentasi resmi: https://vercel.com/docs/functions/runtimes/container) dengan **FrankenPHP + Caddy** untuk Laravel 13.

> **Penting:** konfigurasi lama `@vercel/php` diganti container karena Vercel tidak menyediakan filesystem permanen untuk upload dan runtime PHP serverless tidak menjalankan seluruh middleware/route Laravel dengan andal. Container FrankenPHP melayani `public/` dengan `php_server`, mendukung seluruh route, aset Vite, dan koneksi PostgreSQL `pdo_pgsql`.

---

## 1. Berkas Konfigurasi yang Digunakan

| Berkas | Fungsi |
| --- | --- |
| `Dockerfile` | Multi-stage build: aset Vite (Node 22) → base FrankenPHP PHP 8.4 + `pdo_pgsql` → `composer install --no-dev` → image final |
| `Caddyfile` | Root `/app/public`, `php_server`, listen `:{$PORT:80}`, compile/md cache untuk `/build/*`, batas upload 12 MB |
| `.dockerignore` | Mengecualikan `.env`, `.env.*`, `.git`, `vendor/`, `node_modules/`, `public/build`, `storage/app/private/*`, `database/database.sqlite`, `tests/`, `docs/` |
| `vercel.json` | `"framework": "container"` agar preset Vercel benar-benar memakai `Dockerfile`, bukan preset PHP lain |

### Detail `Dockerfile`
- Base: `dunglas/frankenphp:1.14-php8.4-trixie` (Debian direkomendasikan FrankenPHP).
- Ekstensi: `pdo_pgsql`, `pgsql`, `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `zip`, `gd`, `intl`, `bcmath`, `opcache`.
- `php.ini-production` + `upload_max_filesize=12M`, `post_max_size=13M`, `memory_limit=256M`.
- `COPY . .` setelah `.dockerignore`, lalu `rm -f .env ...` sebagai pertahanan tambahan agar **tidak ada `.env` / secret di image**.
- `LOG_CHANNEL=stderr` dan `LOG_LEVEL=warning` sebagai default container agar log aplikasi muncul di Vercel Runtime Logs (bukan menulis ke file).
- `package:discover`, `route:cache`, dan `view:cache` dijalankan saat build. **`config:cache` sengaja tidak dijalankan** supaya Environment Variables Vercel tetap terbaca saat runtime. Build tidak menjalankan `php artisan migrate` (lihat `docs/database-migration.md`).
- `ENTRYPOINT ["/usr/local/bin/frankenphp", "run", "--config", "/etc/frankenphp/Caddyfile"]`, `EXPOSE 80`.

### Detail `Caddyfile`
```
{
	auto_https off
	frankenphp {
		php_ini upload_max_filesize 12M
		php_ini post_max_size 13M
	}
	servers {
		trusted_proxies static private_ranges
	}
}

:{$PORT:80} {
	root * /app/public
	encode zstd gzip

	@assets path /build/*
	header @assets Cache-Control "public, max-age=31536000, immutable"

	request_body {
		max_size 12MB
	}

	php_server
}
```
- `root * /app/public` → document root mengarah ke `public`.
- `php_server` → file statis (`/build/*` dari Vite) dilayani langsung, semua route lain diteruskan ke `public/index.php`.
- `:{$PORT:80}` → Vercel routing default ke port `80`; bila Anda mengubah `PORT` di Environment Variables, container mengikuti nilai tersebut.

---

## 2. Siapkan Supabase Terlebih Dahulu

Ikuti `docs/supabase-setup.md`:
1. Matikan **Data API**.
2. Buat dua bucket privat: `quality-documents` dan `website-images`.
3. Jalankan `php artisan migrate --force` (dan `php artisan db:seed --force` bila inicialisasi) sebagai **proses release**, **bukan** saat startup container. Lihat `docs/database-migration.md`.

---

## 3. Hubungkan GitHub & Set Framework Preset

1. Push repository ke GitHub (pastikan `.env` tidak ter-commit):
   ```bash
   git ls-files | Select-String '\.env$'
   ```
   Hasilnya harus kosong.
2. Buka https://vercel.com → **Add New… → Project** → **Import** repository GitHub.
3. Pastikan **Framework Preset = Container** agar `Dockerfile` dipakai:
   - Di dashboard: **Settings → General → Framework Preset → Container**, atau
   - Via Vercel CLI:
     ```bash
     vercel project update --framework container --yes
     ```
   - `vercel.json` juga sudah berisi `"framework": "container"`.
4. **Build Command & Output Directory tidak perlu diisi manual** untuk preset Container; Vercel membangun `Dockerfile`. Jangan memakai `vercel.json` lama dengan `@vercel/php`.

---

## 4. Environment Variables Vercel

Isi di **Project Settings → Environment Variables** (Production, dan Preview bila perlu). **Gunakan placeholder di bawah; isi nilai asli hanya di dashboard Vercel.**

| Key | Nilai / Contoh | Wajib |
| --- | --- | :---: |
| `APP_NAME` | `Portal Penjaminan Mutu` | ✅ |
| `APP_ENV` | `production` | ✅ |
| `APP_DEBUG` | `false` | ✅ |
| `APP_KEY` | `base64:...` (`php artisan key:generate` dari lokal) | ✅ |
| `APP_URL` | `https://<nama-proyek>.vercel.app` | ✅ |
| `DB_CONNECTION` | `pgsql` | ✅ |
| `DB_HOST` | `db.xxxxxxxxxxxx.supabase.co` | ✅ |
| `DB_PORT` | `5432` | ✅ |
| `DB_DATABASE` | `postgres` | ✅ |
| `DB_USERNAME` | `postgres` | ✅ |
| `DB_PASSWORD` | `<password database Supabase>` | ✅ |
| `DB_SSLMODE` | `require` | ✅ |
| `SESSION_DRIVER` | `database` | ✅ |
| `CACHE_STORE` | `database` | ✅ |
| `QUEUE_CONNECTION` | `database` | ✅ |
| `SUPABASE_STORAGE_DRIVER` | `supabase` | ✅ |
| `SUPABASE_URL` | `https://xxxxxxxxxxxx.supabase.co` | ✅ |
| `SUPABASE_ANON_KEY` | `<anon key>` | opsional |
| `SUPABASE_SERVICE_ROLE_KEY` | `<service_role key>` | ✅ |
| `SUPABASE_BUCKET_DOCUMENTS` | `quality-documents` | ✅ |
| `SUPABASE_BUCKET_IMAGES` | `website-images` | ✅ |
| `LOG_CHANNEL` | `stderr` (sudah default di `Dockerfile`) | opsional |
| `PORT` | `80` (default, opsional) | opsional |

> `APP_ENV=production` dan `APP_DEBUG=false` juga ditetapkan sebagai default di `Dockerfile`, tetapi tetap isi di Vercel agar `php artisan` pada proses release membaca nilai yang sama.

---

## 5. Deploy & Urutan Release

1. **Release migration** (satu kali, sebelum/Saat deploy pertama):
   ```bash
   php artisan migrate --force
   ```
   Lakukan dari lokal/CI dengan `.env` yang mengarah ke Supabase. **Jangan** jalankan di setiap instance container.
2. Klik **Deploy** di Vercel (atau `vercel --prod`). Vercel membangun `Dockerfile` → image OCI → menjalankan FrankenPHP pada port `80`.
3. Setelah deployment selesai, pastikan `APP_URL` sesuai URL final Vercel; **Redeploy** bila `APP_URL` diubah.
4. Cek **Runtime Logs** Vercel bila ada error.

---

## 6. Pengujian Website Online (Manual, butuh akun Vercel)

| No | Uji | Harapan | Status saat ini |
| --- | --- | --- | --- |
| 1 | `GET /health` | HTTP 200, `{"status":"ok"}` | **MENUNGGU KONFIGURASI** |
| 2 | `GET /`, `/profil`, `/berita`, `/pengumuman`, `/program-studi`, `/fasilitas`, `/dokumen` | HTTP 200, tampil tanpa login, aset CSS/JS_termasuk `/build/*` termuat | **MENUNGGU KONFIGURASI** |
| 3 | `GET /dokumen?q=SPMI` | Hasil pencarian/filter tampil | **MENUNGGU KONFIGURASI** |
| 4 | `GET /dokumen/{slug}/unduh` | PDF terunduh (`attachment`) dari bucket `quality-documents` | **MENUNGGU KONFIGURASI** |
| 5 | `GET /login` → `admin@portal.ac.id` / `password123` | Masuk `/admin` | **MENUNGGU KONFIGURASI** |
| 6 | `GET /login` → `editor@portal.ac.id` / `password123` → `/admin/pengguna` | **HTTP 403** | **MENUNGGU KONFIGURASI** |
| 7 | `/admin/dokumen` tambah dokumen + gambar | Berkas masuk bucket `quality-documents` / `website-images`, bukan filesystem Vercel | **MENUNGGU KONFIGURASI** |

> Akun uji di atas dibuat seeder dan **bukan** kredensial produksi; ganti password segera setelah deployment produksi.

> **Catatan verifikasi jujur:** seluruh baris pada tabel di atas berstatus **MENUNGGU KONFIGURASI** karena build Docker dan deployment Vercel belum pernah dijalankan di mesin pengembang (`docker` dan `vercel` CLI tidak tersedia, serta tidak ada akses akun Vercel). Yang sudah diuji lokal: konfigurasi route/view cache, `php artisan test` (termasuk `/health` dan simulasi Supabase Storage via `Http::fake`), serta `npm run build`.

---

## 7. Pemecahan Masalah

| Gejala | Penyebab & Solusi |
| --- | --- |
| Vercel tetap memakai preset PHP/serverless | Set Framework Preset = `container` (dashboard atau `vercel project update --framework container --yes`); hapus `builds`/`routes` lama dari `vercel.json` |
| `No application encryption key` | Isi `APP_KEY` di Environment Variables |
| `SQLSTATE[08006]` / gagal koneksi DB | Pakai **Direct connection port 5432**, `DB_SSLMODE=require`, cek `DB_PASSWORD` |
| `could not find driver (pdo_pgsql)` | Pastikan `install-php-extensions pdo_pgsql pgsql` ada di `Dockerfile` dan image di-build ulang |
| CSS/JS 404 | Pastikan `npm run build` pada stage `assets` sukses dan `Caddyfile` memakai `root * /app/public` + `php_server` |
| Unduh/gambar 404 | Cek `SUPABASE_SERVICE_ROLE_KEY`, nama bucket, dan bahwa kedua bucket **private** dengan prefix `documents/` & `images/` |
| Upload gagal / error tulis file | `SUPABASE_STORAGE_DRIVER` harus `supabase`; Vercel read-only untuk filesystem |
| Env var tidak terbaca | Jangan menjalankan `php artisan config:cache` saat build Docker; jalankan `php artisan optimize:clear` di Vercel bila perlu |
