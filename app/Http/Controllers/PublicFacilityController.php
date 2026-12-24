<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\SiteSetting;
use Illuminate\View\View;

class PublicFacilityController extends Controller
{
    public function index(): View
    {
        return view('public.facilities.index', [
            'facilities' => Facility::published()->orderBy('name')->paginate(9)->withQueryString(),
            'settings' => SiteSetting::current(),
        ]);
    }

    public function show(string $slug): View
    {
        return view('public.facilities.show', [
            'facility' => Facility::published()->where('slug', $slug)->firstOrFail(),
            'settings' => SiteSetting::current(),
        ]);
    }
}
