@extends('layouts.public')

@section('title', 'Berita & Kegiatan — STIKes Banua Sehat')
@section('meta_description', 'Berita, liputan kegiatan akademik, praktik klinik, penelitian, dan kemahasiswaan STIKes Banua Sehat.')

@section('content')
    <x-page-header eyebrow="Kabar Kampus"
                   title="Berita & Liputan Kampus"
                   description="Dokumentasi kegiatan akademik, praktik klinik, penelitian dosen, serta prestasi mahasiswa STIKes Banua Sehat."
                   :breadcrumbs="['Berita & Kegiatan' => null]">
        <form action="{{ route('berita.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center gap-3 pt-1">
            <label class="relative flex items-center w-full sm:w-96">
                <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                <input type="search"
                       name="q"
                       value="{{ $q }}"
                       placeholder="Cari berita kampus..."
                       aria-label="Cari berita kampus"
                       class="w-full pl-10 pr-4 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            </label>
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                Cari
            </button>
            @if ($q !== '')
                <a href="{{ route('berita.index') }}"
                   class="inline-flex items-center justify-center px-4 py-2.5 rounded border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                    Reset
                </a>
            @endif
        </form>
    </x-page-header>

    <section class="py-10 md:py-12 bg-light-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
            <div class="flex flex-col gap-2">
                <span class="font-label text-label-md text-light-secondary tabular-nums">
                    Menampilkan {{ $posts->firstItem() ?? 0 }}–{{ $posts->lastItem() ?? 0 }} dari {{ $posts->total() }} berita
                </span>
                @if ($q !== '')
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Hasil pencarian “{{ $q }}”</h2>
                @endif
            </div>

            @if ($posts->isEmpty())
                <div class="p-8 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col items-center text-center gap-3">
                    <span class="material-symbols-outlined text-display-lg text-light-on-surface-variant" aria-hidden="true">search_off</span>
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Berita tidak ditemukan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
                        Coba gunakan kata kunci lain atau kembali ke daftar seluruh berita kampus.
                    </p>
                    <a href="{{ route('berita.index') }}"
                       class="mt-2 inline-flex items-center justify-center px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                        Lihat Semua Berita
                    </a>
                </div>
            @else
                @if ($featured)
                    <a href="{{ route('berita.show', $featured->slug) }}"
                       class="group grid grid-cols-1 lg:grid-cols-12 rounded-md overflow-hidden bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-secondary transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-secondary">
                        <div class="lg:col-span-6">
                            <img src="{{ $featured->image_url ?? asset('images/berita_seminar.jpg') }}"
                                 alt="{{ $featured->title }}"
                                 class="w-full h-56 sm:h-72 lg:h-80 object-cover">
                        </div>
                        <div class="lg:col-span-6 p-5 md:p-8 flex flex-col justify-between gap-4">
                            <div class="flex flex-col gap-3">
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="px-3 py-1 rounded-full bg-light-surface-variant text-light-primary font-label text-label-sm">Berita Utama</span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-light-surface-container-low text-light-on-surface-variant font-label text-label-sm">{{ $featured->category ?? 'Berita' }}</span>
                                    <time datetime="{{ $featured->published_at?->toDateString() }}" class="font-label text-label-md text-light-on-surface-variant tabular-nums">
                                        {{ $featured->published_at ? \App\Support\PublicData::formatDate($featured->published_at->toDateString()) : '—' }}
                                    </time>
                                </div>
                                <h2 class="font-headline text-headline-md text-light-on-surface group-hover:text-light-primary text-balance">
                                    {{ $featured->title }}
                                </h2>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                    {{ $featured->summary }}
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary">
                                <span>Baca Selengkapnya</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </span>
                        </div>
                    </a>
                @endif

                @if ($gridPosts->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6 items-stretch">
                        @foreach ($gridPosts as $post)
                            <x-news-card :post="$post" />
                        @endforeach
                    </div>
                @endif

                <x-pagination :paginator="$posts" />
            @endif
        </div>
    </section>
@endsection
