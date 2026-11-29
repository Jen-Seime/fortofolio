<!-- Main Content Canvas -->
<main id="main" class="flex-grow pt-28 md:pt-36 pb-section-gap max-w-wrap mx-auto px-margin-mobile md:px-margin-desktop flex flex-col gap-16 md:gap-24 w-full" wire:init="pengalamans">

    <!-- ============================================ -->
    <!-- HEADER                                       -->
    <!-- ============================================ -->
    <x-Header.Header
        wire:ignore
        badge="About me"
        title_first="Mengenal saya lebih"
        title_least="dekat"
        description="Perjalanan, latar belakang, dan dedikasi saya dalam dunia software development dan rekayasa web modern."
    />

    <!-- ============================================ -->
    <!-- BIO                                          -->
    <!-- ============================================ -->
    <section class="grid grid-cols-1 md:grid-cols-[minmax(0,1fr)_minmax(0,1.5fr)] gap-[clamp(2rem,5vw,4rem)] items-start reveal">

        <!-- Profile column -->
        <div class="flex flex-col gap-6">
            @php
                $bioImg = null;
                if ($tentang?->image?->url) {
                    $bioImg = asset(str_starts_with($tentang->image->url, 'uploads/') ? $tentang->image->url : 'uploads/' . $tentang->image->url);
                }
            @endphp

            <div class="relative max-w-[300px]">
                <span class="proj-slab" style="--proj: #D98E5A" aria-hidden="true"></span>
                <div class="browser">
                    <div class="browser__bar" aria-hidden="true">
                        <span class="browser__dot"></span>
                        <span class="browser__dot"></span>
                        <span class="browser__dot"></span>
                    </div>
                    <div class="aspect-square w-full overflow-hidden bg-surface-container">
                        @if ($bioImg)
                            <img alt="{{ $tentang->full_name }}" class="w-full h-full object-cover" src="{{ $bioImg }}" />
                        @else
                            <div class="w-full h-full flex items-center justify-center text-ink-faint">
                                <span class="material-symbols-outlined text-5xl">person</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div>
                <h2 class="font-display text-step-1 font-semibold tracking-[-0.03em] leading-[1.1] text-on-surface">
                    {{ $tentang?->full_name ?? 'Jen Seime' }}
                </h2>
                <p class="font-mono text-[12px] text-ink-faint mt-1.5">
                    {{ $tentang?->role ?? 'Full Stack Developer' }}
                </p>
            </div>

            <dl class="space-y-3 border-t border-line pt-5">
                @if($tentang?->address)
                    <div class="flex items-baseline gap-3">
                        <dt class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint shrink-0 w-20">Lokasi</dt>
                        <dd class="font-display text-step-0 text-on-surface-variant">{{ $tentang->address }}</dd>
                    </div>
                @endif
                @if($tentang?->email)
                    <div class="flex items-baseline gap-3">
                        <dt class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint shrink-0 w-20">Email</dt>
                        <dd class="font-display text-step-0 text-on-surface-variant break-all">
                            <a href="mailto:{{ $tentang->email }}" class="hover:text-blue transition-colors duration-200">{{ $tentang->email }}</a>
                        </dd>
                    </div>
                @endif
            </dl>

            <div class="flex flex-wrap items-center gap-4">
                @if($tentang?->github)
                    <a href="{{ $tentang->github }}" target="_blank" rel="noopener noreferrer"
                       class="font-mono text-[12px] text-on-surface-variant hover:text-blue transition-colors duration-200">GitHub</a>
                @endif
                @if($tentang?->linkedin)
                    <a href="{{ $tentang->linkedin }}" target="_blank" rel="noopener noreferrer"
                       class="font-mono text-[12px] text-on-surface-variant hover:text-blue transition-colors duration-200">LinkedIn</a>
                @endif
                @if($tentang?->instagram)
                    <a href="{{ $tentang->instagram }}" target="_blank" rel="noopener noreferrer"
                       class="font-mono text-[12px] text-on-surface-variant hover:text-blue transition-colors duration-200">Instagram</a>
                @endif
            </div>
        </div>

        <!-- Bio prose -->
        <div>
            <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint mb-5">About / Bio</p>
            <div class="prose-content font-display text-step-0 leading-[1.6] text-on-surface-variant
                [&>p]:mb-5 [&>p:last-child]:mb-0
                [&>h1]:text-step-1 [&>h1]:font-semibold [&>h1]:tracking-[-0.03em] [&>h1]:mt-8 [&>h1]:mb-3 [&>h1]:text-on-surface
                [&>h2]:text-step-1 [&>h2]:font-semibold [&>h2]:tracking-[-0.03em] [&>h2]:mt-8 [&>h2]:mb-3 [&>h2]:text-on-surface
                [&>h3]:text-step-0 [&>h3]:font-semibold [&>h3]:mt-6 [&>h3]:mb-2 [&>h3]:text-on-surface
                [&>ul]:list-disc [&>ul]:ml-5 [&>ul]:mb-4 [&>ul]:space-y-1.5
                [&>ol]:list-decimal [&>ol]:ml-5 [&>ol]:mb-4 [&>ol]:space-y-1.5
                [&>blockquote]:border-l [&>blockquote]:border-blue [&>blockquote]:pl-4 [&>blockquote]:my-4 [&>blockquote]:italic
                [&>strong]:text-on-surface [&>strong]:font-semibold">
                {!! str($tentang?->about)->markdown() !!}
            </div>
        </div>
    </section>

    <!-- ============================================ -->
    <!-- EXPERIENCE TIMELINE                          -->
    <!-- ============================================ -->
    <section class="flex flex-col w-full scroll-reveal">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-end pb-5 mb-12 border-b border-line">
            <div class="scroll-reveal-item">
                <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint mb-3">02 / Career path</p>
                <h2 class="font-display text-step-3 font-semibold tracking-[-0.03em] leading-[1.04] text-on-surface">
                    Experience &amp; <span class="text-blue">evolution</span>
                </h2>
            </div>
            <p class="font-display text-step-0 text-on-surface-variant leading-[1.6] max-w-[46ch] scroll-reveal-item md:justify-self-end">
                Rekam jejak pengalaman profesional, tanggung jawab teknis, dan pencapaian dalam membangun aplikasi yang scalable dan reliabel.
            </p>
        </div>

        @if ($pengalamans->isNotEmpty())
            <div class="relative w-full max-w-4xl py-6">
                <div class="absolute left-6 md:left-1/2 top-0 bottom-0 timeline-line transform -translate-x-1/2 z-0" aria-hidden="true"></div>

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
            <x-EmptyState.EmptyState class="w-full max-w-2xl" title='Belum ada riwayat perjalanan' description="Perjalanan profesional dan pengalaman kerja akan segera diperbarui di sini." />
        @endif
    </section>

    <!-- ============================================ -->
    <!-- EDUCATION & GOALS                            -->
    <!-- ============================================ -->
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-8 reveal">

        <!-- Education -->
        <div>
            <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint mb-5">Pendidikan akademik</p>

            @if ($pendidikans->isNotEmpty())
                <div class="border-t border-line">
                    @foreach($pendidikans as $pendidikan)
                        <div class="py-5 border-b border-line">
                            <div class="flex items-baseline justify-between gap-4">
                                <h3 class="font-display text-step-0 font-semibold text-on-surface">{{ $pendidikan->institution }}</h3>
                                <span class="font-mono text-[11px] text-ink-faint shrink-0">
                                    {{ $pendidikan->start_year }}–{{ $pendidikan->end_year }}
                                </span>
                            </div>
                            <p class="font-mono text-[12px] text-on-surface-variant mt-1.5">{{ $pendidikan->degree }} — {{ $pendidikan->major }}</p>
                            @if($pendidikan->description)
                                <p class="font-display text-step-0 text-on-surface-variant leading-[1.6] mt-2">{{ $pendidikan->description }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <p class="font-display text-step-0 text-on-surface-variant">Belum ada riwayat pendidikan yang ditambahkan.</p>
            @endif
        </div>

        <!-- Focus -->
        <div>
            <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint mb-5">Aspirasi &amp; fokus</p>

            <p class="font-display text-step-0 text-on-surface-variant leading-[1.6] measure mb-6">
                Fokus saya adalah menjadi Software Engineer &amp; Full Stack Developer yang mampu merancang arsitektur web berskala tinggi, kode yang maintainable, dan menghadirkan solusi digital yang berdampak nyata.
            </p>

            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-x-6">
                @foreach (['System architecture', 'Cloud & DevOps', 'Scalable API design', 'Performance & security'] as $goal)
                    <li class="flex items-baseline gap-3 py-3 border-b border-line">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue shrink-0 translate-y-[-2px]" aria-hidden="true"></span>
                        <span class="font-display text-step-0 text-on-surface">{{ $goal }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

</main>
