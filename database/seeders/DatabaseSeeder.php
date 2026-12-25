<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\QualityDocument;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Models\User;
use App\Services\PortalStorage;
use App\Support\SamplePdf;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@portal.ac.id'],
            ['name' => 'M. Fariz Lutfi (Admin)', 'role' => 'admin', 'password' => 'password123']
        );

        $editor = User::firstOrCreate(
            ['email' => 'editor@portal.ac.id'],
            ['name' => 'Editor Penjaminan Mutu', 'role' => 'editor', 'password' => 'password123']
        );

        $settings = SiteSetting::current();
        $defaultSettings = [
            'site_name' => 'Portal Penjaminan Mutu',
            'institution_name' => 'Universitas Nusantara',
            'tagline' => 'Transparansi Mutu, Kemajuan Bersama',
            'hero_heading' => 'Pusat Informasi & Dokumen Penjaminan Mutu',
            'hero_subheading' => 'Akses kebijakan mutu, standar akreditasi, dan dokumen resmi perguruan tinggi secara terbuka, terstruktur, dan mudah diunduh.',
            'welcome_title' => 'Sambutan Penjaminan Mutu',
            'welcome_body' => "Assalamu'alaikum warahmatullahi wabarakatuh,\n\nSelamat datang di Portal Penjaminan Mutu Universitas Nusantara. Portal ini disediakan sebagai pusat informasi terbuka mengenai Sistem Penjaminan Mutu Internal (SPMI), kebijakan mutu, dokumen standar, serta hasil evaluasi dan akreditasi institusi maupun program studi.\n\nMelalui portal ini, mahasiswa, dosen, tenaga kependidikan, dan masyarakat umum dapat mencari, memfilter, serta mengunduh dokumen mutu yang telah dipublikasikan tanpa perlu login. Kami berkomitmen menjaga transparansi dan peningkatan mutu berkelanjutan.",
            'welcome_author' => 'Dr. H. Ahmad Fauzi, M.Pd.',
            'welcome_position' => 'Kepala Unit Penjaminan Mutu',
            'vision' => 'Menjadi perguruan tinggi yang berintegritas, unggul dalam mutu pendidikan, dan diakui secara nasional maupun internasional.',
            'mission' => "1. Menyelenggarakan sistem penjaminan mutu internal yang efektif, transparan, dan berkelanjutan.\n2. Menetapkan serta mengevaluasi standar pendidikan sesuai kebutuhan pemangku kepentingan.\n3. Meningkatkan kapasitas sumber daya manusia dan tata kelola berbasis data.\n4. Mendukung akreditasi institusi dan program studi secara tepat waktu.\n5. Menyediakan akses informasi mutu yang terbuka bagi masyarakat.",
            'history' => 'Unit Penjaminan Mutu dibentuk untuk mengoordinasikan penyusunan, penerapan, evaluasi, dan peningkatan standar mutu di seluruh unit kerja. Sejak saat itu, portal ini menjadi kanal resmi publikasi dokumen mutu dan akreditasi.',
            'address' => 'Jl. Pendidikan No. 10, Kampus Utama, Bandung 40132',
            'phone' => '(022) 250-1234',
            'email' => 'mutu@portal.ac.id',
            'office_hours' => 'Senin – Jumat, 08.00 – 16.00 WIB',
        ];

        // Hanya isi kolom yang masih kosong agar seeder aman dijalankan ulang
        // dan tidak menimpa perubahan profil milik admin di produksi.
        foreach ($defaultSettings as $key => $value) {
            if (blank($settings->getAttribute($key))) {
                $settings->setAttribute($key, $value);
            }
        }

        if ($settings->isDirty()) {
            $settings->updated_by = $admin->id;
            $settings->save();
        }

        $newsItems = [
            [
                'title' => 'Peluncuran Portal Penjaminan Mutu Universitas Nusantara',
                'category' => 'Pengumuman Resmi',
                'excerpt' => 'Portal resmi kini menyediakan katalog dokumen mutu dan akreditasi yang dapat diakses publik.',
                'body' => "Universitas Nusantara resmi meluncurkan Portal Penjaminan Mutu sebagai upaya meningkatkan transparansi tata kelola mutu.\n\nMelalui portal ini, seluruh dokumen kebijakan, standar, prosedur operasional, serta laporan evaluasi diri dapat dicari, difilter, dan diunduh langsung oleh mahasiswa, dosen, dan masyarakat.\n\nKe depan, seluruh pembaruan dokumen akan dilakukan secara berkala oleh Unit Penjaminan Mutu.",
                'status' => 'published',
            ],
            [
                'title' => 'Sosialisasi Sistem Penjaminan Mutu Internal Tahun 2026',
                'category' => 'Kegiatan',
                'excerpt' => 'Pelatihan SPMI dilaksanakan bagi pimpinan program studi dan tenaga kependidikan.',
                'body' => "Unit Penjaminan Mutu menggelar sosialisasi SPMI bagi seluruh pimpinan fakultas dan program studi.\n\nKegiatan ini membahas siklus PPEPP (Penetapan, Pelaksanaan, Evaluasi, Pengendalian, dan Peningkatan) serta panduan pengisian laporan evaluasi diri.\n\nPeserta juga mendapatkan akses demonstrasi pengelolaan dokumen melalui portal.",
                'status' => 'published',
            ],
            [
                'title' => 'Evaluasi Diri Program Studi Teknik Informatika',
                'category' => 'Akreditasi',
                'excerpt' => 'Tim evaluasi diri menyusun laporan tahunan sebagai dasar peningkatan mutu pembelajaran.',
                'body' => "Laporan Evaluasi Diri (LED) disusun secara kolaboratif oleh dosen, mahasiswa, dan pimpinan program studi.\n\nHasil evaluasi menjadi acuan perbaikan kurikulum, praktikum, serta layanan akademik.",
                'status' => 'published',
            ],
        ];

        foreach ($newsItems as $item) {
            News::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($item['title'])],
                [...$item, 'user_id' => $admin->id, 'published_at' => now()->subDays(rand(1, 30))]
            );
        }

        $announcements = [
            ['title' => 'Pengumuman Jadwal Audit Mutu Internal 2026', 'category' => 'Penting',
                'content' => 'Audit Mutu Internal (AMI) akan dilaksanakan pada 12–16 Januari 2026. Seluruh unit kerja diminta menyiapkan dokumen pendukung melalui katalog dokumen mutu.'],
            ['title' => 'Pembaruan Dokumen Kebijakan Mutu', 'category' => 'Umum',
                'content' => 'Kebijakan Mutu Universitas Nusantara versi terbaru telah dipublikasikan dan dapat diunduh pada halaman Dokumen Mutu.'],
            ['title' => 'Pengumpulan Laporan Evaluasi Diri Program Studi', 'category' => 'Akreditasi',
                'content' => 'Batas akhir pengumpulan LED adalah 30 Januari 2026. Silakan koordinasikan dengan Unit Penjaminan Mutu.'],
        ];

        foreach ($announcements as $item) {
            Announcement::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($item['title'])],
                [...$item, 'user_id' => $editor->id, 'status' => 'published', 'published_at' => now()->subDays(rand(1, 20))]
            );
        }

        $programs = [
            ['name' => 'Teknik Informatika', 'code' => 'TI', 'degree' => 'S1', 'faculty' => 'Fakultas Teknik',
                'accreditation' => 'Unggul', 'head_of_program' => 'Dr. Andi Pratama, M.Kom.',
                'description' => 'Program studi yang mengkaji rekayasa perangkat lunak, sistem informasi, kecerdasan buatan, dan jaringan komputer.'],
            ['name' => 'Sistem Informasi', 'code' => 'SI', 'degree' => 'S1', 'faculty' => 'Fakultas Teknik',
                'accreditation' => 'Baik Sekali', 'head_of_program' => 'Rina Wulandari, M.T.',
                'description' => 'Fokus pada analisis, desain, dan pengelolaan sistem informasi berbasis teknologi digital untuk organisasi.'],
            ['name' => 'Manajemen', 'code' => 'MN', 'degree' => 'S1', 'faculty' => 'Fakultas Ekonomi',
                'accreditation' => 'Unggul', 'head_of_program' => 'Prof. Dr. Bambang Suryadi, M.M.',
                'description' => 'Membentuk manajer yang kompeten dalam tata kelola organisasi, kewirausahaan, dan pengambilan keputusan berbasis data.'],
            ['name' => 'Pendidikan Matematika', 'code' => 'PM', 'degree' => 'S1', 'faculty' => 'Fakultas Keguruan dan Ilmu Pendidikan',
                'accreditation' => 'Baik Sekali', 'head_of_program' => 'Dra. Siti Rahmawati, M.Pd.',
                'description' => 'Menyiapkan pendidik matematika yang profesional dengan kemampuan pedagogi dan pemanfaatan teknologi pembelajaran.'],
        ];

        foreach ($programs as $item) {
            StudyProgram::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($item['name'])],
                [...$item, 'user_id' => $admin->id, 'is_published' => true]
            );
        }

        $facilities = [
            ['name' => 'Perpustakaan Pusat', 'category' => 'Akademik', 'location' => 'Gedung A, Lt. 2', 'capacity' => '350 kursi',
                'description' => 'Koleksi buku teks, jurnal ilmiah, dan ruang belajar bersama dengan akses katalog digital.'],
            ['name' => 'Laboratorium Komputer', 'category' => 'Laboratorium', 'location' => 'Gedung Teknik, Lt. 1', 'capacity' => '120 workstation',
                'description' => 'Fasilitas praktikum pemrograman, jaringan, basis data, dan pengembangan perangkat lunak.'],
            ['name' => 'Aula Serbaguna', 'category' => 'Kegiatan', 'location' => 'Gedung B', 'capacity' => '500 orang',
                'description' => 'Ruang untuk seminar, wisuda, pelatihan, dan kegiatan kemahasiswaan.'],
            ['name' => 'Pusat Layanan Mahasiswa', 'category' => 'Layanan', 'location' => 'Gedung Rektorat', 'capacity' => '10 loket',
                'description' => 'Layanan administrasi akademik, konseling, dan informasi beasiswa.'],
        ];

        foreach ($facilities as $item) {
            Facility::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($item['name'])],
                [...$item, 'user_id' => $admin->id, 'is_published' => true]
            );
        }

        $documents = [
            ['title' => 'Kebijakan Mutu Universitas Nusantara', 'document_type' => 'Kebijakan Mutu', 'category' => 'Kebijakan',
                'document_number' => 'KM/UN/01/2025', 'year' => 2025, 'status' => 'published',
                'description' => 'Pedoman umum kebijakan penjaminan mutu dan komitmen institusi terhadap standar pendidikan tinggi.'],
            ['title' => 'Standar Mutu Pendidikan', 'document_type' => 'Standar Mutu', 'category' => 'Standar',
                'document_number' => 'SM/UN/02/2025', 'year' => 2025, 'status' => 'published',
                'description' => 'Rumusan standar mutu untuk pembelajaran, dosen, mahasiswa, kurikulum, dan layanan akademik.'],
            ['title' => 'Manual Sistem Penjaminan Mutu Internal (SPMI)', 'document_type' => 'Manual SPMI', 'category' => 'SPMI',
                'document_number' => 'MP/UN/03/2025', 'year' => 2025, 'status' => 'published',
                'description' => 'Prosedur operasional pelaksanaan siklus PPEPP di tingkat universitas, fakultas, dan program studi.'],
            ['title' => 'Laporan Evaluasi Diri Institusi', 'document_type' => 'Laporan Evaluasi', 'category' => 'Akreditasi Institusi',
                'document_number' => 'LED/UN/04/2025', 'year' => 2025, 'status' => 'published',
                'description' => 'Laporan evaluasi diri institusi sebagai dasar akreditasi perguruan tinggi.'],
            ['title' => 'Laporan Evaluasi Diri Program Studi Teknik Informatika', 'document_type' => 'Laporan Evaluasi', 'category' => 'Akreditasi Prodi',
                'document_number' => 'LED/TI/05/2025', 'year' => 2025, 'status' => 'published',
                'description' => 'Dokumen evaluasi diri Program Studi S1 Teknik Informatika beserta analisis capaian kinerja.'],
            ['title' => 'Sertifikat Akreditasi Institusi', 'document_type' => 'Sertifikat Akreditasi', 'category' => 'Akreditasi Institusi',
                'document_number' => 'SERT/UN/06/2024', 'year' => 2024, 'status' => 'published',
                'description' => 'Sertifikat hasil akreditasi institusi dari lembaga akreditasi resmi.'],
            ['title' => 'Laporan Audit Mutu Internal Tahun 2024', 'document_type' => 'Laporan Audit', 'category' => 'SPMI',
                'document_number' => 'LAMI/UN/07/2024', 'year' => 2024, 'status' => 'published',
                'description' => 'Hasil audit mutu internal beserta rekomendasi tindak lanjut per unit kerja.'],
            ['title' => 'Rancangan Standar Mutu Pembelajaran 2026', 'document_type' => 'Standar Mutu', 'category' => 'Standar',
                'document_number' => 'RSMP/UN/08/2026', 'year' => 2026, 'status' => 'draft',
                'description' => 'Dokumen rancangan yang masih dalam proses peninjauan dan belum dipublikasikan.'],
        ];

        $storage = app(PortalStorage::class);

        foreach ($documents as $item) {
            $slug = \Illuminate\Support\Str::slug($item['title']);

            if (QualityDocument::where('slug', $slug)->exists()) {
                continue;
            }

            $fileName = $slug.'.pdf';
            $tmp = tempnam(sys_get_temp_dir(), 'pmu');
            SamplePdf::write($tmp, $item['title'], $item['document_number'], $item['year']);
            $size = filesize($tmp);
            $uploaded = new UploadedFile($tmp, $fileName, 'application/pdf', null, true);
            $path = $storage->upload($uploaded, 'documents');
            @unlink($tmp);

            QualityDocument::create([
                ...$item,
                'user_id' => $admin->id,
                'slug' => $slug,
                'file_path' => $path,
                'file_name' => $fileName,
                'file_size' => $size,
                'published_at' => $item['status'] === 'published' ? now()->subDays(rand(1, 90)) : null,
            ]);
        }
    }
}
