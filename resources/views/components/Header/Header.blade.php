@props([
    'title_first' => '',
    'title_least' => '',
    'description' => '',
    'badge' => '',
    'class' => ''
])

<div class="mb-12 md:mb-16 text-center md:text-left {{ $class }}">
    @if($badge)
        <div class="inline-flex items-center gap-2 bg-primary/10 border border-primary/20 text-primary font-label-mono text-label-mono px-4 py-1.5 rounded-full mb-4 skill-fade-in" style="--delay: 0.05s">
            <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
            {{ $badge }}
        </div>
    @endif

    <h1 class="font-headline-xl font-bold text-[clamp(28px,5vw,44px)] text-on-surface mb-3 tracking-tight skill-fade-in" style="--delay: 0.1s">
        {{ $title_first }}
        <span class="text-primary">{{ $title_least }}</span>
    </h1>

    @if($description)
        <p class="font-body-md text-[15px] md:text-body-md text-on-surface-variant max-w-2xl leading-relaxed skill-fade-in" style="--delay: 0.2s">
            {{ $description }}
        </p>
    @endif
</div>
