# Panduan Instalasi, Konfigurasi & Deployment

Portal Penjaminan Mutu Perguruan Tinggi — Project 30 (Laravel 13 + Blade + Tailwind CSS v4 + Alpine.js).

## 1. Persyaratan
- PHP ≥ 8.3 dengan ekstensi `pdo_mysql`, `pdo_pgsql`, `mbstring`, `openssl`, `fileinfo`, `zip`, `gd`
- Composer 2, Node.js ≥ 20 + npm
- MySQL 8+ (lokal)
- Akun Supabase (online) & Vercel (online)

## 2. Instalasi Lokal (MySQL)
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```
Edit `.env`:
```dotenv
APP_NAME="Portal Penjaminan Mutu"
APP_URL=http://localhost:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portal_mutu
DB_USERNAME=root
DB_PASSWORD=...
SUPABASE_STORAGE_DRIVER=local
```
Buat database `portal_mutu` di MySQL, lalu:
```bash
php artisan migrate --seed
npm run build
php artisan serve
```
Buka `http://localhost:8000`.

### Akun Uji
| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@portal.ac.id` | `password123` |
| Editor | `editor@portal.ac.id` | `password123` |

> Tanpa MySQL, untuk uji cepat dapat memakai `DB_CONNECTION=sqlite` + `DB_DATABASE=database/database.sqlite` lalu `touch database/database.sqlite`.

## 3. Pengujian
```bash
php artisan migrate:fresh --seed
php artisan test
```
Hasil aktual: **48 test lulus (284 assertion)** mencakup health check `/health`, login admin/editor, 403 editor pada manajemen pengguna dan profil, akses & unduh dokumen publik, penolakan draft, pencarian/filter, validasi, CRUD (termasuk mode Supabase Storage via `Http::fake`), render seluruh halaman, seeder idempoten yang tidak menimpa data produksi, dan pemetaan ikon konten.

## 4. Supabase (Versi Online)

### 4.1 Nonaktifkan Data API (WAJIB)
1. Buat project di https://supabase.com → **Project Settings → API**.
2. Matikan / jangan aktifkan **Data API (PostgREST)**. Aplikasi ini **tidak** memanggil endpoint `/rest/v1/...` untuk database; seluruh query memakai driver `pgsql` Laravel langsung.
3. Simpan **Database Password**, **Project Host** (`db.xxxx.supabase.co`), **Project URL**, **anon key**, dan **service_role key** hanya di `.env` / Vercel Environment Variables (jangan pernah di-commit).

### 4.2 Migrasi MySQL → PostgreSQL
Di `.env` untuk environment online:
```dotenv
DB_CONNECTION=pgsql
DB_HOST=db.xxxxxxxxxxxx.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=<password-database-supabase>
DB_SSLMODE=require

SUPABASE_STORAGE_DRIVER=supabase
SUPABASE_URL=https://xxxxxxxxxxxx.supabase.co
SUPABASE_ANON_KEY=<anon-key>
SUPABASE_SERVICE_ROLE_KEY=<service-role-key>
SUPABASE_BUCKET_DOCUMENTS=quality-documents
SUPABASE_BUCKET_IMAGES=website-images
```
Kemudian jalankan (dari mesin/local dengan kredensial Supabase):
```bash
php artisan migrate --force
php artisan db:seed --force   # opsional, hanya untuk data awal
```
Pastikan tabel `users`, `site_settings`, `news`, `announcements`, `study_programs`, `facilities`, `quality_documents` muncul di **Table Editor** Supabase. Prosedur lengkap: `docs/supabase-setup.md` dan `docs/database-migration.md`.

### 4.3 Supabase Storage
1. Buka **Storage → New bucket** dan buat **dua bucket privat** (matikan opsi "Public bucket"): `quality-documents` untuk dokumen mutu/akreditasi dan `website-images` untuk gambar website.
2. Aplikasi memilih bucket otomatis dari prefix path melalui `App\Services\PortalStorage` memakai `SUPABASE_SERVICE_ROLE_KEY`: `documents/...` → `quality-documents`; `images/news/...`, `images/programs/...`, `images/facilities/...` → `website-images`.
3. Unduhan dokumen mengambil objek dari bucket privat melalui endpoint `authenticated` lalu mengirim header `Content-Disposition: attachment`; gambar ditampilkan lewat `/media/{path}` yang juga mengambil objek secara privat. Karena bucket private, berkas `draft` **tidak** dapat diakses melalui URL langsung.
4. Untuk memindahkan berkas lama dari lokal: unggah isi `storage/app/private/` ke bucket yang sesuai dengan struktur prefix yang sama (`documents/...` ke `quality-documents`, `images/...` ke `website-images`), lalu ubah `SUPABASE_STORAGE_DRIVER=supabase`.
5. Validasi upload: dokumen `pdf, doc, docx, xls, xlsx, ppt, pptx, zip` maks. 10 MB; gambar `jpg, jpeg, png, webp` maks. 2 MB. Bila driver `supabase` dipilih tetapi URL/service role key kosong, aplikasi melempar error (tidak menulis ke disk lokal).

> Verifikasi: `config/services.php` memiliki `'data_api_enabled' => false`.

## 5. GitHub
```bash
git init
git add .
git commit -m "Initial commit: Portal Penjaminan Mutu"
git remote add origin <URL-REPO>
git push -u origin main
```
Cek sebelum push:
- `.env` **tidak** ikut ter-commit (lihat `.gitignore`).
- Tidak ada API key, token, atau password asli di berkas mana pun.
- `vendor/`, `node_modules/`, `public/build/` terabaikan (Vercel membangun ulang).

## 6. Deploy ke Vercel (Container Runtime: Docker + FrankenPHP)
1. Import repositori GitHub di Vercel dan pastikan **Framework Preset = Container** (dashboard: Settings → General → Framework Preset → Container, atau `vercel project update --framework container --yes`). `vercel.json` berisi `"framework": "container"`; Vercel membangun `Dockerfile` dan melayani `public/` lewat `Caddyfile` + FrankenPHP.
2. **Build Command / Output Directory tidak diisi manual** untuk preset Container. Build image menjalankan `npm run build`, `composer install --no-dev`, `package:discover`, `route:cache`, dan `view:cache` (tanpa `config:cache` agar env var runtime terbaca, dan tanpa `.env` di image).
3. Set **Environment Variables** di dashboard Vercel: `APP_KEY` (hasil `php artisan key:generate` di lokal), `APP_URL` (URL final `https://...vercel.app`), `APP_ENV=production`, `APP_DEBUG=false`, variabel PostgreSQL Supabase (`DB_CONNECTION=pgsql`, `DB_HOST`, `DB_PORT=5432`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSLMODE=require`), `SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=database`, dan variabel Storage (`SUPABASE_STORAGE_DRIVER=supabase`, `SUPABASE_URL`, `SUPABASE_SERVICE_ROLE_KEY`, `SUPABASE_BUCKET_DOCUMENTS=quality-documents`, `SUPABASE_BUCKET_IMAGES=website-images`).
4. Jalankan migration sekali sebagai **release step** dari lokal/CI dengan kredensial Supabase (`php artisan migrate --force`), **bukan** saat startup container.
5. Deploy, lalu uji `/health` (`{"status":"ok"}`), halaman publik (`/`, `/dokumen`), unduhan PDF, login admin/editor, CRUD, dan 403 editor di `/admin/pengguna`.

> Catatan: karena `.env` tidak diunggah dan tidak masuk image, `APP_KEY` dan seluruh kredensial Supabase wajib diisi melalui Vercel Dashboard. Detail lengkap dan pemecahan masalah ada di `docs/vercel-deployment.md`; verifikasi online berstatus **MENUNGGU KONFIGURASI** sampai deployment benar-benar dijalankan dengan akun Vercel.

## 7. Daftar Bukti yang Dikumpulkan
| No | Bukti | Lokasi / Tindakan |
| --- | --- | --- |
| 1 | PRD | `docs/PRD.md` |
| 2 | AGENTS.md & prompt desain | `AGENTS.md`, `docs/prompt-desain.md` |
| 3 | Akun Google Stitch | Tangkapan layar halaman proyek |
| 4 | Desain + ≥2 revisi | Tangkapan layar semua halaman + tabel revisi di `docs/prompt-desain.md` |
| 5 | API key Stitch | Tangkapan layar dengan key **disamarkan** |
| 6 | MCP Stitch → `design/` | Hasil daftar proyek + ekspor `design/` |
| 7 | OpenCode & Laravel 13 | `opencode --version`, repositori Git |
| 8 | Prompt frontend + tangkapan layar 360/1366px | `docs/prompt-frontend.md` |
| 9 | Prompt backend + `php artisan test` | `docs/prompt-backend.md`, hasil test |
| 10 | Akun & proyek Supabase | Tangkapan layar dashboard, **Data API nonaktif** |
| 11 | Migrasi DB & Storage | Tabel di Table Editor, hasil `migrate --seed` |
| 12 | Deploy Vercel | URL online + tautan GitHub + akun uji terpisah |
| — | Pustaka | `libraries.txt` |
| — | Laporan PDF & video demo 5–8 menit | `Laporan_UAS_WEB_<NAMA_NIM>.pdf`, YouTube unlisted/public |

## 8. Pemecahan Masalah
- **500 saat membuka `/`**: jalankan `php artisan migrate --seed` dan `php artisan key:generate`.
- **Slug duplikat**: `SlugHelper::make()` otomatis menambahkan sufiks `-2`, `-3`, dll.
- **Unduhan 404**: pastikan status dokumen `published` dan `published_at <= now()`, serta berkas ada di disk/bucket.
- **Gagal unggah di mode Supabase**: periksa `SUPABASE_SERVICE_ROLE_KEY`, nama bucket, dan izin Storage RLS.
- **Aset CSS/JS belum berubah**: jalankan `npm run build` lalu `php artisan optimize:clear`.
