@props([
    'program',
    'action',
    'method' => 'POST',
    'submitLabel' => 'Simpan Program Studi',
])

<form action="{{ $action }}" method="POST" class="flex flex-col gap-4">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Nama Program Studi</span>
            <input type="text" name="name" value="{{ old('name', $program->name) }}" required placeholder="Contoh: S1 Ilmu Keperawatan"
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('name') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Slug</span>
            <input type="text" name="slug" value="{{ old('slug', $program->slug) }}" placeholder="Otomatis dari nama bila dikosongkan"
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-mono text-mono-sm text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('slug') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Gelar</span>
            <input type="text" name="degree" value="{{ old('degree', $program->degree) }}" placeholder="Contoh: S.Kep"
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('degree') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Akreditasi</span>
            <input type="text" name="accreditation" value="{{ old('accreditation', $program->accreditation) }}" placeholder="Contoh: Akreditasi Unggul"
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('accreditation') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Durasi</span>
            <input type="text" name="duration" value="{{ old('duration', $program->duration) }}" placeholder="Contoh: 8 Semester"
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('duration') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>
    </div>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Nama Ikon Material Symbols</span>
        <input type="text" name="icon" value="{{ old('icon', $program->icon) }}" placeholder="Contoh: medical_services"
               class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-mono text-mono-sm text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
        @error('icon') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Deskripsi</span>
        <textarea name="description" rows="4"
                  class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">{{ old('description', $program->description) }}</textarea>
        @error('description') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
    </label>

    <div class="pt-3 border-t border-light-outline-variant flex flex-wrap items-center justify-end gap-3">
        <a href="{{ route('admin.study-programs.index') }}"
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
