<?php

namespace Tests\Feature;

use App\Services\PortalStorage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PortalStorageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('services.supabase.storage_driver', 'supabase');
        Config::set('services.supabase.url', 'https://contoh.supabase.co');
        Config::set('services.supabase.service_role_key', 'kunci-uji');
        Config::set('services.supabase.bucket', 'portal-assets');
    }

    public function test_supabase_upload_uses_private_storage_endpoint(): void
    {
        Http::fake([
            'contoh.supabase.co/storage/v1/object/portal-assets/documents/*' => Http::response(['Key' => 'documents/contoh.pdf'], 200),
        ]);

        $path = app(PortalStorage::class)->upload(
            UploadedFile::fake()->create('contoh.pdf', 40, 'application/pdf'),
            'documents'
        );

        $this->assertStringStartsWith('documents/', $path);
        Http::assertSent(fn ($request) => str_contains($request->url(), '/storage/v1/object/portal-assets/documents/')
            && $request->header('Authorization')[0] === 'Bearer kunci-uji');
    }

    public function test_media_url_routes_through_application_for_private_bucket(): void
    {
        $url = app(PortalStorage::class)->url('news/sampul.png');

        $this->assertStringContainsString('/media/news/sampul.png', $url);
        $this->assertStringNotContainsString('/object/public/', $url);
    }

    public function test_supabase_download_streams_as_attachment(): void
    {
        Http::fake([
            'contoh.supabase.co/storage/v1/object/portal-assets/documents/mutu.pdf' => Http::response('%PDF-1.4 isi', 200, ['Content-Type' => 'application/pdf']),
        ]);

        $response = app(PortalStorage::class)->download('documents/mutu.pdf', 'mutu.pdf');

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString('attachment; filename="mutu.pdf"', $response->headers->get('Content-Disposition'));
        $this->assertEquals('%PDF-1.4 isi', $response->getContent());
    }
}
