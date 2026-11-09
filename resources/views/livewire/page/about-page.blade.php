<!-- Main Content Canvas -->
<main class="relative z-10 pt-24 md:pt-28 pb-section-gap max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop flex flex-col gap-16 md:gap-24 w-full" wire:init="pengalamans">

    <!-- ============================================ -->
    <!-- ABOUT HEADER                                 -->
    <!-- ============================================ -->
    <section class="about-fade-in" style="--delay: 0.1s">
        <!-- Badge -->
        <div class="inline-flex items-center gap-2 bg-primary/10 border border-primary/20 text-primary font-label-mono text-label-mono px-4 py-1.5 rounded-full mb-4">
            <span class="material-symbols-outlined text-[15px]">person</span>
            About Me
        </div>
        <h1 class="font-headline-xl text-[clamp(28px,5vw,48px)] leading-[1.15] text-on-surface font-bold tracking-tight">
            Mengenal Saya Lebih <span class="text-primary">Dekat</span>
        </h1>
        <p class="font-body-md text-on-surface-variant max-w-2xl mt-2 leading-relaxed">
            Perjalanan, latar belakang, dan dedikasi saya dalam dunia software development dan rekayasa web modern.
        </p>
    </section>

    <!-- ============================================ -->
    <!-- BIO SECTION                                  -->
    <!-- ============================================ -->
    <section class="about-fade-in" style="--delay: 0.2s">
        <div class="relative glass-card border border-outline-variant/20 rounded-3xl overflow-hidden hover:border-primary/30 transition-all duration-500 shadow-sm">
            <!-- Accent bar -->
            <div class="h-1 bg-gradient-to-r from-primary via-primary-container to-secondary"></div>

            <!-- Profile Hero Row -->
            <div class="flex flex-col md:flex-row gap-0 items-stretch">

                <!-- LEFT: Profile Image Column -->
                <div class="relative md:w-80 lg:w-88 shrink-0 flex flex-col bg-surface-container-low/40">
                    <div class="relative group p-6 md:p-8 flex flex-col gap-5 z-10">
                        <!-- Avatar -->
                        <div class="relative self-center md:self-start w-full max-w-[260px] md:max-w-none">
                            <div class="relative aspect-square rounded-2xl overflow-hidden border border-outline-variant/30 shadow-md bg-surface-container">
                                @php
                                    $bioImg = null;
                                    if ($tentang?->image?->url) {
                                        $bioImg = asset(str_starts_with($tentang->image->url, 'uploads/') ? $tentang->image->url : 'uploads/' . $tentang->image->url);
                                    }
                                @endphp

                                @if ($bioImg)
                                    <img alt="{{ $tentang->full_name }}"
                                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                                         src="{{ $bioImg }}" />
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-surface-container-high to-surface-container text-on-surface-variant">
                                        <span class="material-symbols-outlined text-7xl opacity-30">person</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Name & Role Pill -->
                        <div class="text-center md:text-left">
                            <h2 class="font-headline-lg-mobile text-[22px] font-bold text-on-surface leading-tight">
                                {{ $tentang?->full_name ?? 'Jen Seime' }}
                            </h2>
                            <span class="inline-flex items-center gap-1.5 mt-2 px-3 py-1 rounded-full bg-primary/10 border border-primary/20 text-primary font-label-mono text-[12px] font-medium">
                                <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                                {{ $tentang?->role ?? 'Full Stack Developer' }}
                            </span>
                        </div>

                        <!-- Info chips -->
                        <div class="flex flex-col gap-2.5">
                            @if($tentang?->address)
                                <div class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl bg-surface-container/70 border border-outline-variant/20">
                                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0">location_on</span>
                                    <span class="text-[12.5px] text-on-surface-variant truncate font-medium">{{ $tentang->address }}</span>
                                </div>
                            @endif
                            @if($tentang?->email)
                                <div class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl bg-surface-container/70 border border-outline-variant/20">
                                    <span class="material-symbols-outlined text-primary text-[18px] shrink-0">mail</span>
                                    <span class="text-[12.5px] text-on-surface-variant truncate font-medium">{{ $tentang->email }}</span>
                                </div>
                            @endif
                        </div>

                        <!-- Social Links -->
                        <div class="flex items-center gap-2 pt-2 border-t border-outline-variant/20">
                            @if($tentang?->github)
                                <a href="{{ $tentang->github }}" target="_blank" rel="noopener noreferrer" aria-label="GitHub"
                                   class="flex-1 flex items-center justify-center gap-2 py-2 rounded-xl bg-surface-container/70 hover:bg-primary/10 border border-outline-variant/20 hover:border-primary/30 text-on-surface-variant hover:text-primary transition-all duration-300 font-label-mono text-[11px]">
                                    <i class="fa-brands fa-github text-[14px]"></i>
                                    <span class="hidden sm:inline">GitHub</span>
                                </a>
                            @endif
                            @if($tentang?->linkedin)
                                <a href="{{ $tentang->linkedin }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"
                                   class="flex-1 flex items-center justify-center gap-2 py-2 rounded-xl bg-surface-container/70 hover:bg-primary/10 border border-outline-variant/20 hover:border-primary/30 text-on-surface-variant hover:text-primary transition-all duration-300 font-label-mono text-[11px]">
                                    <i class="fa-brands fa-linkedin-in text-[14px]"></i>
                                    <span class="hidden sm:inline">LinkedIn</span>
                                </a>
                            @endif
                            @if($tentang?->instagram)
                                <a href="{{ $tentang->instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                                   class="flex-1 flex items-center justify-center gap-2 py-2 rounded-xl bg-surface-container/70 hover:bg-primary/10 border border-outline-variant/20 hover:border-primary/30 text-on-surface-variant hover:text-primary transition-all duration-300 font-label-mono text-[11px]">
                                    <i class="fa-brands fa-instagram text-[14px]"></i>
                                    <span class="hidden sm:inline">Instagram</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- RIGHT: Bio Content -->
                <div class="flex-1 min-w-0 p-6 md:p-10 flex flex-col gap-6">

                    <!-- Section label -->
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">format_quote</span>
                        </div>
                        <div class="h-px flex-1 bg-gradient-to-r from-primary/30 to-transparent"></div>
                        <span class="font-label-mono text-label-mono text-on-surface-variant/70 tracking-widest uppercase font-semibold">About / Bio</span>
                    </div>

                    <!-- Bio prose -->
                    <div class="prose-content text-[15px] md:text-[16px] leading-[1.85] text-on-surface-variant
                        [&>p]:mb-5 [&>p:last-child]:mb-0
                        [&>h1]:text-2xl [&>h1]:font-bold [&>h1]:mt-8 [&>h1]:mb-3 [&>h1]:text-on-surface
                        [&>h2]:text-xl [&>h2]:font-semibold [&>h2]:mt-8 [&>h2]:mb-3 [&>h2]:text-on-surface
                        [&>h3]:text-lg [&>h3]:font-semibold [&>h3]:mt-6 [&>h3]:mb-2 [&>h3]:text-on-surface
                        [&>ul]:list-disc [&>ul]:ml-5 [&>ul]:mb-4 [&>ul]:space-y-1.5
                        [&>ol]:list-decimal [&>ol]:ml-5 [&>ol]:mb-4 [&>ol]:space-y-1.5
                        [&>blockquote]:border-l-4 [&>blockquote]:border-primary/50 [&>blockquote]:pl-4 [&>blockquote]:my-4 [&>blockquote]:italic [&>blockquote]:text-on-surface-variant/80 [&>blockquote]:bg-primary/5 [&>blockquote]:rounded-r-xl [&>blockquote]:py-2
                        [&>strong]:text-on-surface [&>strong]:font-semibold">
                        {!! str($tentang?->about)->markdown() !!}
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- EXPERIENCE TIMELINE                          -->
    <!-- ============================================ -->
    <section class="about-fade-in flex flex-col items-center w-full" style="--delay: 0.35s">
        <!-- Section Header -->
        <header class="text-center mb-16 max-w-2xl w-full">
            <div class="inline-flex items-center gap-2 bg-primary/10 border border-primary/20 text-primary font-label-mono text-label-mono px-4 py-1.5 rounded-full mb-3">
                <span class="material-symbols-outlined text-[15px]">timeline</span>
                Career Path
            </div>
            <h2 class="font-headline-xl text-[clamp(28px,5vw,44px)] text-on-surface mb-3 tracking-tight font-bold">Experience &amp; Evolution</h2>
            <p class="font-body-md text-[15px] text-on-surface-variant leading-relaxed">
                Rekam jejak pengalaman profesional, tanggung jawab teknis, dan pencapaian dalam membangun aplikasi yang scalable dan reliabel.
            </p>
        </header>

        @if ($pengalamans->isNotEmpty())
            <!-- Timeline Container -->
            <div class="relative w-full max-w-4xl py-6">
                <!-- Center Line (Desktop) / Left Line (Mobile) -->
                <div class="absolute left-6 md:left-1/2 top-0 bottom-0 timeline-line transform -translate-x-1/2 z-0 rounded-full"></div>

                @for ($i = 0; $i < 4; $i++)
                    <div class="contents" wire:delay.100ms wire:loading wire:target="pengalamans" wire:key="{{ $i }}">
                        <x-CardExp.CardExpSkeleton :isEven="$i % 2 == 1" />
                    </div>
                @endfor

                @foreach ($pengalamans as $pengalaman)
                    <div class="contents" wire:delay.100ms wire:loading.remove wire:target="pengalamans" wire:key="{{ $pengalaman->id }}">
                        <x-CardExp.CardExp :pengalaman="$pengalaman" :loop="$loop" />
                    </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <x-EmptyState.EmptyState class="w-full max-w-2xl" title='Belum Ada Riwayat Perjalanan' description="Perjalanan profesional dan pengalaman kerja akan segera diperbarui di sini." />
        @endif
    </section>

    <!-- ============================================ -->
    <!-- EDUCATION & GOALS                            -->
    <!-- ============================================ -->
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-6 about-fade-in" style="--delay: 0.5s">

        <!-- Education Card -->
        <div class="relative glass-card border border-outline-variant/20 rounded-3xl overflow-hidden hover:border-secondary/40 transition-all duration-500 shadow-sm">
            <div class="p-6 md:p-8">
                <!-- Header -->
                <div class="flex items-center gap-3.5 mb-6">
                    <div class="w-11 h-11 rounded-2xl bg-secondary/10 text-secondary border border-secondary/20 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[22px]">school</span>
                    </div>
                    <div>
                        <h2 class="text-[19px] font-bold text-on-surface leading-tight font-headline-lg-mobile">Pendidikan Akademik</h2>
                        <p class="text-[12px] text-on-surface-variant font-medium mt-0.5">Academic background</p>
                    </div>
                </div>

                @if ($pendidikans->isNotEmpty())
                    <div class="flex flex-col gap-4">
                        @foreach($pendidikans as $pendidikan)
                            <div class="group/edu p-4 rounded-2xl bg-surface-container/50 border border-outline-variant/20 hover:border-secondary/30 transition-colors">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <h3 class="text-[16px] font-bold text-on-surface leading-snug group-hover/edu:text-secondary transition-colors">{{ $pendidikan->institution }}</h3>
                                        <p class="text-[13px] text-secondary font-medium mt-1">{{ $pendidikan->degree }} — {{ $pendidikan->major }}</p>
                                        @if($pendidikan->description)
                                            <p class="text-[12.5px] text-on-surface-variant mt-2 leading-relaxed">{{ $pendidikan->description }}</p>
                                        @endif
                                    </div>
                                    <span class="text-[11px] font-bold font-label-mono text-secondary bg-secondary/10 px-2.5 py-1 rounded-lg shrink-0 border border-secondary/20">
                                        {{ $pendidikan->start_year }}–{{ $pendidikan->end_year }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <span class="material-symbols-outlined text-4xl text-outline-variant/40 mb-2">school</span>
                        <p class="text-[14px] text-on-surface-variant">Belum ada riwayat pendidikan yang ditambahkan</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Future Goals Card -->
        <div class="relative glass-card border border-outline-variant/20 rounded-3xl overflow-hidden hover:border-primary/40 transition-all duration-500 shadow-sm">
            <div class="p-6 md:p-8">
                <!-- Header -->
                <div class="flex items-center gap-3.5 mb-6">
                    <div class="w-11 h-11 rounded-2xl bg-primary/10 text-primary border border-primary/20 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[22px]">rocket_launch</span>
                    </div>
                    <div>
                        <h2 class="text-[19px] font-bold text-on-surface leading-tight font-headline-lg-mobile">Aspirasi &amp; Fokus</h2>
                        <p class="text-[12px] text-on-surface-variant font-medium mt-0.5">Focus areas &amp; future goals</p>
                    </div>
                </div>

                <p class="text-[14.5px] leading-relaxed text-on-surface-variant mb-6">
                    Fokus saya adalah menjadi Software Engineer &amp; Full Stack Developer yang mampu merancang arsitektur web berskala tinggi, kode yang maintainable, dan menghadirkan solusi digital yang berdampak nyata.
                </p>

                <!-- Goal items -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-surface-container/50 border border-outline-variant/20 hover:border-primary/30 transition-all duration-300">
                        <div class="w-9 h-9 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">architecture</span>
                        </div>
                        <span class="text-[13px] font-semibold text-on-surface">System Architecture</span>
                    </div>
                    <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-surface-container/50 border border-outline-variant/20 hover:border-secondary/30 transition-all duration-300">
                        <div class="w-9 h-9 rounded-xl bg-secondary/10 text-secondary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">cloud</span>
                        </div>
                        <span class="text-[13px] font-semibold text-on-surface">Cloud &amp; DevOps</span>
                    </div>
                    <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-surface-container/50 border border-outline-variant/20 hover:border-tertiary/30 transition-all duration-300">
                        <div class="w-9 h-9 rounded-xl bg-tertiary/10 text-tertiary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">api</span>
                        </div>
                        <span class="text-[13px] font-semibold text-on-surface">Scalable API Design</span>
                    </div>
                    <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-surface-container/50 border border-outline-variant/20 hover:border-primary/30 transition-all duration-300">
                        <div class="w-9 h-9 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[18px]">security</span>
                        </div>
                        <span class="text-[13px] font-semibold text-on-surface">Performance &amp; Security</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>
