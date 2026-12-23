<?php

namespace App\Http\Controllers;

use App\Support\PublicData;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class LahanPraktikController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $prodiSlug = trim((string) $request->query('prodi', ''));
        $programs = PublicData::programs()->keyBy('slug');

        $sites = PublicData::practiceSites()
            ->where('active', true)
            ->sortBy('code')
            ->values();

        if ($prodiSlug !== '') {
            $sites = $programs->has($prodiSlug)
                ? $sites->filter(fn (array $site) => in_array($prodiSlug, $site['prodi'], true))->values()
                : collect();
        }

        if ($q !== '') {
            $needle = mb_strtolower($q);

            $sites = $sites->filter(function (array $site) use ($needle, $programs) {
                $prodiNames = collect($site['prodi'])
                    ->map(fn (string $slug) => $programs->get($slug)['name'] ?? $slug)
                    ->implode(' ');

                $haystack = mb_strtolower(implode(' ', [
                    $site['name'],
                    $site['type'],
                    $site['address'],
                    $site['city'],
                    $site['code'],
                    $prodiNames,
                ]));

                return str_contains($haystack, $needle);
            })->values();
        }

        $perPage = 6;
        $page = max(1, (int) $request->query('page', 1));

        $paginator = new LengthAwarePaginator(
            $sites->forPage($page, $perPage)->values(),
            $sites->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ],
        );

        return view('public.lahan-praktik.index', [
            'sites' => $paginator,
            'programs' => $programs,
            'q' => $q,
            'prodiSlug' => $prodiSlug,
        ]);
    }

    public function show(string $slug)
    {
        $site = PublicData::practiceSites()
            ->first(fn (array $item) => $item['slug'] === $slug && $item['active']);

        abort_if(! $site, 404);

        $programs = PublicData::programs()->keyBy('slug');
        $sitePrograms = collect($site['prodi'])
            ->map(fn (string $programSlug) => $programs->get($programSlug))
            ->filter()
            ->values();

        return view('public.lahan-praktik.show', [
            'site' => $site,
            'sitePrograms' => $sitePrograms,
        ]);
    }
}
