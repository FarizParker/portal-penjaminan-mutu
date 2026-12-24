<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Models\StudyProgram;
use Illuminate\View\View;

class PublicStudyProgramController extends Controller
{
    public function index(): View
    {
        return view('public.study-programs.index', [
            'programs' => StudyProgram::published()->orderBy('name')->paginate(9)->withQueryString(),
            'settings' => SiteSetting::current(),
        ]);
    }

    public function show(string $slug): View
    {
        return view('public.study-programs.show', [
            'program' => StudyProgram::published()->where('slug', $slug)->firstOrFail(),
            'settings' => SiteSetting::current(),
        ]);
    }
}
