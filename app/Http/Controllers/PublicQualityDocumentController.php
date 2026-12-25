<?php

namespace App\Http\Controllers;

use App\Models\QualityDocument;
use App\Models\SiteSetting;
use App\Services\PortalStorage;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicQualityDocumentController extends Controller
{
    public function __construct(private readonly PortalStorage $storage) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'category', 'document_type', 'year']);

        $documents = QualityDocument::published()
            ->search($request->string('q')->toString())
            ->filter($filters)
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $facets = QualityDocument::published()
            ->selectRaw('category, document_type, year')
            ->get();

        return view('public.documents.index', [
            'documents' => $documents,
            'filters' => $filters,
            'categories' => $facets->pluck('category')->unique()->sort()->values(),
            'types' => $facets->pluck('document_type')->unique()->sort()->values(),
            'years' => $facets->pluck('year')->unique()->sortDesc()->values(),
            'totalPublished' => QualityDocument::published()->count(),
            'settings' => SiteSetting::current(),
        ]);
    }

    public function show(string $slug): View
    {
        $document = QualityDocument::published()->where('slug', $slug)->firstOrFail();

        return view('public.documents.show', [
            'document' => $document,
            'fileUrl' => $this->storage->url($document->file_path),
            'related' => QualityDocument::published()
                ->where('id', '!=', $document->id)
                ->where(fn ($q) => $q->where('category', $document->category)->orWhere('year', $document->year))
                ->latest('published_at')
                ->take(4)
                ->get(),
            'settings' => SiteSetting::current(),
        ]);
    }

    public function download(string $slug): StreamedResponse|Response
    {
        $document = QualityDocument::published()->where('slug', $slug)->firstOrFail();

        return $this->storage->download($document->file_path, $document->file_name);
    }
}
