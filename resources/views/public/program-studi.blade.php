@extends('layouts.public')

@section('title', 'Program Studi — STIKes Banua Sehat')
@section('meta_description', 'Program studi S1 Ilmu Keperawatan, Profesi Ners, D3 Kebidanan, dan S1 Farmasi Klinik di STIKes Banua Sehat.')

@section('content')
    <x-page-header eyebrow="Pendidikan Tinggi Kesehatan"
                   title="Program Studi"
                   description="Program studi terakreditasi dengan kurikulum berbasis kompetensi klinis dan pengalaman praktik di lahan mitra."
                   :breadcrumbs="['Program Studi' => null]" />

    <section class="py-12 md:py-16 bg-light-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6 items-stretch">
            @foreach ($programs as $program)
                <article class="p-5 md:p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-5 h-full">
                    <div class="flex flex-col gap-3">
                        <div class="w-11 h-11 rounded bg-light-surface-variant text-light-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-headline-sm" aria-hidden="true">{{ $program['icon'] }}</span>
                        </div>
                        <span class="self-start px-2.5 py-0.5 rounded-full bg-light-surface-variant text-light-primary font-label text-label-sm">{{ $program['accreditation'] }}</span>
                        <h2 class="font-title text-title-lg text-light-on-surface">{{ $program['name'] }}</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $program['description'] }}</p>
                    </div>

                    <div class="flex flex-col gap-3 pt-3 border-t border-light-outline-variant">
                        <span class="font-mono text-mono-sm text-light-secondary">{{ $program['duration'] }} · {{ $program['degree'] }}</span>
                        <a href="{{ route('lahan-praktik.index', ['prodi' => $program['slug']]) }}"
                           class="inline-flex items-center gap-1 font-label text-label-md text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                            <span>Lihat Lahan Praktik Prodi</span>
                            <span class="material-symbols-outlined text-label-lg" aria-hidden="true">chevron_right</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
