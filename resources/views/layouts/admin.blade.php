<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Admin') — STIKes Banua Sehat</title>
    <meta name="description" content="Portal Administrasi STIKes Banua Sehat.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@600;700&family=Instrument+Sans:wght@400;500;600&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
    @php
        $user = auth()->user();
        $isAdmin = $user?->isAdmin() ?? false;
    @endphp

    <a href="#konten-admin"
       class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-light-primary focus:px-4 focus:py-2 focus:font-label focus:text-label-lg focus:text-light-on-primary">
        Lewati ke konten utama
    </a>

    <div x-data="{ sidebarOpen: false }"
         x-on:keydown.escape.window="sidebarOpen = false"
         class="min-h-screen flex">

        <div x-show="sidebarOpen"
             x-cloak
             x-transition.opacity.duration.150ms
             x-on:click="sidebarOpen = false"
             class="fixed inset-0 z-30 bg-light-scrim/50 lg:hidden"
             aria-hidden="true"></div>

        <aside id="sidebar-admin"
               class="fixed inset-y-0 left-0 z-40 w-64 shrink-0 min-h-screen bg-light-primary text-light-on-primary flex flex-col justify-between overflow-y-auto transform transition-transform duration-200 lg:static lg:translate-x-0"
               x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               aria-label="Navigasi admin">
            <div class="flex flex-col gap-6 p-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 pb-4 border-b border-light-primary-container">
                    <div class="w-9 h-9 rounded bg-accent text-on-accent flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">health_and_safety</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-headline text-title-md text-light-on-primary leading-tight">STIKes Banua Sehat</span>
                        <span class="font-label text-label-sm text-light-on-primary-container">Panel Administrasi</span>
                    </div>
                </a>

                @php
                    $adminNav = [
                        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'icon' => 'dashboard', 'active' => request()->routeIs('admin.dashboard')],
                        ['label' => 'Berita & Pengumuman', 'route' => 'admin.posts.index', 'pattern' => 'admin.posts.*', 'icon' => 'newspaper', 'active' => request()->routeIs('admin.posts.*')],
                    ];

                    if ($isAdmin) {
                        $adminNav = array_merge($adminNav, [
                            ['label' => 'Lahan Praktik', 'route' => 'admin.practice-sites.index', 'pattern' => 'admin.practice-sites.*', 'icon' => 'local_hospital', 'active' => request()->routeIs('admin.practice-sites.*')],
                            ['label' => 'Program Studi', 'route' => 'admin.study-programs.index', 'pattern' => 'admin.study-programs.*', 'icon' => 'school', 'active' => request()->routeIs('admin.study-programs.*')],
                            ['label' => 'Fasilitas', 'route' => 'admin.facilities.index', 'pattern' => 'admin.facilities.*', 'icon' => 'biotech', 'active' => request()->routeIs('admin.facilities.*')],
                            ['label' => 'Hero Slide', 'route' => 'admin.hero-slides.index', 'pattern' => 'admin.hero-slides.*', 'icon' => 'view_carousel', 'active' => request()->routeIs('admin.hero-slides.*')],
                            ['label' => 'Sambutan Pimpinan', 'route' => 'admin.pages.edit', 'params' => ['page' => 'sambutan-pimpinan'], 'pattern' => 'admin.pages.*', 'icon' => 'record_voice_over', 'active' => request()->routeIs('admin.pages.*') && request()->route('page')?->slug === \App\Models\Page::SLUG_SAMBUTAN],
                            ['label' => 'Visi & Misi', 'route' => 'admin.pages.edit', 'params' => ['page' => 'visi-misi'], 'pattern' => 'admin.pages.*', 'icon' => 'flag', 'active' => request()->routeIs('admin.pages.*') && request()->route('page')?->slug === \App\Models\Page::SLUG_VISI_MISI],
                            ['label' => 'Manajemen Pengguna', 'route' => 'admin.users.index', 'pattern' => 'admin.users.*', 'icon' => 'group', 'active' => request()->routeIs('admin.users.*')],
                        ]);
                    }
                @endphp

                <nav aria-label="Menu Admin" class="flex flex-col gap-1.5">
                    @foreach ($adminNav as $item)
                        @php
                            $url = isset($item['params']) ? route($item['route'], $item['params']) : route($item['route']);
                        @endphp
                        <a href="{{ $url }}"
                           @if ($item['active']) aria-current="page" @endif
                           x-on:click="sidebarOpen = false"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded border-l-4 font-label text-label-lg transition-colors duration-state-change {{ $item['active'] ? 'bg-light-primary-container text-light-on-primary border-accent' : 'text-light-on-primary-container border-transparent hover:bg-light-primary-container hover:text-light-on-primary' }}">
                            <span class="material-symbols-outlined text-title-lg" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="p-6 border-t border-light-primary-container flex flex-col gap-3">
                <div class="flex flex-col gap-0.5">
                    <span class="font-label text-label-lg text-light-on-primary">{{ $user?->name }}</span>
                    <span class="font-label text-label-md text-light-on-primary-container break-all">{{ $user?->email }}</span>
                    <span class="mt-1 inline-flex w-fit px-2 py-0.5 rounded-full bg-light-primary-container text-light-on-primary font-label text-label-sm">
                        {{ $isAdmin ? 'Admin' : 'Editor' }}
                    </span>
                </div>

                <a href="{{ route('beranda') }}"
                   class="inline-flex items-center gap-2 font-label text-label-md text-accent hover:underline">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">public</span>
                    <span>Lihat Portal Publik</span>
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center gap-2 font-label text-label-md text-accent hover:underline">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                        <span>Keluar dari Sesi</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex-1 min-w-0 flex flex-col">
            <header class="sticky top-0 z-20 min-h-16 lg:min-h-20 px-4 sm:px-6 lg:px-8 py-3 lg:py-0 bg-light-surface-container-lowest border-b border-light-outline-variant flex items-center justify-between gap-3 sm:gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button"
                            x-on:click="sidebarOpen = ! sidebarOpen"
                            x-bind:aria-expanded="sidebarOpen.toString()"
                            aria-controls="sidebar-admin"
                            aria-label="Buka menu navigasi admin"
                            class="lg:hidden inline-flex items-center justify-center w-10 h-10 shrink-0 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant hover:bg-light-surface-container-low transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
                    </button>
                    <div class="flex flex-col min-w-0">
                        <h1 class="font-headline text-title-lg lg:text-headline-md text-light-on-surface truncate">@yield('page_title', 'Dashboard Admin')</h1>
                        <span class="font-body text-body-md text-light-on-surface-variant truncate">@yield('page_subtitle', 'Ringkasan operasional portal dan penempatan praktik klinik')</span>
                    </div>
                </div>
                <span class="hidden md:inline font-label text-label-md text-light-on-surface-variant tabular-nums shrink-0">
                    {{ now()->locale('id')->isoFormat('D MMMM YYYY') }}
                </span>
            </header>

            <main id="konten-admin" class="flex-1 p-4 sm:p-6 lg:p-8 flex flex-col gap-6 lg:gap-8">
                @if (session('status'))
                    <div role="status" class="flex items-start gap-2.5 p-4 rounded-md bg-light-surface-container-lowest border border-light-outline-variant">
                        <span class="material-symbols-outlined text-title-lg text-light-primary shrink-0" aria-hidden="true">check_circle</span>
                        <p class="font-body text-body-md text-light-on-surface">{{ session('status') }}</p>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
