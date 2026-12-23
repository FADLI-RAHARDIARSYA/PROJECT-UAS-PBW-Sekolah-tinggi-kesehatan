<?php

namespace App\Http\Controllers;

use App\Models\StudyProgram;

class ProgramStudiController extends Controller
{
    public function __invoke()
    {
        return view('public.program-studi', [
            'programs' => StudyProgram::query()->orderBy('id')->get(),
        ]);
    }
}
