# Panduan Migration & Seeder PostgreSQL (Supabase) — Project 30

Dokumen ini menjelaskan struktur migration, kompatibilitas PostgreSQL, perintah release, dan pencegahan duplikasi data pada **Portal Penjaminan Mutu**.

---

## 1. Daftar Migration

Seluruh migration memakai tipe standar Laravel Blueprint (`id`, `string`, `text`, `longText`, `unsignedInteger`, `unsignedBigInteger`, `timestamp`, `foreignId`, index/unique) yang **kompatibel dengan PostgreSQL** (tidak ada `enum` MySQL, tidak ada `unsigned` kolom integer MySQL).

| Berkas | Tabel yang dibuat |
| --- | --- |
| `0001_01_01_000000_create_users_table.php` | `users`, `password_reset_tokens`, `sessions` |
| `0001_01_01_000001_create_cache_table.php` | `cache`, `cache_locks` |
| `0001_01_01_000002_create_jobs_table.php` | `jobs`, `job_batches`, `failed_jobs` |
| `2026_01_01_000001_create_site_settings_table.php` | `site_settings` |
| `2026_01_01_000002_create_news_table.php` | `news` |
| `2026_01_01_000003_create_announcements_table.php` | `announcements` |
| `2026_01_01_000004_create_study_programs_table.php` | `study_programs` |
| `2026_01_01_000005_create_facilities_table.php` | `facilities` |
| `2026_01_01_000006_create_quality_documents_table.php` | **`quality_documents`** (modul khusus Project 30) |

Tabel utama aplikasi (7): `users`, `site_settings`, `news`, `announcements`, `study_programs`, `facilities`, `quality_documents`.

Kolom `quality_documents` sesuai PRD dan tidak diubah oleh konfigurasi deployment: `id`, `user_id`, `title`, `slug` (unique), `document_type`, `category`, `document_number`, `year`, `description`, `file_path`, `file_name`, `file_size`, `status`, `published_at`, `created_at`, `updated_at`.

---

## 2. Konfigurasi Koneksi PostgreSQL

`config/database.php` connection `pgsql` mendukung:

- `DB_URL` (opsional, connection string penuh)
- `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- `DB_SSLMODE` (untuk Supabase: `require`)

Contoh `.env` / Environment Variables:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=db.xxxxxxxxxxxx.supabase.co
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres
DB_PASSWORD=ISI_PASSWORD_DATABASE_SUPABASE
DB_SSLMODE=require
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

> **Supabase Data API tetap dimatikan.** Migration dijalankan lewat driver `pgsql`, bukan REST API.

---

## 3. Perintah Migration (Production)

Jalankan **satu kali** sebagai proses **release**, dari mesin/CI yang memiliki kredensial Supabase:

```bash
php artisan migrate --force
```

- `--force` **wajib** pada `APP_ENV=production` agar Laravel tidak meminta konfirmasi interaktif.
- Migration bersifat **idempoten**: tabel `migrations` mencatat batch yang sudah dijalankan, sehingga perintah ulang tidak membuat tabel duplikat.

### Inisialisasi pertama kali (opsional)
```bash
php artisan migrate:fresh --seed --force
```
⚠️ `migrate:fresh` **menghapus seluruh tabel** sebelum membuat ulang. **Jangan** dijalankan pada database produksi yang sudah berisi data pengguna/dokumen.

---

## 4. Seeder Aman (Tanpa Duplikasi)

`DatabaseSeeder` memakai `firstOrCreate` untuk:
- 2 akun (`admin@portal.ac.id`, `editor@portal.ac.id`)
- `site_settings`
- berita, pengumuman, program studi, fasilitas (kunci `slug`)
- dokumen mutu (kunci `slug`; melewati pembuatan PDF bila slug sudah ada)

Perintah:
```bash
php artisan db:seed --force
```
Aman dijalankan ulang: tidak menghapus perubahan konten yang dibuat admin, **tidak** menimpa dokumen yang sudah ada, tidak mereset akun yang sudah ada, dan hanya mengisi kolom `site_settings` yang masih kosong (nilai profil yang sudah diubah admin tidak ditimpa). Perilaku ini diuji di `tests/Feature/DatabaseSeederTest.php`. Seeder **hanya untuk data awal**; pada environment produksi yang sudah dipakai, jalankan `migrate --force` saja tanpa `--seed`.

---

## 5. Pemisahan Release Migration dari Startup Container

**Aturan penting:** `Dockerfile` / `Caddyfile` **TIDAK** menjalankan `php artisan migrate` saat container start.

Alasan:
- Vercel Container Runtime dapat menjalankan **beberapa instance** secara bersamaan (scale up/down). Jika setiap instance menjalankan migration saat startup, akan terjadi race condition / lock conflict di PostgreSQL.
- Startup.container harus cepat dan hanya menyajikan HTTP (`/health` tidak bergantung pada DB).

### Alur yang benar
1. **Build image** (Vercel Container Runtime dari `Dockerfile`) → hanya komposer, npm build, route/view cache. **Tidak ada config:cache** agar Environment Variables Vercel tetap terbaca saat runtime.
2. **Release step** (dijalankan **sekali** sebelum/bersamaan dengan deploy, dari lokal atau CI):
   ```bash
   php artisan migrate --force
   ```
   Bila ini deployment pertama dan ingin data contoh:
   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   ```
3. **Deploy/aktifkan container** → `GET /health` mengembalikan `{"status":"ok"}` (tidak menyentuh DB).
4. **Uji aplikasi**: `/`, `/dokumen`, `/dokumen/{slug}/unduh`, `/login`.

### Contoh GitHub Actions (opsional, sekali per deploy)
Buat `.github/workflows/release-migrate.yml` dengan `workflow_dispatch` atau dipicu setelah deploy, berisi langkah:
```yaml
- run: composer install --no-dev --prefer-dist --optimize-autoloader
- run: php artisan migrate --force
env:
  APP_ENV: production
  DB_CONNECTION: pgsql
  DB_HOST: ${{ secrets.DB_HOST }}
  DB_PORT: 5432
  DB_DATABASE: postgres
  DB_USERNAME: postgres
  DB_PASSWORD: ${{ secrets.DB_PASSWORD }}
  DB_SSLMODE: require
```
Semua nilai rahasia disimpan di **GitHub Secrets / Vercel Environment Variables**, bukan di file repository.

---

## 6. Verifikasi Setelah Migration

| Pemeriksaan | Perintah / Lokasi | Status saat ini |
| --- | --- | --- |
| Migration lokal (SQLite/MySQL) + seluruh feature test | `php artisan test` | **SELESAI** (48 test lulus, 284 assertion) |
| Idempotensi seeder & perlindungan data yang sudah diubah | `tests/Feature/DatabaseSeederTest.php` | **SELESAI** |
| Kompatibilitas DDL PostgreSQL (tipe standar, `DB_URL` + `DB_SSLMODE`, `whereLike` → `ILIKE`) | Inspeksi `database/migrations/*`, `config/database.php`, `app/Models/QualityDocument.php` | **SELESAI** |
| 7 tabel dibuat di Supabase PostgreSQL | `php artisan migrate --force` + Supabase Table Editor | **MENUNGGU KONFIGURASI** (butuh kredensial Supabase) |
| Seeder dijalankan di Supabase tanpa duplikasi | `php artisan db:seed --force` | **MENUNGGU KONFIGURASI** |
