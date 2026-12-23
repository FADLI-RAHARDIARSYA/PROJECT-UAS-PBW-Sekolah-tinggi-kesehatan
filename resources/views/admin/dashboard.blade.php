@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Admin')
@section('page_subtitle', 'Ringkasan operasional portal dan penempatan praktik klinik')

@section('content')
    <section class="p-5 md:p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-2">
        <span class="font-label text-label-md text-light-secondary">Selamat datang kembali</span>
        <h2 class="font-headline text-headline-sm text-light-on-surface">{{ auth()->user()->name }}</h2>
        <p class="font-body text-body-md text-light-on-surface-variant">
            Anda masuk sebagai <strong class="font-label text-label-md text-light-primary">{{ auth()->user()->isAdmin() ? 'Admin' : 'Editor' }}</strong>.
            @if (auth()->user()->isAdmin())
                Sebagai admin, Anda memiliki akses ke seluruh fitur pengelolaan portal termasuk manajemen pengguna.
            @else
                Sebagai editor, Anda dapat mengelola berita dan pengumuman portal.
            @endif
        </p>
    </section>

    <section aria-label="Ringkasan data portal" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 lg:gap-6 items-stretch">
        <article class="p-5 lg:p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-2">
            <div class="flex items-center justify-between gap-3">
                <span class="font-label text-label-md text-light-on-surface-variant">Berita Dipublikasikan</span>
                <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">article</span>
            </div>
            <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $stats['berita'] }}</span>
            <span class="font-label text-label-md text-light-on-surface-variant">Total berita di database</span>
        </article>

        <article class="p-5 lg:p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-2">
            <div class="flex items-center justify-between gap-3">
                <span class="font-label text-label-md text-light-on-surface-variant">Total Pengumuman</span>
                <span class="material-symbols-outlined text-title-lg text-light-secondary" aria-hidden="true">campaign</span>
            </div>
            <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $stats['pengumuman'] }}</span>
            <span class="font-label text-label-md text-light-on-surface-variant">Total pengumuman di database</span>
        </article>

        <article class="p-5 lg:p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-2">
            <div class="flex items-center justify-between gap-3">
                <span class="font-label text-label-md text-light-on-surface-variant">Lahan Praktik Aktif</span>
                <span class="material-symbols-outlined text-title-lg text-light-primary" aria-hidden="true">local_hospital</span>
            </div>
            <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $stats['lahan_aktif'] }}</span>
            <span class="font-label text-label-md text-success">Dari {{ $stats['lahan_total'] }} lahan praktik terdaftar</span>
        </article>

        <article class="p-5 lg:p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-2">
            <div class="flex items-center justify-between gap-3">
                <span class="font-label text-label-md text-light-on-surface-variant">Program Studi</span>
                <span class="material-symbols-outlined text-title-lg text-light-secondary" aria-hidden="true">school</span>
            </div>
            <span class="font-headline text-headline-lg text-light-on-surface tabular-nums">{{ $stats['program_studi'] }}</span>
            <span class="font-label text-label-md text-light-on-surface-variant">{{ $stats['fasilitas'] }} fasilitas pendukung</span>
        </article>
    </section>

    <section class="flex flex-col gap-4">
        <h2 class="font-headline text-headline-sm text-light-on-surface">Konten Terbaru</h2>

        <div class="w-full overflow-x-auto rounded-md bg-light-surface-container-lowest border border-light-outline-variant">
            <table class="w-full min-w-[36rem] text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Judul</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Jenis</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Penulis</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($recentPosts as $post)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-4 py-3.5 font-body text-body-md font-medium text-light-on-surface max-w-md">{{ $post->title }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $post->type === \App\Models\Post::TYPE_BERITA ? 'bg-light-surface-variant text-light-primary' : 'bg-light-surface-container-low text-light-on-surface-variant' }}">
                                    {{ $post->type === \App\Models\Post::TYPE_BERITA ? 'Berita' : 'Pengumuman' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $post->author?->name ?? '—' }}</td>
                            <td class="px-4 py-3.5 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">
                                {{ $post->published_at?->locale('id')->isoFormat('D MMM YYYY') ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center font-body text-body-md text-light-on-surface-variant">
                                Belum ada konten di database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
