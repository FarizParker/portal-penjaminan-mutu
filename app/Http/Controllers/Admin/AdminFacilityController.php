<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;
use App\Models\Facility;
use App\Services\PortalStorage;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminFacilityController extends Controller
{
    public function __construct(private readonly PortalStorage $storage) {}

    public function index(): View
    {
        return view('admin.facilities.index', [
            'facilities' => Facility::orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.facilities.form', ['facility' => new Facility()]);
    }

    public function store(FacilityRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['user_id'] = $request->user()->id;
        $validated['slug'] = SlugHelper::make(Facility::class, $validated['name']);
        $validated['is_published'] = $request->boolean('is_published', true);
        $validated['image_path'] = $request->hasFile('image')
            ? $this->storage->upload($request->file('image'), 'images/facilities')
            : null;

        Facility::create($validated);

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.form', ['facility' => $facility]);
    }

    public function update(FacilityRequest $request, Facility $facility): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_published'] = $request->boolean('is_published', true);

        $replacedImage = null;

        if ($request->hasFile('image')) {
            $replacedImage = $facility->image_path;
            $validated['image_path'] = $this->storage->upload($request->file('image'), 'images/facilities');
        } else {
            unset($validated['image']);
        }

        $facility->update($validated);

        if ($replacedImage) {
            $this->storage->delete($replacedImage);
        }

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $this->storage->delete($facility->image_path);
        $facility->delete();

        return redirect()->route('admin.facilities.index')->with('success', 'Fasilitas berhasil dihapus.');
    }
}
