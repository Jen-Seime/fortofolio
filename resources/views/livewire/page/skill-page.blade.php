<main id="main" class="flex-grow pt-28 md:pt-36 pb-section-gap px-margin-mobile md:px-margin-desktop max-w-wrap mx-auto w-full">

    <!-- ============================================ -->
    <!-- HEADER                                       -->
    <!-- ============================================ -->
    <x-Header.Header
        badge="Technical skills"
        title_first="Technical"
        title_least="arsenal"
        description="Daftar bahasa pemrograman, framework, arsitektur, dan toolset yang saya andalkan untuk membangun solusi digital yang tangguh, cepat, dan teruji."
    />

    <!-- ============================================ -->
    <!-- SKILLS GRID                                  -->
    <!-- ============================================ -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10 md:gap-12">

        @if ($frontend->isNotEmpty())
        <!-- ===== FRONTEND ===== -->
        <section class="reveal">
            <div class="flex items-baseline justify-between gap-4 pb-4 border-b border-line">
                <h2 class="font-display text-step-1 font-semibold tracking-[-0.03em] text-on-surface">Frontend</h2>
                <span class="font-mono text-[11px] text-ink-faint">{{ $frontend->count() }} skills</span>
            </div>

            <ul>
                @foreach($frontend as $skill)
                    @php
                        $skillImg = null;
                        if ($skill->image?->url) {
                            $skillImg = asset(str_starts_with($skill->image->url, 'uploads/') ? $skill->image->url : 'uploads/' . $skill->image->url);
                        }
                    @endphp
                    <li class="flex items-center justify-between gap-4 py-3 border-b border-line">
                        <span class="flex items-center gap-3 min-w-0">
                            <span class="w-6 h-6 grid place-items-center overflow-hidden shrink-0">
                                @if($skillImg)
                                    <img src="{{ $skillImg }}" alt="" class="w-4 h-4 object-contain">
                                @else
                                    <span class="material-symbols-outlined text-ink-faint text-[16px]" aria-hidden="true">code</span>
                                @endif
                            </span>
                            <span class="font-display text-step-0 text-on-surface truncate">{{ $skill->name }}</span>
                        </span>
                        <span class="font-mono text-[11px] uppercase tracking-[0.1em] text-ink-faint shrink-0">{{ $skill->level }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
        @endif

        @if ($backend->isNotEmpty())
        <!-- ===== BACKEND ===== -->
        <section class="reveal" style="--delay: 0.06s">
            <div class="flex items-baseline justify-between gap-4 pb-4 border-b border-line">
                <h2 class="font-display text-step-1 font-semibold tracking-[-0.03em] text-on-surface">Backend</h2>
                <span class="font-mono text-[11px] text-ink-faint">{{ $backend->count() }} skills</span>
            </div>

            <ul>
                @foreach($backend as $skill)
                    @php
                        $skillImg = null;
                        if ($skill->image?->url) {
                            $skillImg = asset(str_starts_with($skill->image->url, 'uploads/') ? $skill->image->url : 'uploads/' . $skill->image->url);
                        }
                    @endphp
                    <li class="flex items-center justify-between gap-4 py-3 border-b border-line">
                        <span class="flex items-center gap-3 min-w-0">
                            <span class="w-6 h-6 grid place-items-center overflow-hidden shrink-0">
                                @if($skillImg)
                                    <img src="{{ $skillImg }}" alt="" class="w-4 h-4 object-contain">
                                @else
                                    <span class="material-symbols-outlined text-ink-faint text-[16px]" aria-hidden="true">terminal</span>
                                @endif
                            </span>
                            <span class="font-display text-step-0 text-on-surface truncate">{{ $skill->name }}</span>
                        </span>
                        <span class="font-mono text-[11px] uppercase tracking-[0.1em] text-ink-faint shrink-0">{{ $skill->level }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
        @endif

        @if ($tools->isNotEmpty())
        <!-- ===== TOOLS ===== -->
        <section class="reveal" style="--delay: 0.12s">
            <div class="flex items-baseline justify-between gap-4 pb-4 border-b border-line">
                <h2 class="font-display text-step-1 font-semibold tracking-[-0.03em] text-on-surface">Tools &amp; DevOps</h2>
                <span class="font-mono text-[11px] text-ink-faint">{{ $tools->count() }} tools</span>
            </div>

            <ul>
                @foreach($tools as $skill)
                    @php
                        $skillImg = null;
                        if ($skill->image?->url) {
                            $skillImg = asset(str_starts_with($skill->image->url, 'uploads/') ? $skill->image->url : 'uploads/' . $skill->image->url);
                        }
                    @endphp
                    <li class="flex items-center justify-between gap-4 py-3 border-b border-line">
                        <span class="flex items-center gap-3 min-w-0">
                            <span class="w-6 h-6 grid place-items-center overflow-hidden shrink-0">
                                @if($skillImg)
                                    <img src="{{ $skillImg }}" alt="" class="w-4 h-4 object-contain">
                                @else
                                    <span class="material-symbols-outlined text-ink-faint text-[16px]" aria-hidden="true">extension</span>
                                @endif
                            </span>
                            <span class="font-display text-step-0 text-on-surface truncate">{{ $skill->name }}</span>
                        </span>
                        <span class="font-mono text-[11px] uppercase tracking-[0.1em] text-ink-faint shrink-0">{{ $skill->level }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
        @endif
    </div>

    <!-- ============================================ -->
    <!-- SUMMARY                                      -->
    <!-- ============================================ -->
    <dl class="grid grid-cols-1 sm:grid-cols-3 mt-20 border-t border-line reveal">
        <div class="py-6 sm:pr-6 border-b border-line sm:border-b-0 sm:border-r">
            <dt class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint">Total technologies</dt>
            <dd class="font-display text-step-2 font-semibold tracking-[-0.03em] text-on-surface mt-2">{{ $frontend->count() + $backend->count() + $tools->count() }}</dd>
        </div>
        <div class="py-6 sm:px-6 border-b border-line sm:border-b-0 sm:border-r">
            <dt class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint">Domain categories</dt>
            <dd class="font-display text-step-2 font-semibold tracking-[-0.03em] text-on-surface mt-2">3</dd>
        </div>
        <div class="py-6 sm:pl-6">
            <dt class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint">Best practices</dt>
            <dd class="font-display text-step-2 font-semibold tracking-[-0.03em] text-on-surface mt-2">100%</dd>
        </div>
    </dl>

</main>
