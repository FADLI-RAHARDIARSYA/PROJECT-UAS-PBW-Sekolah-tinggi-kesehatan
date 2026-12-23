<?php

namespace App\Http\Controllers;

use App\Support\PublicData;

class BerandaController extends Controller
{
    public function __invoke()
    {
        $hero = PublicData::heroSlides()[0];
        $news = PublicData::news()->sortByDesc('date')->take(2)->values();
        $announcements = PublicData::announcements()->take(3);
        $programs = PublicData::programs();
        $practiceSites = PublicData::practiceSites()
            ->where('active', true)
            ->sortBy('code')
            ->take(3)
            ->values();
        $facilities = PublicData::facilities()->take(4)->values();

        return view('public.beranda', compact(
            'hero',
            'news',
            'announcements',
            'programs',
            'practiceSites',
            'facilities',
        ) + [
            'stats' => PublicData::stats(),
            'welcome' => PublicData::welcome(),
            'vision' => PublicData::vision(),
            'missions' => PublicData::missions(),
        ]);
    }
}
