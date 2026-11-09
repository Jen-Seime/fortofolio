@php
    $isEven = $loop->iteration % 2 == 0;
    $colorClasses = [
        ['dot' => 'bg-primary timeline-dot', 'text' => 'text-primary', 'date' => 'text-primary', 'badge' => 'bg-primary/10 text-primary border-primary/20'],
        ['dot' => 'bg-secondary shadow-[0_0_12px_rgba(86,94,116,0.4)]', 'text' => 'text-secondary', 'date' => 'text-secondary', 'badge' => 'bg-secondary/10 text-secondary border-secondary/20'],
        ['dot' => 'bg-tertiary shadow-[0_0_12px_rgba(70,86,108,0.4)]', 'text' => 'text-tertiary', 'date' => 'text-tertiary', 'badge' => 'bg-tertiary/10 text-tertiary border-tertiary/20'],
    ];
    $color = $colorClasses[$loop->index % 3];
    $period = $pengalaman->start_date->format('Y') . ' — ' . ($pengalaman->end_date ? $pengalaman->end_date->format('Y') : 'Present');
@endphp

<div class="relative z-10 mb-12 md:mb-20 flex flex-col md:flex-row items-start md:items-center w-full group">
    <!-- Mobile Dot -->
    <div class="absolute left-6 w-3.5 h-3.5 {{ $color['dot'] }} rounded-full transform -translate-x-1/2 mt-6 md:hidden ring-4 ring-background"></div>

    @if(!$isEven)
        <!-- ODD ITEM: Right-aligned Text on Left, Card on Right -->
        <!-- Content Left (Text) -->
        <div class="hidden md:block md:w-1/2 pr-gutter text-right">
            <span class="inline-block font-label-mono text-[12px] font-semibold {{ $color['badge'] }} px-2.5 py-1 rounded-md mb-2 border">
                {{ $period }}
            </span>
            <h3 class="font-headline-lg-mobile text-[20px] font-bold text-on-surface leading-tight">{{ $pengalaman->position }}</h3>
            <p class="font-body-sm text-body-sm {{ $color['text'] }} font-medium mt-1">{{ $pengalaman->company_name }}</p>
        </div>

        <!-- Desktop Dot -->
        <div class="hidden md:flex absolute left-1/2 w-4 h-4 {{ $color['dot'] }} rounded-full transform -translate-x-1/2 items-center justify-center ring-4 ring-background z-10 transition-transform duration-300 group-hover:scale-125">
            <div class="w-1.5 h-1.5 bg-white rounded-full"></div>
        </div>

        <!-- Content Right (Card) -->
        <div class="w-full md:w-1/2 pl-12 md:pl-gutter mt-2 md:mt-0">
            <!-- Mobile Header -->
            <div class="md:hidden mb-3">
                <span class="inline-block font-label-mono text-[11px] font-semibold {{ $color['badge'] }} px-2 py-0.5 rounded-md mb-1.5 border">
                    {{ $period }}
                </span>
                <h3 class="font-headline-lg-mobile text-[18px] font-bold text-on-surface leading-tight">{{ $pengalaman->position }}</h3>
                <p class="font-body-sm text-body-sm {{ $color['text'] }} font-medium mt-0.5">{{ $pengalaman->company_name }}</p>
            </div>

            <div class="glass-card rounded-2xl p-6 md:p-7 border border-outline-variant/20 hover:border-primary/30 transition-all duration-300">
                <div class="text-[14px] leading-relaxed text-on-surface-variant
                            [&>p]:mb-3 [&>p:last-child]:mb-0
                            [&>ul]:list-disc [&>ul]:list-inside [&>ul]:space-y-1.5 [&>ul]:mb-3
                            [&>ol]:list-decimal [&>ol]:list-inside [&>ol]:space-y-1.5 [&>ol]:mb-3">
                    {!! str($pengalaman?->description)->markdown() !!}
                </div>
                @if(!empty($pengalaman->technology))
                    <div class="mt-5 pt-4 border-t border-outline-variant/15 flex flex-wrap gap-1.5">
                        @foreach ($pengalaman->technology as $tech)
                            <span class="font-label-mono text-[11px] font-medium px-2.5 py-1 rounded-md bg-surface-container text-on-surface-variant border border-outline-variant/20">{{ $tech }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @else
        <!-- EVEN ITEM: Card on Left, Text on Right -->
        <!-- Content Left (Card) -->
        <div class="w-full md:w-1/2 pl-12 md:pl-0 md:pr-gutter mt-2 md:mt-0 order-2 md:order-1">
            <!-- Mobile Header -->
            <div class="md:hidden mb-3">
                <span class="inline-block font-label-mono text-[11px] font-semibold {{ $color['badge'] }} px-2 py-0.5 rounded-md mb-1.5 border">
                    {{ $period }}
                </span>
                <h3 class="font-headline-lg-mobile text-[18px] font-bold text-on-surface leading-tight">{{ $pengalaman->position }}</h3>
                <p class="font-body-sm text-body-sm {{ $color['text'] }} font-medium mt-0.5">{{ $pengalaman->company_name }}</p>
            </div>

            <div class="glass-card rounded-2xl p-6 md:p-7 border border-outline-variant/20 hover:border-primary/30 transition-all duration-300 md:text-right">
                <div class="text-[14px] leading-relaxed text-on-surface-variant
                            [&>p]:mb-3 [&>p:last-child]:mb-0
                            [&>ul]:list-disc [&>ul]:list-inside [&>ul]:space-y-1.5 [&>ul]:mb-3
                            [&>ol]:list-decimal [&>ol]:list-inside [&>ol]:space-y-1.5 [&>ol]:mb-3">
                    {!! str($pengalaman?->description)->markdown() !!}
                </div>
                @if(!empty($pengalaman->technology))
                    <div class="mt-5 pt-4 border-t border-outline-variant/15 flex flex-wrap gap-1.5 md:justify-end">
                        @foreach ($pengalaman->technology as $tech)
                            <span class="font-label-mono text-[11px] font-medium px-2.5 py-1 rounded-md bg-surface-container text-on-surface-variant border border-outline-variant/20">{{ $tech }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Desktop Dot -->
        <div class="hidden md:flex absolute left-1/2 w-4 h-4 {{ $color['dot'] }} rounded-full transform -translate-x-1/2 items-center justify-center ring-4 ring-background z-10 order-1 md:order-2 transition-transform duration-300 group-hover:scale-125">
            <div class="w-1.5 h-1.5 bg-white rounded-full"></div>
        </div>

        <!-- Content Right (Text) -->
        <div class="hidden md:block md:w-1/2 pl-gutter text-left order-3">
            <span class="inline-block font-label-mono text-[12px] font-semibold {{ $color['badge'] }} px-2.5 py-1 rounded-md mb-2 border">
                {{ $period }}
            </span>
            <h3 class="font-headline-lg-mobile text-[20px] font-bold text-on-surface leading-tight">{{ $pengalaman->position }}</h3>
            <p class="font-body-sm text-body-sm {{ $color['text'] }} font-medium mt-1">{{ $pengalaman->company_name }}</p>
        </div>
    @endif
</div>
