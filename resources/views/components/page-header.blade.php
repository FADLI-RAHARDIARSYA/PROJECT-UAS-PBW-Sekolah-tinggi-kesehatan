@props(['eyebrow' => null, 'title', 'description' => null, 'breadcrumbs' => []])

<section class="bg-light-surface-container-lowest border-b border-light-outline-variant py-10 md:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-4">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 font-label text-label-md text-light-on-surface-variant">
            <a href="{{ route('beranda') }}" class="hover:text-light-primary transition-colors duration-state-change">Beranda</a>
            @foreach ($breadcrumbs as $label => $url)
                <span class="material-symbols-outlined text-label-lg" aria-hidden="true">chevron_right</span>
                @if ($url)
                    <a href="{{ $url }}" class="hover:text-light-primary transition-colors duration-state-change">{{ $label }}</a>
                @else
                    <span class="text-light-primary">{{ $label }}</span>
                @endif
            @endforeach
        </nav>

        <div class="flex flex-col gap-2 max-w-3xl">
            @if ($eyebrow)
                <span class="font-label text-label-md text-light-secondary">{{ $eyebrow }}</span>
            @endif
            <h1 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">{{ $title }}</h1>
            @if ($description)
                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $description }}</p>
            @endif
        </div>

        {{ $slot }}
    </div>
</section>
