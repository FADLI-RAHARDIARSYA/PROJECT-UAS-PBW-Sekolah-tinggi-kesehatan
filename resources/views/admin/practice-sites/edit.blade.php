@extends('layouts.admin')

@section('title', 'Ubah Lahan Praktik')
@section('page_title', 'Ubah Lahan Praktik Klinik')
@section('page_subtitle', 'Perbarui data kemitraan dan kuota mahasiswa')

@section('content')
    <div class="max-w-3xl p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-5">
        <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-light-outline-variant">
            <h2 class="font-headline text-headline-sm text-light-on-surface">{{ $site->name }}</h2>
            <a href="{{ route('admin.practice-sites.index') }}" class="font-label text-label-lg text-light-primary hover:text-light-secondary">Kembali</a>
        </div>

        @include('admin.practice-sites._form', [
            'site' => $site,
            'programs' => $programs,
            'action' => route('admin.practice-sites.update', $site),
            'method' => 'PUT',
            'submitLabel' => 'Simpan Perubahan',
        ])
    </div>
@endsection
