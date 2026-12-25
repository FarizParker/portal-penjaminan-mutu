# PROMPT OPENCODE – INTEGRASI SUPABASE DAN VERCEL

Saya sedang mengembangkan proyek UAS Praktik WEB dengan identitas:

- Nama: M. Fariz Lutfi
- NIM: C030325126
- Absen: 30
- Project: Portal Penjaminan Mutu
- Framework: Laravel 13
- Frontend: Blade, Tailwind CSS, Alpine.js
- Database lokal: MySQL
- Database online: PostgreSQL Supabase
- File Storage: Supabase Storage
- Deployment: Vercel

Tugas Anda adalah menyiapkan proyek Laravel agar dapat terhubung ke Supabase dan di-deploy ke Vercel.

## A. Integrasi Supabase

1. Konfigurasikan Laravel menggunakan PostgreSQL.
2. Pastikan konfigurasi DB_URL dan DB_SSLMODE dapat digunakan.
3. Pastikan semua migration kompatibel dengan PostgreSQL.
4. Pastikan seluruh tabel proyek dapat dibuat melalui migration.
5. Siapkan seeder untuk data awal.
6. Integrasikan Supabase Storage untuk menyimpan gambar dan dokumen PDF.
7. Gunakan bucket quality-documents untuk dokumen mutu dan akreditasi.
8. Gunakan bucket terpisah untuk gambar website jika diperlukan.
9. Pastikan file_path pada quality_documents menyimpan lokasi file di Storage.
10. Jangan menyimpan file upload permanen pada filesystem lokal Vercel.
11. Siapkan konfigurasi keamanan file dan validasi upload.
12. Jangan menonaktifkan validasi atau middleware keamanan.

## B. Persyaratan Database

Pastikan tabel berikut tersedia:

- users
- news
- announcements
- study_programs
- facilities
- quality_documents
- site_settings

Pertahankan sistem role admin dan editor.

Editor harus mendapatkan HTTP 403 ketika mencoba mengakses manajemen pengguna.

## C. Konfigurasi Vercel

Siapkan konfigurasi deployment Laravel 13 menggunakan Docker dan FrankenPHP sesuai dokumentasi Vercel terbaru.

Buat dan konfigurasi:

- Dockerfile
- Caddyfile
- vercel.json
- .dockerignore

Pastikan:

1. Root aplikasi mengarah ke folder public.
2. Semua route Laravel berfungsi.
3. Asset frontend dapat diakses.
4. APP_KEY dibaca dari environment variables.
5. APP_DEBUG=false pada production.
6. Database menggunakan Supabase PostgreSQL.
7. File upload menggunakan Supabase Storage.
8. Tidak ada password atau API key yang ditulis langsung dalam source code.
9. Jangan memasukkan .env ke GitHub atau Docker image.
10. Sediakan endpoint health check.

## D. Deployment

Buat panduan lengkap:

1. Membuat proyek Supabase.
2. Mengambil connection string PostgreSQL.
3. Membuat bucket Storage.
4. Mengisi Environment Variables Vercel.
5. Menghubungkan repository GitHub.
6. Melakukan deployment.
7. Menjalankan migration dan seeder sebagai proses release.
8. Melakukan pengujian website online.

Jangan mengklaim deployment berhasil sebelum benar-benar diuji.

## E. Dokumentasi

Buat file:

- docs/supabase-setup.md
- docs/vercel-deployment.md
- docs/database-migration.md

Tuliskan seluruh langkah dengan jelas untuk pemula.

PENTING:
Jangan mengubah desain UI yang sudah dibuat. Jangan menghapus fitur yang sudah berjalan. Jangan mengganti Laravel dengan framework lain. Lakukan pemeriksaan kompatibilitas sebelum mengubah konfigurasi dan laporkan setiap kesalahan yang ditemukan.

Jangan meminta saya membagikan password database atau secret key ke percakapan. Gunakan placeholder dan arahkan saya mengisinya sendiri melalui dashboard masing-masing layanan.