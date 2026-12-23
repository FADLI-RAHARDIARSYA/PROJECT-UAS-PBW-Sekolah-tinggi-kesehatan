@php
    $navLinks = [
        ['label' => 'Beranda', 'url' => route('beranda'), 'active' => request()->routeIs('beranda')],
        ['label' => 'Profil', 'url' => route('profil'), 'active' => request()->routeIs('profil')],
        ['label' => 'Berita', 'url' => route('berita.index'), 'active' => request()->routeIs('berita.*')],
        ['label' => 'Program Studi', 'url' => route('program-studi'), 'active' => request()->routeIs('program-studi')],
        ['label' => 'Lahan Praktik', 'url' => route('lahan-praktik.index'), 'active' => request()->routeIs('lahan-praktik.*')],
        ['label' => 'Fasilitas', 'url' => route('fasilitas'), 'active' => request()->routeIs('fasilitas')],
    ];
@endphp

<header x-data="{ open: false }" @keydown.escape.window="open = false"
        class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 md:h-20 flex items-center justify-between gap-3 lg:gap-8">
        <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 sm:gap-3 shrink-0">
            <div class="w-9 h-9 md:w-10 md:h-10 rounded bg-light-primary text-light-on-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-title-lg md:text-headline-sm" aria-hidden="true">health_and_safety</span>
            </div>
            <div class="flex flex-col">
                <span class="font-headline text-title-md md:text-title-lg text-light-primary leading-tight">STIKes Banua Sehat</span>
                <span class="hidden sm:block font-label text-label-md text-light-on-surface-variant">Sekolah Tinggi Ilmu Kesehatan</span>
            </div>
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-4 xl:gap-7">
            @foreach ($navLinks as $link)
                <a href="{{ $link['url'] }}"
                   @if ($link['active']) aria-current="page" @endif
                   class="font-label text-label-lg py-1 transition-colors duration-state-change {{ $link['active'] ? 'text-light-primary border-b-2 border-accent' : 'text-light-on-surface-variant hover:text-light-primary' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden lg:flex items-center gap-3 shrink-0">
            <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label hover:bg-light-surface-container-low transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-secondary">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                <span class="font-label text-label-lg">Portal Admin</span>
            </a>
        </div>

        <button type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-controls="mobile-nav"
                aria-label="Buka menu navigasi"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded text-light-primary bg-light-surface-container-lowest border border-light-outline-variant hover:bg-light-surface-container-low transition-colors duration-state-change focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-secondary">
            <span class="material-symbols-outlined text-title-lg" aria-hidden="true" x-text="open ? 'close' : 'menu'">menu</span>
        </button>
    </div>

    <nav id="mobile-nav"
         x-show="open"
         x-cloak
         x-transition.opacity.duration.150ms
         aria-label="Navigasi mobile"
         class="lg:hidden px-4 sm:px-6 pb-4 pt-2 border-t border-light-outline-variant bg-light-surface-container-lowest flex flex-col gap-1.5">
        @foreach ($navLinks as $link)
            <a href="{{ $link['url'] }}"
               @if ($link['active']) aria-current="page" @endif
               class="px-3 py-2 rounded font-label text-label-lg transition-colors duration-state-change {{ $link['active'] ? 'bg-light-surface-variant text-light-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low' }}">
                {{ $link['label'] }}
            </a>
        @endforeach
        <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}"
           class="mt-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-light-surface-container-lowest text-light-primary border border-light-outline-variant font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
            <span>Portal Admin</span>
        </a>
    </nav>
</header>
