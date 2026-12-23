<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\Post;
use App\Models\PracticeSite;
use App\Models\StudyProgram;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'berita' => Post::query()->where('type', Post::TYPE_BERITA)->count(),
            'pengumuman' => Post::query()->where('type', Post::TYPE_PENGUMUMAN)->count(),
            'program_studi' => StudyProgram::query()->count(),
            'lahan_aktif' => PracticeSite::query()->where('is_active', true)->count(),
            'lahan_total' => PracticeSite::query()->count(),
            'fasilitas' => Facility::query()->count(),
        ];

        $recentPosts = Post::query()
            ->with('author')
            ->orderByDesc('published_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentPosts' => $recentPosts,
        ]);
    }
}
