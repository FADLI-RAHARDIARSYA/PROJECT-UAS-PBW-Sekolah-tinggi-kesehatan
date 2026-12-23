@extends('layouts.admin')

@section('title', 'Hero Slide')
@section('page_title', 'Kelola Hero Slide')
@section('page_subtitle', 'Atur banner utama yang tampil di bagian atas beranda')

@section('content')
    <section class="flex flex-col gap-4">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <form action="{{ route('admin.hero-slides.index') }}" method="GET" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3">
                <label class="relative flex items-center w-full sm:w-80">
                    <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari judul atau badge..."
                           aria-label="Cari hero slide"
                           class="w-full pl-10 pr-3.5 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
                </label>
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-primary-container transition-colors duration-state-change">Filter</button>
                @if ($q !== '')
                    <a href="{{ route('admin.hero-slides.index') }}" class="font-label text-label-md text-light-secondary hover:underline">Reset</a>
                @endif
            </form>

            <a href="{{ route('admin.hero-slides.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-primary-container transition-colors duration-state-change shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                <span>Tambah Hero Slide</span>
            </a>
        </div>

        <div class="w-full overflow-x-auto rounded-md bg-light-surface-container-lowest border border-light-outline-variant">
            <table class="w-full min-w-[44rem] text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Urutan</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Judul &amp; Badge</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Status</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($slides as $slide)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-4 py-3.5 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $slide->sort_order }}</td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    @if ($slide->image_url)
                                        <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" class="w-20 h-12 object-cover rounded border border-light-outline-variant shrink-0">
                                    @endif
                                    <div class="flex flex-col">
                                        <span class="font-body text-body-md font-medium text-light-on-surface">{{ $slide->title }}</span>
                                        <span class="font-label text-label-md text-light-on-surface-variant">{{ $slide->badge }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $slide->is_active ? 'bg-success text-on-success' : 'bg-light-surface-container-high text-light-on-surface-variant' }}">
                                    {{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="font-label text-label-md text-light-secondary hover:underline mr-3">Ubah</a>
                                <form action="{{ route('admin.hero-slides.destroy', $slide) }}" method="POST" class="inline" onsubmit="return confirm('Hapus hero slide ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-label text-label-md text-light-error hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center font-body text-body-md text-light-on-surface-variant">Belum ada hero slide sesuai pencarian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination :paginator="$slides" />
    </section>
@endsection
