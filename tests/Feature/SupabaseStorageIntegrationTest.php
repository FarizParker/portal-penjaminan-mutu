<?php

namespace Tests\Feature;

use App\Models\QualityDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SupabaseStorageIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('services.supabase.storage_driver', 'supabase');
        Config::set('services.supabase.url', 'https://contoh.supabase.co');
        Config::set('services.supabase.service_role_key', 'kunci-uji');
        Config::set('services.supabase.buckets.documents', 'quality-documents');
        Config::set('services.supabase.buckets.images', 'website-images');
    }

    public function test_guest_can_download_published_document_through_supabase_storage(): void
    {
        Http::fake([
            'contoh.supabase.co/storage/v1/object/authenticated/quality-documents/documents/mutu.pdf' => Http::response('%PDF-1.4 isi dokumen', 200, ['Content-Type' => 'application/pdf']),
        ]);

        $document = QualityDocument::create([
            'title' => 'Kebijakan Mutu',
            'slug' => 'kebijakan-mutu',
            'document_type' => 'Kebijakan Mutu',
            'category' => 'Kebijakan',
            'year' => 2026,
            'file_path' => 'documents/mutu.pdf',
            'file_name' => 'Kebijakan Mutu.pdf',
            'file_size' => 2048,
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $response = $this->get(route('documents.download', $document->slug));

        $response->assertOk();
        $this->assertStringContainsString('attachment; filename="Kebijakan Mutu.pdf"', $response->headers->get('Content-Disposition'));
        $this->assertSame('%PDF-1.4 isi dokumen', $response->getContent());
        Http::assertSent(fn ($request) => $request->method() === 'GET'
            && str_contains($request->url(), '/storage/v1/object/authenticated/quality-documents/documents/mutu.pdf')
            && $request->header('Authorization')[0] === 'Bearer kunci-uji');
    }

    public function test_missing_supabase_object_returns_404_not_500(): void
    {
        Http::fake([
            'contoh.supabase.co/storage/v1/object/authenticated/quality-documents/*' => Http::response(['message' => 'Object not found'], 404),
        ]);

        $document = QualityDocument::create([
            'title' => 'Dokumen Hilang',
            'slug' => 'dokumen-hilang',
            'document_type' => 'Standar Mutu',
            'category' => 'Standar',
            'year' => 2026,
            'file_path' => 'documents/hilang.pdf',
            'file_name' => 'hilang.pdf',
            'file_size' => 100,
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);

        $this->get(route('documents.download', $document->slug))->assertNotFound();
    }

    public function test_media_route_reads_image_from_private_website_images_bucket(): void
    {
        Http::fake([
            'contoh.supabase.co/storage/v1/object/authenticated/website-images/images/news/sampul.png' => Http::response('biner-gambar', 200, ['Content-Type' => 'image/png']),
        ]);

        $this->get('/media/images/news/sampul.png')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');
    }

    public function test_admin_can_create_replace_and_delete_document_in_supabase_buckets(): void
    {
        Http::fake([
            'contoh.supabase.co/storage/v1/object/quality-documents/documents/*' => Http::response(['Key' => 'documents/berkas.pdf'], 200),
        ]);

        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('admin.documents.store'), [
            'title' => 'Manual SPMI 2026',
            'document_type' => 'Manual SPMI',
            'category' => 'SPMI',
            'document_number' => 'MP/UN/01/2026',
            'year' => 2026,
            'description' => 'Pedoman pelaksanaan SPMI.',
            'status' => 'published',
            'file' => UploadedFile::fake()->create('manual-spmi.pdf', 120, 'application/pdf'),
        ])->assertRedirect(route('admin.documents.index'));

        $document = QualityDocument::where('slug', 'manual-spmi-2026')->firstOrFail();
        $oldPath = $document->file_path;

        $this->assertStringStartsWith('documents/', $oldPath);
        Http::assertSent(fn ($request) => $request->method() === 'POST'
            && str_contains($request->url(), '/storage/v1/object/quality-documents/documents/')
            && $request->header('Authorization')[0] === 'Bearer kunci-uji');

        // Ganti berkas: unggah baru dulu, baru hapus berkas lama.
        $this->actingAs($admin)->put(route('admin.documents.update', $document), [
            'title' => 'Manual SPMI 2026 Revisi',
            'document_type' => 'Manual SPMI',
            'category' => 'SPMI',
            'document_number' => 'MP/UN/01/2026',
            'year' => 2026,
            'description' => 'Pedoman pelaksanaan SPMI revisi.',
            'status' => 'published',
            'file' => UploadedFile::fake()->create('manual-spmi-revisi.pdf', 130, 'application/pdf'),
        ])->assertRedirect(route('admin.documents.index'));

        $document->refresh();
        $this->assertNotSame($oldPath, $document->file_path);
        $this->assertStringStartsWith('documents/', $document->file_path);
        Http::assertSent(fn ($request) => $request->method() === 'DELETE'
            && str_contains($request->url(), '/storage/v1/object/quality-documents/'.$oldPath));

        // Hapus dokumen: objek di bucket ikut dihapus.
        $currentPath = $document->file_path;
        $this->actingAs($admin)->delete(route('admin.documents.destroy', $document))
            ->assertRedirect(route('admin.documents.index'));

        $this->assertDatabaseMissing('quality_documents', ['id' => $document->id]);
        Http::assertSent(fn ($request) => $request->method() === 'DELETE'
            && str_contains($request->url(), '/storage/v1/object/quality-documents/'.$currentPath));
    }

    public function test_editor_can_upload_news_image_to_website_images_bucket(): void
    {
        Http::fake([
            'contoh.supabase.co/storage/v1/object/website-images/images/news/*' => Http::response(['Key' => 'images/news/sampul.png'], 200),
        ]);

        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)->post(route('admin.news.store'), [
            'title' => 'Berita Dengan Gambar',
            'category' => 'Kegiatan',
            'excerpt' => 'Ringkasan berita.',
            'body' => 'Isi berita lengkap.',
            'status' => 'published',
            'image' => UploadedFile::fake()->image('sampul.png', 40, 40),
        ])->assertRedirect(route('admin.news.index'));

        $this->assertDatabaseHas('news', [
            'slug' => 'berita-dengan-gambar',
            'user_id' => $editor->id,
        ]);

        $news = \App\Models\News::where('slug', 'berita-dengan-gambar')->firstOrFail();
        $this->assertStringStartsWith('images/news/', $news->image_path);

        Http::assertSent(fn ($request) => $request->method() === 'POST'
            && str_contains($request->url(), '/storage/v1/object/website-images/images/news/'));
    }

    public function test_editor_still_gets_403_on_admin_only_routes_in_supabase_mode(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)->get('/admin/pengguna')->assertForbidden();
        $this->actingAs($editor)->get('/admin/profil')->assertForbidden();
    }
}
