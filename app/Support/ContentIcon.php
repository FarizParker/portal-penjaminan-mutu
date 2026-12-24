<?php

namespace App\Support;

/**
 * Memilih ikon SVG yang sesuai dengan bidang program studi, jenis fasilitas,
 * atau kategori berita berdasarkan kata kunci nama/kategori (bahasa Indonesia
 * maupun Inggris). Kata kunci lebih spesifik diperiksa lebih dulu.
 */
class ContentIcon
{
    /** @var array<string, list<string>> */
    private const STUDY_PROGRAM_KEYWORDS = [
        'computer' => ['teknik informatika', 'informatika', 'komputer', 'pemrograman', 'perangkat lunak', 'kecerdasan buatan', 'data science', 'sains data', 'cyber', 'siber', 'jaringan', 'software', 'computer', 'informatics'],
        'system' => ['sistem informasi', 'teknologi informasi', 'sistem komputer', 'information system', 'information technology'],
        'math' => ['matematika', 'statistika', 'statistik', 'aktuaris', 'mathematics', 'statistics'],
        'science' => ['fisika', 'kimia', 'biologi', 'bioteknologi', 'sains', 'science', 'physics', 'chemistry', 'biology'],
        'engineering' => ['teknik', 'mesin', 'sipil', 'elektro', 'industri', 'arsitektur', 'pertambangan', 'geologi', 'engineering'],
        'health' => ['kedokteran', 'kesehatan', 'keperawatan', 'farmasi', 'gizi', 'kebidanan', 'medis', 'medicine', 'nursing', 'health'],
        'briefcase' => ['manajemen', 'ekonomi', 'bisnis', 'akuntansi', 'keuangan', 'pemasaran', 'administrasi', 'hubungan internasional', 'management', 'business', 'accounting', 'economics'],
        'law' => ['hukum', 'ilmu hukum', 'law', 'legal'],
        'psychology' => ['psikologi', 'psychology'],
        'communication' => ['komunikasi', 'jurnalistik', 'penyiaran', 'humas', 'sastra', 'bahasa', 'communication', 'journalism'],
        'education' => ['pendidikan', 'keguruan', 'guru', 'pembelajaran', 'education'],
        'agriculture' => ['pertanian', 'peternakan', 'kehutanan', 'perikanan', 'agronomi', 'agriculture'],
        'art' => ['seni', 'desain', 'musik', 'teater', 'film', 'desain komunikasi visual', 'art', 'design'],
    ];

    /** @var array<string, list<string>> */
    private const FACILITY_KEYWORDS = [
        'book' => ['perpustakaan', 'pustaka', 'library'],
        'computer' => ['komputer', 'laboratorium komputer', 'lab komputer', 'digital', 'server', 'computer'],
        'science' => ['laboratorium', 'lab ', 'praktikum', 'laboratory'],
        'auditorium' => ['aula', 'auditorium', 'seminar', 'ruang serbaguna', 'balai'],
        'service' => ['layanan', 'loket', 'konseling', 'administrasi', 'pusat layanan', 'service'],
        'health' => ['klinik', 'puskesmas', 'kesehatan', 'poliklinik', 'clinic'],
        'art' => ['studio', 'galeri', 'seni', 'olahraga', 'lapangan', 'gimnasium', 'storeroom'],
        'facility' => ['kantin', 'asrama', 'ruang kelas', 'ruang kuliah', 'parkir'],
    ];

    /** @var array<string, list<string>> */
    private const NEWS_KEYWORDS = [
        'award' => ['akreditasi', 'penghargaan', 'prestasi', 'sertifikasi'],
        'event' => ['kegiatan', 'pelatihan', 'sosialisasi', 'seminar', 'workshop', 'wisuda'],
        'announcement' => ['pengumuman', 'pemberitahuan', 'resmi', 'undangan'],
        'news' => ['berita', 'mutu', 'informasi'],
    ];

    public static function forStudyProgram(string $name, ?string $faculty = null): string
    {
        return self::matchKeyword($name, self::STUDY_PROGRAM_KEYWORDS)
            ?? self::matchKeyword($faculty ?? '', self::STUDY_PROGRAM_KEYWORDS)
            ?? 'study-program';
    }

    public static function forFacility(string $name, ?string $category = null): string
    {
        return self::matchKeyword($name, self::FACILITY_KEYWORDS)
            ?? self::matchKeyword($category ?? '', self::FACILITY_KEYWORDS)
            ?? 'facility';
    }

    public static function forNews(?string $category): string
    {
        return self::matchKeyword($category ?? '', self::NEWS_KEYWORDS) ?? 'news';
    }

    /** @param array<string, list<string>> $map */
    private static function matchKeyword(string $text, array $map): ?string
    {
        $haystack = ' '.mb_strtolower(trim($text)).' ';

        foreach ($map as $icon => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($haystack, mb_strtolower($keyword))) {
                    return $icon;
                }
            }
        }

        return null;
    }
}
