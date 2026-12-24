<?php

namespace Tests\Feature;

use App\Models\QualityDocument;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class QualityDocumentTest extends TestCase
{
    use RefreshDatabase;

    private function createDocument(array $attributes = [], bool $withFile = true): QualityDocument
    {
        if ($withFile) {
            Storage::disk('local')->put('documents/contoh.pdf', '%PDF-1.4 contoh');
        }

        return QualityDocument::create(array_merge([
            'title' => 'Kebijakan Mutu Universitas',
            'slug' => 'kebijakan-mutu-universitas',
            'document_type' => 'Kebijakan Mutu',
            'category' => 'Kebijakan',
            'document_number' => 'KM/UN/01/2025',
            'year' => 2025,
            'description' => 'Dokumen kebijakan mutu resmi.',
            'file_path' => 'documents/contoh.pdf',
            'file_name' => 'kebijakan-mutu.pdf',
            'file_size' => 1024,
            'status' => 'published',
            'published_at' => now()->subDay(),
        ], $attributes));
    }

    public function test_guest_can_view_published_documents(): void
    {
        $this->createDocument(['title' => 'Dokumen Terbit', 'slug' => 'dokumen-terbit']);
        $this->createDocument([
            'title' => 'Dokumen Draft',
            'slug' => 'dokumen-draft',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $this->get(route('documents.index'))
            ->assertOk()
            ->assertSee('Dokumen Terbit')
            ->assertDontSee('Dokumen Draft');

        $this->get(route('documents.show', 'dokumen-terbit'))
            ->assertOk()
            ->assertSee('KM/UN/01/2025')
            ->assertSee('Unduh Dokumen');
    }

    public function test_guest_can_download_published_document(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('documents/mutu.pdf', '%PDF-1.4 isi dokumen');

        $document = $this->createDocument(['file_path' => 'documents/mutu.pdf']);

        $response = $this->get(route('documents.download', $document->slug));

        $response->assertOk();
        $this->assertStringContainsString('kebijakan-mutu.pdf', $response->headers->get('Content-Disposition'));
    }

    public function test_draft_document_cannot_be_accessed_by_public(): void
    {
        $draft = $this->createDocument([
            'title' => 'Rancangan Rahasia',
            'slug' => 'rancangan-rahasia',
            'status' => 'draft',
            'published_at' => null,
        ]);

        $this->get(route('documents.index'))->assertOk()->assertDontSee('Rancangan Rahasia');
        $this->get(route('documents.show', $draft->slug))->assertNotFound();
        $this->get(route('documents.download', $draft->slug))->assertNotFound();
    }

    public function test_admin_can_create_quality_document(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post(route('admin.documents.store'), [
            'title' => 'Manual SPMI 2026',
            'document_type' => 'Manual SPMI',
            'category' => 'SPMI',
            'document_number' => 'MP/UN/01/2026',
            'year' => 2026,
            'description' => 'Pedoman pelaksanaan SPMI.',
            'status' => 'published',
            'file' => UploadedFile::fake()->create('manual-spmi.pdf', 120, 'application/pdf'),
        ]);

        $response->assertRedirect(route('admin.documents.index'));
        $this->assertDatabaseHas('quality_documents', [
            'title' => 'Manual SPMI 2026',
            'slug' => 'manual-spmi-2026',
            'document_number' => 'MP/UN/01/2026',
            'status' => 'published',
            'user_id' => $admin->id,
        ]);

        $document = QualityDocument::where('slug', 'manual-spmi-2026')->firstOrFail();
        Storage::disk('local')->assertExists($document->file_path);
        $this->assertNotNull($document->published_at);

        $this->get(route('documents.index'))->assertSee('Manual SPMI 2026');
    }

    public function test_editor_can_create_quality_document(): void
    {
        Storage::fake('local');
        $editor = User::factory()->create(['role' => 'editor']);

        $this->actingAs($editor)->post(route('admin.documents.store'), [
            'title' => 'Laporan Audit 2026',
            'document_type' => 'Laporan Audit',
            'category' => 'SPMI',
            'document_number' => 'LAMI/UN/09/2026',
            'year' => 2026,
            'status' => 'published',
            'file' => UploadedFile::fake()->create('audit.pdf', 80, 'application/pdf'),
        ])->assertRedirect(route('admin.documents.index'));

        $this->assertDatabaseHas('quality_documents', ['title' => 'Laporan Audit 2026', 'user_id' => $editor->id]);
    }

    public function test_search_and_filter_work_against_database(): void
    {
        $this->createDocument([
            'title' => 'Dokumen Alfa Kebijakan',
            'slug' => 'dokumen-alfa-kebijakan',
            'document_number' => 'KM/UN/01/2025',
            'category' => 'Kebijakan',
            'document_type' => 'Kebijakan Mutu',
            'year' => 2025,
        ]);
        $this->createDocument([
            'title' => 'Dokumen Beta Sertifikat',
            'slug' => 'dokumen-beta-sertifikat',
            'document_number' => 'SERT/TI/02/2024',
            'category' => 'Akreditasi Prodi',
            'document_type' => 'Sertifikat Akreditasi',
            'year' => 2024,
        ]);

        $this->get(route('documents.index', ['q' => 'KM/UN/01']))
            ->assertOk()->assertSee('Dokumen Alfa Kebijakan')->assertDontSee('Dokumen Beta Sertifikat');

        $this->get(route('documents.index', ['q' => 'SERT/TI/02']))
            ->assertOk()->assertSee('Dokumen Beta Sertifikat')->assertDontSee('Dokumen Alfa Kebijakan');

        $this->get(route('documents.index', ['category' => 'Akreditasi Prodi']))
            ->assertOk()->assertSee('Dokumen Beta Sertifikat')->assertDontSee('Dokumen Alfa Kebijakan');

        $this->get(route('documents.index', ['year' => 2025]))
            ->assertOk()->assertSee('Dokumen Alfa Kebijakan')->assertDontSee('Dokumen Beta Sertifikat');

        $this->get(route('documents.index', ['document_type' => 'Sertifikat Akreditasi']))
            ->assertOk()->assertSee('Dokumen Beta Sertifikat')->assertDontSee('Dokumen Alfa Kebijakan');
    }

    public function test_document_creation_validates_required_fields_and_file_format(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post(route('admin.documents.store'), [])
            ->assertSessionHasErrors(['title', 'document_type', 'category', 'year', 'status', 'file']);

        $this->actingAs($admin)
            ->post(route('admin.documents.store'), [
                'title' => 'Dokumen Salah Format',
                'document_type' => 'Standar Mutu',
                'category' => 'Standar',
                'year' => 2026,
                'status' => 'draft',
                'file' => UploadedFile::fake()->create('berbahaya.exe', 50, 'application/x-msdownload'),
            ])
            ->assertSessionHasErrors('file');

        $this->assertDatabaseCount('quality_documents', 0);
    }

    public function test_admin_can_update_and_delete_document(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'admin']);
        Storage::disk('local')->put('documents/lama.pdf', '%PDF-1.4 lama');

        $document = $this->createDocument([
            'title' => 'Dokumen Lama',
            'slug' => 'dokumen-lama',
            'file_path' => 'documents/lama.pdf',
        ]);

        $this->actingAs($admin)->put(route('admin.documents.update', $document), [
            'title' => 'Dokumen Lama Revisi',
            'document_type' => 'Kebijakan Mutu',
            'category' => 'Kebijakan',
            'document_number' => 'KM/UN/01/2025',
            'year' => 2025,
            'status' => 'draft',
        ])->assertRedirect(route('admin.documents.index'));

        $this->assertDatabaseHas('quality_documents', ['id' => $document->id, 'title' => 'Dokumen Lama Revisi', 'status' => 'draft']);
        $this->get(route('documents.show', 'dokumen-lama'))->assertNotFound();

        $this->actingAs($admin)->delete(route('admin.documents.destroy', $document))
            ->assertRedirect(route('admin.documents.index'));

        $this->assertDatabaseMissing('quality_documents', ['id' => $document->id]);
        Storage::disk('local')->assertMissing('documents/lama.pdf');
    }
}
