<main class="flex-grow pt-24 md:pt-28 pb-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto w-full">

    <!-- ============================================ -->
    <!-- HEADER SECTION                               -->
    <!-- ============================================ -->
    <section class="mb-14 md:mb-18 text-center max-w-2xl mx-auto">
        <!-- Badge -->
        <div class="inline-flex items-center gap-2 bg-primary/10 border border-primary/20 text-primary font-label-mono text-label-mono px-4 py-1.5 rounded-full mb-4 skill-fade-in" style="--delay: 0.1s">
            <span class="material-symbols-outlined text-[15px]">code</span>
            Technical Skills
        </div>

        <!-- Title -->
        <h1 class="font-headline-xl text-[clamp(28px,5vw,44px)] leading-[1.15] text-on-surface font-bold tracking-tight mb-3 skill-fade-in" style="--delay: 0.2s">
            Technical <span class="text-primary">Arsenal</span>
        </h1>

        <!-- Description -->
        <p class="font-body-md text-[15px] text-on-surface-variant leading-relaxed skill-fade-in" style="--delay: 0.3s">
            Daftar bahasa pemrograman, framework, arsitektur, dan toolset yang saya andalkan untuk membangun solusi digital yang tangguh, cepat, dan teruji.
        </p>
    </section>

    <!-- ============================================ -->
    <!-- SKILLS GRID                                  -->
    <!-- ============================================ -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 skill-section">

        @if ($frontend->isNotEmpty())
        <!-- ===== FRONTEND CARD ===== -->
        <div class="group relative glass-card border border-outline-variant/20 rounded-3xl overflow-hidden hover:border-primary/40 hover:-translate-y-1 transition-all duration-500 shadow-sm flex flex-col">

            <!-- Card accent top bar -->
            <div class="h-1 bg-gradient-to-r from-primary via-primary-container to-primary/40"></div>

            <div class="p-6 md:p-8 flex flex-col flex-grow">
                <!-- Card Header -->
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-outline-variant/15">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-primary/10 text-primary border border-primary/20 flex items-center justify-center group-hover:bg-primary group-hover:text-on-primary transition-colors duration-300">
                            <span class="material-symbols-outlined text-[22px]">web</span>
                        </div>
                        <div>
                            <h2 class="text-[19px] font-bold text-on-surface leading-tight font-headline-lg-mobile">Frontend</h2>
                            <p class="text-[12px] text-on-surface-variant font-medium mt-0.5">{{ $frontend->count() }} skills</p>
                        </div>
                    </div>
                    <span class="font-label-mono text-[11px] text-primary bg-primary/10 px-2.5 py-1 rounded-md font-semibold">UI/UX</span>
                </div>

                <!-- Skills List -->
                <div class="space-y-1.5 flex-grow">
                    @foreach($frontend as $skill)
                    @php
                        $skillImg = null;
                        if ($skill->image?->url) {
                            $skillImg = asset(str_starts_with($skill->image->url, 'uploads/') ? $skill->image->url : 'uploads/' . $skill->image->url);
                        }
                    @endphp
                    <div class="group/item flex items-center justify-between py-2.5 px-3 rounded-xl hover:bg-surface-container/70 border border-transparent hover:border-outline-variant/20 transition-all duration-200">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-surface-container flex items-center justify-center overflow-hidden shrink-0 border border-outline-variant/20">
                                @if($skillImg)
                                    <img src="{{ $skillImg }}" alt="{{ $skill->name }}" class="w-5 h-5 object-contain">
                                @else
                                    <span class="material-symbols-outlined text-primary text-[17px]">code</span>
                                @endif
                            </div>
                            <span class="text-[14px] font-semibold text-on-surface group-hover/item:text-primary transition-colors truncate">{{ $skill->name }}</span>
                        </div>
                        <div>
                            @php
                            $levelColors = match(strtolower($skill->level)) {
                                'expert', 'advanced' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/25',
                                'intermediate' => 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/25',
                                default => 'bg-primary/10 text-primary border-primary/20',
                            };
                            @endphp
                            <span class="text-[10.5px] font-bold font-label-mono uppercase tracking-wider px-2 py-0.5 rounded-md border {{ $levelColors }}">
                                {{ $skill->level }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        @if ($backend->isNotEmpty())
        <!-- ===== BACKEND CARD ===== -->
        <div class="group relative glass-card border border-outline-variant/20 rounded-3xl overflow-hidden hover:border-secondary/40 hover:-translate-y-1 transition-all duration-500 shadow-sm flex flex-col">

            <!-- Card accent top bar -->
            <div class="h-1 bg-gradient-to-r from-secondary via-secondary-container to-secondary/40"></div>

            <div class="p-6 md:p-8 flex flex-col flex-grow">
                <!-- Card Header -->
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-outline-variant/15">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-secondary/10 text-secondary border border-secondary/20 flex items-center justify-center group-hover:bg-secondary group-hover:text-on-secondary transition-colors duration-300">
                            <span class="material-symbols-outlined text-[22px]">dns</span>
                        </div>
                        <div>
                            <h2 class="text-[19px] font-bold text-on-surface leading-tight font-headline-lg-mobile">Backend</h2>
                            <p class="text-[12px] text-on-surface-variant font-medium mt-0.5">{{ $backend->count() }} skills</p>
                        </div>
                    </div>
                    <span class="font-label-mono text-[11px] text-secondary bg-secondary/10 px-2.5 py-1 rounded-md font-semibold">Core</span>
                </div>

                <!-- Skills List -->
                <div class="space-y-1.5 flex-grow">
                    @foreach($backend as $skill)
                    @php
                        $skillImg = null;
                        if ($skill->image?->url) {
                            $skillImg = asset(str_starts_with($skill->image->url, 'uploads/') ? $skill->image->url : 'uploads/' . $skill->image->url);
                        }
                    @endphp
                    <div class="group/item flex items-center justify-between py-2.5 px-3 rounded-xl hover:bg-surface-container/70 border border-transparent hover:border-outline-variant/20 transition-all duration-200">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-surface-container flex items-center justify-center overflow-hidden shrink-0 border border-outline-variant/20">
                                @if($skillImg)
                                    <img src="{{ $skillImg }}" alt="{{ $skill->name }}" class="w-5 h-5 object-contain">
                                @else
                                    <span class="material-symbols-outlined text-secondary text-[17px]">terminal</span>
                                @endif
                            </div>
                            <span class="text-[14px] font-semibold text-on-surface group-hover/item:text-secondary transition-colors truncate">{{ $skill->name }}</span>
                        </div>
                        <div>
                            @php
                            $levelColors = match(strtolower($skill->level)) {
                                'expert', 'advanced' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border-emerald-500/25',
                                'intermediate' => 'bg-amber-500/10 text-amber-600 dark:text-amber-400 border-amber-500/25',
                                default => 'bg-secondary/10 text-secondary border-secondary/20',
                            };
                            @endphp
                            <span class="text-[10.5px] font-bold font-label-mono uppercase tracking-wider px-2 py-0.5 rounded-md border {{ $levelColors }}">
                                {{ $skill->level }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        @if ($tools->isNotEmpty())
        <!-- ===== TOOLS CARD ===== -->
        <div class="group relative glass-card border border-outline-variant/20 rounded-3xl overflow-hidden hover:border-tertiary/40 hover:-translate-y-1 transition-all duration-500 shadow-sm flex flex-col">

            <!-- Card accent top bar -->
            <div class="h-1 bg-gradient-to-r from-tertiary via-tertiary-container to-tertiary/40"></div>

            <div class="p-6 md:p-8 flex flex-col flex-grow">
                <!-- Card Header -->
                <div class="flex items-center justify-between mb-6 pb-4 border-b border-outline-variant/15">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-tertiary/10 text-tertiary border border-tertiary/20 flex items-center justify-center group-hover:bg-tertiary group-hover:text-on-tertiary transition-colors duration-300">
                            <span class="material-symbols-outlined text-[22px]">handyman</span>
                        </div>
                        <div>
                            <h2 class="text-[19px] font-bold text-on-surface leading-tight font-headline-lg-mobile">Tools &amp; DevOps</h2>
                            <p class="text-[12px] text-on-surface-variant font-medium mt-0.5">{{ $tools->count() }} tools</p>
                        </div>
                    </div>
                    <span class="font-label-mono text-[11px] text-tertiary bg-tertiary/10 px-2.5 py-1 rounded-md font-semibold">Workflow</span>
                </div>

                <!-- Tools Grid -->
                <div class="grid grid-cols-2 gap-2.5 flex-grow">
                    @foreach($tools as $skill)
                    @php
                        $skillImg = null;
                        if ($skill->image?->url) {
                            $skillImg = asset(str_starts_with($skill->image->url, 'uploads/') ? $skill->image->url : 'uploads/' . $skill->image->url);
                        }
                    @endphp
                    <div class="group/tool flex items-center gap-2.5 p-3 rounded-2xl bg-surface-container/50 border border-outline-variant/20 hover:border-tertiary/30 hover:bg-surface-container transition-all duration-200">
                        <div class="w-8 h-8 rounded-xl bg-surface flex items-center justify-center overflow-hidden shrink-0 border border-outline-variant/20">
                            @if($skillImg)
                                <img src="{{ $skillImg }}" alt="{{ $skill->name }}" class="w-4 h-4 object-contain">
                            @else
                                <span class="material-symbols-outlined text-tertiary text-[15px]">extension</span>
                            @endif
                        </div>
                        <span class="text-[12.5px] font-semibold text-on-surface group-hover/tool:text-tertiary transition-colors truncate">{{ $skill->name }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- ============================================ -->
    <!-- SUMMARY STATS                                -->
    <!-- ============================================ -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-16 skill-fade-in" style="--delay: 0.6s">
        <div class="glass-card rounded-2xl p-6 text-center border border-outline-variant/20 hover:border-primary/40 hover:-translate-y-1 transition-all duration-300">
            <div class="text-[32px] font-bold text-primary mb-1 tracking-tight">{{ $frontend->count() + $backend->count() + $tools->count() }}</div>
            <div class="text-[12px] text-on-surface-variant uppercase tracking-wider font-semibold font-label-mono">Total Technologies</div>
        </div>
        <div class="glass-card rounded-2xl p-6 text-center border border-outline-variant/20 hover:border-primary/40 hover:-translate-y-1 transition-all duration-300">
            <div class="text-[32px] font-bold text-primary mb-1 tracking-tight">3</div>
            <div class="text-[12px] text-on-surface-variant uppercase tracking-wider font-semibold font-label-mono">Domain Categories</div>
        </div>
        <div class="glass-card rounded-2xl p-6 text-center border border-outline-variant/20 hover:border-primary/40 hover:-translate-y-1 transition-all duration-300">
            <div class="text-[32px] font-bold text-primary mb-1 tracking-tight">100%</div>
            <div class="text-[12px] text-on-surface-variant uppercase tracking-wider font-semibold font-label-mono">Best Practices</div>
        </div>
    </div>

</main>
