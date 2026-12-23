@extends('layouts.public')

@section('title', 'Profil & Visi-Misi — STIKes Banua Sehat')
@section('meta_description', 'Visi dan misi STIKes Banua Sehat sebagai sekolah tinggi ilmu kesehatan di Kalimantan Selatan.')

@section('content')
    <x-page-header eyebrow="Tentang Institusi"
                   title="Profil STIKes Banua Sehat"
                   description="Arah, komitmen, dan langkah institusi dalam menyelenggarakan pendidikan tinggi kesehatan yang bermutu."
                   :breadcrumbs="['Profil & Visi-Misi' => null]" />

    <section class="py-12 md:py-16 bg-light-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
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

                <div class="lg:col-span-7 rounded-md bg-light-surface-container-lowest border border-light-outline-variant p-6 md:p-8 flex flex-col gap-5">
                    <div class="inline-flex items-center gap-2">
                        <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">flag</span>
                        <h2 class="font-title text-title-lg text-light-on-surface">Misi Institusi</h2>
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
@endsection
