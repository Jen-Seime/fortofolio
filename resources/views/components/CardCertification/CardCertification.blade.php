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
<div class="glass-card rounded-2xl p-6 group flex flex-col h-full border border-outline-variant/20 hover:border-primary/40 hover:-translate-y-1.5 transition-all duration-300 relative">
    <div class="flex items-start justify-between gap-4 mb-5">
        <div class="w-13 h-13 w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center border border-outline-variant/30 overflow-hidden shrink-0 group-hover:border-primary/30 transition-colors">
            @if ($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ $certification->issuer }}" class="w-full h-full object-contain p-1.5">
            @else
                <span class="material-symbols-outlined text-primary text-[26px]" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
            @endif
        </div>
        <span class="font-label-mono text-[11px] font-semibold text-primary bg-primary/10 border border-primary/20 px-2.5 py-1 rounded-md">
            {{ $certification->issue_date->format('Y') }}
        </span>
    </div>

    <a wire:navigate href="{{ route('certification.detail', $certification->slug) }}" class="group/title">
        <h3 class="font-headline-lg-mobile text-[17px] font-bold text-on-surface mb-1.5 group-hover/title:text-primary transition-colors line-clamp-2">
            {{ $certification->title }}
        </h3>
    </a>

    <p class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1.5 mb-4">
        <span class="material-symbols-outlined text-[15px] text-primary">verified</span>
        <span>{{ $certification->issuer }}</span>
    </p>

    @if(!empty($certification->skills_covered))
        <div class="flex flex-wrap gap-1.5 mb-5 flex-grow">
            @foreach(array_slice($certification->skills_covered, 0, 3) as $skill)
                <span class="text-[10px] font-label-mono font-medium px-2 py-0.5 rounded bg-surface-container text-on-surface-variant border border-outline-variant/20">
                    {{ $skill }}
                </span>
            @endforeach
            @if(count($certification->skills_covered) > 3)
                <span class="text-[10px] font-label-mono text-on-surface-variant/70 px-1 py-0.5">
                    +{{ count($certification->skills_covered) - 3 }}
                </span>
            @endif
        </div>
    @else
        <div class="flex-grow"></div>
    @endif

    <div class="flex items-center justify-between pt-4 mt-auto border-t border-outline-variant/20">
        <a wire:navigate href="{{ route('certification.detail', $certification->slug) }}"
           class="font-label-mono text-[12px] font-medium text-primary hover:text-primary-container transition-colors flex items-center gap-1">
            <span>Detail Kredensial</span>
            <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
        </a>

        @if ($certification->verification_url)
            <a href="{{ $certification->verification_url }}" target="_blank" rel="noopener noreferrer"
               title="Verifikasi Eksternal"
               class="w-8 h-8 rounded-lg bg-surface-container hover:bg-primary/10 hover:text-primary text-on-surface-variant flex items-center justify-center transition-colors">
                <span class="material-symbols-outlined text-[16px]">open_in_new</span>
            </a>
        @endif
    </div>
</div>
