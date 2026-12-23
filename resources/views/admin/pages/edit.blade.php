@extends('layouts.admin')

@section('title', $isVisiMisi ? 'Visi & Misi' : 'Sambutan Pimpinan')
@section('page_title', $isVisiMisi ? 'Kelola Visi & Misi' : 'Kelola Sambutan Pimpinan')
@section('page_subtitle', $isVisiMisi ? 'Perbarui visi, misi, dan catatan institusi di halaman profil' : 'Perbarui sambutan pimpinan di beranda dan halaman profil')

@section('content')
    <div class="max-w-4xl p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-5">
        @if ($errors->any())
            <div role="alert" class="p-4 rounded-md bg-light-error-container text-light-on-error-container font-body text-body-md">
                Data belum dapat disimpan. Periksa kembali isian formulir.
            </div>
        @endif

        @if ($isVisiMisi)
            <form action="{{ route('admin.pages.update', $page) }}" method="POST" class="flex flex-col gap-4">
                @csrf
                @method('PUT')

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Judul Halaman</span>
                    <input type="text" name="title" value="{{ old('title', $page->title) }}" required
                           class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
                    @error('title') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Teks Visi</span>
                    <textarea name="vision" rows="4" required
                              class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">{{ old('vision', $vision['text']) }}</textarea>
                    @error('vision') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Catatan Kaki Visi</span>
                    <input type="text" name="footer" value="{{ old('footer', $vision['footer']) }}" placeholder="Contoh: Terakreditasi Institusi Baik Sekali — BAN-PT"
                           class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
                    @error('footer') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Daftar Misi (satu misi per baris)</span>
                    <textarea name="missions" rows="6" required
                              class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">{{ old('missions', $missionsText) }}</textarea>
                    @error('missions') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
                </label>

                <div class="pt-3 border-t border-light-outline-variant flex flex-wrap items-center justify-end gap-3">
                    <a href="{{ route('profil') }}" target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center px-4 py-2.5 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                        Lihat Halaman
                    </a>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label hover:bg-light-primary-container transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                        <span class="font-label text-label-lg">Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        @else
            <form action="{{ route('admin.pages.update', $page) }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-4">
                @csrf
                @method('PUT')

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Judul Halaman</span>
                    <input type="text" name="title" value="{{ old('title', $page->title) }}" required
                           class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
                    @error('title') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Paragraf Sambutan (pisahkan ant paragraf dengan baris kosong)</span>
                    <textarea name="paragraphs" rows="6" required
                              class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">{{ old('paragraphs', implode("\n\n", $welcome['paragraphs'])) }}</textarea>
                    @error('paragraphs') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
                </label>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Nama Pimpinan</span>
                        <input type="text" name="name" value="{{ old('name', $welcome['name']) }}" required
                               class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
                        @error('name') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-light-on-surface">Jabatan</span>
                        <input type="text" name="role" value="{{ old('role', $welcome['role']) }}" required
                               class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-body-md text-light-on-surface focus:border-light-primary focus:ring-2 focus:ring-accent focus:outline-none">
                        @error('role') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
                    </label>
                </div>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-light-on-surface">Gambar Pimpinan (opsional, maks. 2 MB)</span>
                    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                           class="w-full text-body-md text-light-on-surface file:mr-3 file:px-3 file:py-2 file:rounded file:border-0 file:bg-light-surface-container-low file:text-light-primary file:font-label">
                    @error('image') <span class="font-body text-body-md text-light-error">{{ $message }}</span> @enderror
                    @if ($welcome['image'])
                        <img src="{{ $welcome['image'] }}" alt="{{ $welcome['image_alt'] }}" class="mt-1 w-full max-w-xs h-48 object-cover object-top rounded border border-light-outline-variant">
                        <span class="font-body text-body-md text-light-on-surface-variant">Biarkan kosong jika tidak ingin mengganti gambar.</span>
                    @endif
                </label>

                <div class="pt-3 border-t border-light-outline-variant flex flex-wrap items-center justify-end gap-3">
                    <a href="{{ route('beranda') }}" target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center px-4 py-2.5 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                        Lihat Beranda
                    </a>
                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-light-primary text-light-on-primary font-label hover:bg-light-primary-container transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
                        <span class="font-label text-label-lg">Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        @endif
    </div>
@endsection
