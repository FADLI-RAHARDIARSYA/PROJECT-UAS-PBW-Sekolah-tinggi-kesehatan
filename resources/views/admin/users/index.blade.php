@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')
@section('page_subtitle', 'Kelola akun admin dan editor portal')

@section('content')
    <section class="flex flex-col gap-4">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3">
                <label class="relative flex items-center w-full sm:w-72">
                    <span class="material-symbols-outlined text-title-lg text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                    <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau email..."
                           aria-label="Cari pengguna"
                           class="w-full pl-10 pr-3.5 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
                </label>
                <select name="role" aria-label="Filter role"
                        class="px-3 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
                    <option value="">Semua Role</option>
                    <option value="admin" @selected($role === 'admin')>Admin</option>
                    <option value="editor" @selected($role === 'editor')>Editor</option>
                </select>
                <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-primary-container transition-colors duration-state-change">Filter</button>
                @if ($q !== '' || $role !== '')
                    <a href="{{ route('admin.users.index') }}" class="font-label text-label-md text-light-secondary hover:underline">Reset</a>
                @endif
            </form>

            <a href="{{ route('admin.users.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md hover:bg-light-primary-container transition-colors duration-state-change shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                <span>Tambah Pengguna</span>
            </a>
        </div>

        <p class="font-body text-body-md text-light-on-surface-variant">
            Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pengguna
        </p>

        @if ($errors->any())
            <div role="alert" class="p-4 rounded-md bg-light-error-container text-light-on-error-container font-body text-body-md">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="w-full overflow-x-auto rounded-md bg-light-surface-container-lowest border border-light-outline-variant">
            <table class="w-full min-w-[44rem] text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Nama</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Email</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Role</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Dibuat</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($users as $userItem)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-4 py-3.5 font-body text-body-md font-medium text-light-on-surface">{{ $userItem->name }}</td>
                            <td class="px-4 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $userItem->email }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $userItem->isAdmin() ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-variant text-light-primary' }}">
                                    {{ $userItem->isAdmin() ? 'Admin' : 'Editor' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">
                                {{ $userItem->created_at?->locale('id')->isoFormat('D MMM YYYY') ?? '—' }}
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('admin.users.edit', $userItem) }}" class="font-label text-label-md text-light-secondary hover:underline mr-3">Ubah</a>
                                @if (! $userItem->is(auth()->user()))
                                    <form action="{{ route('admin.users.destroy', $userItem) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengguna ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="font-label text-label-md text-light-error hover:underline">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center font-body text-body-md text-light-on-surface-variant">
                                Belum ada pengguna sesuai pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination :paginator="$users" />
    </section>
@endsection
