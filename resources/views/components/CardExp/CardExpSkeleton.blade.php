@props(['isEven' => false])

<div class="relative z-10 mb-12 md:mb-20 flex flex-col md:flex-row items-start md:items-center w-full animate-pulse" aria-hidden="true">
    <!-- Mobile dot -->
    <div class="absolute left-6 w-2.5 h-2.5 bg-line rounded-full transform -translate-x-1/2 mt-6 md:hidden"></div>

    @if(!$isEven)
        <div class="hidden md:block md:w-1/2 pr-gutter text-right">
            <div class="h-3 w-24 bg-surface-container-high rounded ml-auto mb-3"></div>
            <div class="h-5 w-48 bg-surface-container-high rounded ml-auto mb-2"></div>
            <div class="h-3 w-32 bg-surface-container-high rounded ml-auto"></div>
        </div>

        <div class="hidden md:flex absolute left-1/2 w-3 h-3 bg-line rounded-full transform -translate-x-1/2 items-center justify-center"></div>

        <div class="w-full md:w-1/2 pl-12 md:pl-gutter mt-2 md:mt-0">
            <div class="md:hidden mb-3">
                <div class="h-3 w-24 bg-surface-container-high rounded mb-2"></div>
                <div class="h-5 w-44 bg-surface-container-high rounded mb-2"></div>
                <div class="h-3 w-28 bg-surface-container-high rounded"></div>
            </div>

            <div class="border border-line rounded-[14px] p-6 md:p-7">
                <div class="space-y-3 mb-5">
                    <div class="h-3.5 w-full bg-surface-container-high rounded"></div>
                    <div class="h-3.5 w-5/6 bg-surface-container-high rounded"></div>
                    <div class="h-3.5 w-4/6 bg-surface-container-high rounded"></div>
                </div>
                <div class="flex flex-wrap gap-2 pt-3 border-t border-line">
                    <div class="h-5 w-16 bg-surface-container-high rounded"></div>
                    <div class="h-5 w-20 bg-surface-container-high rounded"></div>
                    <div class="h-5 w-14 bg-surface-container-high rounded"></div>
                </div>
            </div>
        </div>
    @else
        <div class="w-full md:w-1/2 pl-12 md:pl-0 md:pr-gutter mt-2 md:mt-0 order-2 md:order-1">
            <div class="md:hidden mb-3">
                <div class="h-3 w-24 bg-surface-container-high rounded mb-2"></div>
                <div class="h-5 w-44 bg-surface-container-high rounded mb-2"></div>
                <div class="h-3 w-28 bg-surface-container-high rounded"></div>
            </div>

            <div class="border border-line rounded-[14px] p-6 md:p-7 md:flex md:flex-col md:items-end">
                <div class="space-y-3 mb-5 w-full flex flex-col md:items-end">
                    <div class="h-3.5 w-full bg-surface-container-high rounded"></div>
                    <div class="h-3.5 w-5/6 bg-surface-container-high rounded"></div>
                    <div class="h-3.5 w-4/6 bg-surface-container-high rounded"></div>
                </div>
                <div class="flex flex-wrap gap-2 pt-3 border-t border-line md:justify-end">
                    <div class="h-5 w-16 bg-surface-container-high rounded"></div>
                    <div class="h-5 w-20 bg-surface-container-high rounded"></div>
                    <div class="h-5 w-14 bg-surface-container-high rounded"></div>
                </div>
            </div>
        </div>

        <div class="hidden md:flex absolute left-1/2 w-3 h-3 bg-line rounded-full transform -translate-x-1/2 items-center justify-center order-1 md:order-2"></div>

        <div class="hidden md:block md:w-1/2 pl-gutter text-left order-3">
            <div class="h-3 w-24 bg-surface-container-high rounded mb-3"></div>
            <div class="h-5 w-48 bg-surface-container-high rounded mb-2"></div>
            <div class="h-3 w-32 bg-surface-container-high rounded"></div>
        </div>
    @endif
</div>
