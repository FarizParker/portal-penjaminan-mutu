<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response as ClientResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Abstraksi penyimpanan file:
 * - local : storage/app/private (pengembangan lokal / MySQL)
 * - supabase : Supabase Storage REST API (versi online / PostgreSQL)
 *   - bucket `quality-documents` untuk dokumen mutu & akreditasi (prefix documents/)
 *   - bucket `website-images` untuk gambar website (prefix images/)
 *
 * Data API Supabase sengaja tidak digunakan; aplikasi terhubung langsung
 * ke PostgreSQL melalui driver pgsql Laravel, dan hanya memakai Storage REST API.
 * Saat SUPABASE_STORAGE_DRIVER=supabase tidak ada penulisan permanen ke filesystem
 * (penting untuk runtime Vercel yang bersifat read-only).
 *
 * Secret key hanya dikirim dari backend melalui header Authorization/apikey
 * dan tidak pernah dicatat ke log atau dikirim ke frontend.
 */
class PortalStorage
{
    private const DOCUMENT_EXTENSIONS = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'zip'];

    private const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    private const MAX_DOCUMENT_BYTES = 10240 * 1024; // 10 MB

    private const MAX_IMAGE_BYTES = 2048 * 1024; // 2 MB

    public function upload(UploadedFile $file, string $directory, ?string $filename = null): string
    {
        $directory = trim($directory, '/');
        $this->validateUpload($file, $directory);

        $filename = $filename ?? $this->safeFilename($file);
        $path = $directory.'/'.$filename;

        if ($this->usesSupabase()) {
            return $this->uploadToSupabase($file, $directory, $filename, $path);
        }

        Storage::disk('local')->putFileAs($directory, $file, $filename);

        Log::info('Berkas disimpan ke disk lokal (mode local).', [
            'driver' => 'local',
            'path' => $path,
            'size' => (int) $file->getSize(),
        ]);

        return $path;
    }

    private function uploadToSupabase(UploadedFile $file, string $directory, string $filename, string $path): string
    {
        $bucket = $this->bucketForDirectory($directory);
        $stream = fopen($file->getRealPath(), 'r');

        try {
            $response = Http::withHeaders($this->headers(['x-upsert' => 'true']))
                ->attach('file', $stream, $filename, ['Content-Type' => $file->getMimeType()])
                ->post($this->objectUrl($bucket, $path));
        } catch (ConnectionException $e) {
            Log::error('Supabase Storage upload gagal: tidak dapat terhubung ke server.', [
                'bucket' => $bucket,
                'path' => $path,
                'error' => $this->redact($e->getMessage()),
            ]);

            throw $e;
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }

        if ($response->failed()) {
            Log::error('Supabase Storage upload gagal.', [
                'bucket' => $bucket,
                'path' => $path,
                'status' => $response->status(),
                'response' => $this->redact(Str::limit($response->body(), 500)),
            ]);

            $response->throw();
        }

        Log::info('Berkas berhasil diunggah ke Supabase Storage.', [
            'bucket' => $bucket,
            'path' => $path,
            'size' => (int) $file->getSize(),
            'status' => $response->status(),
        ]);

        return $path;
    }

    public function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        // Selalu layani berkas melalui rute aplikasi agar kedua bucket
        // dapat tetap bersifat private (dokumen tidak terekspos langsung).
        return route('media.show', ['path' => ltrim($path, '/')]);
    }

    public function download(string $path, string $downloadName): StreamedResponse|\Symfony\Component\HttpFoundation\Response
    {
        if ($this->usesSupabase()) {
            $bucket = $this->bucketForPath($path);

            try {
                $response = Http::withHeaders($this->headers())
                    ->get($this->objectUrl($bucket, $path, authenticated: true));
            } catch (ConnectionException $e) {
                Log::error('Supabase Storage unduh gagal: tidak dapat terhubung ke server.', [
                    'bucket' => $bucket,
                    'path' => $path,
                    'error' => $this->redact($e->getMessage()),
                ]);

                throw $e;
            }

            if ($this->isMissingObject($response)) {
                Log::warning('Objek Supabase Storage tidak ditemukan saat unduh.', [
                    'bucket' => $bucket,
                    'path' => $path,
                    'status' => $response->status(),
                ]);

                abort(404, 'Berkas tidak ditemukan.');
            }

            if ($response->failed()) {
                Log::error('Supabase Storage unduh gagal.', [
                    'bucket' => $bucket,
                    'path' => $path,
                    'status' => $response->status(),
                    'response' => $this->redact(Str::limit($response->body(), 500)),
                ]);

                $response->throw();
            }

            return response($response->body(), 200, [
                'Content-Type' => $response->header('Content-Type') ?: 'application/octet-stream',
                'Content-Disposition' => 'attachment; filename="'.$this->safeDownloadName($downloadName).'"',
                'Cache-Control' => 'no-store',
            ]);
        }

        abort_unless(Storage::disk('local')->exists($path), 404, 'Berkas tidak ditemukan.');

        return Storage::disk('local')->download($path, $downloadName);
    }

    public function contents(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if ($this->usesSupabase()) {
            $bucket = $this->bucketForPath($path);

            try {
                $response = Http::withHeaders($this->headers())
                    ->get($this->objectUrl($bucket, $path, authenticated: true));
            } catch (ConnectionException $e) {
                Log::error('Supabase Storage baca gambar gagal: tidak dapat terhubung ke server.', [
                    'bucket' => $bucket,
                    'path' => $path,
                    'error' => $this->redact($e->getMessage()),
                ]);

                throw $e;
            }

            if ($response->failed()) {
                if (! $this->isMissingObject($response)) {
                    Log::error('Supabase Storage baca gambar gagal.', [
                        'bucket' => $bucket,
                        'path' => $path,
                        'status' => $response->status(),
                        'response' => $this->redact(Str::limit($response->body(), 500)),
                    ]);
                }

                return null;
            }

            return $response->body();
        }

        return Storage::disk('local')->exists($path) ? Storage::disk('local')->get($path) : null;
    }

    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        if ($this->usesSupabase()) {
            $bucket = $this->bucketForPath($path);

            try {
                $response = Http::withHeaders($this->headers())
                    ->delete($this->objectUrl($bucket, $path));
            } catch (ConnectionException $e) {
                Log::error('Supabase Storage hapus gagal: tidak dapat terhubung ke server.', [
                    'bucket' => $bucket,
                    'path' => $path,
                    'error' => $this->redact($e->getMessage()),
                ]);

                throw $e;
            }

            if ($response->failed() && ! $this->isMissingObject($response)) {
                Log::error('Supabase Storage hapus gagal.', [
                    'bucket' => $bucket,
                    'path' => $path,
                    'status' => $response->status(),
                    'response' => $this->redact(Str::limit($response->body(), 500)),
                ]);

                $response->throw();
            }

            return;
        }

        Storage::disk('local')->delete($path);
    }

    public function usesSupabase(): bool
    {
        if (config('services.supabase.storage_driver') !== 'supabase') {
            return false;
        }

        // Jangan pernah diam-diam jatuh ke filesystem lokal ketika mode Supabase
        // dipilih tetapi kredensial belum diisi (penting untuk Vercel).
        $missing = [];
        if (! filled(config('services.supabase.url'))) {
            $missing[] = 'SUPABASE_URL';
        }
        if (! filled(config('services.supabase.service_role_key'))) {
            $missing[] = 'SUPABASE_SERVICE_ROLE_KEY';
        }

        if ($missing !== []) {
            Log::error('Konfigurasi Supabase Storage tidak lengkap.', [
                'driver' => config('services.supabase.storage_driver'),
                'missing' => $missing,
            ]);

            throw new RuntimeException('Mode Supabase Storage membutuhkan SUPABASE_URL dan SUPABASE_SERVICE_ROLE_KEY.');
        }

        return true;
    }

    /**
     * Supabase Storage dapat membalas 404 atau 400 dengan pesan "not found"
     * ketika objek sudah tidak ada; keduanya diperlakukan sebagai 404/abaikan.
     */
    private function isMissingObject(ClientResponse $response): bool
    {
        return $response->notFound()
            || ($response->clientError() && str_contains(strtolower($response->body()), 'not found'));
    }

    public function bucketForPath(string $path): string
    {
        return $this->isImagePath(ltrim($path, '/'))
            ? (string) config('services.supabase.buckets.images', 'website-images')
            : (string) config('services.supabase.buckets.documents', 'quality-documents');
    }

    public function bucketForDirectory(string $directory): string
    {
        return $this->isImagePath(trim($directory, '/'))
            ? (string) config('services.supabase.buckets.images', 'website-images')
            : (string) config('services.supabase.buckets.documents', 'quality-documents');
    }

    private function isImagePath(string $path): bool
    {
        return str_starts_with($path, 'images/') || $path === 'images';
    }

    private function validateUpload(UploadedFile $file, string $directory): void
    {
        $isImage = $this->isImagePath($directory);
        $allowed = $isImage ? self::IMAGE_EXTENSIONS : self::DOCUMENT_EXTENSIONS;
        $maxBytes = $isImage ? self::MAX_IMAGE_BYTES : self::MAX_DOCUMENT_BYTES;
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension());

        if (! in_array($extension, $allowed, true)) {
            throw ValidationException::withMessages([
                'file' => $isImage
                    ? 'Format gambar harus JPG, JPEG, PNG, atau WEBP.'
                    : 'Format berkas harus PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX, atau ZIP.',
            ]);
        }

        if ($file->getSize() > $maxBytes) {
            throw ValidationException::withMessages([
                'file' => $isImage
                    ? 'Ukuran gambar maksimal 2 MB.'
                    : 'Ukuran berkas maksimal 10 MB.',
            ]);
        }
    }

    /** @param array<string, string> $extra */
    private function headers(array $extra = []): array
    {
        $key = (string) config('services.supabase.service_role_key');

        return array_merge([
            'Authorization' => 'Bearer '.$key,
            'apikey' => $key,
        ], $extra);
    }

    private function objectUrl(string $bucket, string $path, bool $authenticated = false): string
    {
        $segments = array_map('rawurlencode', explode('/', trim($path, '/')));
        $prefix = $authenticated ? '/storage/v1/object/authenticated/' : '/storage/v1/object/';

        return rtrim((string) config('services.supabase.url'), '/')
            .$prefix.rawurlencode($bucket).'/'.implode('/', $segments);
    }

    /**
     * Menyensor service_role_key/anon_key dari teks yang akan dicatat ke log.
     */
    private function redact(string $text): string
    {
        $secrets = array_filter([
            (string) config('services.supabase.service_role_key'),
            (string) config('services.supabase.anon_key'),
        ], fn (string $secret): bool => $secret !== '');

        return $secrets === [] ? $text : str_replace($secrets, '[REDACTED]', $text);
    }

    private function safeFilename(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension());
        $extension = preg_replace('/[^a-z0-9]/', '', $extension) ?: 'bin';
        $base = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $base = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $base) ?? 'file');
        $base = trim($base, '-') ?: 'file';

        return substr($base, 0, 60).'-'.time().'-'.bin2hex(random_bytes(3)).'.'.$extension;
    }

    private function safeDownloadName(string $name): string
    {
        return str_replace(['"', "\r", "\n", '\\'], '', basename($name));
    }
}
