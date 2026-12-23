<?php

namespace App\Http\Controllers;

use App\Support\PublicData;

class FasilitasController extends Controller
{
    public function __invoke()
    {
        return view('public.fasilitas', [
            'facilities' => PublicData::facilities(),
        ]);
    }
}
