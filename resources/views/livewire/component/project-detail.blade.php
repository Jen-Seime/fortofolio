@php
    $galleryImages = [];

    // 1. Cover Image
    if ($project->image?->url) {
        $coverUrl = asset(str_starts_with($project->image->url, 'uploads/') ? $project->image->url : 'uploads/' . $project->image->url);
        $galleryImages[] = [
            'url' => $coverUrl,
            'title' => $project->title . ' — Cover',
        ];
    }

    // 2. Screenshots / Gallery Thumbnails
    if ($project->thumbnails && $project->thumbnails->count() > 0) {
        foreach ($project->thumbnails as $index => $thumb) {
            $thumbUrl = asset(str_starts_with($thumb->url, 'uploads/') ? $thumb->url : 'uploads/' . $thumb->url);
            $galleryImages[] = [
                'url' => $thumbUrl,
                'title' => $project->title . ' — Screenshot ' . ($index + 1),
            ];
        }
    }

    $accent = '#8FB9A8';
@endphp

<!-- Project Detail Page -->
<main id="main" class="relative flex-grow pt-28 md:pt-36 pb-section-gap px-margin-mobile md:px-margin-desktop max-w-wrap mx-auto w-full"
    x-data="{
        activeThumb: 0,
        lightbox: false,
        lightboxIndex: 0,
        gallery: @js($galleryImages),
        progress: 0,
        openLightbox(index = 0) {
            if (!this.gallery || !this.gallery.length) return;
            this.lightboxIndex = Math.max(0, Math.min(index, this.gallery.length - 1));
            this.lightbox = true;
            document.documentElement.classList.add('lightbox-open', 'overflow-hidden');
            document.body.classList.add('lightbox-open', 'overflow-hidden');
            window.dispatchEvent(new CustomEvent('lightbox-state', { detail: { open: true } }));
        },
        closeLightbox() {
            this.lightbox = false;
            document.documentElement.classList.remove('lightbox-open', 'overflow-hidden');
            document.body.classList.remove('lightbox-open', 'overflow-hidden');
            window.dispatchEvent(new CustomEvent('lightbox-state', { detail: { open: false } }));
        },
        nextImage() {
            if (!this.gallery.length) return;
            this.lightboxIndex = (this.lightboxIndex + 1) % this.gallery.length;
        },
        prevImage() {
            if (!this.gallery.length) return;
            this.lightboxIndex = (this.lightboxIndex - 1 + this.gallery.length) % this.gallery.length;
        },
        updateProgress() {
            const total = document.documentElement.scrollHeight - window.innerHeight;
            this.progress = total > 0 ? (window.scrollY / total) * 100 : 0;
        }
    }"
    @scroll.window="updateProgress()"
    @keydown.escape.window="closeLightbox()"
    @keydown.arrow-right.window="if (lightbox) nextImage()"
    @keydown.arrow-left.window="if (lightbox) prevImage()"
    x-init="
        updateProgress();
        document.addEventListener('livewire:navigating', () => {
            document.documentElement.classList.remove('lightbox-open', 'overflow-hidden');
            document.body.classList.remove('lightbox-open', 'overflow-hidden');
            window.dispatchEvent(new CustomEvent('lightbox-state', { detail: { open: false } }));
        }, { once: true });
    ">

    <!-- Reading progress -->
    <div class="fixed-reading-progress fixed top-0 inset-x-0 h-[2px] bg-transparent z-[60] pointer-events-none"
         :class="{ '!hidden': lightbox }">
        <div class="h-full bg-blue transition-all duration-75" :style="'width: ' + progress + '%'"></div>
    </div>

    <!-- Back -->
    <div class="mb-10 reveal">
        <a wire:navigate href="{{ route('project') }}"
            class="inline-flex items-center gap-2 font-mono text-[12px] text-on-surface-variant hover:text-blue transition-colors duration-200">
            <span class="material-symbols-outlined text-[16px]">arrow_back</span>
            <span>Kembali ke semua proyek</span>
        </a>
    </div>

    <!-- Cover -->
    <section class="mb-14 md:mb-20 reveal" style="--delay: 0.05s">
        <div class="relative group {{ !empty($galleryImages) ? 'cursor-pointer' : '' }}"
            @if(!empty($galleryImages)) @click="openLightbox(0)" @endif>
            <span class="proj-slab" style="--proj: {{ $accent }}" aria-hidden="true"></span>

            <div class="browser">
                <div class="browser__bar" aria-hidden="true">
                    <span class="browser__dot"></span>
                    <span class="browser__dot"></span>
                    <span class="browser__dot"></span>
                    <span class="font-mono text-[10.5px] text-ink-faint ml-2 truncate">
                        {{ $project->demo_link ? parse_url($project->demo_link, PHP_URL_HOST) : 'localhost/' . \Illuminate\Support\Str::slug($project->title) }}
                    </span>
                </div>

                <div class="aspect-[21/9] md:aspect-[21/8] w-full overflow-hidden bg-surface-container relative">
                    @if(!empty($galleryImages[0]['url']))
                        <img src="{{ $galleryImages[0]['url'] }}"
                            alt="{{ $project->title }}"
                            class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.02]">
                    @else
                        <div class="w-full h-full flex flex-col items-center justify-center text-ink-faint gap-2">
                            <span class="material-symbols-outlined text-5xl">code_blocks</span>
                            <span class="font-mono text-[11px] uppercase tracking-[0.14em]">No preview available</span>
                        </div>
                    @endif

                    @if(!empty($galleryImages))
                        <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="bg-surface-container-lowest border border-line px-4 py-2.5 rounded-full flex items-center gap-2 font-mono text-[12px] text-on-surface">
                                <span class="material-symbols-outlined text-[16px]">fullscreen</span>
                                Buka gambar penuh
                            </span>
                        </div>
                    @endif

                    @if($project->is_featured)
                        <div class="absolute top-4 right-4 z-10">
                            <span class="inline-flex items-center gap-1 bg-ink text-paper font-mono text-[10.5px] uppercase tracking-[0.12em] px-3 py-1.5 rounded-full">
                                Featured
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Content grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">

        <!-- Main -->
        <div class="lg:col-span-8 space-y-12">

            <div class="reveal">
                <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint mb-4">
                    @if($project->category_role){{ $project->category_role->name }}@else Project @endif
                    @if($project->date) / {{ $project->date->format('Y') }} @endif
                </p>
                <h1 class="font-display text-step-3 font-semibold tracking-[-0.03em] leading-[1.04] text-on-surface">
                    {{ $project->title }}
                </h1>

                <div class="flex flex-wrap items-center gap-x-6 gap-y-2 mt-5 font-mono text-[12px] text-on-surface-variant">
                    @if($project->date)
                        <span>{{ $project->date->format('F j, Y') }}</span>
                    @endif
                    @if(count($galleryImages) > 1)
                        <button type="button" @click="openLightbox(0)" class="text-blue hover:text-blue-dark transition-colors duration-200 cursor-pointer">
                            Lihat {{ count($galleryImages) }} gambar
                        </button>
                    @endif
                </div>
            </div>

            @if(!empty($project->technology))
            <div class="reveal">
                <h2 class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint pb-3 mb-5 border-b border-line">Tech stack</h2>
                <div class="flex flex-wrap gap-1.5">
                    @foreach($project->technology as $tech)
                        <span class="font-mono text-[11.5px] text-on-surface-variant border border-line px-2.5 py-1 rounded-[6px]">{{ $tech }}</span>
                    @endforeach
                </div>
            </div>
            @endif

            <div class="reveal">
                <h2 class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint pb-3 mb-5 border-b border-line">Tentang proyek ini</h2>
                <div class="font-display text-step-0 text-on-surface-variant leading-[1.6] whitespace-pre-line measure">
                    {{ $project->description }}
                </div>
            </div>

            @if($project->thumbnails && $project->thumbnails->count() > 0)
            <div class="reveal">
                <div class="flex items-baseline justify-between gap-4 pb-3 mb-5 border-b border-line">
                    <h2 class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint">Screenshot &amp; galeri</h2>
                    <button type="button"
                        @click="openLightbox({{ $project->image ? 'activeThumb + 1' : 'activeThumb' }})"
                        class="font-mono text-[12px] text-blue hover:text-blue-dark transition-colors duration-200 cursor-pointer">
                        Buka layar penuh
                    </button>
                </div>

                <div class="border border-line rounded-[14px] overflow-hidden relative group cursor-pointer"
                     @click="openLightbox({{ $project->image ? 'activeThumb + 1' : 'activeThumb' }})">
                    <div class="aspect-video w-full overflow-hidden relative bg-surface-container">
                        @foreach($project->thumbnails as $index => $thumb)
                        @php
                            $thumbUrl = asset(str_starts_with($thumb->url, 'uploads/') ? $thumb->url : 'uploads/' . $thumb->url);
                        @endphp
                        <img src="{{ $thumbUrl }}"
                            alt="{{ $project->title }} - Screenshot {{ $index + 1 }}"
                            class="absolute inset-0 w-full h-full object-cover transition-all duration-500"
                            :class="activeThumb === {{ $index }} ? 'opacity-100 scale-100' : 'opacity-0 scale-[1.03]'"
                        >
                        @endforeach
                    </div>
                </div>

                <div class="flex gap-3 overflow-x-auto mt-4 pb-2 scrollbar-hide">
                    @foreach($project->thumbnails as $index => $thumb)
                    @php
                        $thumbUrl = asset(str_starts_with($thumb->url, 'uploads/') ? $thumb->url : 'uploads/' . $thumb->url);
                    @endphp
                    <button @click="activeThumb = {{ $index }}"
                        aria-label="Screenshot {{ $index + 1 }}"
                        class="shrink-0 w-24 h-16 md:w-28 md:h-[72px] rounded-[10px] overflow-hidden border transition-all duration-300 cursor-pointer"
                        :class="activeThumb === {{ $index }} ? 'border-blue opacity-100' : 'border-line opacity-60 hover:opacity-100'">
                        <img src="{{ $thumbUrl }}" alt="" class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <aside class="lg:col-span-4 reveal" style="--delay: 0.1s">
            <div class="border border-line rounded-[14px] p-6 lg:sticky lg:top-28">
                <h2 class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint pb-4 mb-5 border-b border-line">Aksi &amp; tautan</h2>

                <div class="space-y-3">
                    @if($project->demo_link)
                    <a href="{{ $project->demo_link }}" target="_blank" rel="noopener noreferrer" class="btn btn--primary w-full">
                        Live demo
                        <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                    </a>
                    @endif

                    @if($project->github_link)
                    <a href="{{ $project->github_link }}" target="_blank" rel="noopener noreferrer" class="btn btn--ghost w-full">
                        <i class="fa-brands fa-github text-[15px]"></i>
                        Source code
                    </a>
                    @endif

                    @if(!$project->demo_link && !$project->github_link)
                    <p class="font-mono text-[12px] text-ink-faint py-4 text-center">Tautan tidak dipublikasikan.</p>
                    @endif
                </div>

                <dl class="mt-6 pt-5 border-t border-line space-y-4">
                    @if($project->date)
                    <div class="flex items-baseline justify-between gap-4">
                        <dt class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint">Rilis</dt>
                        <dd class="font-display text-step-0 text-on-surface">{{ $project->date->format('F j, Y') }}</dd>
                    </div>
                    @endif

                    @if($project->category_role)
                    <div class="flex items-baseline justify-between gap-4">
                        <dt class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint">Kategori</dt>
                        <dd class="font-display text-step-0 text-on-surface">{{ $project->category_role->name }}</dd>
                    </div>
                    @endif

                    @if(!empty($project->technology))
                    <div class="flex items-baseline justify-between gap-4">
                        <dt class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint">Teknologi</dt>
                        <dd class="font-display text-step-0 text-on-surface">{{ count($project->technology) }} stack</dd>
                    </div>
                    @endif
                </dl>
            </div>
        </aside>
    </div>

    <!-- Related -->
    @if($relatedProjects->count() > 0)
    <section class="mt-24 md:mt-32 scroll-reveal">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-end pb-5 mb-10 border-b border-line">
            <div class="scroll-reveal-item">
                <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint mb-3">Explore more</p>
                <h2 class="font-display text-step-3 font-semibold tracking-[-0.03em] leading-[1.04] text-on-surface">
                    Proyek <span class="text-blue">terkait</span>
                </h2>
            </div>
            <a wire:navigate href="{{ route('project') }}"
                class="inline-flex items-center gap-1.5 font-mono text-[12px] text-blue hover:text-blue-dark transition-colors duration-200 scroll-reveal-item md:justify-self-end">
                <span>Semua proyek</span>
                <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-10">
            @foreach($relatedProjects as $related)
                <x-CardItem.CardProject wire:key="rel-{{ $related->id }}" :project="$related" />
            @endforeach
        </div>
    </section>
    @endif

    <!-- Lightbox -->
    <template x-teleport="body">
        <div x-show="lightbox"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[999999] flex flex-col justify-between bg-ink/97 p-4 md:p-6 select-none"
            style="display: none;"
            x-cloak>

            <div class="flex items-center justify-between w-full max-w-7xl mx-auto z-20 py-2">
                <div class="flex items-center gap-3 text-paper">
                    <span class="font-mono text-[12px] border border-paper/25 px-3 py-1 rounded-full">
                        <span x-text="lightboxIndex + 1"></span> / <span x-text="gallery.length"></span>
                    </span>
                    <span class="font-mono text-[12px] text-paper/70 truncate max-w-xs md:max-w-md"
                          x-text="gallery[lightboxIndex]?.title"></span>
                </div>

                <div class="flex items-center gap-2">
                    <a :href="gallery[lightboxIndex]?.url" target="_blank" rel="noopener noreferrer"
                       title="Buka gambar asli di tab baru" aria-label="Buka gambar asli di tab baru"
                       class="w-11 h-11 grid place-items-center rounded-full border border-paper/25 text-paper hover:border-paper transition-colors duration-200 cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">open_in_new</span>
                    </a>

                    <button @click="closeLightbox()"
                        type="button"
                        aria-label="Tutup layar penuh"
                        title="Tutup (Esc)"
                        class="w-11 h-11 grid place-items-center rounded-full border border-paper/25 text-paper hover:border-paper transition-colors duration-200 cursor-pointer">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>
            </div>

            <div class="relative flex-1 flex items-center justify-center my-2 max-w-7xl mx-auto w-full overflow-hidden"
                 @click.self="closeLightbox()">

                <button x-show="gallery.length > 1"
                    @click="prevImage()"
                    type="button"
                    aria-label="Gambar sebelumnya"
                    title="Sebelumnya (Panah kiri)"
                    class="absolute left-2 md:left-4 z-20 w-12 h-12 grid place-items-center rounded-full border border-paper/25 text-paper hover:border-paper transition-colors duration-200 cursor-pointer">
                    <span class="material-symbols-outlined text-[24px]">chevron_left</span>
                </button>

                <div class="relative max-h-[70vh] md:max-h-[78vh] max-w-[92vw] flex items-center justify-center">
                    <img :src="gallery[lightboxIndex]?.url"
                         :alt="gallery[lightboxIndex]?.title"
                         class="max-h-[70vh] md:max-h-[78vh] max-w-[92vw] w-auto h-auto object-contain rounded-[14px]"
                         @click.stop />
                </div>

                <button x-show="gallery.length > 1"
                    @click="nextImage()"
                    type="button"
                    aria-label="Gambar berikutnya"
                    title="Berikutnya (Panah kanan)"
                    class="absolute right-2 md:right-4 z-20 w-12 h-12 grid place-items-center rounded-full border border-paper/25 text-paper hover:border-paper transition-colors duration-200 cursor-pointer">
                    <span class="material-symbols-outlined text-[24px]">chevron_right</span>
                </button>
            </div>

            <div class="w-full max-w-3xl mx-auto z-20 pt-2 pb-1" x-show="gallery.length > 1">
                <div class="flex items-center justify-center gap-2 overflow-x-auto py-1 scrollbar-hide">
                    <template x-for="(img, idx) in gallery" :key="idx">
                        <button @click="lightboxIndex = idx"
                            type="button"
                            :aria-label="'Gambar ' + (idx + 1)"
                            class="shrink-0 w-16 h-11 md:w-20 md:h-13 rounded-[10px] overflow-hidden border transition-all duration-200 cursor-pointer"
                            :class="lightboxIndex === idx ? 'border-blue opacity-100' : 'border-paper/20 opacity-40 hover:opacity-80'">
                            <img :src="img.url" :alt="img.title" class="w-full h-full object-cover">
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </template>

</main>
