<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\QualityDocument;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('services.supabase.storage_driver', 'local');
        Storage::fake('local');
    }

    public function test_seeder_creates_expected_records_and_documents(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(2, User::count());
        $this->assertDatabaseHas('users', ['email' => 'admin@portal.ac.id', 'role' => 'admin']);
        $this->assertDatabaseHas('users', ['email' => 'editor@portal.ac.id', 'role' => 'editor']);
        $this->assertSame(3, News::count());
        $this->assertSame(3, Announcement::count());
        $this->assertSame(4, StudyProgram::count());
        $this->assertSame(4, Facility::count());
        $this->assertSame(8, QualityDocument::count());
        $this->assertSame(7, QualityDocument::where('status', 'published')->count());
        $this->assertSame(1, QualityDocument::where('status', 'draft')->count());

        $documents = QualityDocument::all();
        foreach ($documents as $document) {
            $this->assertStringStartsWith('documents/', $document->file_path);
            $this->assertStringEndsWith('.pdf', $document->file_path);
            Storage::disk('local')->assertExists($document->file_path);
        }

        $settings = SiteSetting::current();
        $this->assertSame('Portal Penjaminan Mutu', $settings->site_name);
        $this->assertSame('Universitas Nusantara', $settings->institution_name);
    }

    public function test_seeder_is_idempotent_and_does_not_overwrite_existing_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $settings = SiteSetting::current();
        $settings->update([
            'site_name' => 'Nama Situs Produksi',
            'institution_name' => 'Institut Produksi',
            'tagline' => null,
        ]);

        $document = QualityDocument::firstOrFail();
        $document->update(['title' => 'Judul Diubah Admin']);

        $admin = User::where('email', 'admin@portal.ac.id')->firstOrFail();
        $admin->update(['name' => 'Nama Admin Produksi']);

        $this->seed(DatabaseSeeder::class);

        // Tidak ada duplikasi.
        $this->assertSame(2, User::count());
        $this->assertSame(3, News::count());
        $this->assertSame(3, Announcement::count());
        $this->assertSame(4, StudyProgram::count());
        $this->assertSame(4, Facility::count());
        $this->assertSame(8, QualityDocument::count());

        // Perubahan produksi tidak ditimpa.
        $settings->refresh();
        $this->assertSame('Nama Situs Produksi', $settings->site_name);
        $this->assertSame('Institut Produksi', $settings->institution_name);
        $this->assertSame('Judul Diubah Admin', $document->fresh()->title);
        $this->assertSame('Nama Admin Produksi', $admin->fresh()->name);

        // Kolom yang kosong tetap terisi nilai default.
        $this->assertSame('Transparansi Mutu, Kemajuan Bersama', $settings->tagline);
    }
}
