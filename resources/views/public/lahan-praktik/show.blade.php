@extends('layouts.public')

@section('title', $site['name'].' — Lahan Praktik STIKes Banua Sehat')
@section('meta_description', $site['description'])

@section('content')
    <div class="py-10 md:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-6 md:gap-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 font-label text-label-md text-light-on-surface-variant">
                <a href="{{ route('beranda') }}" class="hover:text-light-primary transition-colors duration-state-change">Beranda</a>
                <span class="material-symbols-outlined text-label-lg" aria-hidden="true">chevron_right</span>
                <a href="{{ route('lahan-praktik.index') }}" class="hover:text-light-primary transition-colors duration-state-change">Lahan Praktik Klinik</a>
                <span class="material-symbols-outlined text-label-lg" aria-hidden="true">chevron_right</span>
                <span class="text-light-primary">{{ $site['name'] }}</span>
            </nav>

            <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 md:gap-8 items-start">
                <div class="lg:col-span-8 flex flex-col gap-6">
                    <div class="p-5 md:p-8 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-6">
                        <div class="flex flex-col gap-2">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="px-3 py-1 rounded-full bg-success text-on-success font-label text-label-sm">Kemitraan Aktif</span>
                                <span class="font-mono text-mono-sm text-light-on-surface-variant">Kode: {{ $site['code'] }}</span>
                            </div>
                            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">{{ $site['name'] }}</h1>
                            <p class="font-body text-body-md text-light-on-surface-variant">
                                {{ $site['type'] }} · {{ $site['address'] }}, {{ $site['city'] }}, Kalimantan Selatan
                            </p>
                        </div>

                        <img src="{{ asset($site['image']) }}"
                             alt="{{ $site['name'] }}"
                             class="w-full h-56 sm:h-72 object-cover rounded border border-light-outline-variant">

                        <div class="flex flex-col gap-3">
                            <h2 class="font-headline text-headline-sm text-light-on-surface">Profil Lahan Praktik</h2>
                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty max-w-prose">
                                {{ $site['description'] }}
                            </p>
                        </div>
                    </div>
                </div>

                <aside class="lg:col-span-4">
                    <div class="p-5 md:p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-5">
                        <h2 class="font-headline text-headline-sm text-light-on-surface">Informasi Lahan Praktik</h2>

                        <dl class="flex flex-col gap-4 divide-y divide-light-outline-variant">
                            <div class="flex flex-col gap-1">
                                <dt class="font-label text-label-md text-light-on-surface-variant">Status</dt>
                                <dd>
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full bg-success text-on-success font-label text-label-sm">Aktif</span>
                                </dd>
                            </div>
                            <div class="pt-3 flex flex-col gap-1">
                                <dt class="font-label text-label-md text-light-on-surface-variant">Jenis</dt>
                                <dd class="font-body text-body-md text-light-on-surface">{{ $site['type'] }}</dd>
                            </div>
                            <div class="pt-3 flex flex-col gap-1">
                                <dt class="font-label text-label-md text-light-on-surface-variant">Alamat</dt>
                                <dd class="font-body text-body-md text-light-on-surface">{{ $site['address'] }}</dd>
                            </div>
                            <div class="pt-3 flex flex-col gap-1">
                                <dt class="font-label text-label-md text-light-on-surface-variant">Kota</dt>
                                <dd class="font-body text-body-md text-light-on-surface">{{ $site['city'] }}</dd>
                            </div>
                            <div class="pt-3 flex flex-col gap-1">
                                <dt class="font-label text-label-md text-light-on-surface-variant">Kontak</dt>
                                <dd class="font-body text-body-md text-light-on-surface tabular-nums">{{ $site['contact'] }}</dd>
                            </div>
                            <div class="pt-3 flex flex-col gap-1">
                                <dt class="font-label text-label-md text-light-on-surface-variant">Kapasitas</dt>
                                <dd class="font-headline text-headline-md text-light-primary tabular-nums">{{ $site['capacity'] }} Mahasiswa</dd>
                            </div>
                            <div class="pt-3 flex flex-col gap-1">
                                <dt class="font-label text-label-md text-light-on-surface-variant">Program Studi Terkait</dt>
                                <dd class="flex flex-wrap gap-1.5 pt-1">
                                    @foreach ($sitePrograms as $program)
                                        <span class="px-2.5 py-0.5 rounded-full bg-light-surface-variant text-light-primary font-label text-label-sm">{{ $program['name'] }}</span>
                                    @endforeach
                                </dd>
                            </div>
                        </dl>

                        <div class="pt-2">
                            <a href="{{ route('lahan-praktik.index') }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low font-label text-label-lg transition-colors duration-state-change">
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                                <span>Kembali ke Daftar Lahan</span>
                            </a>
                        </div>
                    </div>
                </aside>
            </section>
        </div>
    </div>
@endsection
