# Portal Penjaminan Mutu Perguruan Tinggi

Aplikasi web **Project 30 — Penjaminan Mutu** (UAS Praktik Web Semester III): portal institusi dengan modul khusus **Dokumen Mutu dan Akreditasi dengan unduhan**.

**Stack:** Laravel 13 · Blade · Tailwind CSS v4 · Alpine.js · MySQL (lokal) → PostgreSQL Supabase + Supabase Storage (online) · Vercel · GitHub.

## Fitur Utama
- **Publik (tanpa login):** Beranda, Profil & Visi Misi, Berita, Pengumuman, Program Studi, Fasilitas, dan **Katalog Dokumen Mutu** (cari judul/nomor, filter kategori/tahun/jenis, detail, unduh dokumen `published`).
- **Admin & Editor:** Dashboard + CRUD seluruh konten; **khusus admin:** Profil/Visi Misi & Manajemen Pengguna. Editor mendapat **HTTP 403** pada rute khusus admin.
- **Keamanan:** validasi server (`FormRequest`), slug unik, paginasi, status `draft` tersembunyi dari publik, Supabase Data API dinonaktifkan.

## Mulai Cepat
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# atur DB_* di .env (MySQL lokal)
php artisan migrate --seed
npm run build
php artisan serve
```
Akun uji: `admin@portal.ac.id` / `password123` (admin) · `editor@portal.ac.id` / `password123` (editor).

## Pengujian
```bash
php artisan test
```
48 test lulus (284 assertion) — mencakup health check, login/role, CRUD dokumen, seeder idempoten, dan integrasi Supabase Storage via `Http::fake`.

## Dokumentasi
- [`docs/PRD.md`](docs/PRD.md) — Product Requirement Document
- [`AGENTS.md`](AGENTS.md) — pedoman agen AI
- [`docs/prompt-desain.md`](docs/prompt-desain.md), [`docs/prompt-frontend.md`](docs/prompt-frontend.md), [`docs/prompt-backend.md`](docs/prompt-backend.md)
- [`docs/PANDUAN.md`](docs/PANDUAN.md) — instalasi, Supabase (Data API nonaktif), Storage, GitHub, Vercel
- [`docs/supabase-setup.md`](docs/supabase-setup.md) — konfigurasi PostgreSQL + dua bucket Storage privat
- [`docs/vercel-deployment.md`](docs/vercel-deployment.md) — deploy Docker + FrankenPHP di Vercel Container Runtime
- [`docs/database-migration.md`](docs/database-migration.md) — migration release PostgreSQL & seeder aman
- [`design/`](design/) — spesifikasi & tempat ekspor desain Stitch
- [`libraries.txt`](libraries.txt) — daftar pustaka

> Jangan pernah meng-commit `.env`, API key, atau password sungguhan.
