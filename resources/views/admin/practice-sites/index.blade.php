@extends('layouts.admin')

@section('title', 'Kelola Lahan Praktik')
@section('page_title', 'Kelola Lahan Praktik Klinik')
@section('page_subtitle', 'Tambah, perbarui kuota, atau ubah status kemitraan rumah sakit dan puskesmas')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 lg:gap-8 items-start">
        <section class="xl:col-span-7 flex flex-col gap-4">
            <form action="{{ route('admin.practice-sites.index') }}" method="GET" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3">
                <label class="relative flex items-center w-full sm:w-72">
                    <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, jenis, kota, prodi..."
                           aria-label="Cari lahan praktik"
                           class="w-full pl-10 pr-3.5 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
                </label>
                <select name="prodi" aria-label="Filter program studi"
                        class="px-3 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
                    <option value="">Semua Prodi</option>
                    @foreach ($programs as $program)
                        <option value="{{ $program->slug }}" @selected($prodiSlug === $program->slug)>{{ $program->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-primary-container transition-colors duration-state-change">Filter</button>
                @if ($q !== '' || $prodiSlug !== '')
                    <a href="{{ route('admin.practice-sites.index') }}" class="font-label text-label-md text-light-secondary hover:underline">Reset</a>
                @endif
            </form>

            <p class="font-label text-label-md text-light-on-surface-variant tabular-nums">Total: {{ $sites->total() }} instansi terdaftar</p>

            @if ($errors->any())
                <div role="alert" class="p-4 rounded-md bg-light-error-container text-light-on-error-container font-body text-body-md">
                    Data belum dapat disimpan. Periksa kembali isian formulir di samping.
                </div>
            @endif

            <div class="w-full overflow-x-auto rounded-md bg-light-surface-container-lowest border border-light-outline-variant">
                <table class="w-full min-w-[42rem] text-left border-collapse">
                    <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Kode</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Nama Instansi</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Prodi</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Kuota</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Status</th>
                            <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($sites as $site)
                            <tr class="hover:bg-light-surface-container-low">
                                <td class="px-4 py-3.5 font-mono text-mono-sm text-light-on-surface-variant">{{ $site->code }}</td>
                                <td class="px-4 py-3.5">
                                    <div class="flex flex-col">
                                        <span class="font-body text-body-md font-medium text-light-on-surface">{{ $site->name }}</span>
                                        <span class="font-label text-label-md text-light-on-surface-variant">{{ $site->type }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $site->studyProgram?->name ?? '—' }}</td>
                                <td class="px-4 py-3.5 font-mono text-mono-sm text-light-on-surface text-right tabular-nums">{{ $site->capacity }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $site->is_active ? 'bg-success text-on-success' : 'bg-light-surface-container-high text-light-on-surface-variant' }}">
                                        {{ $site->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                    <a href="{{ route('admin.practice-sites.edit', $site) }}" class="font-label text-label-md text-light-secondary hover:underline mr-3">Ubah</a>
                                    <form action="{{ route('admin.practice-sites.destroy', $site) }}" method="POST" class="inline" onsubmit="return confirm('Hapus lahan praktik ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-label text-label-md text-light-error hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center font-body text-body-md text-light-on-surface-variant">Belum ada lahan praktik sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <x-pagination :paginator="$sites" />
        </section>

        <section class="xl:col-span-5 p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-5">
            <div class="flex flex-col gap-1 pb-3 border-b border-light-outline-variant">
                <h2 class="font-headline text-headline-sm text-light-on-surface">Form Data Lahan Praktik</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">Lengkapi rincian instansi mitra dan kuota mahasiswa.</p>
            </div>

            @include('admin.practice-sites._form', [
                'site' => new \App\Models\PracticeSite(['is_active' => true]),
                'programs' => $programs,
                'action' => route('admin.practice-sites.store'),
                'method' => 'POST',
                'submitLabel' => 'Simpan Data Lahan',
            ])
        </section>
    </div>
@endsection
