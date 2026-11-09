<!-- Main Content -->
<main class="pt-20 md:pt-28 pb-section-gap flex-grow max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop w-full">

    <!-- ============================================ -->
    <!-- HERO SECTION                                 -->
    <!-- ============================================ -->
    <section class="min-h-[80vh] flex flex-col justify-center relative mb-16 md:mb-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-gutter items-center">

            <!-- Text Content -->
            <div class="lg:col-span-7 flex flex-col gap-4 z-10">

                <!-- Greeting Badge -->
                <div class="inline-flex items-center gap-2.5 w-fit bg-surface-container/80 border border-outline-variant/30 rounded-full px-4 py-2 glass-card hero-fade-in shadow-sm"
                    style="--delay: 0.1s">
                    <span class="relative flex h-2.5 w-2.5">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                    </span>
                    <span class="font-label-mono text-[12px] uppercase tracking-wider text-on-surface-variant font-medium">Available for projects</span>
                </div>

                <!-- Headline -->
                <div class="hero-fade-in" style="--delay: 0.25s">
                    <h1 class="font-headline-xl text-[clamp(32px,6vw,56px)] leading-[1.1] text-on-surface font-bold tracking-tight">
                        Hi, I'm
                        <span class="relative inline-block">
                            <span class="text-primary">{{ $profil?->full_name ?? 'Jen Seime' }}</span>
                            <svg class="absolute -bottom-1 left-0 w-full" viewBox="0 0 200 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1 5.5C47 2 77 2 199 5.5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" class="text-primary/40 hero-underline" />
                            </svg>
                        </span>
                    </h1>
                    <h2 class="font-headline-xl text-[clamp(22px,4vw,38px)] leading-[1.25] text-on-surface-variant font-semibold mt-3">
                        {{ $profil?->role ?? 'Full Stack Developer & Web Specialist' }}
                    </h2>
                </div>

                <!-- Bio -->
                <p class="font-body-md text-body-md text-on-surface-variant max-w-xl mt-2 leading-relaxed hero-fade-in" style="--delay: 0.4s">
                    {{ $profil?->bio ?? 'Membangun aplikasi web berperforma tinggi, arsitektur modern, dan pengalaman digital yang scalable dengan Laravel & teknologi modern.' }}
                </p>

                <!-- CTA Buttons -->
                <div class="flex flex-wrap items-center gap-3.5 mt-6 hero-fade-in" style="--delay: 0.55s">
                    <a href="#projects"
                        class="group relative bg-primary text-on-primary font-semibold text-[14px] px-6 py-3.5 rounded-xl shadow-lg shadow-primary/25 hover:shadow-xl hover:shadow-primary/35 active:scale-[0.98] transition-all duration-300 flex items-center gap-2 overflow-hidden">
                        <span class="relative z-10">Lihat Portofolio</span>
                        <span class="material-symbols-outlined text-[18px] relative z-10 group-hover:translate-x-1 transition-transform duration-300">arrow_forward</span>
                        <div class="absolute inset-0 bg-gradient-to-r from-primary to-primary-container opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    </a>

                    @if($profil?->cv_file)
                    @php
                        $cvUrl = asset(str_starts_with($profil->cv_file, 'uploads/') ? $profil->cv_file : 'uploads/' . $profil->cv_file);
                    @endphp
                    <a href="{{ $cvUrl }}" target="_blank"
                        class="group glass-card border border-outline-variant/30 text-on-surface font-semibold text-[14px] px-6 py-3.5 rounded-xl hover:border-primary/40 hover:bg-primary/5 active:scale-[0.98] transition-all duration-300 flex items-center gap-2">
                        <span>Download CV</span>
                        <span class="material-symbols-outlined text-[18px] text-on-surface-variant group-hover:text-primary group-hover:translate-y-0.5 transition-all duration-300">download</span>
                    </a>
                    @endif
                </div>

                <!-- Social Links -->
                <div class="flex items-center gap-3 mt-4 hero-fade-in" style="--delay: 0.65s">
                    <span class="w-8 h-px bg-outline-variant/40"></span>
                    @if($profil?->github)
                    <a href="{{ $profil->github }}" target="_blank" rel="noopener noreferrer" aria-label="GitHub"
                        class="w-10 h-10 rounded-xl bg-surface-container/60 hover:bg-primary/10 border border-outline-variant/20 hover:border-primary/30 flex items-center justify-center text-on-surface-variant hover:text-primary transition-all duration-300 hover:-translate-y-0.5">
                        <i class="fa-brands fa-github text-[17px]"></i>
                    </a>
                    @endif
                    @if($profil?->linkedin)
                    <a href="{{ $profil->linkedin }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"
                        class="w-10 h-10 rounded-xl bg-surface-container/60 hover:bg-primary/10 border border-outline-variant/20 hover:border-primary/30 flex items-center justify-center text-on-surface-variant hover:text-primary transition-all duration-300 hover:-translate-y-0.5">
                        <i class="fa-brands fa-linkedin-in text-[17px]"></i>
                    </a>
                    @endif
                    @if($profil?->instagram)
                    <a href="{{ $profil->instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                        class="w-10 h-10 rounded-xl bg-surface-container/60 hover:bg-primary/10 border border-outline-variant/20 hover:border-primary/30 flex items-center justify-center text-on-surface-variant hover:text-primary transition-all duration-300 hover:-translate-y-0.5">
                        <i class="fa-brands fa-instagram text-[17px]"></i>
                    </a>
                    @endif
                    @if($profil?->email)
                    <a href="mailto:{{ $profil->email }}" aria-label="Email" title="Kirim Email"
                        class="w-10 h-10 rounded-xl bg-surface-container/60 hover:bg-primary/10 border border-outline-variant/20 hover:border-primary/30 flex items-center justify-center text-on-surface-variant hover:text-primary transition-all duration-300 hover:-translate-y-0.5">
                        <span class="material-symbols-outlined text-[19px]">mail</span>
                    </a>
                    <button type="button" @click="copyToClipboard('{{ $profil->email }}', 'Email')" aria-label="Salin Email" title="Salin Email ke Clipboard"
                        class="w-10 h-10 rounded-xl bg-surface-container/60 hover:bg-primary/10 border border-outline-variant/20 hover:border-primary/30 flex items-center justify-center text-on-surface-variant hover:text-primary transition-all duration-300 hover:-translate-y-0.5 cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">content_copy</span>
                    </button>
                    @endif
                </div>
            </div>

            <!-- Hero Image / Visual -->
            <div class="lg:col-span-5 relative order-first lg:order-last mb-8 lg:mb-0 flex justify-center hero-fade-in" style="--delay: 0.3s">

                <!-- Decorative blur circles -->
                <div class="absolute -top-6 -right-6 w-32 h-32 bg-primary/15 rounded-full blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-8 -left-8 w-36 h-36 bg-secondary/15 rounded-full blur-3xl pointer-events-none"></div>

                <!-- Orbit ring decoration -->
                <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                    <div class="w-[115%] h-[115%] rounded-full border border-dashed border-outline-variant/20 orbit-spin"></div>
                </div>

                <!-- Main image container -->
                <div class="relative group w-full max-w-[340px] lg:max-w-none">
                    <div class="absolute -inset-1.5 bg-gradient-to-tr from-primary/30 via-transparent to-secondary/30 rounded-3xl lg:rounded-3xl blur-xl opacity-60 group-hover:opacity-90 transition-opacity duration-500"></div>

                    <div class="relative glass-card p-2 rounded-3xl lg:rounded-3xl overflow-hidden border border-outline-variant/30">
                        <div class="w-full h-80 sm:h-96 lg:h-[460px] bg-surface-container-high rounded-2xl overflow-hidden relative">
                            @php
                                $profileImg = null;
                                if ($profil?->image?->url) {
                                    $profileImg = asset(str_starts_with($profil->image->url, 'uploads/') ? $profil->image->url : 'uploads/' . $profil->image->url);
                                }
                            @endphp

                            @if($profileImg)
                            <img src="{{ $profileImg }}"
                                alt="{{ $profil->full_name }}"
                                class="w-full h-full object-cover object-top transition-transform duration-700 ease-out group-hover:scale-105">
                            @else
                            <div class="w-full h-full flex flex-col items-center justify-center bg-gradient-to-br from-surface-container-high to-surface-container text-on-surface-variant">
                                <span class="material-symbols-outlined text-8xl opacity-30">person</span>
                                <span class="font-headline-lg font-bold text-xl mt-2 text-on-surface/80">{{ $profil?->full_name ?? 'Jen Seime' }}</span>
                            </div>
                            @endif

                            <div class="absolute inset-0 bg-gradient-to-t from-surface/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                        </div>
                    </div>

                    <!-- Tech badges floating on image -->
                    <div class="absolute -bottom-3 -left-3 lg:bottom-6 lg:-left-5 glass-card px-3.5 py-2.5 rounded-xl shadow-lg border border-outline-variant/30 flex items-center gap-2.5 floating-slow">
                        <div class="w-8 h-8 rounded-lg bg-red-500/10 text-red-500 flex items-center justify-center">
                            <i class="fa-brands fa-laravel text-[18px]"></i>
                        </div>
                        <div>
                            <p class="text-[12px] font-bold text-on-surface leading-tight">Laravel</p>
                            <p class="text-[10px] text-on-surface-variant leading-tight">Backend</p>
                        </div>
                    </div>

                    <div class="absolute -top-3 -right-3 lg:top-8 lg:-right-5 glass-card px-3.5 py-2.5 rounded-xl shadow-lg border border-outline-variant/30 flex items-center gap-2.5 floating-medium">
                        <div class="w-8 h-8 rounded-lg bg-sky-500/10 text-sky-500 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">palette</span>
                        </div>
                        <div>
                            <p class="text-[12px] font-bold text-on-surface leading-tight">Tailwind CSS</p>
                            <p class="text-[10px] text-on-surface-variant leading-tight">Modern Styling</p>
                        </div>
                    </div>

                    <div class="absolute bottom-16 -right-3 lg:bottom-24 lg:-right-6 glass-card px-3.5 py-2.5 rounded-xl shadow-lg border border-outline-variant/30 flex items-center gap-2.5 floating-fast">
                        <div class="w-8 h-8 rounded-lg bg-pink-500/10 text-pink-500 flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">bolt</span>
                        </div>
                        <div>
                            <p class="text-[12px] font-bold text-on-surface leading-tight">Livewire</p>
                            <p class="text-[10px] text-on-surface-variant leading-tight">Full Stack Reactive</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Row -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-16 md:mt-24 hero-fade-in" style="--delay: 0.75s">
            <div class="glass-card rounded-2xl p-5 md:p-6 text-center border border-outline-variant/20 hover:border-primary/40 hover:-translate-y-1 transition-all duration-300">
                <div class="text-[32px] md:text-[36px] font-bold text-primary mb-1 tracking-tight" id="counter1" data-target="{{ $yearsOfExperience }}">{{ $yearsOfExperience }}+</div>
                <div class="text-[11px] md:text-[12px] text-on-surface-variant uppercase tracking-wider font-semibold font-label-mono">Years Experience</div>
            </div>
            <div class="glass-card rounded-2xl p-5 md:p-6 text-center border border-outline-variant/20 hover:border-primary/40 hover:-translate-y-1 transition-all duration-300">
                <div class="text-[32px] md:text-[36px] font-bold text-primary mb-1 tracking-tight" id="counter2" data-target="{{ count($projects) }}">{{ count($projects) }}+</div>
                <div class="text-[11px] md:text-[12px] text-on-surface-variant uppercase tracking-wider font-semibold font-label-mono">Projects Built</div>
            </div>
            <div class="glass-card rounded-2xl p-5 md:p-6 text-center border border-outline-variant/20 hover:border-primary/40 hover:-translate-y-1 transition-all duration-300">
                <div class="text-[32px] md:text-[36px] font-bold text-primary mb-1 tracking-tight">100%</div>
                <div class="text-[11px] md:text-[12px] text-on-surface-variant uppercase tracking-wider font-semibold font-label-mono">Commitment</div>
            </div>
            <div class="glass-card rounded-2xl p-5 md:p-6 text-center border border-outline-variant/20 hover:border-primary/40 hover:-translate-y-1 transition-all duration-300">
                <div class="text-[32px] md:text-[36px] font-bold text-primary mb-1 tracking-tight">∞</div>
                <div class="text-[11px] md:text-[12px] text-on-surface-variant uppercase tracking-wider font-semibold font-label-mono">Continuous Growth</div>
            </div>
        </div>

        <!-- Scroll indicator -->
        <div class="hidden lg:flex flex-col items-center mt-14 hero-fade-in" style="--delay: 0.85s">
            <a href="#projects" class="flex flex-col items-center gap-2 text-on-surface-variant/60 hover:text-primary transition-colors duration-300 group">
                <span class="text-[11px] uppercase tracking-[0.2em] font-medium font-label-mono">Scroll to explore</span>
                <div class="w-5 h-8 rounded-full border-2 border-outline-variant/50 group-hover:border-primary transition-colors flex justify-center pt-1.5">
                    <div class="w-1 h-2 rounded-full bg-primary scroll-dot"></div>
                </div>
            </a>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- PROJECTS SECTION                             -->
    <!-- ============================================ -->
    <section id="projects" class="pt-12 scroll-reveal">

        <!-- Section Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-6">
            <div class="flex flex-col items-center md:items-start text-center md:text-left">
                <div class="inline-flex items-center gap-2 bg-primary/10 border border-primary/20 text-primary font-label-mono text-label-mono px-4 py-1.5 rounded-full mb-3">
                    <span class="material-symbols-outlined text-[15px]">work</span>
                    Portfolio Showcase
                </div>
                <h2 class="font-headline-xl text-center md:text-left text-[clamp(28px,4vw,40px)] text-on-surface font-bold tracking-tight">
                    Selected <span class="text-primary">Projects</span>
                </h2>
                <p class="text-on-surface-variant mt-2 max-w-lg text-[15px] leading-relaxed">
                    Koleksi aplikasi dan solusi digital yang dibangun dengan fokus pada performa, skalabilitas, dan pengalaman pengguna.
                </p>
            </div>
            <a wire:navigate href="{{ route('project') }}" class="group flex items-center gap-2 text-primary font-semibold text-[14px] bg-primary/10 hover:bg-primary hover:text-on-primary border border-primary/20 px-5 py-2.5 rounded-xl transition-all duration-300">
                <span>Lihat Semua</span>
                <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform duration-300">arrow_forward</span>
            </a>
        </div>

        <!-- Projects Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($projects as $project)
                <x-CardItem.CardProject wire:key="{{ $project->id }}" :project="$project" />
            @empty
                <x-EmptyState.EmptyState class="col-span-full" title="Belum Ada Proyek" description="Kunjungi halaman Proyek untuk melihat daftar lengkap karya yang sudah dibuat." />
            @endforelse
        </div>

    </section>

    <script>
        function startShuffleCounter(elementId, duration = 1500) {
            const el = document.getElementById(elementId);
            if (!el) return;
            const target = parseInt(el.getAttribute('data-target'), 10) || 0;
            const startTime = Date.now();
            const speed = 40;

            const interval = setInterval(() => {
                const elapsedTime = Date.now() - startTime;

                if (elapsedTime < duration) {
                    el.textContent = Math.floor(Math.random() * Math.max(target * 2, 99));
                } else {
                    el.textContent = target + '+';
                    clearInterval(interval);
                }
            }, speed);
        }

        document.addEventListener('livewire:navigated', () => {
            startShuffleCounter('counter1');
            startShuffleCounter('counter2');
        });

        startShuffleCounter('counter1');
        startShuffleCounter('counter2');
    </script>

</main>
