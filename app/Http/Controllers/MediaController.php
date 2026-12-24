<?php

namespace App\Http\Controllers;

use App\Services\PortalStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function __construct(private readonly PortalStorage $storage) {}

    public function show(string $path): Response|RedirectResponse
    {
        if ($this->storage->usesSupabase()) {
            return redirect()->away($this->storage->url($path));
        }

        abort_if(str_contains($path, '..') || str_contains($path, '\\'), 404);

        abort_unless(
            preg_match('/\.(jpg|jpeg|png|webp|gif|svg)$/i', $path) === 1
                && Storage::disk('local')->exists($path),
            404
        );

        return response()->file(Storage::disk('local')->path($path));
    }
}
