@props(['post'])

<a href="{{ route('berita.show', $post['slug']) }}"
   class="group flex flex-col rounded-md overflow-hidden bg-light-surface-container-lowest border border-light-outline-variant hover:border-light-secondary transition-colors duration-state-change h-full focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-secondary">
    <img src="{{ asset($post['image']) }}"
         alt="{{ $post['image_alt'] }}"
         loading="lazy"
         class="w-full h-48 object-cover">
    <div class="p-5 md:p-6 flex flex-col gap-3 flex-1">
        <div class="flex items-center justify-between gap-2">
            <span class="px-2.5 py-0.5 rounded-full bg-light-surface-variant text-light-primary font-label text-label-sm">{{ $post['category'] }}</span>
            <time datetime="{{ $post['date'] }}" class="font-label text-label-md text-light-on-surface-variant tabular-nums">
                {{ \App\Support\PublicData::formatDate($post['date'], true) }}
            </time>
        </div>
        <h3 class="font-title text-title-lg text-light-on-surface group-hover:text-light-primary text-balance">
            {{ $post['title'] }}
        </h3>
        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
            {{ $post['excerpt'] }}
        </p>
    </div>
</a>
