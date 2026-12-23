<?php

namespace App\Http\Controllers;

use App\Support\PublicData;

class ProgramStudiController extends Controller
{
    public function __invoke()
    {
        return view('public.program-studi', [
            'programs' => PublicData::programs(),
        ]);
    }
}
