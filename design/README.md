# Design / Ekspor Google Stitch

Folder ini menampung hasil ekspor desain dari Google Stitch melalui MCP (`design/` pada Tugas 6). Karena ekspor memerlukan akun, API key, dan koneksi MCP Stitch di Antigravity IDE yang dijalankan dari akun mahasiswa, **file JSON/screenshot dari Stitch belum dapat dihasilkan otomatis** oleh agen di lingkungan ini.

Sebagai gantinya, tersedia spesifikasi desain yang menjadi acuan implementasi Blade/Tailwind:

| Berkas | Isi |
| --- | --- |
| `design-tokens.json` | Palet warna, tipografi, radius, spacing, komponen |
| `screens.md` | Daftar layar desktop (1366px) & mobile (360px) beserta alur navigasi dan catatan revisi |

## Cara Melengkapi Bukti Tugas 3–6
1. Buat akun Google Stitch → tangkapan layar halaman proyek (`docs/screenshots/stitch-project.png`).
2. Jalankan `docs/prompt-desain.md` di Stitch → tangkapan layar semua halaman + lakukan minimal 2 revisi sesuai tabel revisi di prompt.
3. Buat API key Stitch → tangkapan layar dengan **key disamarkan** (`docs/screenshots/stitch-api-key.png`).
4. Hubungkan MCP Stitch ke Antigravity IDE, jalankan perintah daftar proyek Stitch, lalu ekspor hasilnya ke folder `design/` (mis. `stitch-projects.json`, `screens/*.png`).

> Jangan pernah menyimpan API key asli di repositori ini.
