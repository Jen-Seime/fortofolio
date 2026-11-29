@php
    $links = [
        ['route' => 'home', 'label' => 'Home'],
        ['route' => 'about', 'label' => 'About'],
        ['route' => 'skill', 'label' => 'Skills'],
        ['route' => 'project', 'label' => 'Projects'],
        ['route' => 'certification', 'label' => 'Certification'],
        ['route' => 'contact', 'label' => 'Contact'],
    ];

    $isActive = fn ($route) => Route::is($route) || Route::is($route . '.*');
@endphp

<!-- Header / Navigation -->
<header x-data="{ menuOpen: false, scrolled: window.scrollY > 24, lightboxOpen: false }"
        @scroll.window="scrolled = window.scrollY > 24"
        @lightbox-state.window="lightboxOpen = $event.detail.open; if (lightboxOpen) menuOpen = false;"
        @keydown.escape.window="menuOpen = false"
        x-show="!lightboxOpen"
        x-effect="document.body.classList.toggle('overflow-hidden', menuOpen)"
        class="fixed top-0 inset-x-0 z-50">

    <div class="nav-shell" :class="scrolled ? 'is-stuck' : ''">
        <div class="max-w-wrap mx-auto px-margin-mobile md:px-margin-desktop">
            <div class="flex items-center justify-between h-16 md:h-[68px] gap-6">

                <!-- Logo -->
                <a wire:navigate href="{{ route('home') }}"
                   class="flex items-baseline gap-1.5 shrink-0 group" aria-label="Beranda">
                    <span class="font-display text-[17px] font-semibold tracking-[-0.03em] text-on-surface">Jen</span>
                    <span class="font-display text-[17px] font-semibold tracking-[-0.03em] text-blue">Seime</span>
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-7" aria-label="Navigasi utama">
                    @foreach($links as $link)
                        <a href="{{ route($link['route']) }}" wire:navigate
                           @if($isActive($link['route'])) aria-current="page" @endif
                           class="nav-link">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </nav>

                <!-- Right actions -->
                <div class="flex items-center gap-2 shrink-0">
                    <x-layouts.theme-toggle />

                    <a href="{{ route('contact') }}" wire:navigate class="btn btn--primary hidden md:inline-flex">
                        Hire Me
                        <span class="material-symbols-outlined text-[16px]">north_east</span>
                    </a>

                    <!-- Mobile toggle -->
                    <button type="button"
                            @click="menuOpen = !menuOpen"
                            class="md:hidden w-11 h-11 grid place-items-center rounded-full border border-line text-on-surface"
                            :aria-expanded="menuOpen.toString()"
                            aria-controls="mobile-menu"
                            :aria-label="menuOpen ? 'Tutup menu' : 'Buka menu'">
                        <span class="material-symbols-outlined text-[20px]" x-text="menuOpen ? 'close' : 'menu'">menu</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile menu: full-screen ink panel -->
    <div id="mobile-menu"
         x-show="menuOpen"
         x-cloak
         :aria-hidden="(!menuOpen).toString()"
         class="menu-panel fixed inset-0 z-[70] md:hidden bg-ink text-paper flex flex-col"
         :class="menuOpen ? 'is-open' : ''">

        <div class="flex items-center justify-between h-16 md:h-[68px] px-margin-mobile border-b border-paper/15">
            <span class="font-display text-[17px] font-semibold tracking-[-0.03em] text-paper">Jen Seime</span>
            <button type="button" @click="menuOpen = false" aria-label="Tutup menu"
                    class="w-11 h-11 grid place-items-center rounded-full border border-paper/25 text-paper">
                <span class="material-symbols-outlined text-[20px]">close</span>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-margin-mobile py-10" aria-label="Navigasi mobile">
            <ul class="space-y-1">
                @foreach($links as $link)
                    <li>
                        <a href="{{ route($link['route']) }}" wire:navigate
                           @click="menuOpen = false"
                           @if($isActive($link['route'])) aria-current="page" @endif
                           class="flex items-baseline justify-between gap-4 py-3 font-display text-step-3 font-semibold tracking-[-0.03em] leading-[1.04] text-paper/70 hover:text-paper transition-colors duration-200">
                            <span>{{ $link['label'] }}</span>
                            <span class="font-mono text-[12px] text-paper/40">0{{ $loop->iteration }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="px-margin-mobile pb-10 pt-4 border-t border-paper/15">
            <a href="{{ route('contact') }}" wire:navigate @click="menuOpen = false"
               class="btn w-full bg-paper text-ink border border-paper hover:bg-blue hover:border-blue hover:text-white">
                Hire Me
                <span class="material-symbols-outlined text-[16px]">north_east</span>
            </a>
        </div>
    </div>
</header>
