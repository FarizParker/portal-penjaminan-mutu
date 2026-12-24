<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\QualityDocument;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_all_management_pages(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('documents/contoh.pdf', '%PDF-1.4 contoh');
        SiteSetting::current();
        $admin = User::factory()->create(['role' => 'admin']);

        $document = QualityDocument::create([
            'user_id' => $admin->id, 'title' => 'Dokumen Uji', 'slug' => 'dokumen-uji',
            'document_type' => 'Kebijakan Mutu', 'category' => 'Kebijakan',
            'year' => 2026, 'file_path' => 'documents/contoh.pdf', 'file_name' => 'contoh.pdf',
            'file_size' => 100, 'status' => 'published', 'published_at' => now(),
        ]);
        $news = News::create([
            'user_id' => $admin->id, 'title' => 'Berita Uji', 'slug' => 'berita-uji',
            'category' => 'Umum', 'body' => 'Isi.', 'status' => 'published', 'published_at' => now(),
        ]);
        $announcement = Announcement::create([
            'user_id' => $admin->id, 'title' => 'Pengumuman Uji', 'slug' => 'pengumuman-uji',
            'category' => 'Umum', 'content' => 'Isi.', 'status' => 'published', 'published_at' => now(),
        ]);
        $program = StudyProgram::create([
            'user_id' => $admin->id, 'name' => 'Teknik Informatika', 'slug' => 'teknik-informatika',
            'degree' => 'S1', 'description' => 'Deskripsi.', 'is_published' => true,
        ]);
        $facility = Facility::create([
            'user_id' => $admin->id, 'name' => 'Lab Komputer', 'slug' => 'lab-komputer',
            'category' => 'Akademik', 'description' => 'Deskripsi.', 'is_published' => true,
        ]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.profile.edit'))->assertOk();

        $resources = [
            'documents' => [$document, 'Dokumen Uji'],
            'news' => [$news, 'Berita Uji'],
            'announcements' => [$announcement, 'Pengumuman Uji'],
            'study-programs' => [$program, 'Teknik Informatika'],
            'facilities' => [$facility, 'Lab Komputer'],
            'users' => [$admin, $admin->name],
        ];

        foreach ($resources as $resource => [$model, $label]) {
            $this->actingAs($admin)->get(route("admin.{$resource}.index"))->assertOk()->assertSee($label);
            $this->actingAs($admin)->get(route("admin.{$resource}.create"))->assertOk();
            $this->actingAs($admin)->get(route("admin.{$resource}.edit", $model))->assertOk();
        }
    }

    public function test_editor_can_open_content_pages_but_not_admin_only_pages(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        foreach (['documents', 'news', 'announcements', 'study-programs', 'facilities'] as $resource) {
            $this->actingAs($editor)->get(route("admin.{$resource}.index"))->assertOk();
            $this->actingAs($editor)->get(route("admin.{$resource}.create"))->assertOk();
        }

        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.profile.edit'))->assertForbidden();
    }
}
