@php
    $isEven = $loop->iteration % 2 == 0;
    $period = $pengalaman->start_date->format('Y') . ' — ' . ($pengalaman->end_date ? $pengalaman->end_date->format('Y') : 'Present');
@endphp

<div class="relative z-10 mb-12 md:mb-20 flex flex-col md:flex-row items-start md:items-center w-full group">
    <!-- Mobile dot -->
    <div class="absolute left-6 w-2.5 h-2.5 bg-ink rounded-full transform -translate-x-1/2 mt-6 md:hidden ring-4 ring-background" aria-hidden="true"></div>

    @if(!$isEven)
        <!-- ODD: text left, card right -->
        <div class="hidden md:block md:w-1/2 pr-gutter text-right">
            <span class="font-mono text-[11px] tracking-[0.02em] text-ink-faint">{{ $period }}</span>
            <h3 class="font-display text-step-1 font-semibold tracking-[-0.03em] leading-[1.1] text-on-surface mt-2">{{ $pengalaman->position }}</h3>
            <p class="font-mono text-[12px] text-on-surface-variant mt-1.5">{{ $pengalaman->company_name }}</p>
        </div>

        <!-- Desktop dot -->
        <div class="hidden md:flex absolute left-1/2 w-3 h-3 bg-ink rounded-full transform -translate-x-1/2 items-center justify-center ring-4 ring-background z-10" aria-hidden="true"></div>

        <div class="w-full md:w-1/2 pl-12 md:pl-gutter mt-2 md:mt-0">
            <!-- Mobile header -->
            <div class="md:hidden mb-3">
                <span class="font-mono text-[11px] text-ink-faint">{{ $period }}</span>
                <h3 class="font-display text-step-1 font-semibold tracking-[-0.03em] leading-[1.1] text-on-surface mt-1.5">{{ $pengalaman->position }}</h3>
                <p class="font-mono text-[12px] text-on-surface-variant mt-1">{{ $pengalaman->company_name }}</p>
            </div>

            <div class="border border-line rounded-[14px] p-6 md:p-7">
                <div class="prose-content font-display text-step-0 leading-[1.6] text-on-surface-variant
                            [&>p]:mb-3 [&>p:last-child]:mb-0
                            [&>ul]:list-disc [&>ul]:list-inside [&>ul]:space-y-1.5 [&>ul]:mb-3
                            [&>ol]:list-decimal [&>ol]:list-inside [&>ol]:space-y-1.5 [&>ol]:mb-3">
                    {!! str($pengalaman?->description)->markdown() !!}
                </div>
                @if(!empty($pengalaman->technology))
                    <div class="mt-5 pt-4 border-t border-line flex flex-wrap gap-1.5">
                        @foreach ($pengalaman->technology as $tech)
                            <span class="font-mono text-[11px] text-on-surface-variant border border-line px-2 py-0.5 rounded-[6px]">{{ $tech }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @else
        <!-- EVEN: card left, text right -->
        <div class="w-full md:w-1/2 pl-12 md:pl-0 md:pr-gutter mt-2 md:mt-0 order-2 md:order-1">
            <div class="md:hidden mb-3">
                <span class="font-mono text-[11px] text-ink-faint">{{ $period }}</span>
                <h3 class="font-display text-step-1 font-semibold tracking-[-0.03em] leading-[1.1] text-on-surface mt-1.5">{{ $pengalaman->position }}</h3>
                <p class="font-mono text-[12px] text-on-surface-variant mt-1">{{ $pengalaman->company_name }}</p>
            </div>

            <div class="border border-line rounded-[14px] p-6 md:p-7 md:text-right">
                <div class="prose-content font-display text-step-0 leading-[1.6] text-on-surface-variant md:ml-auto
                            [&>p]:mb-3 [&>p:last-child]:mb-0
                            [&>ul]:list-disc [&>ul]:list-inside [&>ul]:space-y-1.5 [&>ul]:mb-3
                            [&>ol]:list-decimal [&>ol]:list-inside [&>ol]:space-y-1.5 [&>ol]:mb-3">
                    {!! str($pengalaman?->description)->markdown() !!}
                </div>
                @if(!empty($pengalaman->technology))
                    <div class="mt-5 pt-4 border-t border-line flex flex-wrap gap-1.5 md:justify-end">
                        @foreach ($pengalaman->technology as $tech)
                            <span class="font-mono text-[11px] text-on-surface-variant border border-line px-2 py-0.5 rounded-[6px]">{{ $tech }}</span>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Desktop dot -->
        <div class="hidden md:flex absolute left-1/2 w-3 h-3 bg-ink rounded-full transform -translate-x-1/2 items-center justify-center ring-4 ring-background z-10 order-1 md:order-2" aria-hidden="true"></div>

        <div class="hidden md:block md:w-1/2 pl-gutter text-left order-3">
            <span class="font-mono text-[11px] tracking-[0.02em] text-ink-faint">{{ $period }}</span>
            <h3 class="font-display text-step-1 font-semibold tracking-[-0.03em] leading-[1.1] text-on-surface mt-2">{{ $pengalaman->position }}</h3>
            <p class="font-mono text-[12px] text-on-surface-variant mt-1.5">{{ $pengalaman->company_name }}</p>
        </div>
    @endif
</div>
