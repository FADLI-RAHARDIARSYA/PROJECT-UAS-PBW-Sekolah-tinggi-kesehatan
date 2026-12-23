@extends('layouts.admin')

@section('title', 'Ubah Hero Slide')
@section('page_title', 'Ubah Hero Slide')
@section('page_subtitle', 'Perbarui banner utama beranda')

@section('content')
    <div class="max-w-4xl p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-5">
        @if ($errors->any())
            <div role="alert" class="p-4 rounded-md bg-light-error-container text-light-on-error-container font-body text-body-md">
                Data belum dapat disimpan. Periksa kembali isian formulir.
            </div>
        @endif

        @include('admin.hero-slides._form', [
            'slide' => $slide,
            'action' => route('admin.hero-slides.update', $slide),
            'method' => 'PUT',
            'submitLabel' => 'Simpan Perubahan',
        ])
    </div>
@endsection
