@extends('layouts.admin')

@section('title', 'Ubah Konten')
@section('page_title', 'Ubah Berita / Pengumuman')
@section('page_subtitle', 'Perbarui konten portal publik')

@section('content')
    <div class="max-w-4xl p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-5">
        @include('admin.posts._form', [
            'post' => $post,
            'action' => route('admin.posts.update', $post),
            'method' => 'PUT',
            'submitLabel' => 'Simpan Perubahan',
        ])
    </div>
@endsection
