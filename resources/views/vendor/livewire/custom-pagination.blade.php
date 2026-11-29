@php
if (! isset($scrollTo)) {
    $scrollTo = 'body';
}

$scrollIntoViewJsSnippet = ($scrollTo !== false)
    ? <<<JS
       (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView({behavior: 'smooth', block: 'start'})
    JS
    : '';
@endphp

@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="flex items-center gap-1 font-mono text-[12px]">

        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span class="w-11 h-11 grid place-items-center text-ink-faint cursor-not-allowed" aria-disabled="true">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            </span>
        @else
            <button
                type="button"
                wire:click="previousPage('{{ $paginator->getPageName() }}')"
                x-on:click="{{ $scrollIntoViewJsSnippet }}"
                wire:loading.attr="disabled"
                class="w-11 h-11 grid place-items-center text-on-surface-variant hover:text-blue transition-colors duration-200 cursor-pointer"
                aria-label="Halaman sebelumnya"
            >
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            </button>
        @endif

        {{-- Pages --}}
        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="w-11 h-11 grid place-items-center text-ink-faint">
                    {{ $element }}
                </span>
            @endif

            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span
                            class="w-11 h-11 grid place-items-center text-blue border-b border-blue"
                            aria-current="page"
                        >
                            {{ $page }}
                        </span>
                    @else
                        <button
                            type="button"
                            wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')"
                            x-on:click="{{ $scrollIntoViewJsSnippet }}"
                            wire:loading.attr="disabled"
                            class="w-11 h-11 grid place-items-center text-on-surface-variant hover:text-blue transition-colors duration-200 cursor-pointer"
                        >
                            {{ $page }}
                        </button>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <button
                type="button"
                wire:click="nextPage('{{ $paginator->getPageName() }}')"
                x-on:click="{{ $scrollIntoViewJsSnippet }}"
                wire:loading.attr="disabled"
                class="w-11 h-11 grid place-items-center text-on-surface-variant hover:text-blue transition-colors duration-200 cursor-pointer"
                aria-label="Halaman berikutnya"
            >
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </button>
        @else
            <span class="w-11 h-11 grid place-items-center text-ink-faint cursor-not-allowed" aria-disabled="true">
                <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
            </span>
        @endif

    </nav>
@endif
