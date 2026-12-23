<?php

namespace App\Http\Controllers;

use App\Models\Page;

class ProfilController extends Controller
{
    public function __invoke()
    {
        $page = Page::query()->where('slug', Page::SLUG_VISI_MISI)->first();

        $vision = $page?->visionData() ?? [
            'label' => 'Visi Institusi',
            'text' => '',
            'footer' => '',
            'missions' => [],
        ];

        return view('public.profil', [
            'vision' => $vision,
            'missions' => $vision['missions'],
        ]);
    }
}
