@extends('layouts.admin')

@section('title', 'Ubah Pengguna')
@section('page_title', 'Ubah Pengguna')
@section('page_subtitle', 'Perbarui data akun admin atau editor')

@section('content')
    <div class="max-w-3xl p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-5">
        @if ($errors->any())
            <div role="alert" class="p-4 rounded-md bg-light-error-container text-light-on-error-container font-body text-body-md">
                Data belum dapat disimpan. Periksa kembali isian formulir.
            </div>
        @endif

        @include('admin.users._form', [
            'userItem' => $user,
            'action' => route('admin.users.update', $user),
            'method' => 'PUT',
            'submitLabel' => 'Simpan Perubahan',
        ])
    </div>
@endsection
