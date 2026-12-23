@extends('layouts.admin')

@section('title', 'Tambah Pengguna')
@section('page_title', 'Tambah Pengguna')
@section('page_subtitle', 'Buat akun admin atau editor baru')

@section('content')
    <div class="max-w-3xl p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-5">
        @if ($errors->any())
            <div role="alert" class="p-4 rounded-md bg-light-error-container text-light-on-error-container font-body text-body-md">
                Data belum dapat disimpan. Periksa kembali isian formulir.
            </div>
        @endif

        @include('admin.users._form', [
            'userItem' => $user,
            'action' => route('admin.users.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Pengguna',
        ])
    </div>
@endsection
