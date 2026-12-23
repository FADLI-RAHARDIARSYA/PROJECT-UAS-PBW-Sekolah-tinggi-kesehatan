@extends('layouts.admin')

@section('title', 'Berita & Pengumuman')
@section('page_title', 'Berita & Pengumuman')
@section('page_subtitle', 'Kelola konten berita kampus dan pengumuman akademik')

@section('content')
    <section class="flex flex-col gap-4">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <form action="{{ route('admin.posts.index') }}" method="GET" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3">
                <label class="relative flex items-center w-full sm:w-72">
                    <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul, kategori, isi..."
                           aria-label="Cari konten"
                           class="w-full pl-10 pr-3.5 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
                </label>
                <select name="type" aria-label="Filter jenis konten"
                        class="px-3 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
                    <option value="">Semua Jenis</option>
                    <option value="berita" @selected($type === 'berita')>Berita</option>
                    <option value="pengumuman" @selected($type === 'pengumuman')>Pengumuman</option>
                </select>
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-primary-container transition-colors duration-state-change">Filter</button>
                @if ($q !== '' || $type !== '')
                    <a href="{{ route('admin.posts.index') }}" class="font-label text-label-md text-light-secondary hover:underline">Reset</a>
                @endif
            </form>

            <a href="{{ route('admin.posts.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-primary-container transition-colors duration-state-change shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                <span>Tambah Konten</span>
            </a>
        </div>

        <div class="w-full overflow-x-auto rounded-md bg-light-surface-container-lowest border border-light-outline-variant">
            <table class="w-full min-w-[44rem] text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Judul</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Jenis</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Penulis</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Tanggal</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($posts as $post)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-4 py-3.5">
                                <div class="flex flex-col">
                                    <span class="font-body text-body-md font-medium text-light-on-surface">{{ $post->title }}</span>
                                    @if ($post->category)
                                        <span class="font-label text-label-md text-light-on-surface-variant">{{ $post->category }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $post->type === 'berita' ? 'bg-light-surface-variant text-light-primary' : 'bg-light-surface-container-low text-light-on-surface-variant' }}">
                                    {{ $post->type === 'berita' ? 'Berita' : 'Pengumuman' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $post->author?->name ?? '—' }}</td>
                            <td class="px-4 py-3.5 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">
                                {{ $post->published_at?->locale('id')->isoFormat('D MMM YYYY') ?? '—' }}
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                @if ($post->type === 'berita')
                                    <a href="{{ route('berita.show', $post->slug) }}" class="font-label text-label-md text-light-on-surface-variant hover:underline mr-3">Lihat</a>
                                @endif
                                <a href="{{ route('admin.posts.edit', $post) }}" class="font-label text-label-md text-light-secondary hover:underline mr-3">Ubah</a>
                                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline" onsubmit="return confirm('Hapus konten ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-label text-label-md text-light-error hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center font-body text-body-md text-light-on-surface-variant">Belum ada konten sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination :paginator="$posts" />
    </section>
@endsection
