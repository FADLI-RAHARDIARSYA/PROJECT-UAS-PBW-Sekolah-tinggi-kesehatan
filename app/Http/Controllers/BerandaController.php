<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\PracticeSite;
use App\Models\StudyProgram;

class BerandaController extends Controller
{
    public function __invoke()
    {
        $hero = HeroSlide::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->first() ?? new HeroSlide([
                'badge' => 'Pendidikan Tinggi Kesehatan Terakreditasi',
                'title' => 'STIKes Banua Sehat',
                'description' => 'Portal resmi STIKes Banua Sehat.',
                'image' => 'images/hero_kampus_crop.jpg',
            ]);

        $welcomePage = Page::query()->where('slug', Page::SLUG_SAMBUTAN)->first();
        $welcome = $welcomePage?->welcomeData() ?? [
            'label' => 'Sambutan Pimpinan',
            'title' => 'Sambutan Pimpinan',
            'paragraphs' => [],
            'name' => '',
            'role' => '',
            'image' => null,
            'image_alt' => 'Sambutan Pimpinan STIKes Banua Sehat',
        ];

        $visionPage = Page::query()->where('slug', Page::SLUG_VISI_MISI)->first();
        $vision = $visionPage?->visionData() ?? [
            'label' => 'Visi Institusi',
            'text' => '',
            'footer' => '',
            'missions' => [],
        ];

        $news = Post::query()
            ->where('type', Post::TYPE_BERITA)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(2)
            ->get();

        $announcements = Post::query()
            ->where('type', Post::TYPE_PENGUMUMAN)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        $programs = StudyProgram::query()->orderBy('id')->get();

        $practiceSites = PracticeSite::query()
            ->with('studyProgram')
            ->where('is_active', true)
            ->orderBy('id')
            ->take(3)
            ->get();

        $facilities = Facility::query()->orderBy('id')->take(4)->get();

        $stats = [
            ['value' => $programs->count(), 'label' => 'Program Studi'],
            ['value' => PracticeSite::query()->where('is_active', true)->count(), 'label' => 'Lahan Praktik Aktif'],
            ['value' => Facility::query()->count(), 'label' => 'Fasilitas Pendukung'],
            ['value' => Post::query()->where('type', Post::TYPE_BERITA)->count(), 'label' => 'Berita & Kegiatan'],
        ];

        return view('public.beranda', compact(
            'hero',
            'news',
            'announcements',
            'programs',
            'practiceSites',
            'facilities',
            'stats',
            'welcome',
            'vision',
        ) + [
            'missions' => $vision['missions'],
        ]);
    }
}
