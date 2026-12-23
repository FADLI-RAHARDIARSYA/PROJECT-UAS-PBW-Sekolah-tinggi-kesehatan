<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHeroSlideRequest;
use App\Http\Requests\UpdateHeroSlideRequest;
use App\Models\HeroSlide;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', HeroSlide::class);

        $q = trim((string) $request->query('q', ''));

        $slides = HeroSlide::query()
            ->when($q !== '', function ($query) use ($q) {
                $like = "%{$q}%";

                $query->where(function ($sub) use ($like) {
                    $sub->whereLike('title', $like)
                        ->orWhereLike('badge', $like);
                });
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.hero-slides.index', [
            'slides' => $slides,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', HeroSlide::class);

        return view('admin.hero-slides.create', [
            'slide' => new HeroSlide(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(StoreHeroSlideRequest $request): RedirectResponse
    {
        Gate::authorize('create', HeroSlide::class);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = Media::store($request->file('image'), 'hero-slides');
        }

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        HeroSlide::query()->create($data);

        return redirect()->route('admin.hero-slides.index')
            ->with('status', 'Hero slide berhasil ditambahkan.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        Gate::authorize('update', $heroSlide);

        return view('admin.hero-slides.edit', [
            'slide' => $heroSlide,
        ]);
    }

    public function update(UpdateHeroSlideRequest $request, HeroSlide $heroSlide): RedirectResponse
    {
        Gate::authorize('update', $heroSlide);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            Media::delete($heroSlide->image);
            $data['image'] = Media::store($request->file('image'), 'hero-slides');
        } else {
            unset($data['image']);
        }

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        $heroSlide->update($data);

        return redirect()->route('admin.hero-slides.index')
            ->with('status', 'Hero slide berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        Gate::authorize('delete', $heroSlide);

        Media::delete($heroSlide->image);
        $heroSlide->delete();

        return redirect()->route('admin.hero-slides.index')
            ->with('status', 'Hero slide berhasil dihapus.');
    }
}
