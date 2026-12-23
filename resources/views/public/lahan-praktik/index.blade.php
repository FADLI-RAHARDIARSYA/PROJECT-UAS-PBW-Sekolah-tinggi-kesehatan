@extends('layouts.public')

@section('title', 'Lahan Praktik Klinik — STIKes Banua Sehat')
@section('meta_description', 'Direktori lahan praktik klinik mitra STIKes Banua Sehat: rumah sakit, puskesmas, dan klinik. Filter berdasarkan program studi.')

@section('content')
    <x-page-header eyebrow="Direktori Kemitraan Klinik"
                   title="Daftar Lahan Praktik Klinik"
                   description="Cari rumah sakit, puskesmas, atau klinik mitra berdasarkan nama instansi, wilayah, dan program studi tujuan."
                   :breadcrumbs="['Lahan Praktik Klinik' => null]">
        <div class="flex flex-col gap-4 pt-2">
            <form action="{{ route('lahan-praktik.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center gap-3">
                @if ($prodiSlug !== '')
                    <input type="hidden" name="prodi" value="{{ $prodiSlug }}">
                @endif
                <label class="relative flex items-center w-full md:w-96">
                    <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                    <input type="search"
                           name="q"
                           value="{{ $q }}"
                           placeholder="Cari nama rumah sakit, puskesmas, atau kota..."
                           aria-label="Cari nama rumah sakit, puskesmas, atau kota"
                           class="w-full pl-10 pr-4 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface placeholder:text-light-on-surface-variant focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
                </label>
                <button type="submit"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                    Cari
                </button>
                @if ($q !== '' || $prodiSlug !== '')
                    <a href="{{ route('lahan-praktik.index') }}"
                       class="inline-flex items-center justify-center px-4 py-2.5 rounded border border-light-outline-variant text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                        Reset Filter
                    </a>
                @endif
            </form>

            <div role="group" aria-label="Filter Program Studi" class="flex flex-wrap items-center gap-2">
                <a href="{{ route('lahan-praktik.index', array_filter(['q' => $q])) }}"
                   @if ($prodiSlug === '') aria-current="page" @endif
                   class="px-4 py-2 rounded-full font-label text-label-md transition-colors duration-state-change {{ $prodiSlug === '' ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface-variant border border-light-outline-variant hover:border-light-primary' }}">
                    Semua Program Studi
                </a>
                @foreach ($programs as $program)
                    <a href="{{ route('lahan-praktik.index', array_filter(['q' => $q, 'prodi' => $program['slug']])) }}"
                       @if ($prodiSlug === $program['slug']) aria-current="page" @endif
                       class="px-4 py-2 rounded-full font-label text-label-md transition-colors duration-state-change {{ $prodiSlug === $program['slug'] ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface-variant border border-light-outline-variant hover:border-light-primary' }}">
                        {{ $program['name'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </x-page-header>

    <section class="py-10 md:py-12 bg-light-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <span class="font-body text-body-md text-light-on-surface-variant tabular-nums">
                    Menampilkan {{ $sites->firstItem() ?? 0 }}–{{ $sites->lastItem() ?? 0 }} dari {{ $sites->total() }} lahan praktik aktif
                </span>
                <span class="font-label text-label-md text-light-secondary">Periode Praktik: Semester Genap 2026/2027</span>
            </div>

            @if ($sites->isEmpty())
                <div class="p-8 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col items-center text-center gap-3">
                    <span class="material-symbols-outlined text-display-lg text-light-on-surface-variant" aria-hidden="true">location_off</span>
                    <h2 class="font-headline text-headline-sm text-light-on-surface">Lahan praktik tidak ditemukan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
                        Coba ubah kata kunci pencarian atau pilih program studi lain untuk melihat lahan praktik yang tersedia.
                    </p>
                    <a href="{{ route('lahan-praktik.index') }}"
                       class="mt-2 inline-flex items-center justify-center px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-primary-container transition-colors duration-state-change">
                        Lihat Semua Lahan Praktik
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6 items-stretch">
                    @foreach ($sites as $site)
                        <x-practice-site-card :site="$site" :programs="$programs" />
                    @endforeach
                </div>

                <x-pagination :paginator="$sites" />
            @endif
        </div>
    </section>
@endsection
