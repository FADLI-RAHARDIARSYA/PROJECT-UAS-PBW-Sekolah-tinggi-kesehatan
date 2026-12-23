<?php

namespace App\Http\Controllers;

use App\Support\PublicData;

class ProfilController extends Controller
{
    public function __invoke()
    {
        return view('public.profil', [
            'vision' => PublicData::vision(),
            'missions' => PublicData::missions(),
        ]);
    }
}
