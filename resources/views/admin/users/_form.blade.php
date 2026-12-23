@props([
    'userItem',
    'action',
    'method' => 'POST',
    'submitLabel' => 'Simpan Pengguna',
])

@php
    $isEdit = $userItem->exists;
@endphp

<form action="{{ $action }}" method="POST" class="flex flex-col gap-4">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Nama Lengkap</span>
        <input type="text" name="name" value="{{ old('name', $userItem->name) }}" required
               class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
        @error('name') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Email</span>
            <input type="email" name="email" value="{{ old('email', $userItem->email) }}" required
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('email') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Role</span>
            <select name="role" required
                    class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
                <option value="admin" @selected(old('role', $userItem->role) === 'admin')>Admin</option>
                <option value="editor" @selected(old('role', $userItem->role) === 'editor')>Editor</option>
            </select>
            @error('role') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Password {{ $isEdit ? '(kosongkan bila tidak diubah)' : '' }}</span>
            <input type="password" name="password" autocomplete="new-password" @if (! $isEdit) required @endif
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('password') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Konfirmasi Password</span>
            <input type="password" name="password_confirmation" autocomplete="new-password" @if (! $isEdit) required @endif
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
        </label>
    </div>

    <div class="pt-3 border-t border-light-outline-variant flex flex-wrap items-center justify-end gap-3">
        <a href="{{ route('admin.users.index') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
            Batal
        </a>
        <button type="submit"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label hover:bg-light-primary-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            <span class="font-label text-label-lg">{{ $submitLabel }}</span>
        </button>
    </div>
</form>
