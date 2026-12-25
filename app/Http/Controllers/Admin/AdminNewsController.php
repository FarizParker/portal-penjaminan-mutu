<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest;
use App\Models\News;
use App\Services\PortalStorage;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminNewsController extends Controller
{
    public function __construct(private readonly PortalStorage $storage) {}

    public function index(Request $request): View
    {
        return view('admin.news.index', [
            'news' => News::query()
                ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'filters' => $request->only(['status']),
        ]);
    }

    public function create(): View
    {
        return view('admin.news.form', ['news' => new News()]);
    }

    public function store(NewsRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['user_id'] = $request->user()->id;
        $validated['slug'] = SlugHelper::make(News::class, $validated['title']);
        $validated['published_at'] = $validated['status'] === 'published' ? now() : null;
        $validated['image_path'] = $request->hasFile('image')
            ? $this->storage->upload($request->file('image'), 'images/news')
            : null;

        News::create($validated);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.form', ['news' => $news]);
    }

    public function update(NewsRequest $request, News $news): RedirectResponse
    {
        $validated = $request->validated();
        $validated['published_at'] = $validated['status'] === 'published' ? ($news->published_at ?? now()) : null;

        $replacedImage = null;

        if ($request->hasFile('image')) {
            $replacedImage = $news->image_path;
            $validated['image_path'] = $this->storage->upload($request->file('image'), 'images/news');
        } else {
            unset($validated['image']);
        }

        $news->update($validated);

        if ($replacedImage) {
            $this->storage->delete($replacedImage);
        }

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        $this->storage->delete($news->image_path);
        $news->delete();

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dihapus.');
    }
}
