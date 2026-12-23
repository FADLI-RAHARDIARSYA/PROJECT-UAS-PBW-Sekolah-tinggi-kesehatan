<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use App\Support\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Post::class);

        $q = trim((string) $request->query('q', ''));
        $type = trim((string) $request->query('type', ''));

        $posts = Post::query()
            ->with('author')
            ->when(in_array($type, [Post::TYPE_BERITA, Post::TYPE_PENGUMUMAN], true), fn ($query) => $query->where('type', $type))
            ->when($q !== '', function ($query) use ($q) {
                $like = "%{$q}%";

                $query->where(function ($sub) use ($like) {
                    $sub->whereLike('title', $like)
                        ->orWhereLike('category', $like)
                        ->orWhereLike('excerpt', $like)
                        ->orWhereLike('body', $like);
                });
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'q' => $q,
            'type' => $type,
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Post::class);

        $type = in_array($request->query('type'), [Post::TYPE_BERITA, Post::TYPE_PENGUMUMAN], true)
            ? $request->query('type')
            : Post::TYPE_BERITA;

        $post = new Post([
            'type' => $type,
            'published_at' => now(),
        ]);

        return view('admin.posts.create', [
            'post' => $post,
        ]);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        Gate::authorize('create', Post::class);

        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['published_at'] = filled($data['published_at'] ?? null) ? $data['published_at'] : now();

        if ($request->hasFile('image')) {
            $data['image'] = Media::store($request->file('image'), 'posts');
        }

        Post::query()->create($data);

        return redirect()->route('admin.posts.index')
            ->with('status', 'Konten berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update', $post);

        return view('admin.posts.edit', [
            'post' => $post,
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        Gate::authorize('update', $post);

        $data = $request->validated();

        if ($request->hasFile('image')) {
            Media::delete($post->image);
            $data['image'] = Media::store($request->file('image'), 'posts');
        } else {
            unset($data['image']);
        }

        $data['published_at'] = filled($data['published_at'] ?? null) ? $data['published_at'] : now();

        $post->update($data);

        return redirect()->route('admin.posts.index')
            ->with('status', 'Konten berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        Media::delete($post->image);
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('status', 'Konten berhasil dihapus.');
    }
}
