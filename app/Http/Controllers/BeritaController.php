<?php

namespace App\Http\Controllers;

use App\Support\PublicData;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class BeritaController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $posts = PublicData::news()->sortByDesc('date')->values();

        if ($q !== '') {
            $needle = mb_strtolower($q);

            $posts = $posts->filter(function (array $post) use ($needle) {
                $haystack = mb_strtolower(implode(' ', [
                    $post['title'],
                    $post['category'],
                    $post['excerpt'],
                    $post['author'],
                    implode(' ', $post['body']),
                ]));

                return str_contains($haystack, $needle);
            })->values();
        }

        $perPage = 6;
        $page = max(1, (int) $request->query('page', 1));

        $paginator = new LengthAwarePaginator(
            $posts->forPage($page, $perPage)->values(),
            $posts->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ],
        );

        $featured = $page === 1 ? $paginator->first() : null;
        $gridPosts = $featured
            ? $paginator->getCollection()->slice(1)->values()
            : $paginator->getCollection();

        return view('public.berita.index', [
            'posts' => $paginator,
            'featured' => $featured,
            'gridPosts' => $gridPosts,
            'q' => $q,
        ]);
    }

    public function show(string $slug)
    {
        $post = PublicData::news()->firstWhere('slug', $slug);

        abort_if(! $post, 404);

        $related = PublicData::news()
            ->filter(fn (array $item) => $item['slug'] !== $post['slug'])
            ->sortByDesc(fn (array $item) => ($item['category'] === $post['category'] ? '1' : '0').$item['date'])
            ->take(3)
            ->values();

        return view('public.berita.show', [
            'post' => $post,
            'related' => $related,
        ]);
    }
}
