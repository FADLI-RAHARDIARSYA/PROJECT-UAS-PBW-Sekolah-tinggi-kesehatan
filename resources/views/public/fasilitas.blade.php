@extends('layouts.public')

@section('title', 'Fasilitas — STIKes Banua Sehat')
@section('meta_description', 'Fasilitas kampus dan laboratorium klinik STIKes Banua Sehat untuk mendukung pembelajaran praktik kesehatan.')

@section('content')
    <x-page-header eyebrow="Sarana Pembelajaran"
                   title="Fasilitas Kampus & Laboratorium Klinik"
                   description="Sarana pembelajaran yang dirancang untuk menghadirkan pengalaman belajar klinis yang terstruktur dan mendekati kondisi pelayanan nyata."
                   :breadcrumbs="['Fasilitas' => null]" />

    <section class="py-12 md:py-16 bg-light-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6 items-stretch">
            @foreach ($facilities as $facility)
                <article class="flex flex-col rounded-md overflow-hidden bg-light-surface-container-lowest border border-light-outline-variant h-full">
                    <img src="{{ $facility->image_url ?? asset('images/fasilitas_lab.jpg') }}"
                         alt="{{ $facility->name }}"
                         loading="lazy"
                         class="w-full h-48 object-cover">
                    <div class="p-5 md:p-6 flex flex-col gap-3 flex-1">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-light-surface-variant text-light-primary font-label text-label-sm">{{ $facility->category }}</span>
                            <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">{{ $facility->icon }}</span>
                        </div>
                        <h2 class="font-title text-title-lg text-light-on-surface">{{ $facility->name }}</h2>
                        <p class="font-body text-body-md text-light-on-surface-variant">{{ $facility->description }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
