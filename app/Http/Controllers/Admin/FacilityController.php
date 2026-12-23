<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFacilityRequest;
use App\Http\Requests\UpdateFacilityRequest;
use App\Models\Facility;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Facility::class);

        $q = trim((string) $request->query('q', ''));

        $facilities = Facility::query()
            ->when($q !== '', function ($query) use ($q) {
                $like = "%{$q}%";

                $query->where(function ($sub) use ($like) {
                    $sub->whereLike('name', $like)
                        ->orWhereLike('category', $like)
                        ->orWhereLike('description', $like);
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', [
            'facilities' => $facilities,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Facility::class);

        return view('admin.facilities.create', [
            'facility' => new Facility,
        ]);
    }

    public function store(StoreFacilityRequest $request): RedirectResponse
    {
        Gate::authorize('create', Facility::class);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = Media::store($request->file('image'), 'facilities');
        }

        Facility::query()->create($data);

        return redirect()->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Facility $facility): View
    {
        Gate::authorize('update', $facility);

        return view('admin.facilities.edit', [
            'facility' => $facility,
        ]);
    }

    public function update(UpdateFacilityRequest $request, Facility $facility): RedirectResponse
    {
        Gate::authorize('update', $facility);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            Media::delete($facility->image);
            $data['image'] = Media::store($request->file('image'), 'facilities');
        } else {
            unset($data['image']);
        }

        $facility->update($data);

        return redirect()->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        Gate::authorize('delete', $facility);

        Media::delete($facility->image);
        $facility->delete();

        return redirect()->route('admin.facilities.index')
            ->with('status', 'Fasilitas berhasil dihapus.');
    }
}
