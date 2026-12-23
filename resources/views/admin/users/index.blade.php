@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Pengguna')
@section('page_subtitle', 'Daftar akun admin dan editor portal')

@section('content')
    <section class="flex flex-col gap-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <p class="font-body text-body-md text-light-on-surface-variant">
                Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pengguna
            </p>
        </div>

        <div class="w-full overflow-x-auto rounded-md bg-light-surface-container-lowest border border-light-outline-variant">
            <table class="w-full min-w-[40rem] text-left border-collapse">
                <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Nama</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Email</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Role</th>
                        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Dibuat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    @forelse ($users as $user)
                        <tr class="hover:bg-light-surface-container-low">
                            <td class="px-4 py-3.5 font-body text-body-md font-medium text-light-on-surface">{{ $user->name }}</td>
                            <td class="px-4 py-3.5 font-body text-body-md text-light-on-surface-variant">{{ $user->email }}</td>
                            <td class="px-4 py-3.5">
                                <span class="px-2.5 py-0.5 rounded-full font-label text-label-sm {{ $user->isAdmin() ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-variant text-light-primary' }}">
                                    {{ $user->isAdmin() ? 'Admin' : 'Editor' }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">
                                {{ $user->created_at?->locale('id')->isoFormat('D MMM YYYY') ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center font-body text-body-md text-light-on-surface-variant">
                                Belum ada pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-pagination :paginator="$users" />
    </section>
@endsection
