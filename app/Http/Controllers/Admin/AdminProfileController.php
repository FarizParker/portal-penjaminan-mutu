<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SiteSettingRequest;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminProfileController extends Controller
{
    public function edit(): View
    {
        return view('admin.profile.edit', ['settings' => SiteSetting::current()]);
    }

    public function update(SiteSettingRequest $request): RedirectResponse
    {
        $settings = SiteSetting::current();
        $settings->fill($request->validated());
        $settings->updated_by = $request->user()->id;
        $settings->save();

        return redirect()->route('admin.profile.edit')->with('success', 'Profil dan visi misi berhasil diperbarui.');
    }
}
