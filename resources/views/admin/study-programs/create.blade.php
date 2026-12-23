@extends('layouts.admin')

@section('title', 'Tambah Program Studi')
@section('page_title', 'Tambah Program Studi')
@section('page_subtitle', 'Tambahkan program studi baru untuk portal publik')

@section('content')
    <div class="max-w-4xl p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-5">
        @if ($errors->any())
            <div role="alert" class="p-4 rounded-md bg-light-error-container text-light-on-error-container font-body text-body-md">
                Data belum dapat disimpan. Periksa kembali isian formulir.
            </div>
        @endif

        @include('admin.study-programs._form', [
            'program' => $program,
            'action' => route('admin.study-programs.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Program Studi',
        ])
    </div>
@endsection
