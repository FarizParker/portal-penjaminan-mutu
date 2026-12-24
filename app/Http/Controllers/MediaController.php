<?php

namespace App\Http\Controllers;

use App\Services\PortalStorage;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function __construct(private readonly PortalStorage $storage) {}

    public function show(string $path): Response
    {
        abort_if(str_contains($path, '..') || str_contains($path, '\\'), 404);

        abort_unless(preg_match('/^[a-zA-Z0-9_\/-]+\.(jpg|jpeg|png|webp|gif|svg)$/i', $path) === 1, 404);

        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mime = match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
        };

        if ($this->storage->usesSupabase()) {
            $contents = $this->storage->contents($path);
            abort_if($contents === null, 404);

            return response($contents, 200, ['Content-Type' => $mime, 'Cache-Control' => 'public, max-age=3600']);
        }

        abort_unless(Storage::disk('local')->exists($path), 404);

        return response(Storage::disk('local')->get($path), 200, [
            'Content-Type' => $mime,
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
