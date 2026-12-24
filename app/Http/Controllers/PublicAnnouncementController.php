<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\SiteSetting;
use Illuminate\View\View;

class PublicAnnouncementController extends Controller
{
    public function index(): View
    {
        return view('public.announcements.index', [
            'announcements' => Announcement::published()->latest('published_at')->paginate(9)->withQueryString(),
            'settings' => SiteSetting::current(),
        ]);
    }

    public function show(string $slug): View
    {
        return view('public.announcements.show', [
            'announcement' => Announcement::published()->where('slug', $slug)->firstOrFail(),
            'settings' => SiteSetting::current(),
        ]);
    }
}
