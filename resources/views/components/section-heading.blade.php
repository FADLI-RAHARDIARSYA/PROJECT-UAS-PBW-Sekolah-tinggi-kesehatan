@props(['label' => null, 'title', 'description' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-2 max-w-2xl']) }}>
    @if ($label)
        <span class="font-label text-label-md text-light-secondary">{{ $label }}</span>
    @endif
    <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface text-balance">{{ $title }}</h2>
    @if ($description)
        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $description }}</p>
    @endif
</div>
