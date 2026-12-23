<?php

namespace App\Http\Controllers;

use App\Models\Facility;

class FasilitasController extends Controller
{
    public function __invoke()
    {
        return view('public.fasilitas', [
            'facilities' => Facility::query()->orderBy('id')->get(),
        ]);
    }
}
