@props([
    'certification'
])

@php
    $logoUrl = null;
    if ($certification->issuerLogo?->url) {
        $logoUrl = asset(str_starts_with($certification->issuerLogo->url, 'uploads/') ? $certification->issuerLogo->url : 'uploads/' . $certification->issuerLogo->url);
    }
@endphp

<!-- Certificate Card -->
<article class="group flex flex-col h-full border border-line rounded-[14px] p-6 reveal">
    <div class="flex items-start justify-between gap-4 mb-5">
        <div class="w-12 h-12 rounded-[10px] border border-line flex items-center justify-center overflow-hidden shrink-0">
            @if ($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $certification->issuer }}" class="w-full h-full object-contain p-1.5">
            @else
                <span class="material-symbols-outlined text-on-surface-variant text-[22px]">workspace_premium</span>
            @endif
        </div>
        <span class="font-mono text-[11px] tracking-[0.02em] text-ink-faint">
            {{ $certification->issue_date->format('Y') }}
        </span>
    </div>

    <a wire:navigate href="{{ route('certification.detail', $certification->slug) }}" class="group/title">
        <h3 class="font-display text-step-1 font-semibold tracking-[-0.03em] leading-[1.1] text-on-surface group-hover/title:text-blue transition-colors duration-200 line-clamp-2">
            {{ $certification->title }}
        </h3>
    </a>

    <p class="font-mono text-[12px] text-ink-faint mt-2 mb-4 flex items-center gap-1.5">
        <span class="material-symbols-outlined text-[14px] text-blue">verified</span>
        <span>{{ $certification->issuer }}</span>
    </p>

    @if(!empty($certification->skills_covered))
        <div class="flex flex-wrap gap-1.5 mb-5 flex-grow">
            @foreach(array_slice($certification->skills_covered, 0, 3) as $skill)
                <span class="font-mono text-[11px] text-on-surface-variant border border-line px-2 py-0.5 rounded-[6px]">
                    {{ $skill }}
                </span>
            @endforeach
            @if(count($certification->skills_covered) > 3)
                <span class="font-mono text-[11px] text-ink-faint px-1 py-0.5">
                    +{{ count($certification->skills_covered) - 3 }}
                </span>
            @endif
        </div>
    @else
        <div class="flex-grow"></div>
    @endif

    <div class="flex items-center justify-between gap-3 pt-4 mt-auto border-t border-line">
        <a wire:navigate href="{{ route('certification.detail', $certification->slug) }}"
           class="inline-flex items-center gap-1 font-mono text-[12px] text-blue hover:text-blue-dark transition-colors duration-200">
            <span>Detail kredensial</span>
            <span class="material-symbols-outlined text-[14px] transition-transform duration-200 group-hover:translate-x-0.5">arrow_forward</span>
        </a>

        @if ($certification->verification_url)
            <a href="{{ $certification->verification_url }}" target="_blank" rel="noopener noreferrer"
               title="Verifikasi eksternal" aria-label="Verifikasi eksternal"
               class="w-9 h-9 grid place-items-center rounded-full border border-line text-on-surface-variant hover:text-ink hover:border-ink transition-colors duration-200">
                <span class="material-symbols-outlined text-[15px]">open_in_new</span>
            </a>
        @endif
    </div>
</article>
