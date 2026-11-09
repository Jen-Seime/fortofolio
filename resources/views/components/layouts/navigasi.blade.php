@php
    $desktopLinks = [
        ['route' => 'home', 'label' => 'Home'],
        ['route' => 'about', 'label' => 'About'],
        ['route' => 'skill', 'label' => 'Skills'],
        ['route' => 'project', 'label' => 'Projects'],
        ['route' => 'certification', 'label' => 'Certification'],
        ['route' => 'contact', 'label' => 'Contact'],
    ];

    $mobileLinks = [
        ['route' => 'home', 'icon' => 'home', 'label' => 'Home', 'desc' => 'Halaman utama'],
        ['route' => 'about', 'icon' => 'person', 'label' => 'About', 'desc' => 'Tentang saya'],
        ['route' => 'skill', 'icon' => 'code', 'label' => 'Skills', 'desc' => 'Kemampuan teknis'],
    ];

    $moreLinks = [
        ['route' => 'project', 'icon' => 'work', 'label' => 'Projects', 'desc' => 'Karya & proyek'],
        ['route' => 'certification', 'icon' => 'license', 'label' => 'Certification', 'desc' => 'Sertifikasi yang telah diperoleh'],
        ['route' => 'contact', 'icon' => 'mail', 'label' => 'Contact', 'desc' => 'Hubungi saya'],
    ];

    $isActive = fn ($route) => Route::is($route) || Route::is($route . '.*');
@endphp

<!-- Header / Navigation -->
<header x-data="{ mobileMenuOpen: false, scrolled: window.scrollY > 8, lightboxOpen: false }"
        @scroll.window="scrolled = window.scrollY > 8"
        @lightbox-state.window="lightboxOpen = $event.detail.open; if (lightboxOpen) mobileMenuOpen = false;"
        @keydown.escape.window="mobileMenuOpen = false"
        x-show="!lightboxOpen"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed top-0 inset-x-0 z-50 transition-all duration-300"
        :class="[
            scrolled ? 'py-2' : 'py-3 md:py-4',
            lightboxOpen ? 'hidden !opacity-0 !pointer-events-none' : ''
        ]">

    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop">
        <div class="flex justify-between items-center h-14 pl-4 pr-2 rounded-2xl border transition-all duration-300"
             :class="scrolled
                ? 'glass-panel glass-strong border-outline-variant/30'
                : 'bg-transparent border-transparent'">

            <!-- Logo -->
            <a wire:navigate href="{{ route('home') }}" class="flex items-center gap-2.5 group" aria-label="Beranda">
                <span class="w-8 h-8 rounded-xl bg-primary text-on-primary grid place-items-center font-headline-lg font-bold text-[15px] shadow-md shadow-primary/25 transition-transform duration-300 group-hover:rotate-[-6deg] group-hover:scale-105">
                    J
                </span>
                <span class="font-headline-lg text-[19px] font-bold text-on-surface tracking-tight">
                    Jen<span class="text-primary">Seime</span>
                </span>
            </a>

            <!-- Desktop Nav -->
            <nav class="hidden lg:flex items-center gap-0.5 p-1 rounded-full bg-surface-container/60 border border-outline-variant/20">
                @foreach($desktopLinks as $link)
                    <a href="{{ route($link['route']) }}" wire:navigate
                       @if($isActive($link['route'])) aria-current="page" @endif
                       class="relative px-4 py-1.5 rounded-full text-[13.5px] font-medium transition-all duration-300
                              {{ $isActive($link['route'])
                                  ? 'text-on-primary bg-primary shadow-sm shadow-primary/30'
                                  : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-high' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <!-- Right Actions -->
            <div class="flex items-center gap-1.5">
                <x-layouts.theme-toggle />

                <!-- Desktop CTA -->
                <a href="{{ route('contact') }}" wire:navigate
                   class="hidden lg:flex items-center gap-2 bg-on-surface text-surface font-medium text-[13px] pl-5 pr-4 py-2.5 rounded-xl hover:bg-primary hover:text-on-primary hover:shadow-lg hover:shadow-primary/25 active:scale-[0.97] transition-all duration-300 group">
                    <span>Hire Me</span>
                    <span class="material-symbols-outlined text-[17px] transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5">north_east</span>
                </a>

                <!-- Mobile Menu Toggle -->
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        class="lg:hidden relative w-10 h-10 flex items-center justify-center rounded-xl hover:bg-surface-container-high active:scale-90 transition-all duration-200"
                        :aria-expanded="mobileMenuOpen.toString()"
                        aria-label="Buka menu">
                    <div class="w-5 h-4 flex flex-col justify-between">
                        <span class="block h-[2px] w-full bg-on-surface rounded-full transition-all duration-300 origin-center"
                              :class="mobileMenuOpen ? 'rotate-45 translate-y-[7px]' : ''"></span>
                        <span class="block h-[2px] w-full bg-on-surface rounded-full transition-all duration-300"
                              :class="mobileMenuOpen ? 'opacity-0 scale-x-0' : ''"></span>
                        <span class="block h-[2px] w-full bg-on-surface rounded-full transition-all duration-300 origin-center"
                              :class="mobileMenuOpen ? '-rotate-45 -translate-y-[7px]' : ''"></span>
                    </div>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu Overlay -->
    <div x-show="mobileMenuOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileMenuOpen = false"
         class="fixed inset-0 bg-black/40 backdrop-blur-sm z-[60] lg:hidden"
         x-cloak>
    </div>

    <!-- Mobile Menu Drawer -->
    <div x-show="mobileMenuOpen"
         x-transition:enter="transition ease-[cubic-bezier(0.16,1,0.3,1)] duration-500 transform"
         x-transition:enter-start="translate-x-full"
         x-transition:enter-end="translate-x-0"
         x-transition:leave="transition ease-in duration-300 transform"
         x-transition:leave-start="translate-x-0"
         x-transition:leave-end="translate-x-full"
         class="fixed right-0 top-0 h-full w-[82%] max-w-[330px] bg-surface/95 backdrop-blur-2xl border-l border-outline-variant/20 shadow-[-8px_0_30px_rgba(0,0,0,0.15)] z-[70] lg:hidden flex flex-col"
         x-cloak>

        <!-- Drawer Header -->
        <div class="flex items-center justify-between px-6 py-5 border-b border-outline-variant/20">
            <span class="font-headline-lg text-[17px] font-bold text-on-surface">
                Jen<span class="text-primary">Seime</span>
            </span>
            <div class="flex items-center gap-1.5">
                <x-layouts.theme-toggle />
                <button @click="mobileMenuOpen = false" aria-label="Tutup menu"
                        class="w-10 h-10 flex items-center justify-center rounded-xl bg-surface-container hover:bg-surface-container-high transition-colors duration-200">
                    <span class="material-symbols-outlined text-[20px] text-on-surface-variant">close</span>
                </button>
            </div>
        </div>

        <!-- Drawer Navigation -->
        <nav class="flex-1 overflow-y-auto px-4 py-6">
            @foreach ([['title' => 'Menu', 'links' => $mobileLinks, 'offset' => 1], ['title' => 'More', 'links' => $moreLinks, 'offset' => 4]] as $group)
                @if (! $loop->first)
                    <div class="my-5 mx-3 h-px bg-outline-variant/20"></div>
                @endif

                <p class="text-[11px] font-label-mono font-semibold uppercase tracking-[0.15em] text-on-surface-variant/60 px-3 mb-3">{{ $group['title'] }}</p>

                <div class="space-y-1">
                    @foreach($group['links'] as $index => $link)
                        @php $active = $isActive($link['route']); @endphp
                        <a href="{{ route($link['route']) }}" wire:navigate
                           @click="mobileMenuOpen = false"
                           @if($active) aria-current="page" @endif
                           class="group flex items-center gap-3.5 px-3 py-3 rounded-2xl transition-all duration-300
                                  {{ $active ? 'bg-primary/10 text-primary' : 'text-on-surface hover:bg-surface-container-high' }}"
                           style="animation: slideInRight 0.4s ease-out {{ ($index + $group['offset']) * 0.06 }}s both;">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center transition-all duration-300
                                        {{ $active ? 'bg-primary text-on-primary shadow-md shadow-primary/25' : 'bg-surface-container text-on-surface-variant group-hover:bg-primary/10 group-hover:text-primary' }}">
                                <span class="material-symbols-outlined text-[20px]">{{ $link['icon'] }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[14px] font-semibold leading-tight">{{ $link['label'] }}</p>
                                <p class="text-[11px] text-on-surface-variant/70 leading-tight mt-0.5 truncate">{{ $link['desc'] }}</p>
                            </div>
                            @if($active)
                                <div class="w-1.5 h-1.5 rounded-full bg-primary"></div>
                            @else
                                <span class="material-symbols-outlined text-[16px] text-on-surface-variant/30 group-hover:text-on-surface-variant/60 transition-all duration-300 group-hover:translate-x-0.5">chevron_right</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>

        <!-- Drawer Footer -->
        <div class="px-4 pb-6 pt-2">
            <a wire:navigate href="{{ route('contact') }}" @click="mobileMenuOpen = false"
               class="flex items-center justify-center gap-2 w-full bg-primary text-on-primary font-semibold text-[14px] px-6 py-3.5 rounded-2xl shadow-lg shadow-primary/20 hover:shadow-xl hover:shadow-primary/30 active:scale-[0.97] transition-all duration-300">
                <span>Hire Me</span>
                <span class="material-symbols-outlined text-[18px]">send</span>
            </a>
        </div>
    </div>
</header>
