@extends('layouts.public')

@section('title', 'Beranda — Portal Resmi STIKes Banua Sehat')
@section('meta_description', 'Portal resmi STIKes Banua Sehat: program studi kesehatan, lahan praktik klinik, fasilitas laboratorium, berita, dan pengumuman akademik.')

@section('content')
    {{-- Hero --}}
    <section class="bg-light-primary text-light-on-primary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-16 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-6 flex flex-col gap-5 md:gap-6">
                <span class="inline-flex items-center gap-2 self-start px-3.5 py-1.5 rounded-full bg-light-primary-container text-light-on-primary font-label">
                    <span class="w-2 h-2 rounded-full bg-accent"></span>
                    <span class="text-label-sm md:text-label-md">{{ $hero['badge'] }}</span>
                </span>

                <h1 class="font-headline text-display-lg-mobile lg:text-display-lg text-light-on-primary text-balance">
                    {{ $hero['title'] }}
                </h1>

                <p class="font-body text-body-md md:text-body-lg text-light-on-primary-container text-pretty max-w-prose">
                    {{ $hero['description'] }}
                </p>

                <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3 sm:gap-4 pt-2">
                    <a href="{{ route('lahan-praktik.index') }}"
                       class="inline-flex items-center justify-center gap-2 px-5 md:px-6 py-3 rounded bg-accent text-on-accent font-label hover:bg-light-secondary-container transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                        <span class="font-label text-label-lg">Jelajahi Lahan Praktik</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </a>
                    <a href="{{ route('program-studi') }}"
                       class="inline-flex items-center justify-center gap-2 px-5 md:px-6 py-3 rounded border border-light-on-primary-container text-light-on-primary font-label hover:bg-light-primary-container transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent">
                        <span class="font-label text-label-lg">Lihat Program Studi</span>
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-lg overflow-hidden border border-light-primary-container shadow-sm">
                    <img src="{{ asset($hero['image']) }}"
                         alt="{{ $hero['image_alt'] }}"
                         class="w-full h-52 sm:h-72 lg:h-80 object-cover">
                </div>
            </div>
        </div>
    </section>

    {{-- Statistik --}}
    <section class="bg-light-surface-container-lowest border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 md:py-8 grid grid-cols-2 md:grid-cols-4 gap-5 md:gap-8">
            @foreach ($stats as $stat)
                <div class="flex flex-col gap-0.5 md:gap-1">
                    <span class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-primary tabular-nums">{{ $stat['value'] }}</span>
                    <span class="font-body text-body-md text-light-on-surface-variant">{{ $stat['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Sambutan Pimpinan --}}
    <section class="py-14 md:py-16 bg-light-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-4">
                <div class="rounded-md overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest">
                    <img src="{{ asset($welcome['image']) }}"
                         alt="{{ $welcome['image_alt'] }}"
                         class="w-full h-80 md:h-96 object-cover object-top">
                </div>
            </div>

            <div class="lg:col-span-8 flex flex-col gap-5">
                <div class="flex flex-col gap-2">
                    <span class="font-label text-label-md text-light-secondary">{{ $welcome['label'] }}</span>
                    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
                        {{ $welcome['title'] }}
                    </h2>
                </div>

                <p class="font-body text-body-md md:text-body-lg text-light-on-surface-variant text-pretty">
                    {{ $welcome['paragraphs'][0] }}
                </p>
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                    {{ $welcome['paragraphs'][1] }}
                </p>

                <div class="pt-4 border-t border-light-outline-variant flex flex-col gap-0.5">
                    <span class="font-title text-title-md text-light-on-surface">{{ $welcome['name'] }}</span>
                    <span class="font-body text-body-md text-light-on-surface-variant">{{ $welcome['role'] }}</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Visi dan Misi --}}
    <section class="py-14 md:py-16 bg-light-surface-container-lowest border-t border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <x-section-heading label="Arah & Komitmen Institusi" title="Visi dan Misi" />
                <a href="{{ route('profil') }}"
                   class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                    <span>Profil Lengkap</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8 items-stretch">
                <div class="lg:col-span-5 rounded-md bg-light-primary text-light-on-primary p-6 md:p-8 flex flex-col justify-between gap-6">
                    <div class="flex flex-col gap-4">
                        <div class="inline-flex items-center gap-2">
                            <span class="material-symbols-outlined text-title-lg text-accent" aria-hidden="true">visibility</span>
                            <span class="font-label text-label-md text-accent">{{ $vision['label'] }}</span>
                        </div>
                        <p class="font-headline text-headline-sm text-light-on-primary text-pretty">
                            {{ $vision['text'] }}
                        </p>
                    </div>
                    <div class="pt-4 border-t border-light-primary-container">
                        <p class="font-body text-body-md text-light-on-primary-container">{{ $vision['footer'] }}</p>
                    </div>
                </div>

                <div class="lg:col-span-7 rounded-md bg-light-surface-container-low border border-light-outline-variant p-6 md:p-8 flex flex-col gap-5">
                    <div class="inline-flex items-center gap-2">
                        <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">flag</span>
                        <h3 class="font-title text-title-lg text-light-on-surface">Misi Institusi</h3>
                    </div>

                    <ol class="flex flex-col gap-4">
                        @foreach ($missions as $mission)
                            <li class="flex items-start gap-3.5">
                                <span class="w-7 h-7 rounded-full bg-light-surface-variant text-light-primary font-mono text-mono-sm flex items-center justify-center shrink-0 tabular-nums">
                                    {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $mission }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </div>
    </section>

    {{-- Berita & Pengumuman --}}
    <section class="py-14 md:py-16 bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
            <div class="lg:col-span-8 flex flex-col gap-6">
                <div class="flex items-end justify-between gap-4">
                    <x-section-heading label="Kabar Kampus" title="Berita Terbaru" />
                    <a href="{{ route('berita.index') }}"
                       class="inline-flex items-center gap-1 font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change shrink-0">
                        <span>Semua Berita</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6 items-stretch">
                    @foreach ($news as $post)
                        <x-news-card :post="$post" />
                    @endforeach
                </div>
            </div>

            <div class="lg:col-span-4 flex flex-col gap-6">
                <x-section-heading label="Informasi Akademik" title="Pengumuman" />

                <div class="flex flex-col divide-y divide-light-outline-variant rounded-md bg-light-surface-container-lowest border border-light-outline-variant">
                    @foreach ($announcements as $announcement)
                        <article class="p-5 flex flex-col gap-1.5">
                            <time datetime="{{ $announcement['date'] }}" class="font-label text-label-md text-light-secondary tabular-nums">
                                {{ \App\Support\PublicData::formatDate($announcement['date']) }}
                            </time>
                            <h3 class="font-title text-title-md text-light-on-surface">{{ $announcement['title'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $announcement['excerpt'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Program Studi --}}
    <section class="py-14 md:py-16 bg-light-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
            <x-section-heading label="Pendidikan Tinggi Kesehatan"
                               title="Program Studi Unggulan"
                               description="Empat program studi terakreditasi LAM-PTKes dengan kurikulum berbasis kompetensi klinis dan pengabdian masyarakat." />

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6 items-stretch">
                @foreach ($programs as $program)
                    <article class="p-5 md:p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-4 h-full">
                        <div class="flex flex-col gap-3">
                            <div class="w-11 h-11 rounded bg-light-surface-variant text-light-primary flex items-center justify-center">
                                <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">{{ $program['icon'] }}</span>
                            </div>
                            <span class="self-start px-2.5 py-0.5 rounded-full bg-light-surface-variant text-light-primary font-label text-label-sm">{{ $program['accreditation'] }}</span>
                            <h3 class="font-title text-title-lg text-light-on-surface">{{ $program['name'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">{{ $program['description'] }}</p>
                        </div>
                        <span class="font-mono text-mono-sm text-light-secondary">{{ $program['duration'] }} · {{ $program['degree'] }}</span>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Lahan Praktik Klinik --}}
    <section class="py-14 md:py-16 bg-light-surface-container-low border-y border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <x-section-heading label="Jejaring Kemitraan Klinik"
                                   title="Lahan Praktik Klinik Mitra"
                                   description="Mahasiswa menjalani praktik klinik terstruktur di rumah sakit rujukan, puskesmas, dan klinik mitra resmi." />
                <a href="{{ route('lahan-praktik.index') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label hover:bg-light-primary-container transition-colors duration-state-change shrink-0">
                    <span class="font-label text-label-lg">Lihat Semua Lahan Praktik</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 md:gap-6 items-stretch">
                @foreach ($practiceSites as $site)
                    <x-practice-site-card :site="$site" :programs="$programs->keyBy('slug')" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Fasilitas --}}
    <section class="py-14 md:py-16 bg-light-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
            <div class="lg:col-span-6 flex flex-col gap-6">
                <x-section-heading label="Sarana Pembelajaran"
                                   title="Fasilitas Kampus & Laboratorium Klinik"
                                   description="Sebelum terjun ke lahan praktik mitra, mahasiswa berlatih di ruang simulasi terpadu yang dirancang menyerupai kondisi bangsal rumah sakit sesungguhnya." />

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach ($facilities as $facility)
                        <div class="p-4 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex items-start gap-3">
                            <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">{{ $facility['icon'] }}</span>
                            <div class="flex flex-col gap-1">
                                <span class="font-title text-title-md text-light-on-surface">{{ $facility['name'] }}</span>
                                <span class="font-body text-body-md text-light-on-surface-variant">{{ $facility['short_description'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <a href="{{ route('fasilitas') }}"
                   class="inline-flex items-center gap-1 self-start font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                    <span>Lihat Semua Fasilitas</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">chevron_right</span>
                </a>
            </div>

            <div class="lg:col-span-6">
                <div class="rounded-lg overflow-hidden border border-light-outline-variant">
                    <img src="{{ asset('images/fasilitas_lab.jpg') }}"
                         alt="Laboratorium Simulasi Klinis STIKes Banua Sehat"
                         class="w-full h-64 sm:h-80 md:h-96 object-cover">
                </div>
            </div>
        </div>
    </section>
@endsection
