<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\SiteSetting;
use Illuminate\View\View;

class PublicNewsController extends Controller
{
    public function index(): View
    {
        $news = News::published()
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('public.news.index', ['news' => $news, 'settings' => SiteSetting::current()]);
    }

    public function show(string $slug): View
    {
        $news = News::published()->where('slug', $slug)->firstOrFail();

        return view('public.news.show', [
            'news' => $news,
            'related' => News::published()->where('id', '!=', $news->id)->latest('published_at')->take(3)->get(),
            'settings' => SiteSetting::current(),
        ]);
    }
}
