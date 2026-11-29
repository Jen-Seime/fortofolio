<!-- Main Content -->
<main id="main" class="flex-grow pt-28 md:pt-36 pb-section-gap max-w-wrap mx-auto px-margin-mobile md:px-margin-desktop w-full">

    <!-- ============================================ -->
    <!-- HERO                                         -->
    <!-- ============================================ -->
    <section class="mb-16 md:mb-24">
        <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1.65fr)_minmax(0,1fr)] items-end gap-[clamp(2rem,5vw,4.5rem)]">

            <!-- Text -->
            <div class="reveal">
                <p class="inline-flex items-center gap-2.5 font-mono text-[11px] uppercase tracking-[0.14em] text-on-surface-variant mb-6">
                    <span class="status-dot" aria-hidden="true"></span>
                    Available for projects
                </p>

                <h1 class="font-display text-step-4 font-semibold tracking-[-0.045em] leading-[0.96] text-on-surface">
                    Hi, I'm
                    <span class="relative inline-block">
                        <span class="text-blue">{{ $profil?->full_name ?? 'Jen Seime' }}</span>
                        <svg class="absolute -bottom-1 left-0 w-full" viewBox="0 0 200 8" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M1 5.5C47 2 77 2 199 5.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" class="text-blue/40 hero-underline" />
                        </svg>
                    </span>
                </h1>

                <p class="font-display text-step-1 text-on-surface-variant leading-[1.5] mt-5 max-w-[46ch]">
                    {{ $profil?->role ?? 'Full Stack Developer & Web Specialist' }}
                </p>

                <p class="font-display text-step-0 text-on-surface-variant leading-[1.6] measure mt-5">
                    {{ $profil?->bio ?? 'Membangun aplikasi web berperforma tinggi, arsitektur modern, dan pengalaman digital yang scalable dengan Laravel & teknologi modern.' }}
                </p>

                <div class="flex flex-wrap items-center gap-3 mt-8">
                    <a href="#projects" class="btn btn--primary">
                        Lihat portofolio
                        <span class="material-symbols-outlined text-[16px]">arrow_downward</span>
                    </a>

                    @if($profil?->cv_file)
                        @php
                            $cvUrl = asset(str_starts_with($profil->cv_file, 'uploads/') ? $profil->cv_file : 'uploads/' . $profil->cv_file);
                        @endphp
                        <a href="{{ $cvUrl }}" target="_blank" rel="noopener" class="btn btn--ghost">
                            Download CV
                            <span class="material-symbols-outlined text-[16px]">download</span>
                        </a>
                    @endif
                </div>

                <!-- Social -->
                <div class="flex flex-wrap items-center gap-4 mt-8 pt-6 border-t border-line">
                    @if($profil?->github)
                        <a href="{{ $profil->github }}" target="_blank" rel="noopener noreferrer"
                           class="font-mono text-[12px] text-on-surface-variant hover:text-blue transition-colors duration-200">GitHub</a>
                    @endif
                    @if($profil?->linkedin)
                        <a href="{{ $profil->linkedin }}" target="_blank" rel="noopener noreferrer"
                           class="font-mono text-[12px] text-on-surface-variant hover:text-blue transition-colors duration-200">LinkedIn</a>
                    @endif
                    @if($profil?->instagram)
                        <a href="{{ $profil->instagram }}" target="_blank" rel="noopener noreferrer"
                           class="font-mono text-[12px] text-on-surface-variant hover:text-blue transition-colors duration-200">Instagram</a>
                    @endif
                    @if($profil?->email)
                        <a href="mailto:{{ $profil->email }}"
                           class="font-mono text-[12px] text-on-surface-variant hover:text-blue transition-colors duration-200">{{ $profil->email }}</a>
                        <button type="button" @click="copyToClipboard('{{ $profil->email }}', 'Email')"
                                class="font-mono text-[12px] text-ink-faint hover:text-blue transition-colors duration-200 cursor-pointer">
                            Salin
                        </button>
                    @endif
                </div>
            </div>

            <!-- Portrait -->
            <div class="reveal" style="--delay: 0.1s">
                @php
                    $profileImg = null;
                    if ($profil?->image?->url) {
                        $profileImg = asset(str_starts_with($profil->image->url, 'uploads/') ? $profil->image->url : 'uploads/' . $profil->image->url);
                    }
                @endphp

                <div class="relative max-w-[340px] lg:max-w-none">
                    <span class="proj-slab" style="--proj: #8FB9A8" aria-hidden="true"></span>

                    <div class="browser">
                        <div class="browser__bar" aria-hidden="true">
                            <span class="browser__dot"></span>
                            <span class="browser__dot"></span>
                            <span class="browser__dot"></span>
                            <span class="font-mono text-[10.5px] text-ink-faint ml-2 truncate">jen-seime.dev/about</span>
                        </div>
                        <div class="h-80 sm:h-96 lg:h-[420px] overflow-hidden bg-surface-container">
                            @if($profileImg)
                                <img src="{{ $profileImg }}"
                                     alt="{{ $profil->full_name }}"
                                     class="w-full h-full object-cover object-top">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-ink-faint gap-2">
                                    <span class="material-symbols-outlined text-6xl">person</span>
                                    <span class="font-mono text-[11px] uppercase tracking-[0.14em]">{{ $profil?->full_name ?? 'Jen Seime' }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <dl class="grid grid-cols-2 md:grid-cols-4 mt-16 md:mt-24 border-t border-line reveal" style="--delay: 0.15s">
            <div class="py-6 md:py-8 pr-4 border-b border-line md:border-b-0 md:border-r">
                <dt class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint">Years experience</dt>
                <dd class="font-display text-step-2 font-semibold tracking-[-0.03em] text-on-surface mt-2">{{ $yearsOfExperience }}+</dd>
            </div>
            <div class="py-6 md:py-8 px-0 md:px-6 border-b border-line md:border-b-0 md:border-r">
                <dt class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint">Projects built</dt>
                <dd class="font-display text-step-2 font-semibold tracking-[-0.03em] text-on-surface mt-2">{{ count($projects) }}+</dd>
            </div>
            <div class="py-6 md:py-8 px-0 md:px-6 border-b border-line md:border-b-0 md:border-r">
                <dt class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint">Commitment</dt>
                <dd class="font-display text-step-2 font-semibold tracking-[-0.03em] text-on-surface mt-2">100%</dd>
            </div>
            <div class="py-6 md:py-8 pl-0 md:pl-6">
                <dt class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint">Continuous growth</dt>
                <dd class="font-display text-step-2 font-semibold tracking-[-0.03em] text-on-surface mt-2">&infin;</dd>
            </div>
        </dl>
    </section>

    <!-- ============================================ -->
    <!-- TICKER (dekoratif, spec §5)                  -->
    <!-- ============================================ -->
    <div class="ticker -mx-margin-mobile md:-mx-margin-desktop mb-16 md:mb-24" aria-hidden="true">
        <div class="ticker__track">
            @for ($i = 0; $i < 2; $i++)
                <div class="flex shrink-0">
                    @foreach (['Laravel', 'Livewire', 'PHP', 'MySQL', 'Tailwind CSS', 'Alpine.js', 'REST API', 'Docker', 'Git', 'Clean Architecture'] as $item)
                        <span class="ticker__item">
                            {{ $item }}
                            <span class="text-line">/</span>
                        </span>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>

    <!-- ============================================ -->
    <!-- PROJECTS                                     -->
    <!-- ============================================ -->
    <section id="projects" class="scroll-reveal">

        <!-- Section head: 2 kolom, baseline, hairline -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-end pb-5 mb-10 border-b border-line">
            <div class="scroll-reveal-item">
                <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint mb-3">01 / Selected work</p>
                <h2 class="font-display text-step-3 font-semibold tracking-[-0.03em] leading-[1.04] text-on-surface">
                    Selected <span class="text-blue">projects</span>
                </h2>
            </div>
            <div class="scroll-reveal-item md:justify-self-end md:text-right">
                <p class="font-display text-step-0 text-on-surface-variant leading-[1.6] max-w-[46ch]">
                    Koleksi aplikasi dan solusi digital yang dibangun dengan fokus pada performa, skalabilitas, dan pengalaman pengguna.
                </p>
                <a wire:navigate href="{{ route('project') }}"
                   class="inline-flex items-center gap-1.5 font-mono text-[12px] text-blue hover:text-blue-dark transition-colors duration-200 mt-4">
                    <span>Semua proyek</span>
                    <span class="material-symbols-outlined text-[15px]">arrow_forward</span>
                </a>
            </div>
        </div>

        <!-- Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-10">
            @forelse($projects as $project)
                <x-CardItem.CardProject wire:key="{{ $project->id }}" :project="$project" :index="$loop->index" />
            @empty
                <x-EmptyState.EmptyState class="col-span-full" title="Belum ada proyek" description="Kunjungi halaman Proyek untuk melihat daftar lengkap karya yang sudah dibuat." />
            @endforelse
        </div>
    </section>

</main>
