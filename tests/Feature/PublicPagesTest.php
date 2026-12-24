<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_public_pages_can_be_opened_without_login(): void
    {
        SiteSetting::current();
        $user = User::factory()->create(['role' => 'admin']);

        $news = News::create([
            'user_id' => $user->id, 'title' => 'Berita Uji', 'slug' => 'berita-uji',
            'category' => 'Umum', 'body' => 'Isi berita uji.', 'status' => 'published', 'published_at' => now(),
        ]);
        $announcement = Announcement::create([
            'user_id' => $user->id, 'title' => 'Pengumuman Uji', 'slug' => 'pengumuman-uji',
            'category' => 'Umum', 'content' => 'Isi pengumuman uji.', 'status' => 'published', 'published_at' => now(),
        ]);
        $program = StudyProgram::create([
            'user_id' => $user->id, 'name' => 'Teknik Informatika', 'slug' => 'teknik-informatika',
            'degree' => 'S1', 'description' => 'Prodi uji.', 'is_published' => true,
        ]);
        $facility = Facility::create([
            'user_id' => $user->id, 'name' => 'Perpustakaan', 'slug' => 'perpustakaan',
            'category' => 'Akademik', 'description' => 'Fasilitas uji.', 'is_published' => true,
        ]);

        $this->get('/')->assertOk()->assertSee('Portal Penjaminan Mutu');
        $this->get(route('profile'))->assertOk()->assertSee('Visi');
        $this->get(route('news.index'))->assertOk()->assertSee('Berita Uji');
        $this->get(route('news.show', $news->slug))->assertOk()->assertSee('Isi berita uji.');
        $this->get(route('announcements.index'))->assertOk()->assertSee('Pengumuman Uji');
        $this->get(route('announcements.show', $announcement->slug))->assertOk()->assertSee('Isi pengumuman uji.');
        $this->get(route('study-programs.index'))->assertOk()->assertSee('Teknik Informatika');
        $this->get(route('study-programs.show', $program->slug))->assertOk()->assertSee('Prodi uji.');
        $this->get(route('facilities.index'))->assertOk()->assertSee('Perpustakaan');
        $this->get(route('facilities.show', $facility->slug))->assertOk()->assertSee('Fasilitas uji.');
        $this->get(route('documents.index'))->assertOk();
        $this->get(route('login'))->assertOk();
    }

    public function test_draft_news_and_announcements_are_hidden_from_public(): void
    {
        $user = User::factory()->create(['role' => 'editor']);

        News::create([
            'user_id' => $user->id, 'title' => 'Berita Draft', 'slug' => 'berita-draft',
            'category' => 'Umum', 'body' => 'Draft.', 'status' => 'draft',
        ]);
        Announcement::create([
            'user_id' => $user->id, 'title' => 'Pengumuman Draft', 'slug' => 'pengumuman-draft',
            'category' => 'Umum', 'content' => 'Draft.', 'status' => 'draft',
        ]);

        $this->get(route('news.index'))->assertOk()->assertDontSee('Berita Draft');
        $this->get(route('news.show', 'berita-draft'))->assertNotFound();
        $this->get(route('announcements.index'))->assertOk()->assertDontSee('Pengumuman Draft');
        $this->get(route('announcements.show', 'pengumuman-draft'))->assertNotFound();
    }
}
