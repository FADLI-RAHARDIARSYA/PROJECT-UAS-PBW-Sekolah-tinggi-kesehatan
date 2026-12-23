<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $posts = Post::query()
            ->where('type', Post::TYPE_BERITA)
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
            ->paginate(6)
            ->withQueryString();

        $featured = $posts->currentPage() === 1 ? $posts->first() : null;
        $gridPosts = $featured
            ? $posts->getCollection()->slice(1)->values()
            : $posts->getCollection();

        return view('public.berita.index', [
            'posts' => $posts,
            'featured' => $featured,
            'gridPosts' => $gridPosts,
            'q' => $q,
        ]);
    }

    public function show(string $slug)
    {
        $post = Post::query()
            ->where('type', Post::TYPE_BERITA)
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Post::query()
            ->where('type', Post::TYPE_BERITA)
            ->whereKeyNot($post->getKey())
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get()
            ->sortByDesc(fn (Post $item) => ($item->category === $post->category ? '1' : '0').$item->published_at?->timestamp)
            ->take(3)
            ->values();

        return view('public.berita.show', [
            'post' => $post,
            'related' => $related,
        ]);
    }
}
