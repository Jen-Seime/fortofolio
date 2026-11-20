@props([
    'title_first' => '',
    'title_least' => '',
    'description' => '',
    'badge' => '',
    'class' => ''
])

<div {{ $attributes->merge(['class' => 'mb-12 md:mb-16 pb-6 border-b border-line ' . $class]) }}>
    @if($badge)
        <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-on-surface-variant mb-4 reveal">
            {{ $badge }}
        </p>
    @endif

    <h1 class="font-display text-step-3 font-semibold tracking-[-0.03em] leading-[1.04] text-on-surface reveal" style="--delay: 0.05s">
        {{ $title_first }}
        <span class="text-blue">{{ $title_least }}</span>
    </h1>

    @if($description)
        <p class="font-display text-step-0 text-on-surface-variant measure mt-4 leading-[1.6] reveal" style="--delay: 0.1s">
            {{ $description }}
        </p>
    @endif
</div>
