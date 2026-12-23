<?php

namespace App\Http\Controllers;

use App\Models\PracticeSite;
use App\Models\StudyProgram;
use Illuminate\Http\Request;

class LahanPraktikController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $prodiSlug = trim((string) $request->query('prodi', ''));
        $programs = StudyProgram::query()->orderBy('id')->get();

        $sites = PracticeSite::query()
            ->with('studyProgram')
            ->where('is_active', true)
            ->when($prodiSlug !== '', function ($query) use ($prodiSlug) {
                $query->whereHas('studyProgram', fn ($program) => $program->where('slug', $prodiSlug));
            })
            ->when($q !== '', function ($query) use ($q) {
                $like = "%{$q}%";

                $query->where(function ($sub) use ($like) {
                    $sub->whereLike('name', $like)
                        ->orWhereLike('type', $like)
                        ->orWhereLike('address', $like)
                        ->orWhereLike('city', $like)
                        ->orWhereLike('contact', $like)
                        ->orWhereHas('studyProgram', fn ($program) => $program->whereLike('name', $like));
                });
            })
            ->orderBy('id')
            ->paginate(6)
            ->withQueryString();

        return view('public.lahan-praktik.index', [
            'sites' => $sites,
            'programs' => $programs,
            'q' => $q,
            'prodiSlug' => $prodiSlug,
        ]);
    }

    public function show(string $slug)
    {
        $site = PracticeSite::query()
            ->with('studyProgram')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('public.lahan-praktik.show', [
            'site' => $site,
        ]);
    }
}
