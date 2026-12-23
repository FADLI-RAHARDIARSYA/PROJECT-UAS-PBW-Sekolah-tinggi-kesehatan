<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePageRequest;
use App\Models\Page;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PageController extends Controller
{
    public function edit(Page $page): View
    {
        Gate::authorize('update', $page);

        abort_unless(in_array($page->slug, Page::EDITABLE_SLUGS, true), 404);

        if ($page->slug === Page::SLUG_VISI_MISI) {
            $vision = $page->visionData();

            return view('admin.pages.edit', [
                'page' => $page,
                'isVisiMisi' => true,
                'vision' => $vision,
                'missionsText' => implode("\n", $vision['missions']),
            ]);
        }

        return view('admin.pages.edit', [
            'page' => $page,
            'isVisiMisi' => false,
            'welcome' => $page->welcomeData(),
        ]);
    }

    public function update(UpdatePageRequest $request, Page $page): RedirectResponse
    {
        Gate::authorize('update', $page);

        abort_unless(in_array($page->slug, Page::EDITABLE_SLUGS, true), 404);

        $data = $request->validated();

        if ($page->slug === Page::SLUG_VISI_MISI) {
            $page->update([
                'title' => $data['title'],
                'content' => Page::formatVisiMisiContent(
                    $data['vision'],
                    $data['footer'] ?? '',
                    $data['missions'],
                ),
            ]);

            return redirect()->route('admin.pages.edit', $page)
                ->with('status', 'Visi dan misi berhasil diperbarui.');
        }

        $payload = [
            'title' => $data['title'],
            'content' => Page::formatWelcomeContent(
                $data['paragraphs'],
                $data['name'],
                $data['role'],
            ),
        ];

        if ($request->hasFile('image')) {
            Media::delete($page->image);
            $payload['image'] = Media::store($request->file('image'), 'pages');
        }

        $page->update($payload);

        return redirect()->route('admin.pages.edit', $page)
            ->with('status', 'Sambutan pimpinan berhasil diperbarui.');
    }
}
