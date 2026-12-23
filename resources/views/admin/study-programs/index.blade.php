@extends('layouts.admin')

@section('title', 'Program Studi')
@section('page_title', 'Kelola Program Studi')
@section('page_subtitle', 'Tambah, ubah, atau hapus program studi yang tampil di portal publik')

@section('content')
    <section class="flex flex-col gap-4">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <form action="{{ route('admin.study-programs.index') }}" method="GET" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3">
                <label class="relative flex items-center w-full sm:w-80">
                    <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, gelar, akreditasi, durasi..."
                           aria-label="Cari program studi"
                           class="w-full pl-10 pr-3.5 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
                </label>
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-primary-container transition-colors duration-state-change">Filter</button>
                @if ($q !== '')
                    <a href="{{ route('admin.study-programs.index') }}" class="font-label text-label-md text-light-secondary hover:underline">Reset</a>
                @endif
            </form>

            <a href="{{ route('admin.study-programs.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-primary-container transition-colors duration-state-change shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                <span>Tambah Program Studi</span>
            </a>
        </div>

        <div class="w-full overflow-x-auto rounded-md bg-light-surface-container-lowest border border-light-outline-variant">
            <table class="w-full min-w-[44rem] text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Nama &amp; Gelar</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Akreditasi</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Durasi</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($programs as $program)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-4 py-3.5">
                                <div class="flex flex-col">
                                    <span class="font-body text-body-md font-medium text-light-on-surface">{{ $program->name }}</span>
                                    <span class="font-mono text-mono-sm text-light-on-surface-variant">{{ $program->degree }} · {{ $program->slug }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $program->accreditation ?? '—' }}</td>
                            <td class="px-4 py-3.5 font-mono text-mono-sm text-light-on-surface-variant">{{ $program->duration ?? '—' }}</td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.study-programs.edit', $program) }}" class="font-label text-label-md text-light-secondary hover:underline mr-3">Ubah</a>
                                <form action="{{ route('admin.study-programs.destroy', $program) }}" method="POST" class="inline" onsubmit="return confirm('Hapus program studi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-label text-label-md text-light-error hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center font-body text-body-md text-light-on-surface-variant">Belum ada program studi sesuai pencarian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination :paginator="$programs" />
    </section>
@endsection
