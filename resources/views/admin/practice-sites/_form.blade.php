@props([
    'site',
    'programs',
    'action',
    'method' => 'POST',
    'submitLabel' => 'Simpan Data Lahan',
])

@php
    $isEdit = $site->exists;
    $selectedProgram = old('study_program_id', $site->study_program_id);
    $activeValue = old('is_active', $site->exists ? ($site->is_active ? '1' : '0') : '1');
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
    @csrf
    @if (strtoupper($method) !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Program Studi</span>
            <select name="study_program_id" required
                    class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
                <option value="">Pilih program studi</option>
                @foreach ($programs as $program)
                    <option value="{{ $program->id }}" @selected((string) $selectedProgram === (string) $program->id)>{{ $program->name }}</option>
                @endforeach
            </select>
            @error('study_program_id') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Jenis / Kategori Instansi</span>
            <input type="text" name="type" value="{{ old('type', $site->type) }}" required placeholder="Contoh: Rumah Sakit Pendidikan Tipe B"
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('type') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>
    </div>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Nama Instansi Lahan Praktik</span>
        <input type="text" name="name" value="{{ old('name', $site->name) }}" required placeholder="Contoh: RSUD Idaman Kota Banjarbaru"
               class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
        @error('name') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Slug</span>
        <input type="text" name="slug" value="{{ old('slug', $site->slug) }}" placeholder="Otomatis dari nama bila dikosongkan"
               class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-mono text-mono-sm text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
        @error('slug') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Alamat Lengkap</span>
        <textarea name="address" rows="2" required placeholder="Jl. ..."
                  class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">{{ old('address', $site->address) }}</textarea>
        @error('address') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Kota / Kabupaten</span>
            <input type="text" name="city" value="{{ old('city', $site->city) }}" required
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('city') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Kontak</span>
            <input type="text" name="contact" value="{{ old('contact', $site->contact) }}" required
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('contact') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Kuota Mahasiswa</span>
            <input type="number" name="capacity" value="{{ old('capacity', $site->capacity) }}" min="1" required
                   class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant font-mono text-mono-sm text-light-on-surface tabular-nums focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
            @error('capacity') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        </label>

        <label class="flex flex-col gap-1.5">
            <span class="font-label text-label-md text-light-on-surface">Status Kemitraan</span>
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
        <span class="font-label text-label-md text-light-on-surface">Deskripsi</span>
        <textarea name="description" rows="3" required
                  class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">{{ old('description', $site->description) }}</textarea>
        @error('description') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
    </label>

    <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface">Gambar (opsional, maks. 2 MB)</span>
        <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
               class="w-full text-body-md text-light-on-surface file:mr-3 file:px-3 file:py-2 file:rounded file:border-0 file:bg-light-surface-container-low file:text-light-primary file:font-label">
        @error('image') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
        @if ($isEdit && $site->image_url)
            <img src="{{ $site->image_url }}" alt="{{ $site->name }}" class="mt-1 w-full h-32 object-cover rounded border border-light-outline-variant">
            <span class="font-body text-body-md text-light-on-surface-variant">Biarkan kosong jika tidak ingin mengganti gambar.</span>
        @endif
    </label>

    <div class="pt-3 border-t border-light-outline-variant flex flex-wrap items-center justify-end gap-3">
        <button type="reset"
                class="inline-flex items-center justify-center px-4 py-2.5 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
            Atur Ulang
        </button>
        <button type="submit"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label hover:bg-light-primary-container transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            <span class="font-label text-label-lg">{{ $submitLabel }}</span>
        </button>
    </div>
</form>
