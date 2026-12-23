@props([
    'slide',
    'action',
    'method' => 'POST',
    'submitLabel' => 'Simpan Hero Slide',
])

@php
    $isEdit = $slide->exists;
    $activeValue = old('is_active', $slide->exists ? ($slide->is_active ? '1' : '0') : '1');
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Badge / Label</span>
        <input type="text" name="badge" value="{{ old('badge', $slide->badge) }}" placeholder="Contoh: Pendidikan Tinggi Kesehatan Terakreditasi"
               class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
        @error('badge') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Judul Hero</span>
        <input type="text" name="title" value="{{ old('title', $slide->title) }}" required
               class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
        @error('title') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Deskripsi</span>
        <textarea name="description" rows="4"
                  class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">{{ old('description', $slide->description) }}</textarea>
        @error('description') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Urutan Tampil</span>
            <input type="number" name="sort_order" value="{{ old('sort_order', $slide->sort_order ?? 0) }}" min="0"
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-mono text-mono-sm text-light-on-surface tabular-nums focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('sort_order') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Status</span>
            <input type="hidden" name="is_active" value="0">
            <span class="inline-flex items-center gap-2 px-3.5 py-2.5 rounded border border-light-outline-variant bg-light-surface-container-lowest">
                <input type="checkbox" name="is_active" value="1" @checked((string) $activeValue === '1')
                       class="rounded border-light-outline-variant text-light-primary focus:ring-accent">
                <span class="font-body text-body-md text-light-on-surface">Aktif</span>
            </span>
            @error('is_active') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>
    </div>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Gambar (opsional, maks. 2 MB)</span>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
               class="w-full text-body-md text-light-on-surface file:mr-3 file:px-3 file:py-2 file:rounded file:border-0 file:bg-light-surface-container-low file:text-light-primary file:font-label">
        @error('image') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        @if ($isEdit && $slide->image_url)
            <img src="{{ $slide->image_url }}" alt="{{ $slide->title }}" class="mt-1 w-full h-36 object-cover rounded border border-light-outline-variant">
            <span class="font-body text-body-md text-light-on-surface-variant">Biarkan kosong jika tidak ingin mengganti gambar.</span>
        @endif
    </label>

    <div class="pt-3 border-t border-light-outline-variant flex flex-wrap items-center justify-end gap-3">
        <a href="{{ route('admin.hero-slides.index') }}"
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
