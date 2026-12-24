<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\QualityDocument;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'documents' => QualityDocument::count(),
                'published_documents' => QualityDocument::published()->count(),
                'draft_documents' => QualityDocument::where('status', 'draft')->count(),
                'news' => News::count(),
                'announcements' => Announcement::count(),
                'programs' => StudyProgram::count(),
                'facilities' => Facility::count(),
                'users' => User::count(),
            ],
            'recentDocuments' => QualityDocument::latest()->take(5)->get(),
        ]);
    }
}
