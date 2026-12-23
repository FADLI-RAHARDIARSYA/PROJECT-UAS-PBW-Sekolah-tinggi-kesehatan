@extends('layouts.admin')

@section('title', 'Ubah Fasilitas')
@section('page_title', 'Ubah Fasilitas')
@section('page_subtitle', 'Perbarui informasi fasilitas di portal publik')

@section('content')
    <div class="max-w-4xl p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-5">
        @if ($errors->any())
            <div role="alert" class="p-4 rounded-md bg-light-error-container text-light-on-error-container font-body text-body-md">
                Data belum dapat disimpan. Periksa kembali isian formulir.
            </div>
        @endif

        @include('admin.facilities._form', [
            'facility' => $facility,
            'action' => route('admin.facilities.update', $facility),
            'method' => 'PUT',
            'submitLabel' => 'Simpan Perubahan',
        ])
    </div>
@endsection
