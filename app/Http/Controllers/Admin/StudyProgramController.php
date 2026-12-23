<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStudyProgramRequest;
use App\Http\Requests\UpdateStudyProgramRequest;
use App\Models\StudyProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StudyProgramController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', StudyProgram::class);

        $q = trim((string) $request->query('q', ''));

        $programs = StudyProgram::query()
            ->when($q !== '', function ($query) use ($q) {
                $like = "%{$q}%";

                $query->where(function ($sub) use ($like) {
                    $sub->whereLike('name', $like)
                        ->orWhereLike('degree', $like)
                        ->orWhereLike('accreditation', $like)
                        ->orWhereLike('duration', $like);
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.study-programs.index', [
            'programs' => $programs,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', StudyProgram::class);

        return view('admin.study-programs.create', [
            'program' => new StudyProgram,
        ]);
    }

    public function store(StoreStudyProgramRequest $request): RedirectResponse
    {
        Gate::authorize('create', StudyProgram::class);

        StudyProgram::query()->create($request->validated());

        return redirect()->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram): View
    {
        Gate::authorize('update', $studyProgram);

        return view('admin.study-programs.edit', [
            'program' => $studyProgram,
        ]);
    }

    public function update(UpdateStudyProgramRequest $request, StudyProgram $studyProgram): RedirectResponse
    {
        Gate::authorize('update', $studyProgram);

        $studyProgram->update($request->validated());

        return redirect()->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram): RedirectResponse
    {
        Gate::authorize('delete', $studyProgram);

        if ($studyProgram->practiceSites()->exists()) {
            return back()->withErrors([
                'program' => 'Program studi tidak dapat dihapus karena masih memiliki lahan praktik.',
            ]);
        }

        $studyProgram->delete();

        return redirect()->route('admin.study-programs.index')
            ->with('status', 'Program studi berhasil dihapus.');
    }
}
