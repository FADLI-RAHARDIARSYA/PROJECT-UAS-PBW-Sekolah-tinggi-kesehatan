@props([
    'post',
    'action',
    'method' => 'POST',
    'submitLabel' => 'Simpan Konten',
])

@php
    $isEdit = $post->exists;
    $publishedValue = old('published_at', $post->published_at?->format('Y-m-d\TH:i'));
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Jenis Konten</span>
            <select name="type" required
                    class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
                <option value="berita" @selected(old('type', $post->type) === 'berita')>Berita</option>
                <option value="pengumuman" @selected(old('type', $post->type) === 'pengumuman')>Pengumuman</option>
            </select>
            @error('type') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Kategori</span>
            <input type="text" name="category" value="{{ old('category', $post->category) }}" placeholder="Contoh: Akademik"
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('category') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>
    </div>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Judul</span>
        <input type="text" name="title" value="{{ old('title', $post->title) }}" required
               class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
        @error('title') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Slug</span>
            <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" placeholder="Otomatis dari judul bila dikosongkan"
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-mono text-mono-sm text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('slug') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Tanggal Publikasi</span>
            <input type="datetime-local" name="published_at" value="{{ $publishedValue }}"
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('published_at') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>
    </div>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Ringkasan</span>
        <textarea name="excerpt" rows="3"
                  class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">{{ old('excerpt', $post->excerpt) }}</textarea>
        @error('excerpt') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Isi Konten</span>
        <textarea name="body" rows="8" required
                  class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">{{ old('body', $post->body) }}</textarea>
        @error('body') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Gambar (opsional, maks. 2 MB)</span>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
               class="w-full text-body-md text-light-on-surface file:mr-3 file:px-3 file:py-2 file:rounded file:border-0 file:bg-light-surface-container-low file:text-light-primary file:font-label">
        @error('image') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        @if ($isEdit && $post->image_url)
            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="mt-1 w-full h-40 object-cover rounded border border-light-outline-variant">
        @endif
    </label>

    <div class="pt-3 border-t border-light-outline-variant flex flex-wrap items-center justify-end gap-3">
        <a href="{{ route('admin.posts.index') }}"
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
