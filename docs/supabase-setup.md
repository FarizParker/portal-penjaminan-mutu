# Panduan Konfigurasi Supabase — Portal Penjaminan Mutu (Project 30)

Panduan ini menjelaskan konfigurasi **yang benar-benar dipakai** aplikasi: PostgreSQL Supabase lewat driver `pgsql` Laravel (**Data API / PostgREST dimatikan**) dan **dua bucket privat** Supabase Storage melalui `App\Services\PortalStorage`.

Semua kredensial diisi sendiri melalui dashboard Supabase dan `.env` lokal atau Vercel Environment Variables. **Jangan pernah membagikan password database, `anon key`, atau `service_role key` di percakapan, Git, atau source code.**

---

## 1. Buat Proyek Supabase

1. Buka https://supabase.com → **New project**.
2. Isi nama proyek (mis. `portal-penjaminan-mutu`), pilih region terdekat, dan **buat password database**. Simpan password ini di pengelola kata sandi Anda.
3. Tunggu hingga status proyek `Active`.

---

## 2. Matikan Data API (WAJIB)

Aplikasi **tidak** memakai PostgREST (`https://<project>.supabase.co/rest/v1/...`). Seluruh query memakai driver `pgsql` Laravel langsung ke port `5432`.

1. Buka **Project Settings → API**.
2. Matikan / pastikan **Data API (PostgREST)** dalam keadaan **off**.
3. Verifikasi di kode: `config/services.php` memiliki `'data_api_enabled' => false`.

---

## 3. Ambil Kredensial Database (PostgreSQL)

Buka **Project Settings → Database → Connection string**:

- Pilih **Direct connection** (port `5432`), **bukan** Session Pooler / Transaction Pooler (`6543`) untuk migrasi, agar DDL dan migration lock berjalan andal.
- Nilai yang dibutuhkan:

| Variabel | Sumber di Supabase | Contoh (placeholder) |
| --- | --- | --- |
| `DB_CONNECTION` | Selalu `pgsql` | `pgsql` |
| `DB_HOST` | Host Direct connection | `db.xxxxxxxxxxxx.supabase.co` |
| `DB_PORT` | Port Direct connection | `5432` |
| `DB_DATABASE` | Nama database | `postgres` |
| `DB_USERNAME` | User database | `postgres` |
| `DB_PASSWORD` | Password saat membuat proyek | `<isi-sendiri>` |
| `DB_SSLMODE` | Wajib SSL | `require` |

`config/database.php` mendukung **dua cara** pengisian:

1. **Per field** (`DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_SSLMODE`) — **direkomendasikan**.
2. **Satu connection string** `DB_URL`:
   ```dotenv
   DB_URL=postgresql://postgres:<isi-sendiri>@db.xxxxxxxxxxxx.supabase.co:5432/postgres
   DB_SSLMODE=require
   ```
   Jika `DB_URL` diisi, Laravel memakainya dan mengabaikan field host/port/user/password.

---

## 4. Buat Dua Bucket Storage (PRIVATE)

Buka **Storage → New bucket** dan buat **dua bucket** dengan meng **matikan "Public bucket"** untuk keduanya:

| Nama bucket | Isi | Prefix `file_path` / `image_path` | Variabel env |
| --- | --- | --- | --- |
| `quality-documents` | Dokumen mutu & akreditasi (PDF, DOC, XLS, PPT, ZIP) | `documents/...` | `SUPABASE_BUCKET_DOCUMENTS` |
| `website-images` | Gambar website (berita, prodi, fasilitas) | `images/news/...`, `images/programs/...`, `images/facilities/...` | `SUPABASE_BUCKET_IMAGES` |

Kedua bucket **wajib privat**. Publik tidak boleh mengakses URL Storage secara langsung; seluruh unduhan dan gambar melewati rute aplikasi:

- Dokumen: `GET /dokumen/{slug}/unduh` → `PortalStorage::download()` mengambil objek dari `quality-documents` dengan `service_role_key` lalu mengirim `Content-Disposition: attachment`. Hanya dokumen `published` (dan `published_at <= now()`) yang diizinkan.
- Gambar: `GET /media/{path}` → `MediaController` memanggil `PortalStorage::contents()` yang membaca dari `website-images`, lalu mengirim header `Content-Type` gambar.

---

## 5. Ambil Kredensial Storage

Buka **Project Settings → API → Project API keys**:

| Variabel | Sumber | Keterangan |
| --- | --- | --- |
| `SUPABASE_URL` | Project URL | `https://xxxxxxxxxxxx.supabase.co` |
| `SUPABASE_ANON_KEY` | `anon` / `publishable` key | Tidak dipakai untuk operasi privat, tetap didokumentasikan |
| `SUPABASE_SERVICE_ROLE_KEY` | `service_role` / `secret` key | **Rahasia**, dipakai `PortalStorage` untuk upload/baca/hapus; jangan pernah di-commit |
| `SUPABASE_STORAGE_DRIVER` | Selalu `supabase` saat online | `local` hanya untuk development |
| `SUPABASE_BUCKET_DOCUMENTS` | Nama bucket dokumen (alias lama `SUPABASE_DOCUMENTS_BUCKET` juga didukung) | `quality-documents` |
| `SUPABASE_BUCKET_IMAGES` | Nama bucket gambar (alias lama `SUPABASE_IMAGES_BUCKET` juga didukung) | `website-images` |

> **Pencegahan masalah "upload berhasil tetapi file tidak muncul di Supabase":** pastikan `SUPABASE_STORAGE_DRIVER=supabase` benar-benar ada di `.env`/Environment Variables. Jika variabel ini tidak diisi, nilai default adalah `local` sehingga berkas hanya tersimpan di `storage/app/private` dan tidak pernah dikirim ke Supabase Storage. Setelah mengubah `.env`, jalankan `php artisan config:clear`.

---

## 6. Isi `.env` Lokal untuk Mode Online

File `.env` **tidak** ikut Git. Contoh dengan placeholder:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=http://localhost:8000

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

SUPABASE_STORAGE_DRIVER=supabase
SUPABASE_URL=https://xxxxxxxxxxxx.supabase.co
SUPABASE_ANON_KEY=ISI_ANON_KEY
SUPABASE_SERVICE_ROLE_KEY=ISI_SERVICE_ROLE_KEY
SUPABASE_BUCKET_DOCUMENTS=quality-documents
SUPABASE_BUCKET_IMAGES=website-images
```

> Untuk development lokal tanpa Supabase, pakai `DB_CONNECTION=mysql` (atau `sqlite`) dan `SUPABASE_STORAGE_DRIVER=local`; berkas disimpan di `storage/app/private`.

---

## 7. Jalankan Migrasi & Seeder ke Supabase

Dari komputer Anda (dengan `.env` Supabase di atas):

```bash
php artisan config:clear
php artisan migrate --force
php artisan db:seed --force
```

Atau untuk **inicialisasi bersih** (hati-hati: menghapus data yang ada):

```bash
php artisan migrate:fresh --seed --force
```

Seeder membuat 2 akun uji, pengaturan situs, konten awal, dan **8 dokumen PDF valid** yang langsung diunggah ke bucket `quality-documents` melalui `PortalStorage`. Karena seeder memakai `firstOrCreate` (berdasarkan slug/email) dan hanya mengisi kolom `site_settings` yang masih kosong, menjalankannya ulang **tidak membuat duplikasi** dan **tidak menimpa** perubahan profil/konten yang sudah dibuat admin di produksi.

Detail prosedur release ada di `docs/database-migration.md`.

---

## 8. Cara Kerja `PortalStorage` (Ringkas)

| Operasi | Fungsi | Bucket yang dipilih |
| --- | --- | --- |
| Unggah dokumen `upload($file, 'documents')` | `POST /storage/v1/object/quality-documents/documents/<nama>` | `quality-documents` |
| Unggah gambar `upload($file, 'images/news')` | `POST /storage/v1/object/website-images/images/news/<nama>` | `website-images` |
| Unduh dokumen `download('documents/x.pdf', ...)` | `GET /storage/v1/object/authenticated/quality-documents/documents/x.pdf` | `quality-documents` |
| Baca gambar `contents('images/news/x.png')` | `GET /storage/v1/object/authenticated/website-images/images/news/x.png` | `website-images` |
| Hapus `delete($path)` | `DELETE /storage/v1/object/<bucket>/<path>` | sesuai prefix path |
| URL publik `url($path)` | `/media/<path>` (tidak pernah `/object/public/`) | privat |

Pemilihan bucket dilakukan otomatis dari prefix path (`images/` → `website-images`, selain itu → `quality-documents`). Semua request GET/POST/DELETE mengirim header `Authorization: Bearer <service_role_key>` dan `apikey: <service_role_key>` hanya dari backend; secret tidak pernah dikirim ke frontend. Bila `SUPABASE_STORAGE_DRIVER=supabase` tetapi `SUPABASE_URL` atau `SUPABASE_SERVICE_ROLE_KEY` belum diisi, `PortalStorage` melempar `RuntimeException` (tidak jatuh diam-diam ke disk lokal). Objek yang tidak ada di Storage menghasilkan HTTP **404** (bukan 500).

Logging: keberhasilan/gagal upload, unduh, baca gambar, dan hapus dicatat ke channel log Laravel (`storage/logs/laravel.log` atau `stderr` di container) berisi driver/bucket/path/status/ukuran/potongan respons. Nilai `SUPABASE_SERVICE_ROLE_KEY`/`SUPABASE_ANON_KEY` disensor (`[REDACTED]`) dan header `Authorization`/`apikey` tidak pernah dicatat.

### Validasi Upload (Server + `PortalStorage`)
- Dokumen: ekstensi `pdf, doc, docx, xls, xlsx, ppt, pptx, zip`, maksimal **10 MB** (`QualityDocumentRequest` + `PortalStorage::validateUpload`).
- Gambar: ekstensi `jpg, jpeg, png, webp`, maksimal **2 MB** (`NewsRequest`, `FacilityRequest`, `StudyProgramRequest` + `PortalStorage::validateUpload`).
- `file_path` pada `quality_documents` menyimpan path relatif di bucket (mis. `documents/kebijakan-mutu-1766000000-a1b2c3.pdf`), bukan path absolut filesystem.
- Saat `SUPABASE_STORAGE_DRIVER=supabase`, **tidak ada penulisan permanen** ke filesystem lokal — aman untuk Vercel yang read-only.

---

## 9. Verifikasi Manual (Butuh Akun Supabase Anda)

| No | Pemeriksaan | Lokasi | Status |
| --- | --- | --- | --- |
| 1 | Proyek Supabase aktif, Data API nonaktif | Settings → API | MENUNGGU KONFIGURASI |
| 2 | 7 tabel aplikasi terbentuk (`users`, `site_settings`, `news`, `announcements`, `study_programs`, `facilities`, `quality_documents`) | Table Editor | MENUNGGU KONFIGURASI |
| 3 | Bucket `quality-documents` (private) berisi `documents/*.pdf` | Storage | MENUNGGU KONFIGURASI |
| 4 | Bucket `website-images` (private) tersedia | Storage | MENUNGGU KONFIGURASI |
| 5 | `/dokumen` → klik **Unduh** menghasilkan PDF dari Storage | Browser lokal dengan `.env` Supabase | MENUNGGU KONFIGURASI |

> Pengujian otomatis yang **sudah dijalankan** tanpa akun Supabase: `tests/Feature/PortalStorageTest.php` dan `tests/Feature/SupabaseStorageIntegrationTest.php` memverifikasi endpoint (termasuk endpoint `authenticated`), header, pemilihan bucket, validasi, unduhan 404/200, pembacaan gambar, upload/ganti/hapus lewat route admin, serta editor 403 via `Http::fake()` (lihat `docs/PRD.md`). Pengujian terhadap project Supabase nyata tetap berstatus **MENUNGGU KONFIGURASI** sampai kredensial diisi dan tabel di atas diperiksa.
