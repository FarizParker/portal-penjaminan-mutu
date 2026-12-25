<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudyProgramRequest;
use App\Models\StudyProgram;
use App\Services\PortalStorage;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminStudyProgramController extends Controller
{
    public function __construct(private readonly PortalStorage $storage) {}

    public function index(): View
    {
        return view('admin.study-programs.index', [
            'programs' => StudyProgram::orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.study-programs.form', ['program' => new StudyProgram()]);
    }

    public function store(StudyProgramRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['user_id'] = $request->user()->id;
        $validated['slug'] = SlugHelper::make(StudyProgram::class, $validated['name']);
        $validated['is_published'] = $request->boolean('is_published', true);
        $validated['image_path'] = $request->hasFile('image')
            ? $this->storage->upload($request->file('image'), 'images/programs')
            : null;

        StudyProgram::create($validated);

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        return view('admin.study-programs.form', ['program' => $studyProgram]);
    }

    public function update(StudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        $validated = $request->validated();
        $validated['is_published'] = $request->boolean('is_published', true);

        $replacedImage = null;

        if ($request->hasFile('image')) {
            $replacedImage = $studyProgram->image_path;
            $validated['image_path'] = $this->storage->upload($request->file('image'), 'images/programs');
        } else {
            unset($validated['image']);
        }

        $studyProgram->update($validated);

        if ($replacedImage) {
            $this->storage->delete($replacedImage);
        }

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        $this->storage->delete($studyProgram->image_path);
        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')->with('success', 'Program studi berhasil dihapus.');
    }
}
