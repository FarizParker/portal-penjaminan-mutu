<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Models\User;
use App\Support\ContentIcon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentIconTest extends TestCase
{
    use RefreshDatabase;

    public function test_study_program_icons_follow_field_of_study(): void
    {
        $this->assertSame('computer', ContentIcon::forStudyProgram('Teknik Informatika', 'Fakultas Teknik'));
        $this->assertSame('system', ContentIcon::forStudyProgram('Sistem Informasi', 'Fakultas Teknik'));
        $this->assertSame('briefcase', ContentIcon::forStudyProgram('Manajemen', 'Fakultas Ekonomi'));
        $this->assertSame('math', ContentIcon::forStudyProgram('Pendidikan Matematika', 'FKIP'));
        $this->assertSame('engineering', ContentIcon::forStudyProgram('Teknik Sipil', 'Fakultas Teknik'));
        $this->assertSame('health', ContentIcon::forStudyProgram('Keperawatan', 'Fakultas Kesehatan'));
        $this->assertSame('study-program', ContentIcon::forStudyProgram('Program Studi Baru'));
    }

    public function test_facility_and_news_icons_match_their_content(): void
    {
        $this->assertSame('book', ContentIcon::forFacility('Perpustakaan Pusat', 'Akademik'));
        $this->assertSame('computer', ContentIcon::forFacility('Laboratorium Komputer', 'Laboratorium'));
        $this->assertSame('auditorium', ContentIcon::forFacility('Aula Serbaguna', 'Kegiatan'));
        $this->assertSame('service', ContentIcon::forFacility('Pusat Layanan Mahasiswa', 'Layanan'));
        $this->assertSame('award', ContentIcon::forNews('Akreditasi'));
        $this->assertSame('event', ContentIcon::forNews('Kegiatan'));
    }

    public function test_public_pages_render_matching_icons(): void
    {
        SiteSetting::current();
        $user = User::factory()->create(['role' => 'admin']);

        foreach ([
            ['Teknik Informatika', 'teknik-informatika'],
            ['Sistem Informasi', 'sistem-informasi'],
            ['Manajemen', 'manajemen'],
            ['Pendidikan Matematika', 'pendidikan-matematika'],
        ] as [$name, $slug]) {
            StudyProgram::create([
                'user_id' => $user->id, 'name' => $name, 'slug' => $slug,
                'degree' => 'S1', 'description' => 'Prodi uji.', 'is_published' => true,
            ]);
        }

        foreach ([
            ['Perpustakaan Pusat', 'perpustakaan-pusat', 'Akademik'],
            ['Laboratorium Komputer', 'laboratorium-komputer', 'Laboratorium'],
            ['Aula Serbaguna', 'aula-serbaguna', 'Kegiatan'],
            ['Pusat Layanan Mahasiswa', 'pusat-layanan-mahasiswa', 'Layanan'],
        ] as [$name, $slug, $category]) {
            Facility::create([
                'user_id' => $user->id, 'name' => $name, 'slug' => $slug,
                'category' => $category, 'description' => 'Fasilitas uji.', 'is_published' => true,
            ]);
        }

        $programs = $this->get(route('study-programs.index'))->assertOk()->getContent();
        $this->assertStringContainsString('data-icon="computer"', $programs);
        $this->assertStringContainsString('data-icon="system"', $programs);
        $this->assertStringContainsString('data-icon="briefcase"', $programs);
        $this->assertStringContainsString('data-icon="math"', $programs);

        $detail = $this->get(route('study-programs.show', 'teknik-informatika'))->assertOk()->getContent();
        $this->assertStringContainsString('data-icon="computer"', $detail);

        $facilities = $this->get(route('facilities.index'))->assertOk()->getContent();
        $this->assertStringContainsString('data-icon="book"', $facilities);
        $this->assertStringContainsString('data-icon="computer"', $facilities);
        $this->assertStringContainsString('data-icon="auditorium"', $facilities);
        $this->assertStringContainsString('data-icon="service"', $facilities);
    }
}
