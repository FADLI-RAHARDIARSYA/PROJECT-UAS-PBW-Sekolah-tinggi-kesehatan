@props([
    'facility',
    'action',
    'method' => 'POST',
    'submitLabel' => 'Simpan Fasilitas',
])

@php
    $isEdit = $facility->exists;
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Nama Fasilitas</span>
            <input type="text" name="name" value="{{ old('name', $facility->name) }}" required placeholder="Contoh: Lab Keperawatan OSCE"
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('name') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Slug</span>
            <input type="text" name="slug" value="{{ old('slug', $facility->slug) }}" placeholder="Otomatis dari nama bila dikosongkan"
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-mono text-mono-sm text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('slug') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Kategori</span>
            <input type="text" name="category" value="{{ old('category', $facility->category) }}" placeholder="Contoh: Laboratorium Klinik"
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('category') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Nama Ikon Material Symbols</span>
            <input type="text" name="icon" value="{{ old('icon', $facility->icon) }}" placeholder="Contoh: biotech"
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-mono text-mono-sm text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('icon') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>
    </div>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Deskripsi</span>
        <textarea name="description" rows="4"
                  class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">{{ old('description', $facility->description) }}</textarea>
        @error('description') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Gambar (opsional, maks. 2 MB)</span>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
               class="w-full text-body-md text-light-on-surface file:mr-3 file:px-3 file:py-2 file:rounded file:border-0 file:bg-light-surface-container-low file:text-light-primary file:font-label">
        @error('image') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        @if ($isEdit && $facility->image_url)
            <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="mt-1 w-full h-32 object-cover rounded border border-light-outline-variant">
            <span class="font-body text-body-md text-light-on-surface-variant">Biarkan kosong jika tidak ingin mengganti gambar.</span>
        @endif
    </label>

    <div class="pt-3 border-t border-light-outline-variant flex flex-wrap items-center justify-end gap-3">
        <a href="{{ route('admin.facilities.index') }}"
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
