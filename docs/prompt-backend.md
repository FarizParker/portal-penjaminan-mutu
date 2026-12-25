# Prompt Backend (Migration, Login, Role, CRUD & Modul Khusus)

> Prompt ini dipakai untuk membangun lapisan data, autentikasi, otorisasi, validasi, CRUD admin, seeder, dan pengujian otomatis berdasarkan `docs/PRD.md`.

```text
Kamu adalah agen backend untuk proyek Laravel 13 "Portal Penjaminan Mutu Perguruan Tinggi" (Project 30).
Baca AGENTS.md dan docs/PRD.md terlebih dahulu. Supabase Data API DILARANG dipakai; koneksi database memakai driver Laravel (mysql lokal / pgsql Supabase).

Buat:
1. Migrasi: users (+ kolom role enum-like string default 'editor'), site_settings, news, announcements, study_programs, facilities, quality_documents (kolom persis PRD: user_id, title, slug unique, document_type, category, document_number, year, description, file_path, file_name, file_size, status, published_at, timestamps).
2. Model dengan atribut #[Fillable] (Laravel 13), relasi user/author, scope published() (status='published' AND published_at <= now()), scope search() dan scope filter() untuk katalog dokumen.
3. App\Support\SlugHelper::make(Model::class, $title) untuk slug unik; App\Support\SamplePdf untuk menghasilkan PDF Valid kecil bagi seeder.
4. App\Services\PortalStorage: mode 'local' (disk privat local, storage/app/private) dan mode 'supabase' (REST API upload/download/delete ke bucket Supabase Storage). Jangan pernah menyimpan kredensial di kode.
5. config/services.php: services.supabase dengan url, anon_key, service_role_key, bucket, storage_driver, dan 'data_api_enabled' => false.
6. App\Http\Middleware\EnsureUserHasRole + alias 'role' di bootstrap/app.php; jika role tidak cocok -> abort(403).
7. FormRequest untuk seluruh input tulis: QualityDocumentRequest, NewsRequest, AnnouncementRequest, StudyProgramRequest, FacilityRequest, UserRequest, SiteSettingRequest. Validasi server penuh termasuk file mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip max:10240 KB untuk dokumen mutu.
8. Controller:
   - Public: HomeController, ProfileController, PublicNewsController, PublicAnnouncementController, PublicStudyProgramController, PublicFacilityController, PublicQualityDocumentController (index dengan search q + filter category/document_type/year + paginasi withQueryString; show; download published-only dengan response()->download / stream), MediaController.
   - Auth: LoginController (create/store/destroy, throttle:6,1).
   - Admin: DashboardController, AdminQualityDocumentController, AdminNewsController, AdminAnnouncementController, AdminStudyProgramController, AdminFacilityController, AdminUserController, AdminProfileController.
9. routes/web.php: rute publik tanpa auth; /login & /logout; grup /admin dengan middleware ['auth']; resource dengan ->names([...]) Inggris dan ->parameters([...]) eksplisit agar binding model bekerja pada nama rute Indonesia; grup 'role:admin' untuk /admin/profil dan /admin/pengguna (editor -> 403).
10. DatabaseSeeder: akun admin@portal.ac.id & editor@portal.ac.id (password123), site_settings, berita, pengumuman, prodi, fasilitas, 8 quality_documents (7 published + 1 draft) beserta berkas PDF valid.
11. Feature test minimal 5 (targetkan >15): login admin, login editor, guest lihat dokumen terbit, guest unduh dokumen terbit, editor 403 di manajemen pengguna, admin tambah dokumen, draft tidak dapat diakses publik; tambahkan uji search/filter, validasi, update/delete, dan render seluruh halaman admin.
12. phpunit.xml memakai sqlite :memory: untuk pengujian cepat. Jalankan php artisan migrate:fresh --seed dan php artisan test hingga seluruh test lulus.
```

## Ringkasan Hasil Implementasi
- **48 feature test** lulus di `tests/Feature/` (termasuk health check `/health`, seeder idempoten yang tidak menimpa data produksi, dan integrasi Supabase Storage dua bucket via `Http::fake`).
- `quality_documents` memiliki seluruh kolom sesuai PRD; slug unik; publikasi hanya lewat `published()`.
- Unduhan dokumen draft mengembalikan `404`; editor pada `/admin/pengguna` dan `/admin/profil` mengembalikan `403`.
- `PortalStorage` memisahkan penyimpanan lokal dan Supabase Storage dua bucket privat (`quality-documents`, `website-images`), memakai endpoint `authenticated` untuk baca/unduh, dan melempar error bila mode Supabase tanpa kredensial; `data_api_enabled => false`.
- Dokumentasi deployment terpisah: `docs/supabase-setup.md`, `docs/vercel-deployment.md`, `docs/database-migration.md`, `docs/prompt-deployment.md`.
