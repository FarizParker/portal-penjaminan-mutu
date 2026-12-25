# PRD — Portal Penjaminan Mutu Perguruan Tinggi (Project 30)

| Item | Keterangan |
| --- | --- |
| Mata kuliah | WEB — Praktik Berbasis Project (UAS), Semester III |
| Nomor project | 30 — Penjaminan Mutu |
| Institusi contoh | Universitas Nusantara — Unit Penjaminan Mutu |
| Modul khusus | **Dokumen Mutu dan Akreditasi dengan unduhan** (`quality_documents`) |
| Stack | Laravel 13, Blade, Tailwind CSS v4, Alpine.js, MySQL (lokal), PostgreSQL Supabase (online), Supabase Storage, Vercel, GitHub |
| Target pengguna | Masyarakat umum/mahasiswa (publik), Admin, Editor |

---

## 1. Tujuan

Membangun portal informasi penjaminan mutu perguruan tinggi yang dapat diakses publik tanpa login untuk melihat profil, visi misi, berita, pengumuman, program studi, fasilitas, serta **mencari, memfilter, melihat detail, dan mengunduh dokumen mutu & akreditasi yang telah dipublikasikan**. Pengelolaan konten dilakukan melalui panel admin dengan pembagian hak akses `admin` dan `editor`.

---

## 2. Fitur Publik (Tanpa Login)

| Halaman | Rute | Fitur |
| --- | --- | --- |
| Beranda | `/` | Hero, statistik, sambutan penjaminan mutu, dokumen mutu unggulan, berita terbaru, pengumuman, navigasi, footer/kontak |
| Profil & Visi Misi | `/profil` | Sambutan, visi, misi, sejarah, informasi kontak |
| Berita | `/berita`, `/berita/{slug}` | Daftar berita terbit (paginasi), detail berita + berita terkait |
| Pengumuman | `/pengumuman`, `/pengumuman/{slug}` | Daftar pengumuman terbit (paginasi), detail pengumuman |
| Program Studi | `/program-studi`, `/program-studi/{slug}` | Direktori prodi & akreditasi (paginasi), detail prodi |
| Fasilitas | `/fasilitas`, `/fasilitas/{slug}` | Direktori sarana/prasarana (paginasi), detail fasilitas |
| **Dokumen Mutu & Akreditasi** | `/dokumen`, `/dokumen/{slug}`, `/dokumen/{slug}/unduh` | **Pencarian judul/nomor dokumen; filter kategori, tahun, jenis dokumen; paginasi; halaman detail; unduh berkas hanya untuk dokumen `published`** |

Ketentuan publik:
- Hanya konten berstatus `published` (dengan `published_at <= now()`) yang tampil.
- Dokumen `draft` tidak muncul di daftar, tidak dapat dibuka (`404`), dan tidak dapat diunduh (`404`).
- Unduhan mengirim berkas asli dengan header `Content-Disposition: attachment`.

---

## 3. Fitur Admin / Panel Pengelolaan (Harus Login)

| Modul | Rute | Admin | Editor |
| --- | --- | :---: | :---: |
| Dashboard | `/admin` | ✅ | ✅ |
| CRUD Dokumen Mutu & Akreditasi (+ unggah berkas) | `/admin/dokumen` | ✅ | ✅ |
| CRUD Berita | `/admin/berita` | ✅ | ✅ |
| CRUD Pengumuman | `/admin/pengumuman` | ✅ | ✅ |
| CRUD Program Studi | `/admin/program-studi` | ✅ | ✅ |
| CRUD Fasilitas | `/admin/fasilitas` | ✅ | ✅ |
| Profil, Visi & Misi, Kontak | `/admin/profil` | ✅ | ❌ (403) |
| Manajemen Pengguna | `/admin/pengguna` | ✅ | ❌ (403) |
| Login / Logout | `/login`, `/logout` | ✅ | ✅ |

- Middleware `role:admin` (`App\Http\Middleware\EnsureUserHasRole`) mengembalikan **HTTP 403** apabila `editor` mengakses `/admin/pengguna` atau `/admin/profil`.
- Menu khusus admin disembunyikan dari sidebar editor, namun proteksi tetap diterapkan di level rute.

---

## 4. Model Data

Minimal 4 tabel utama selain `users` (aktual: 6 tabel utama):

1. `site_settings` — profil portal, hero, sambutan, visi, misi, sejarah, kontak.
2. `news` — berita (`title`, `slug` unik, `category`, `excerpt`, `body`, `image_path`, `status`, `published_at`, `user_id`).
3. `announcements` — pengumuman (`title`, `slug` unik, `category`, `content`, `status`, `published_at`, `user_id`).
4. `study_programs` — program studi (`name`, `slug` unik, `code`, `degree`, `faculty`, `accreditation`, `head_of_program`, `description`, `image_path`, `is_published`, `user_id`).
5. `facilities` — fasilitas (`name`, `slug` unik, `category`, `location`, `capacity`, `description`, `image_path`, `is_published`, `user_id`).
6. **`quality_documents`** — modul khusus Project 30:

| Kolom | Tipe | Keterangan |
| --- | --- | --- |
| `id` | bigint | PK |
| `user_id` | foreignId nullable | Pembuat dokumen (`nullOnDelete`) |
| `title` | string | Judul dokumen (wajib) |
| `slug` | string unique | Slug unik otomatis dari judul |
| `document_type` | string (index) | Jenis dokumen (mis. Kebijakan Mutu, Manual SPMI) |
| `category` | string (index) | Kategori dokumen (mis. Kebijakan, SPMI, Akreditasi Prodi) |
| `document_number` | string nullable | Nomor dokumen resmi (mis. `KM/UN/01/2025`) |
| `year` | unsignedInteger (index) | Tahun penerbitan (1990–2100) |
| `description` | text nullable | Deskripsi singkat |
| `file_path` | string | Path penyimpanan berkas |
| `file_name` | string | Nama berkas asli saat diunduh |
| `file_size` | unsignedBigInteger nullable | Ukuran berkas (byte) |
| `status` | string(20) default `draft` (index) | `draft` atau `published` |
| `published_at` | timestamp nullable | Waktu publikasi |
| `created_at`, `updated_at` | timestamp | Audit |

### Validasi Server (`QualityDocumentRequest`)
- `title`, `document_type`, `category`, `year`, `status`: wajib.
- `year`: integer 1990–2100.
- `document_number`, `description`: opsional, maks. 100 / 2000 karakter.
- `file`: wajib saat create, opsional saat update; `mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip`; maks. 10240 KB (10 MB).
- Semua daftar publik dan admin menggunakan paginasi (10–12 item per halaman) dan slug unik.

---

## 5. Penyimpanan & Integrasi Supabase

- `App\Services\PortalStorage` menyediakan dua mode:
  - `SUPABASE_STORAGE_DRIVER=local` → disk privat `local` (`storage/app/private`), berkas dilayani melalui `/media/{path}` dan `/dokumen/{slug}/unduh`. Hanya untuk pengembangan lokal.
  - `SUPABASE_STORAGE_DRIVER=supabase` → unggah/unduh/hapus melalui Supabase Storage REST API ke **dua bucket privat**:
    - `quality-documents` (`SUPABASE_BUCKET_DOCUMENTS`) untuk dokumen mutu & akreditasi dengan prefix path `documents/...`.
    - `website-images` (`SUPABASE_BUCKET_IMAGES`) untuk gambar website dengan prefix `images/news/...`, `images/programs/...`, `images/facilities/...`.
  - Pemilihan bucket otomatis berdasarkan prefix path (`images/` → `website-images`, lainnya → `quality-documents`). `file_path` pada `quality_documents` menyimpan path relatif di bucket (bukan path absolut filesystem).
  - Bila driver `supabase` dipilih tetapi `SUPABASE_URL` / `SUPABASE_SERVICE_ROLE_KEY` kosong, aplikasi melempar error (tidak diam-diam menulis ke disk lokal). Objek yang tidak ditemukan di Storage menghasilkan HTTP 404.
  - Kedua bucket bersifat private dan selalu dilayani lewat rute aplikasi (`/dokumen/{slug}/unduh` dan `/media/{path}`); tidak pernah memakai URL `/object/public/`.
- **Supabase Data API dinonaktifkan** (`services.supabase.data_api_enabled = false`); koneksi PostgreSQL memakai driver `pgsql` Laravel langsung (host DB Project Supabase, port 5432, SSL `require`; mendukung `DB_URL` dan `DB_SSLMODE`).
- Kredensial hanya disimpan di `.env` (lokal / Vercel Environment Variables) dan **tidak pernah** dimasukkan ke Git.
- Deploy online memakai Vercel Container Runtime (`Dockerfile` + `Caddyfile` + FrankenPHP), dengan migration dijalankan sekali sebagai proses release (lihat `docs/vercel-deployment.md` dan `docs/database-migration.md`).

---

## 6. Akun Uji (Seeder)

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@portal.ac.id` | `password123` |
| Editor | `editor@portal.ac.id` | `password123` |

Seeder juga membuat pengaturan situs, 3 berita, 3 pengumuman, 4 program studi, 4 fasilitas, dan 8 dokumen mutu (7 `published` + 1 `draft`) lengkap dengan berkas PDF valid yang dapat langsung diunduh.

---

## 7. Kriteria Selesai & Skenario Uji

Minimal 5 feature test; proyek ini menyediakan **48 test (284 assertion)** dalam 10 berkas (`AuthAndRoleTest`, `QualityDocumentTest`, `PublicPagesTest`, `AdminPagesTest`, `PortalStorageTest`, `SupabaseStorageIntegrationTest`, `DatabaseSeederTest`, `HealthCheckTest`, `ContentIconTest`, `ExampleTest`) yang mencakup 7 skenario wajib:

1. Admin dapat login dan membuka dashboard.
2. Editor dapat login dan membuka dashboard.
3. Tamu (guest) dapat melihat daftar & detail dokumen terpublikasi.
4. Tamu dapat mengunduh dokumen terpublikasi (header `attachment`, konten PDF).
5. Editor mendapat **HTTP 403** saat mengakses manajemen pengguna.
6. Admin dapat menambah dokumen mutu baru (validasi + unggah berkas).
7. Dokumen `draft` tidak dapat diakses publik (`404` pada daftar, detail, dan unduhan).

Kriteria tambahan:
- ✅ Responsif pada lebar **360 px** (mobile, menu hamburger Alpine.js) dan **1366 px** (desktop).
- ✅ Validasi sisi server, paginasi, slug unik pada seluruh konten publik.
- ✅ Health check `GET /health` → HTTP 200 `{"status":"ok"}` tanpa login dan tanpa query database.
- ✅ `php artisan test` lulus seluruhnya (diuji lokal dengan SQLite in-memory + `Http::fake` untuk Supabase Storage).
- ✅ Tidak ada `.env`, API key, atau password yang di-commit ke GitHub.
- ⏳ Koneksi nyata ke PostgreSQL Supabase, upload/unduh/delete bucket nyata, build image Docker, dan deploy Vercel **belum diuji** karena membutuhkan kredensial/akses akun serta Docker/Vercel CLI (status: `MENUNGGU KONFIGURASI`).

---

## 8. Alur Deployment

1. **Lokal**: MySQL/SQLite + `php artisan migrate --seed` + `npm run build` + `php artisan serve` (`SUPABASE_STORAGE_DRIVER=local`).
2. **Supabase**: ikuti `docs/supabase-setup.md` — buat project, **nonaktifkan Data API**, siapkan koneksi `DB_CONNECTION=pgsql` (`DB_SSLMODE=require` atau `DB_URL`), buat **dua bucket privat** `quality-documents` dan `website-images`, isi variabel `SUPABASE_*`, lalu jalankan migration release (`php artisan migrate --force`, lihat `docs/database-migration.md`).
3. **GitHub**: inisialisasi repo, pastikan `.gitignore` mengecualikan `.env`, `vendor/`, `node_modules/`, `public/build/`.
4. **Vercel**: ikuti `docs/vercel-deployment.md` — import repo dengan **Framework Preset = Container** (`Dockerfile` + `Caddyfile` FrankenPHP, `vercel.json`), isi Environment Variables (tanpa `.env` di image), deploy, lalu uji `/health`, halaman publik, unduhan dokumen, login admin/editor, CRUD, dan 403 editor di `/admin/pengguna`.
