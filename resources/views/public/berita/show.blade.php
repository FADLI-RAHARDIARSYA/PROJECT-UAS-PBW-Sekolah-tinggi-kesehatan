@extends('layouts.public')

@section('title', $post->title.' — STIKes Banua Sehat')
@section('meta_description', $post->summary)

@section('content')
    <div class="py-10 md:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
            <article class="lg:col-span-8 flex flex-col gap-6">
                <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 font-label text-label-md text-light-on-surface-variant">
                    <a href="{{ route('beranda') }}" class="hover:text-light-primary transition-colors duration-state-change">Beranda</a>
                    <span class="material-symbols-outlined text-label-lg" aria-hidden="true">chevron_right</span>
                    <a href="{{ route('berita.index') }}" class="hover:text-light-primary transition-colors duration-state-change">Berita</a>
                    <span class="material-symbols-outlined text-label-lg" aria-hidden="true">chevron_right</span>
                    <span class="text-light-primary">Detail Berita</span>
                </nav>

                <header class="flex flex-col gap-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="px-3 py-1 rounded-full bg-light-surface-variant text-light-primary font-label text-label-sm">{{ $post->category ?? 'Berita' }}</span>
                        <time datetime="{{ $post->published_at?->toDateString() }}" class="font-label text-label-md text-light-on-surface-variant tabular-nums">
                            {{ $post->published_at ? \App\Support\PublicData::formatDate($post->published_at->toDateString()) : '—' }}
                        </time>
                        <span class="font-label text-label-md text-light-on-surface-variant">Oleh {{ $post->author?->name ?? 'Redaksi' }}</span>
                    </div>

                    <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">
                        {{ $post->title }}
                    </h1>
                </header>

                <figure class="flex flex-col gap-2">
                    <img src="{{ $post->image_url ?? asset('images/berita_seminar.jpg') }}"
                         alt="{{ $post->title }}"
                         class="w-full h-56 sm:h-80 md:h-96 object-cover rounded-md border border-light-outline-variant">
                    <figcaption class="font-body text-label-md text-light-on-surface-variant">{{ $post->category ?? 'Berita Kampus' }}</figcaption>
                </figure>

                <div class="flex flex-col gap-5 font-body text-body-lg text-light-on-surface max-w-prose">
                    @foreach ($post->body_paragraphs as $paragraph)
                        <p class="text-pretty">{{ $paragraph }}</p>
                    @endforeach
                </div>

                <div class="pt-6 border-t border-light-outline-variant flex items-center justify-between">
                    <a href="{{ route('berita.index') }}"
                       class="inline-flex items-center gap-2 font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                        <span>Kembali ke Daftar Berita</span>
                    </a>
                </div>
            </article>

            <aside class="lg:col-span-4 flex flex-col gap-6">
                <div class="p-5 md:p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-4">
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Berita Terkait</h2>
                    <div class="flex flex-col divide-y divide-light-outline-variant">
                        @foreach ($related as $item)
                            <a href="{{ route('berita.show', $item->slug) }}"
                               class="py-3.5 first:pt-0 last:pb-0 flex flex-col gap-1 group">
                                <time datetime="{{ $item->published_at?->toDateString() }}" class="font-label text-label-md text-light-secondary tabular-nums">
                                    {{ $item->published_at ? \App\Support\PublicData::formatDate($item->published_at->toDateString(), true) : '—' }}
                                </time>
                                <span class="font-title text-title-md text-light-on-surface group-hover:text-light-primary transition-colors duration-state-change">
                                    {{ $item->title }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
