@extends('layouts.admin')

@section('title', 'Tambah Konten')
@section('page_title', 'Tambah Berita / Pengumuman')
@section('page_subtitle', 'Buat konten baru untuk portal publik')

@section('content')
    <div class="max-w-4xl p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-5">
        @include('admin.posts._form', [
            'post' => $post,
            'action' => route('admin.posts.store'),
            'method' => 'POST',
            'submitLabel' => 'Simpan Konten',
        ])
    </div>
@endsection
