@props(['site', 'programs' => null])

@php
    $programMap = $programs ?? \App\Support\PublicData::programs()->keyBy('slug');
    $isLimited = $site['capacity'] <= 20;
    $prodiNames = collect($site['prodi'])
        ->map(fn (string $slug) => $programMap->get($slug)['name'] ?? $slug)
        ->filter()
        ->values();
@endphp

<article class="flex flex-col justify-between gap-4 p-5 md:p-6 rounded-md bg-light-surface-container-lowest border border-light-outline-variant h-full">
    <div class="flex flex-col gap-3">
        <div class="flex items-center justify-between gap-2">
            @if ($isLimited)
                <span class="px-2.5 py-0.5 rounded-full bg-warning text-on-warning font-label text-label-sm">Kuota Terbatas</span>
            @else
                <span class="px-2.5 py-0.5 rounded-full bg-success text-on-success font-label text-label-sm">Aktif</span>
            @endif
            <span class="font-mono text-mono-sm text-light-on-surface-variant">{{ $site['code'] }}</span>
        </div>

        <div>
            <h3 class="font-title text-title-lg text-light-on-surface">
                <a href="{{ route('lahan-praktik.show', $site['slug']) }}" class="hover:text-light-primary transition-colors duration-state-change">
                    {{ $site['name'] }}
                </a>
            </h3>
            <p class="font-body text-body-md text-light-on-surface-variant">
                {{ $site['type'] }} · {{ $site['address'] }}, {{ $site['city'] }}
            </p>
        </div>

        <div class="flex flex-wrap gap-1.5">
            @foreach ($prodiNames as $prodiName)
                <span class="px-2.5 py-0.5 rounded-full bg-light-surface-variant text-light-primary font-label text-label-sm">{{ $prodiName }}</span>
            @endforeach
        </div>
    </div>

    <footer class="pt-3 border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-2">
        <span class="font-label text-label-md text-light-secondary tabular-nums">Kuota: {{ $site['capacity'] }} Mahasiswa</span>
        <a href="{{ route('lahan-praktik.show', $site['slug']) }}"
           class="font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
            Lihat Detail Lahan
        </a>
    </footer>
</article>
