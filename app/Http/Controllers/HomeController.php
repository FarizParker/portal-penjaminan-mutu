<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\QualityDocument;
use App\Models\SiteSetting;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('public.home', [
            'settings' => SiteSetting::current(),
            'news' => News::published()->latest('published_at')->take(3)->get(),
            'announcements' => Announcement::published()->latest('published_at')->take(4)->get(),
            'documents' => QualityDocument::published()->latest('published_at')->take(4)->get(),
            'stats' => [
                'documents' => QualityDocument::published()->count(),
                'programs' => StudyProgram::published()->count(),
                'facilities' => Facility::published()->count(),
                'news' => News::published()->count(),
            ],
        ]);
    }
}
