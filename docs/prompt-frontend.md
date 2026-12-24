# Prompt Frontend (Bangun Halaman Publik & Tampilan)

> Prompt ini dipakai untuk membangun lapisan tampilan Laravel 13 + Blade + Tailwind CSS v4 + Alpine.js berdasarkan `docs/PRD.md` dan desain di `design/`.

```text
Kamu adalah agen frontend untuk proyek Laravel 13 "Portal Penjaminan Mutu Perguruan Tinggi" (Project 30).
Baca AGENTS.md dan docs/PRD.md terlebih dahulu. Jangan mengubah logika bisnis/controller kecuali untuk menyambung data ke view.

Stack: Blade, Tailwind CSS v4 (@tailwindcss/vite), Alpine.js (resources/js/app.js). Vite build wajib sukses (npm run build).

Desain: ikuti palet Navy (#0B1B34 / #13294B), Emas (#E9B14B), Putih, abu terang; tipografi Inter/Plus Jakarta Sans; kartu border tipis sudut 12–16px; responsif 360px dan 1366px; bahasa Indonesia.

Buat:
1. resources/css/app.css — @import "tailwindcss"; @theme dengan warna navy-950/900/800/700, gold-400/500/100, ink-900/600, surface; komponen .container-portal, .card, .btn-primary, .btn-gold, .btn-secondary, .btn-danger, .form-label, .form-input, .form-error, .section-title, .prose-portal.
2. resources/js/app.js — impor dan start Alpine.js.
3. resources/views/components/ — page-header.blade.php, badge.blade.php (tone: navy/gold/sky/slate/green/rose), empty-state.blade.php, pagination.blade.php (memakai ->withQueryString()).
4. resources/views/layouts/public.blade.php — top bar kontak, header sticky + navigasi desktop & menu hamburger Alpine.js, @yield('content'), footer dengan alamat/telepon/email/jam layanan dan tautan masuk admin.
5. resources/views/layouts/admin.blade.php — sidebar drawer Alpine.js (menu utama + grup "Khusus Admin" hanya untuk admin), header dengan tombol buka menu & form logout, notifikasi session success/error.
6. resources/views/auth/login.blade.php — form login dua kolom, tampilkan error validasi, catatan akun uji.
7. resources/views/public/:
   - home.blade.php (hero, statistik, sambutan, dokumen unggulan, berita, pengumuman)
   - profile.blade.php (sambutan, visi, misi, sejarah, kontak)
   - news/index.blade.php & news/show.blade.php
   - announcements/index.blade.php & announcements/show.blade.php
   - study-programs/index.blade.php & study-programs/show.blade.php
   - facilities/index.blade.php & facilities/show.blade.php
   - documents/index.blade.php — panel pencarian q (judul/nomor) + filter category, document_type, year; pada mobile panel dapat dilipat dengan Alpine.js; tombol Terapkan Filter & Reset Filter; grid kartu dokumen dengan tombol Lihat Detail dan Unduh; paginasi.
   - documents/show.blade.php — deskripsi, panel berkas + tombol Unduh Dokumen, sidebar metadata + dokumen terkait.
8. Semua gambar memakai app(\App\Services\PortalStorage::class)->url($path); semua tautan memakai route() dengan nama rute yang sudah ada di routes/web.php.
9. Pastikan tidak ada tautan route('admin.*') yang belum terdefinisi, tidak ada konten draft yang tampil, dan tidak ada horizontal overflow pada 360px (tabel admin dibungkus overflow-x-auto).

Setelah selesai: jalankan npm run build dan php artisan test, lalu laporkan hasilnya.
```

## Catatan Implement Aktual
- `@tailwindcss/vite` aktif di `vite.config.js`; aset produksi dibangun ke `public/build/`.
- Menu mobile publik & admin memakai `x-data` Alpine.js; filter katalog dokumen memakai `x-data="{ filtersOpen: false }"` dengan tombol `lg:hidden`.
- Komponen bersama dipakai lintas halaman agar konsisten.
