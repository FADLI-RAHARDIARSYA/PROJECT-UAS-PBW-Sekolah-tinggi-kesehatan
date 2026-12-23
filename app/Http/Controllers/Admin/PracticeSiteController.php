<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePracticeSiteRequest;
use App\Http\Requests\UpdatePracticeSiteRequest;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PracticeSiteController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', PracticeSite::class);

        $q = trim((string) $request->query('q', ''));
        $prodiSlug = trim((string) $request->query('prodi', ''));

        $sites = PracticeSite::query()
            ->with('studyProgram')
            ->when($q !== '', function ($query) use ($q) {
                $like = "%{$q}%";

                $query->where(function ($sub) use ($like) {
                    $sub->whereLike('name', $like)
                        ->orWhereLike('type', $like)
                        ->orWhereLike('address', $like)
                        ->orWhereLike('city', $like)
                        ->orWhereLike('contact', $like)
                        ->orWhereHas('studyProgram', fn ($program) => $program->whereLike('name', $like));
                });
            })
            ->when($prodiSlug !== '', function ($query) use ($prodiSlug) {
                $query->whereHas('studyProgram', fn ($program) => $program->where('slug', $prodiSlug));
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.practice-sites.index', [
            'sites' => $sites,
            'programs' => StudyProgram::query()->orderBy('name')->get(),
            'q' => $q,
            'prodiSlug' => $prodiSlug,
        ]);
    }

    public function store(StorePracticeSiteRequest $request): RedirectResponse
    {
        Gate::authorize('create', PracticeSite::class);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = Media::store($request->file('image'), 'practice-sites');
        }

        $data['is_active'] = $request->boolean('is_active');

        PracticeSite::query()->create($data);

        return redirect()->route('admin.practice-sites.index')
            ->with('status', 'Lahan praktik berhasil ditambahkan.');
    }

    public function edit(PracticeSite $practiceSite): View
    {
        Gate::authorize('update', $practiceSite);

        return view('admin.practice-sites.edit', [
            'site' => $practiceSite,
            'programs' => StudyProgram::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdatePracticeSiteRequest $request, PracticeSite $practiceSite): RedirectResponse
    {
        Gate::authorize('update', $practiceSite);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            Media::delete($practiceSite->image);
            $data['image'] = Media::store($request->file('image'), 'practice-sites');
        } else {
            unset($data['image']);
        }

        $data['is_active'] = $request->boolean('is_active');

        $practiceSite->update($data);

        return redirect()->route('admin.practice-sites.index')
            ->with('status', 'Lahan praktik berhasil diperbarui.');
    }

    public function destroy(PracticeSite $practiceSite): RedirectResponse
    {
        Gate::authorize('delete', $practiceSite);

        Media::delete($practiceSite->image);
        $practiceSite->delete();

        return redirect()->route('admin.practice-sites.index')
            ->with('status', 'Lahan praktik berhasil dihapus.');
    }
}
