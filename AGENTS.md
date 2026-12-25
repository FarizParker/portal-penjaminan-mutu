# AGENTS.md — Panduan Agen untuk Portal Penjaminan Mutu

Dokumen ini mengarahkan agen AI (OpenCode / Antigravity) saat mengembangkan proyek **Project 30 — Penjaminan Mutu** agar konsisten dengan `docs/PRD.md` dan soal UAS.

## 1. Konteks Proyek
- Laravel **13**, Blade, Tailwind CSS **v4** (`@tailwindcss/vite`), **Alpine.js** (paket npm).
- Database: MySQL lokal → PostgreSQL Supabase online. **Supabase Data API WAJIB nonaktif**; koneksi DB lewat driver `pgsql` Laravel.
- Berkas: disk `local` (`storage/app/private`) saat development, **Supabase Storage REST API** saat online melalui `App\Services\PortalStorage`.
- Dua role: `admin` (semua modul) dan `editor` (konten: berita, pengumuman, program studi, fasilitas, dokumen mutu). Editor harus mendapat **403** di `/admin/pengguna` dan `/admin/profil`.

## 2. Aturan Keras
1. **Jangan pernah** membuat, membaca untuk ditampilkan, atau meng-commit `.env`, API key, token, atau password sungguhan. Hanya `.env.example` dengan placeholder yang boleh masuk Git.
2. **Jangan** mengaktifkan Supabase Data API. Semua query melalui Eloquent / Query Builder Laravel.
3. **Jangan** mengubah struktur kolom `quality_documents` tanpa memperbarui migrasi, `QualityDocumentRequest`, controller, seeder, dan `docs/PRD.md` secara bersamaan.
4. Setiap konten publik wajib: `slug` unik, validasi server (`FormRequest`), paginasi, dan pemfilteran status `published`.
5. Setiap perubahan perilaku wajib disertai / diuji dengan `php artisan test`.

## 3. Struktur Penting
```
app/
  Http/Controllers/            # Public*, HomeController, ProfileController, MediaController
  Http/Controllers/Admin/      # CRUD + Dashboard + AdminProfileController
  Http/Controllers/Auth/       # LoginController
  Http/Middleware/             # EnsureUserHasRole (alias: role)
  Http/Requests/               # Validasi server per modul
  Models/                      # #[Fillable] Laravel 13 + scope published()/search()/filter()
  Services/PortalStorage.php   # Abstraksi lokal vs Supabase Storage
  Support/                     # SlugHelper, SamplePdf, ContentIcon
bootstrap/app.php              # Registrasi alias middleware 'role'
config/services.php            # services.supabase (data_api_enabled => false)
database/migrations/           # users + 6 tabel konten
database/seeders/DatabaseSeeder.php
resources/views/layouts/       # public.blade.php, admin.blade.php
resources/views/public/        # Halaman publik (tanpa login)
resources/views/admin/         # Dashboard + CRUD
resources/views/auth/          # login.blade.php
routes/web.php                 # Rute publik, login, /admin/*
tests/Feature/                 # 48 feature test (termasuk health check, seeder idempoten, integrasi Supabase Storage via Http::fake)
docs/                          # PRD, prompt-*, PANDUAN, supabase-setup, vercel-deployment, database-migration
design/                        # Ekspor desain Stitch / spesifikasi visual
Dockerfile, Caddyfile,         # Vercel Container Runtime (FrankenPHP, doc root public, pdo_pgsql)
.dockerignore, vercel.json     # framework = container; tanpa .env/secret di image
```

## 4. Konvensi Kode
- Gunakan FormRequest untuk semua input tulis; validasi tidak boleh hanya di sisi klien.
- Gunakan `SlugHelper::make(Model::class, $title)` untuk membuat slug unik.
- Filter status publik memakai scope `published()` (status = `published` **dan** `published_at <= now()`).
- Semua rute admin memakai prefix `/admin`, nama `admin.*`, parameter resource eksplisit via `->parameters([...])`, dan middleware `['auth']`; modul khusus admin dibungkus `middleware('role:admin')`.
- Tampilan memakai komponen Blade bersama: `<x-page-header>`, `<x-badge>`, `<x-empty-state>`, `<x-pagination>`; utilitas Tailwind di `resources/css/app.css`.
- Alpine.js dipakai untuk menu mobile, panel filter, dan konfirmasi hapus; tanpa framework JS tambahan.
- Pesan antarmuka dan validasi berbahasa Indonesia.

## 5. Alur Kerja Agen
1. Baca `docs/PRD.md` sebelum mengubah fitur.
2. Jalankan `php artisan test` sebelum dan sesudah perubahan.
3. Untuk perubahan tampilan, jalankan `npm run build` agar aset Vite produksi mutakhir.
4. Untuk perubahan database, buat migrasi baru + perbarui seeder, lalu `php artisan migrate:fresh --seed` (lokal).
5. Laporkan secara singkat berkas yang diubah, hasil test, dan langkah yang membutuhkan kredensial pengguna (Stitch, Supabase, Vercel, GitHub).

## 6. Bukti Tugas yang Harus Ada
`docs/PRD.md`, `AGENTS.md`, `docs/prompt-desain.md`, `design/`, `docs/prompt-frontend.md`, `docs/prompt-backend.md`, `libraries.txt`, hasil `php artisan test`, `docs/PANDUAN.md`, serta (oleh mahasiswa) tangkapan layar Stitch, API key disamarkan, laporan PDF, dan video demo.
