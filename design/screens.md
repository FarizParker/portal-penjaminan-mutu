# Daftar Layar & Alur Navigasi

Catatan: spesifikasi ini diimplementasikan pada `resources/views/` dan menjadi acuan saat menjalankan prompt di Google Stitch.

## Publik (Tanpa Login)

| # | Layar | Desktop 1366px | Mobile 360px |
| --- | --- | --- | --- |
| 1 | Beranda `/` | Navbar horizontal + hero 2 kolom + katalog mengambang; statistik 4 kolom; dokumen 4 kolom; berita 2 kolom + pengumuman | Navbar hamburger; hero 1 kolom; statistik 2 kolom; dokumen/berita 1 kolom |
| 2 | Profil `/profil` | Konten 2/3 + sidebar kontak 1/3 | 1 kolom bertumpuk |
| 3 | Berita `/berita` + detail | Grid 3 kolom; detail 2/3 + sidebar 1/3 | Grid 1 kolom |
| 4 | Pengumuman `/pengumuman` + detail | Daftar baris penuh; detail max-w-3xl | 1 kolom |
| 5 | Program Studi `/program-studi` + detail | Grid 3 kolom; detail + info singkat | 1 kolom |
| 6 | Fasilitas `/fasilitas` + detail | Grid 3 kolom; detail + info singkat | 1 kolom |
| 7 | **Dokumen Mutu `/dokumen`** | Panel filter 4 kolom + grid kartu 3 kolom | Tombol `Tampilkan Filter` (Alpine), form filter tersembunyi default, grid 1 kolom |
| 8 | **Detail Dokumen `/dokumen/{slug}`** | Deskripsi + panel unduh 2/3, metadata + terkait 1/3 | 1 kolom, tombol unduh penuh |
| 9 | Login `/login` | Branding kiri 50% + form kanan 50% | Form penuh + tautan kembali ke publik |

## Admin (Login Required)

| # | Layar | Desktop 1366px | Mobile 360px |
| --- | --- | --- | --- |
| 10 | Dashboard `/admin` | Sidebar tetap 288px + konten; kartu statistik 4 kolom | Sidebar drawer Alpine + statistik 1–2 kolom |
| 11 | CRUD Dokumen / Berita / Pengumuman / Prodi / Fasilitas / Pengguna | Tabel `overflow-x-auto` + aksi Ubah/Hapus | Tabel digulir horizontal, tombol tambah di atas |
| 12 | Form CRUD | Form 2 kolom (`max-w-4xl`) | Form 1 kolom |
| 13 | Profil & Visi Misi (khusus admin) | Form bertahap dengan pemisah | 1 kolom |

## Daftar Revisi Desain (Minimal 2)
1. **Revisi 1** — Kontras tombol "Unduh" dinaikkan ke emas (`#E9B14B`) dengan ikon panah; badge tahun/jenis/kategori dirapikan agar tidak bertumpuk pada 360px.
2. **Revisi 2** — Panel filter katalog dibuat collapsible di mobile via Alpine.js; sidebar admin diubah menjadi drawer di mobile agar konten tidak tertutup pada 360px dan tetap stabil pada 1366px.
