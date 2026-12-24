# Prompt Desain (Google Stitch)

> Salin prompt di bawah ke Google Stitch untuk menghasilkan desain portal. Simpan tangkapan layar proyek, semua halaman, daftar revisi, dan API key (disamarkan) sebagai bukti Tugas 3–5. Hasil ekspor MCP disimpan di `design/`.

## Prompt Utama

```text
Rancang sebuah website portal institusi "Portal Penjaminan Mutu Perguruan Tinggi" (Universitas Nusantara) untuk tugas Praktik Web Semester III, Project 30: Penjaminan Mutu.

Gaya visual:
- Profesional, bersih, berwibawa (institusi pendidikan tinggi), palet Navy Gelap (#0B1B34), Navy Menengah (#13294B), Emas (#E9B14B), Putih (#FFFFFF), permukaan abu terang (#F7F8FA), teks gelap (#111827).
- Tipografi modern sans-serif: Inter / Plus Jakarta Sans; judul tebal dengan hierarki jelas.
- Kartu berbordir tipis dengan sudut membulat (12–16px), bayangan lembut, aksen garis emas pada modul unggulan.
- Hero gelap dengan gradien halus, komponen katalog dokumen mengambang di sisi kanan, tombol utama emas.
- Responsif penuh: rapi pada 360px (mobile, hamburger menu) dan 1366px (desktop, navigasi horizontal).

Halaman Publik (tanpa login):
1. Beranda: top bar kontak, navbar (Beranda, Profil, Berita, Pengumuman, Program Studi, Fasilitas, tombol Dokumen Mutu), hero, 4 kartu statistik, sambutan penjaminan mutu, katalog dokumen unggulan, berita terbaru + pengumuman, footer kontak.
2. Profil & Visi Misi: sambutan, kartu Visi dan Misi, sejarah, sidebar kontak dan ajakan membuka katalog.
3. Berita (daftar + detail): grid kartu berita dengan gambar, kategori, tanggal, ringkasan; halaman detail artikel + sidebar berita lainnya.
4. Pengumuman (daftar + detail): daftar baris beraksen garis emas, label kategori Umum/Penting.
5. Program Studi (daftar + detail): kartu prodi dengan jenjang & akreditasi, detail informasi prodi.
6. Fasilitas (daftar + detail): kartu sarana/prasarana dengan kategori, lokasi, kapasitas.
7. DOKUMEN MUTU & AKREDITASI (modul khusus, paling menonjol):
   - Header halaman katalog.
   - Panel pencarian judul/nomor dokumen + filter Kategori, Jenis Dokumen, Tahun Terbit, tombol Terapkan Filter / Reset Filter, jumlah hasil.
   - Grid kartu dokumen: ikon berkas, badge tahun/jenis/kategori, judul, nomor dokumen, deskripsi singkat, tombol "Lihat Detail" dan "Unduh".
   - Halaman detail dokumen: deskripsi, panel berkas (nama file, format, ukuran, tombol "Unduh Dokumen"), sidebar informasi (nomor, jenis, kategori, tahun, tanggal publikasi, pembuat) dan dokumen terkait.
8. Halaman Login Administrator: dua kolom (kiri branding navy + teks area terbatas, kanan form email/password + catatan akun uji).

Halaman Admin (setelah login):
9. Dashboard: banner sambutan, kartu statistik, tabel dokumen terbaru.
10. Form/daftar CRUD untuk Dokumen Mutu, Berita, Pengumuman, Program Studi, Fasilitas, Profil & Visi Misi, dan Manajemen Pengguna (khusus admin).
11. Sidebar navigasi gelap dengan menu utama + grup "Khusus Admin", header dengan tombol menu mobile, tabel responsif dengan aksi Ubah/Hapus.

Bahasa antarmuka: Bahasa Indonesia.
Keluarkan desain untuk desktop 1366px dan mobile 360px pada setiap halaman.
```

## Daftar Revisi (Minimal 2)

| Revisi | Perubahan yang Diminta | Alasan |
| --- | --- | --- |
| 1 | Perbesar kontras tombol "Unduh" pada kartu dokumen dan tambahkan ikon panah unduh; rapikan jarak badge kategori/jenis agar tidak bertumpuk pada 360px. | Tombol unduh adalah fungsi utama modul khusus dan harus mudah ditemukan di mobile. |
| 2 | Tambahkan panel filter yang dapat dilipat (`Tampilkan Filter`) pada layar mobile; sesuaikan sidebar admin agar tidak menutupi konten pada 1366px dan berubah menjadi drawer pada 360px. | Memenuhi kriteria responsivitas 360px & 1366px untuk katalog dan panel admin. |

> Setelah revisi, ekspor desain melalui MCP Stitch ke folder `design/` dan simpan tangkapan layar hasil akhir ke `docs/screenshots/` (jika tersedia). API key Stitch wajib disamarkan pada tangkapan layar.
