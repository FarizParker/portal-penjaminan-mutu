<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Abstraksi penyimpanan file:
 * - local : storage/app/private (pengembangan lokal / MySQL)
 * - supabase : Supabase Storage bucket (versi online / PostgreSQL)
 *
 * Data API Supabase sengaja tidak digunakan; aplikasi terhubung langsung
 * ke PostgreSQL melalui driver pgsql Laravel, dan hanya memakai Storage REST API.
 */
class PortalStorage
{
    public function upload(UploadedFile $file, string $directory, ?string $filename = null): string
    {
        $filename = $filename ?? $this->safeFilename($file);
        $path = trim($directory, '/').'/'.$filename;

        if ($this->usesSupabase()) {
            $endpoint = rtrim(config('services.supabase.url'), '/')
                .'/storage/v1/object/'.$this->bucket().'/'.$path;

            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.config('services.supabase.service_role_key'),
                'apikey' => config('services.supabase.service_role_key'),
                'x-upsert' => 'true',
            ])->withOptions(['verify' => true])
                ->attach('file', fopen($file->getRealPath(), 'r'), $filename, $file->getMimeType())
                ->post($endpoint);

            $response->throw();

            return $path;
        }

        Storage::disk('local')->putFileAs(trim($directory, '/'), $file, $filename);

        return $path;
    }

    public function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if ($this->usesSupabase()) {
            return rtrim(config('services.supabase.url'), '/')
                .'/storage/v1/object/public/'.$this->bucket().'/'.ltrim($path, '/');
        }

        return route('media.show', ['path' => ltrim($path, '/')]);
    }

    public function download(string $path, string $downloadName): StreamedResponse|\Symfony\Component\HttpFoundation\Response
    {
        if ($this->usesSupabase()) {
            $endpoint = rtrim(config('services.supabase.url'), '/')
                .'/storage/v1/object/'.$this->bucket().'/'.ltrim($path, '/');

            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.config('services.supabase.service_role_key'),
                'apikey' => config('services.supabase.service_role_key'),
            ])->get($endpoint);

            $response->throw();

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
            $response = Http::withHeaders([
                'Authorization' => 'Bearer '.config('services.supabase.service_role_key'),
                'apikey' => config('services.supabase.service_role_key'),
            ])->get(rtrim(config('services.supabase.url'), '/')
                .'/storage/v1/object/'.$this->bucket().'/'.ltrim($path, '/'));

            return $response->successful() ? $response->body() : null;
        }

        return Storage::disk('local')->exists($path) ? Storage::disk('local')->get($path) : null;
    }

    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        if ($this->usesSupabase()) {
            Http::withHeaders([
                'Authorization' => 'Bearer '.config('services.supabase.service_role_key'),
                'apikey' => config('services.supabase.service_role_key'),
            ])->delete(rtrim(config('services.supabase.url'), '/')
                .'/storage/v1/object/'.$this->bucket().'/'.ltrim($path, '/'));

            return;
        }

        Storage::disk('local')->delete($path);
    }

    public function usesSupabase(): bool
    {
        return config('services.supabase.storage_driver') === 'supabase'
            && filled(config('services.supabase.url'))
            && filled(config('services.supabase.service_role_key'));
    }

    private function bucket(): string
    {
        return config('services.supabase.bucket', 'portal-assets');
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
