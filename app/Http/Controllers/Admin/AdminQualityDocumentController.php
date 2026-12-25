<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\QualityDocumentRequest;
use App\Models\QualityDocument;
use App\Services\PortalStorage;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminQualityDocumentController extends Controller
{
    public function __construct(private readonly PortalStorage $storage) {}

    public function index(Request $request): View
    {
        $documents = QualityDocument::query()
            ->search($request->string('q')->toString())
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->string('category')))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.documents.index', [
            'documents' => $documents,
            'categories' => QualityDocument::select('category')->distinct()->orderBy('category')->pluck('category'),
            'filters' => $request->only(['q', 'status', 'category']),
        ]);
    }

    public function create(): View
    {
        return view('admin.documents.form', ['document' => new QualityDocument()]);
    }

    public function store(QualityDocumentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $path = $this->storage->upload($request->file('file'), 'documents');

        QualityDocument::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => SlugHelper::make(QualityDocument::class, $validated['title']),
            'document_type' => $validated['document_type'],
            'category' => $validated['category'],
            'document_number' => $validated['document_number'] ?? null,
            'year' => $validated['year'],
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
            'file_name' => $request->file('file')->getClientOriginalName(),
            'file_size' => $request->file('file')->getSize(),
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published' ? now() : null,
        ]);

        return redirect()->route('admin.documents.index')->with('success', 'Dokumen berhasil ditambahkan.');
    }

    public function edit(QualityDocument $document): View
    {
        return view('admin.documents.form', ['document' => $document]);
    }

    public function update(QualityDocumentRequest $request, QualityDocument $document): RedirectResponse
    {
        $validated = $request->validated();
        $data = [
            'title' => $validated['title'],
            'document_type' => $validated['document_type'],
            'category' => $validated['category'],
            'document_number' => $validated['document_number'] ?? null,
            'year' => $validated['year'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published' ? ($document->published_at ?? now()) : null,
        ];

        $replacedFilePath = null;

        if ($request->hasFile('file')) {
            $replacedFilePath = $document->file_path;
            $data['file_path'] = $this->storage->upload($request->file('file'), 'documents');
            $data['file_name'] = $request->file('file')->getClientOriginalName();
            $data['file_size'] = $request->file('file')->getSize();
        }

        $document->update($data);

        // Hapus berkas lama setelah unggahan baru dan pembaruan database berhasil.
        if ($replacedFilePath) {
            $this->storage->delete($replacedFilePath);
        }

        return redirect()->route('admin.documents.index')->with('success', 'Dokumen berhasil diperbarui.');
    }

    public function destroy(QualityDocument $document): RedirectResponse
    {
        $this->storage->delete($document->file_path);
        $document->delete();

        return redirect()->route('admin.documents.index')->with('success', 'Dokumen berhasil dihapus.');
    }
}
