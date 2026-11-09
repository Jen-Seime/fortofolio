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
@endphp

<!-- Project Detail Page -->
<main class="relative pt-24 md:pt-28 pb-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto w-full"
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

    <!-- Reading Progress Bar -->
    <div class="fixed-reading-progress fixed top-0 inset-x-0 h-1 bg-transparent z-[60] pointer-events-none"
         :class="{ '!hidden': lightbox }">
        <div class="h-full bg-gradient-to-r from-primary via-primary-container to-secondary transition-all duration-75"
             :style="'width: ' + progress + '%'"></div>
    </div>

    <!-- ============================================ -->
    <!-- BACK NAVIGATION                              -->
    <!-- ============================================ -->
    <div class="mb-8 skill-fade-in" style="--delay: 0.05s">
        <a wire:navigate href="{{ route('project') }}"
            class="group inline-flex items-center gap-2 text-on-surface-variant hover:text-primary transition-colors font-body-sm text-[14px]">
            <span class="w-8 h-8 rounded-xl bg-surface-container/70 group-hover:bg-primary/10 border border-outline-variant/20 group-hover:border-primary/30 flex items-center justify-center transition-all duration-300 group-hover:-translate-x-1">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            </span>
            <span>Kembali ke Semua Proyek</span>
        </a>
    </div>

    <!-- ============================================ -->
    <!-- HERO / COVER SECTION                         -->
    <!-- ============================================ -->
    <section class="mb-12 md:mb-16 skill-fade-in" style="--delay: 0.15s">

        <!-- Cover Image Container -->
        <div class="relative rounded-3xl overflow-hidden group border border-outline-variant/20 shadow-sm {{ !empty($galleryImages) ? 'cursor-pointer' : '' }}"
            @if(!empty($galleryImages)) @click="openLightbox(0)" @endif>
            <div class="aspect-[21/9] md:aspect-[21/8] w-full overflow-hidden bg-surface-container-high relative">
                @if(!empty($galleryImages[0]['url']))
                <img src="{{ $galleryImages[0]['url'] }}"
                    alt="{{ $project->title }}"
                    class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                @else
                <div class="w-full h-full bg-gradient-to-br from-surface-container-high to-surface-container flex flex-col items-center justify-center text-on-surface-variant/40 gap-2">
                    <span class="material-symbols-outlined text-7xl opacity-40">code_blocks</span>
                    <span class="font-label-mono text-[12px] uppercase tracking-wider">No Preview Available</span>
                </div>
                @endif
            </div>

            <!-- Gradient overlay -->
            <div class="absolute inset-0 bg-gradient-to-t from-surface/85 via-surface/20 to-transparent"></div>

            <!-- View fullscreen hint -->
            @if(!empty($galleryImages))
            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                <div class="glass-card bg-surface/90 dark:bg-surface-container-high/90 px-4 py-2.5 rounded-2xl flex items-center gap-2 text-on-surface text-[13px] font-semibold border border-outline-variant/40 shadow-xl backdrop-blur-md">
                    <span class="material-symbols-outlined text-[18px] text-primary">fullscreen</span>
                    Buka Gambar Penuh (Layar Penuh)
                </div>
            </div>
            @endif

            <!-- Category badge -->
            @if($project->category_role)
            <div class="absolute top-4 left-4 z-10">
                <span class="inline-flex items-center gap-1.5 bg-surface/90 dark:bg-surface-container-high/90 text-on-surface text-[11px] font-bold uppercase tracking-wider px-3 py-1.5 rounded-xl shadow-md backdrop-blur-md border border-outline-variant/30 font-label-mono">
                    <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                    {{ $project->category_role->name }}
                </span>
            </div>
            @endif

            <!-- Featured badge -->
            @if($project->is_featured)
            <div class="absolute top-4 right-4 z-10">
                <span class="inline-flex items-center gap-1 bg-amber-500/95 text-white text-[11px] font-bold uppercase tracking-wider px-3 py-1.5 rounded-xl shadow-md backdrop-blur-md font-label-mono">
                    <span class="material-symbols-outlined text-[14px] icon-fill">star</span>
                    Featured
                </span>
            </div>
            @endif
        </div>
    </section>

    <!-- ============================================ -->
    <!-- MAIN CONTENT GRID                            -->
    <!-- ============================================ -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12">

        <!-- ======================================== -->
        <!-- LEFT COLUMN — Main Info                  -->
        <!-- ======================================== -->
        <div class="lg:col-span-8 space-y-10">

            <!-- Title & Meta -->
            <div class="skill-fade-in" style="--delay: 0.25s">
                <h1 class="font-headline-xl text-[clamp(28px,5vw,44px)] leading-[1.15] text-on-surface font-bold tracking-tight mb-4">
                    {{ $project->title }}
                </h1>

                <!-- Meta row -->
                <div class="flex flex-wrap items-center gap-4 text-[13.5px] text-on-surface-variant font-medium">
                    @if($project->date)
                    <span class="inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-primary text-[17px]">calendar_today</span>
                        {{ $project->date->format('F j, Y') }}
                    </span>
                    @endif

                    @if($project->category_role)
                    <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                    <span class="inline-flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-primary text-[17px]">folder</span>
                        {{ $project->category_role->name }}
                    </span>
                    @endif

                    @if(count($galleryImages) > 1)
                    <span class="w-1 h-1 rounded-full bg-outline-variant"></span>
                    <button type="button" @click="openLightbox(0)" class="inline-flex items-center gap-1.5 text-primary hover:underline font-label-mono text-[12px] cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">photo_library</span>
                        Lihat {{ count($galleryImages) }} Foto
                    </button>
                    @endif
                </div>
            </div>

            <!-- Tech Stack Tags -->
            @if(!empty($project->technology))
            <div class="skill-fade-in" style="--delay: 0.35s">
                <h2 class="font-headline-lg text-[17px] text-on-surface font-semibold mb-3 flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-primary/10 text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[17px]">code</span>
                    </span>
                    Tech Stack &amp; Tools
                </h2>
                <div class="flex flex-wrap gap-2">
                    @foreach($project->technology as $tech)
                    <span class="inline-flex items-center gap-1.5 text-[12px] font-semibold font-label-mono uppercase tracking-wider text-primary bg-primary/8 border border-primary/15 px-3 py-1.5 rounded-xl">
                        {{ $tech }}
                    </span>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Description -->
            <div class="skill-fade-in" style="--delay: 0.45s">
                <h2 class="font-headline-lg text-[17px] text-on-surface font-semibold mb-3 flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-secondary/10 text-secondary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[17px]">description</span>
                    </span>
                    Tentang Proyek Ini
                </h2>
                <div class="glass-card rounded-3xl p-6 md:p-8 border border-outline-variant/20 shadow-sm">
                    <div class="font-body-md text-[15px] text-on-surface-variant leading-[1.85] whitespace-pre-line">
                        {{ $project->description }}
                    </div>
                </div>
            </div>

            <!-- Thumbnail Gallery -->
            @if($project->thumbnails && $project->thumbnails->count() > 0)
            <div class="skill-fade-in" style="--delay: 0.55s">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-headline-lg text-[17px] text-on-surface font-semibold flex items-center gap-2">
                        <span class="w-7 h-7 rounded-lg bg-tertiary/10 text-tertiary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[17px]">photo_library</span>
                        </span>
                        Screenshot &amp; Galeri
                        <span class="ml-1 text-[12px] font-label-mono text-on-surface-variant bg-surface-container px-2 py-0.5 rounded-md">{{ $project->thumbnails->count() }}</span>
                    </h2>

                    <button type="button"
                        @click="openLightbox({{ $project->image ? 'activeThumb + 1' : 'activeThumb' }})"
                        class="inline-flex items-center gap-1.5 font-label-mono text-[12px] text-primary hover:text-primary-container font-semibold transition-colors cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">fullscreen</span>
                        <span>Buka Layar Penuh</span>
                    </button>
                </div>

                <!-- Active Preview Box (Clickable to open fullscreen!) -->
                <div class="rounded-3xl overflow-hidden mb-4 bg-surface-container-high border border-outline-variant/20 relative group cursor-pointer shadow-sm"
                     @click="openLightbox({{ $project->image ? 'activeThumb + 1' : 'activeThumb' }})"
                     title="Klik untuk membuka layar penuh">
                    <div class="aspect-video w-full overflow-hidden relative">
                        @foreach($project->thumbnails as $index => $thumb)
                        @php
                            $thumbUrl = asset(str_starts_with($thumb->url, 'uploads/') ? $thumb->url : 'uploads/' . $thumb->url);
                        @endphp
                        <img src="{{ $thumbUrl }}"
                            alt="{{ $project->title }} - Screenshot {{ $index + 1 }}"
                            class="absolute inset-0 w-full h-full object-cover transition-all duration-500"
                            :class="activeThumb === {{ $index }} ? 'opacity-100 scale-100' : 'opacity-0 scale-105'"
                        >
                        @endforeach
                    </div>

                    <!-- Overlay hint on hover -->
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                        <span class="glass-card bg-surface/90 dark:bg-surface-container-high/90 px-4 py-2 rounded-2xl text-on-surface text-[13px] font-semibold flex items-center gap-2 border border-outline-variant/40 shadow-xl backdrop-blur-md">
                            <span class="material-symbols-outlined text-[18px] text-primary">fullscreen</span>
                            Klik untuk Layar Penuh
                        </span>
                    </div>
                </div>

                <!-- Thumbnail Strip -->
                <div class="flex gap-3 overflow-x-auto pb-2 scrollbar-hide">
                    @foreach($project->thumbnails as $index => $thumb)
                    @php
                        $thumbUrl = asset(str_starts_with($thumb->url, 'uploads/') ? $thumb->url : 'uploads/' . $thumb->url);
                    @endphp
                    <button @click="activeThumb = {{ $index }}"
                        class="shrink-0 w-24 h-16 md:w-28 md:h-[72px] rounded-xl overflow-hidden border-2 transition-all duration-300 cursor-pointer relative group/item"
                        :class="activeThumb === {{ $index }} ? 'border-primary shadow-md shadow-primary/25 opacity-100' : 'border-transparent opacity-60 hover:opacity-100'">
                        <img src="{{ $thumbUrl }}"
                            alt="Thumbnail {{ $index + 1 }}"
                            class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- ======================================== -->
        <!-- RIGHT COLUMN — Sidebar                   -->
        <!-- ======================================== -->
        <aside class="lg:col-span-4 space-y-6">

            <!-- Action Links Card -->
            <div class="glass-card rounded-3xl p-6 border border-outline-variant/20 shadow-sm skill-fade-in sticky top-28"
                style="--delay: 0.3s">
                <h3 class="font-headline-lg text-[16px] text-on-surface font-semibold mb-5 flex items-center gap-2">
                    <span class="material-symbols-outlined text-[19px] text-primary">link</span>
                    Aksi &amp; Tautan Proyek
                </h3>

                <div class="space-y-3">
                    @if($project->demo_link)
                    <a href="{{ $project->demo_link }}" target="_blank" rel="noopener noreferrer"
                        class="group w-full flex items-center gap-3 bg-primary text-on-primary font-semibold text-[14px] px-5 py-3.5 rounded-xl shadow-lg shadow-primary/20 hover:shadow-xl hover:shadow-primary/30 active:scale-[0.98] transition-all duration-300 overflow-hidden relative">
                        <span class="material-symbols-outlined text-[20px] relative z-10">open_in_new</span>
                        <span class="relative z-10">Live Demo</span>
                        <span class="material-symbols-outlined text-[18px] ml-auto relative z-10 group-hover:translate-x-1 transition-transform duration-300">arrow_forward</span>
                        <div class="absolute inset-0 bg-gradient-to-r from-primary to-primary-container opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </a>
                    @endif

                    @if($project->github_link)
                    <a href="{{ $project->github_link }}" target="_blank" rel="noopener noreferrer"
                        class="group w-full flex items-center gap-3 glass-card border border-outline-variant/30 text-on-surface font-semibold text-[14px] px-5 py-3.5 rounded-xl hover:border-primary/40 hover:bg-primary/5 active:scale-[0.98] transition-all duration-300">
                        <i class="fa-brands fa-github text-[19px]"></i>
                        <span>Source Code</span>
                        <span class="material-symbols-outlined text-[18px] ml-auto text-on-surface-variant group-hover:text-primary group-hover:translate-x-1 transition-all duration-300">arrow_forward</span>
                    </a>
                    @endif

                    @if(!$project->demo_link && !$project->github_link)
                    <div class="text-center py-6 text-on-surface-variant/70 text-[13px]">
                        <span class="material-symbols-outlined text-3xl mb-1 block opacity-40">link_off</span>
                        Tautan tidak dipublikasikan
                    </div>
                    @endif
                </div>

                <div class="my-6 h-px bg-outline-variant/20"></div>

                <!-- Info list -->
                <div class="space-y-4">
                    @if($project->date)
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-surface-container flex items-center justify-center shrink-0 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                        </div>
                        <div>
                            <p class="text-[11px] font-label-mono uppercase tracking-wider text-on-surface-variant mb-0.5">Waktu Rilis</p>
                            <p class="text-[13.5px] font-semibold text-on-surface">{{ $project->date->format('F j, Y') }}</p>
                        </div>
                    </div>
                    @endif

                    @if($project->category_role)
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-surface-container flex items-center justify-center shrink-0 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[18px]">category</span>
                        </div>
                        <div>
                            <p class="text-[11px] font-label-mono uppercase tracking-wider text-on-surface-variant mb-0.5">Kategori</p>
                            <p class="text-[13.5px] font-semibold text-on-surface">{{ $project->category_role->name }}</p>
                        </div>
                    </div>
                    @endif

                    @if(!empty($project->technology))
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-xl bg-surface-container flex items-center justify-center shrink-0 text-on-surface-variant">
                            <span class="material-symbols-outlined text-[18px]">layers</span>
                        </div>
                        <div>
                            <p class="text-[11px] font-label-mono uppercase tracking-wider text-on-surface-variant mb-0.5">Teknologi</p>
                            <p class="text-[13.5px] font-semibold text-on-surface">{{ count($project->technology) }} stack digunakan</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </aside>
    </div>

    <!-- ============================================ -->
    <!-- RELATED PROJECTS                             -->
    <!-- ============================================ -->
    @if($relatedProjects->count() > 0)
    <section class="mt-20 md:mt-28 skill-fade-in" style="--delay: 0.6s">

        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-10 gap-4">
            <div>
                <div class="inline-flex items-center gap-2 bg-primary/10 border border-primary/20 text-primary font-label-mono text-label-mono px-4 py-1.5 rounded-full mb-3">
                    <span class="material-symbols-outlined text-[15px]">apps</span>
                    Explore More
                </div>
                <h2 class="font-headline-xl text-[clamp(24px,3.5vw,34px)] text-on-surface font-bold tracking-tight">
                    Proyek <span class="text-primary">Terkait</span>
                </h2>
            </div>
            <a wire:navigate href="{{ route('project') }}"
                class="group flex items-center gap-2 text-primary font-semibold text-[14px] bg-primary/10 hover:bg-primary hover:text-on-primary border border-primary/20 px-5 py-2.5 rounded-xl transition-all duration-300">
                <span>Semua Proyek</span>
                <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform duration-300">arrow_forward</span>
            </a>
        </div>

        <!-- Related Projects Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($relatedProjects as $related)
                <x-CardItem.CardProject wire:key="rel-{{ $related->id }}" :project="$related" />
            @endforeach
        </div>
    </section>
    @endif

    <!-- ============================================ -->
    <!-- FULLSCREEN MULTI-IMAGE LIGHTBOX MODAL        -->
    <!-- ============================================ -->
    <template x-teleport="body">
        <div x-show="lightbox"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[999999] flex flex-col justify-between bg-black/95 backdrop-blur-2xl p-4 md:p-6 select-none"
            style="display: none;"
            x-cloak>

            <!-- Top Header Bar -->
            <div class="flex items-center justify-between w-full max-w-7xl mx-auto z-20 py-2">
                <!-- Counter & Title -->
                <div class="flex items-center gap-3 text-white">
                    <span class="font-label-mono text-[12px] font-semibold bg-white/10 border border-white/20 px-3 py-1 rounded-xl backdrop-blur-md">
                        <span x-text="lightboxIndex + 1"></span> / <span x-text="gallery.length"></span>
                    </span>
                    <span class="font-body-sm text-[13.5px] text-white/80 font-medium truncate max-w-xs md:max-w-md"
                          x-text="gallery[lightboxIndex]?.title"></span>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center gap-2">
                    <!-- Open in new tab -->
                    <a :href="gallery[lightboxIndex]?.url" target="_blank" rel="noopener noreferrer"
                       title="Buka gambar asli di tab baru"
                       class="w-10 h-10 rounded-xl bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[19px]">open_in_new</span>
                    </a>

                    <!-- Close Button -->
                    <button @click="closeLightbox()"
                        type="button"
                        aria-label="Tutup Layar Penuh"
                        title="Tutup (Esc)"
                        class="w-10 h-10 rounded-xl bg-white/15 hover:bg-white/30 text-white flex items-center justify-center transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[22px]">close</span>
                    </button>
                </div>
            </div>

            <!-- Center Stage: Main Image + Nav Arrows -->
            <div class="relative flex-1 flex items-center justify-center my-2 max-w-7xl mx-auto w-full overflow-hidden"
                 @click.self="closeLightbox()">

                <!-- Previous Button -->
                <button x-show="gallery.length > 1"
                    @click="prevImage()"
                    type="button"
                    aria-label="Gambar Sebelumnya"
                    title="Sebelumnya (Panah Kiri)"
                    class="absolute left-2 md:left-4 z-20 w-12 h-12 rounded-2xl bg-black/60 hover:bg-white/20 text-white border border-white/20 flex items-center justify-center backdrop-blur-md transition-all duration-200 hover:scale-105 active:scale-95 cursor-pointer">
                    <span class="material-symbols-outlined text-[28px]">chevron_left</span>
                </button>

                <!-- Image Viewport -->
                <div class="relative max-h-[70vh] md:max-h-[78vh] max-w-[92vw] flex items-center justify-center">
                    <img :src="gallery[lightboxIndex]?.url"
                         :alt="gallery[lightboxIndex]?.title"
                         class="max-h-[70vh] md:max-h-[78vh] max-w-[92vw] w-auto h-auto object-contain rounded-2xl shadow-2xl transition-all duration-300"
                         @click.stop />
                </div>

                <!-- Next Button -->
                <button x-show="gallery.length > 1"
                    @click="nextImage()"
                    type="button"
                    aria-label="Gambar Berikutnya"
                    title="Berikutnya (Panah Kanan)"
                    class="absolute right-2 md:right-4 z-20 w-12 h-12 rounded-2xl bg-black/60 hover:bg-white/20 text-white border border-white/20 flex items-center justify-center backdrop-blur-md transition-all duration-200 hover:scale-105 active:scale-95 cursor-pointer">
                    <span class="material-symbols-outlined text-[28px]">chevron_right</span>
                </button>
            </div>

            <!-- Bottom Bar: Thumbnails Strip -->
            <div class="w-full max-w-3xl mx-auto z-20 pt-2 pb-1" x-show="gallery.length > 1">
                <div class="flex items-center justify-center gap-2 overflow-x-auto py-1 scrollbar-hide">
                    <template x-for="(img, idx) in gallery" :key="idx">
                        <button @click="lightboxIndex = idx"
                            type="button"
                            class="shrink-0 w-16 h-11 md:w-20 md:h-13 rounded-xl overflow-hidden border-2 transition-all duration-200 cursor-pointer"
                            :class="lightboxIndex === idx ? 'border-primary scale-105 opacity-100 shadow-lg shadow-primary/50' : 'border-white/20 opacity-40 hover:opacity-80'">
                            <img :src="img.url" :alt="img.title" class="w-full h-full object-cover">
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </template>

</main>
