<?php

namespace Tests\Feature;

use App\Services\PortalStorage;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Tests\TestCase;

class PortalStorageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('services.supabase.storage_driver', 'supabase');
        Config::set('services.supabase.url', 'https://contoh.supabase.co');
        Config::set('services.supabase.service_role_key', 'kunci-uji');
        Config::set('services.supabase.buckets.documents', 'quality-documents');
        Config::set('services.supabase.buckets.images', 'website-images');
    }

    public function test_document_upload_uses_private_quality_documents_bucket(): void
    {
        Http::fake([
            'contoh.supabase.co/storage/v1/object/quality-documents/documents/*' => Http::response(['Key' => 'documents/contoh.pdf'], 200),
        ]);

        $path = app(PortalStorage::class)->upload(
            UploadedFile::fake()->create('contoh.pdf', 40, 'application/pdf'),
            'documents'
        );

        $this->assertStringStartsWith('documents/', $path);
        Http::assertSent(fn ($request) => str_contains($request->url(), '/storage/v1/object/quality-documents/documents/')
            && $request->header('Authorization')[0] === 'Bearer kunci-uji'
            && $request->header('x-upsert')[0] === 'true');
    }

    public function test_image_upload_uses_private_website_images_bucket(): void
    {
        Http::fake([
            'contoh.supabase.co/storage/v1/object/website-images/images/news/*' => Http::response(['Key' => 'images/news/sampul.png'], 200),
        ]);

        $path = app(PortalStorage::class)->upload(
            UploadedFile::fake()->image('sampul.png', 20, 20),
            'images/news'
        );

        $this->assertStringStartsWith('images/news/', $path);
        Http::assertSent(fn ($request) => str_contains($request->url(), '/storage/v1/object/website-images/images/news/'));
    }

    public function test_upload_validates_extension_and_size(): void
    {
        $storage = app(PortalStorage::class);

        try {
            $storage->upload(UploadedFile::fake()->create('berbahaya.exe', 40, 'application/x-msdownload'), 'documents');
            $this->fail('Berkas .exe seharusnya ditolak.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('file', $e->errors());
        }

        try {
            $storage->upload(UploadedFile::fake()->create('besar.pdf', 10241, 'application/pdf'), 'documents');
            $this->fail('Berkas > 10 MB seharusnya ditolak.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('file', $e->errors());
        }

        try {
            $storage->upload(UploadedFile::fake()->create('besar.jpg', 2049, 'image/jpeg'), 'images/news');
            $this->fail('Gambar > 2 MB seharusnya ditolak.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('file', $e->errors());
        }

        Http::assertNothingSent();
    }

    public function test_media_url_routes_through_application_for_private_buckets(): void
    {
        $url = app(PortalStorage::class)->url('images/news/sampul.png');

        $this->assertStringContainsString('/media/images/news/sampul.png', $url);
        $this->assertStringNotContainsString('/object/public/', $url);
    }

    public function test_supabase_download_streams_as_attachment_from_authenticated_documents_endpoint(): void
    {
        Http::fake([
            'contoh.supabase.co/storage/v1/object/authenticated/quality-documents/documents/mutu.pdf' => Http::response('%PDF-1.4 isi', 200, ['Content-Type' => 'application/pdf']),
        ]);

        $response = app(PortalStorage::class)->download('documents/mutu.pdf', 'mutu.pdf');

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString('attachment; filename="mutu.pdf"', $response->headers->get('Content-Disposition'));
        $this->assertEquals('%PDF-1.4 isi', $response->getContent());
        Http::assertSent(fn ($request) => str_contains($request->url(), '/storage/v1/object/authenticated/quality-documents/documents/mutu.pdf')
            && $request->header('Authorization')[0] === 'Bearer kunci-uji');
    }

    public function test_supabase_download_returns_404_when_object_missing(): void
    {
        Http::fake([
            'contoh.supabase.co/storage/v1/object/authenticated/quality-documents/documents/hilang.pdf' => Http::response(['message' => 'Object not found'], 404),
        ]);

        try {
            app(PortalStorage::class)->download('documents/hilang.pdf', 'hilang.pdf');
            $this->fail('Objek yang tidak ada seharusnya menghasilkan 404.');
        } catch (NotFoundHttpException $e) {
            $this->assertEquals(404, $e->getStatusCode());
        }
    }

    public function test_supabase_contents_reads_image_from_authenticated_images_bucket(): void
    {
        Http::fake([
            'contoh.supabase.co/storage/v1/object/authenticated/website-images/images/news/sampul.png' => Http::response('biner-gambar', 200, ['Content-Type' => 'image/png']),
        ]);

        $this->assertEquals('biner-gambar', app(PortalStorage::class)->contents('images/news/sampul.png'));
        Http::assertSent(fn ($request) => str_contains($request->url(), '/storage/v1/object/authenticated/website-images/images/news/sampul.png'));
    }

    public function test_supabase_contents_returns_null_when_object_missing(): void
    {
        Http::fake([
            'contoh.supabase.co/storage/v1/object/authenticated/website-images/images/news/hilang.png' => Http::response(['message' => 'Object not found'], 404),
        ]);

        $this->assertNull(app(PortalStorage::class)->contents('images/news/hilang.png'));
    }

    public function test_supabase_delete_targets_correct_bucket(): void
    {
        Http::fake([
            'contoh.supabase.co/storage/v1/object/quality-documents/documents/lama.pdf' => Http::response(['message' => 'Successfully deleted'], 200),
            'contoh.supabase.co/storage/v1/object/website-images/images/news/lama.png' => Http::response(['message' => 'Successfully deleted'], 200),
        ]);

        $storage = app(PortalStorage::class);
        $storage->delete('documents/lama.pdf');
        $storage->delete('images/news/lama.png');

        Http::assertSent(fn ($request) => $request->method() === 'DELETE'
            && str_contains($request->url(), '/storage/v1/object/quality-documents/documents/lama.pdf'));
        Http::assertSent(fn ($request) => $request->method() === 'DELETE'
            && str_contains($request->url(), '/storage/v1/object/website-images/images/news/lama.png'));
    }

    public function test_supabase_upload_logs_success_with_bucket_and_path_without_secret(): void
    {
        Log::spy();
        Http::fake([
            'contoh.supabase.co/storage/v1/object/quality-documents/documents/*' => Http::response(['Key' => 'documents/berhasil.pdf'], 200),
        ]);

        $path = app(PortalStorage::class)->upload(
            UploadedFile::fake()->create('berhasil.pdf', 30, 'application/pdf'),
            'documents'
        );

        Log::shouldHaveReceived('info')->withArgs(function (string $message, array $context) use ($path): bool {
            $encoded = json_encode([$message, $context]);

            return str_contains($encoded, 'berhasil diunggah ke Supabase Storage')
                && ($context['bucket'] ?? null) === 'quality-documents'
                && ($context['path'] ?? null) === $path
                && ($context['status'] ?? null) === 200
                && ! str_contains($encoded, 'kunci-uji');
        })->once();
    }

    public function test_supabase_upload_failure_logs_redacted_error_without_secret(): void
    {
        Log::spy();
        Http::fake([
            'contoh.supabase.co/storage/v1/object/quality-documents/documents/*' => Http::response('gagal server: kunci-uji', 500),
        ]);

        try {
            app(PortalStorage::class)->upload(
                UploadedFile::fake()->create('gagal.pdf', 30, 'application/pdf'),
                'documents'
            );
            $this->fail('Respons 500 seharusnya melempar RequestException.');
        } catch (RequestException $e) {
            $this->assertSame(500, $e->response->status());
        }

        Log::shouldHaveReceived('error')->withArgs(function (string $message, array $context): bool {
            $encoded = json_encode([$message, $context]);

            return str_contains($encoded, 'Supabase Storage upload gagal')
                && ($context['bucket'] ?? null) === 'quality-documents'
                && ($context['status'] ?? null) === 500
                && str_contains($encoded, '[REDACTED]')
                && ! str_contains($encoded, 'kunci-uji')
                && ! str_contains(strtolower($encoded), 'authorization');
        })->once();
    }

    public function test_supabase_mode_without_credentials_throws_instead_of_falling_back_to_local_disk(): void
    {
        Config::set('services.supabase.service_role_key', null);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('SUPABASE_URL dan SUPABASE_SERVICE_ROLE_KEY');

        app(PortalStorage::class)->usesSupabase();
    }

    public function test_local_mode_is_default_when_driver_is_local(): void
    {
        Config::set('services.supabase.storage_driver', 'local');
        Config::set('services.supabase.service_role_key', null);

        $this->assertFalse(app(PortalStorage::class)->usesSupabase());
    }

    public function test_pgsql_config_supports_db_url_and_db_sslmode(): void
    {
        $pgsql = config('database.connections.pgsql');

        $this->assertArrayHasKey('url', $pgsql);
        $this->assertArrayHasKey('sslmode', $pgsql);
        $this->assertFalse(config('services.supabase.data_api_enabled'));
    }
}
