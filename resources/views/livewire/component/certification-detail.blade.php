@php
    $logoUrl = null;
    if ($certification->issuerLogo?->url) {
        $logoUrl = asset(str_starts_with($certification->issuerLogo->url, 'uploads/') ? $certification->issuerLogo->url : 'uploads/' . $certification->issuerLogo->url);
    }

    $pdfUrl = null;
    if ($certification->pdfFile?->url) {
        $pdfUrl = asset(str_starts_with($certification->pdfFile->url, 'uploads/') ? $certification->pdfFile->url : 'uploads/' . $certification->pdfFile->url);
    }
@endphp

<main id="main" class="flex-grow max-w-wrap mx-auto px-margin-mobile md:px-margin-desktop w-full pt-28 md:pt-36 pb-section-gap relative"
    x-data="{
        progress: 0,
        updateProgress() {
            const total = document.documentElement.scrollHeight - window.innerHeight;
            this.progress = total > 0 ? (window.scrollY / total) * 100 : 0;
        }
    }"
    @scroll.window="updateProgress()"
    x-init="updateProgress()">

    <!-- Reading progress -->
    <div class="fixed top-0 inset-x-0 h-[2px] bg-transparent z-[60] pointer-events-none">
        <div class="h-full bg-blue transition-all duration-75" :style="'width: ' + progress + '%'"></div>
    </div>

    <div class="max-w-3xl mx-auto">

        <!-- Back -->
        <div class="mb-10 reveal">
            <a wire:navigate href="{{ route('certification') }}"
               class="inline-flex items-center gap-2 font-mono text-[12px] text-on-surface-variant hover:text-blue transition-colors duration-200">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                <span>Kembali ke sertifikasi</span>
            </a>
        </div>

        <!-- Header -->
        <header class="flex flex-col sm:flex-row gap-6 items-start pb-8 mb-10 border-b border-line reveal" style="--delay: 0.05s">
            <div class="w-16 h-16 rounded-[14px] border border-line flex items-center justify-center shrink-0 overflow-hidden">
                @if($logoUrl)
                    <img alt="{{ $certification->issuer }} logo" class="w-full h-full object-contain p-2" src="{{ $logoUrl }}" />
                @else
                    <span class="material-symbols-outlined text-[28px] text-on-surface-variant">workspace_premium</span>
                @endif
            </div>

            <div class="flex-grow">
                <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint mb-3">Official credential</p>
                <h1 class="font-display text-step-3 font-semibold tracking-[-0.03em] leading-[1.04] text-on-surface">
                    {{ $certification->title }}
                </h1>
                <p class="font-mono text-[12px] text-on-surface-variant mt-3 flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[14px] text-blue">verified</span>
                    <span>{{ $certification->issuer }}</span>
                </p>
            </div>
        </header>

        <!-- Details -->
        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 border-t border-line mb-10 reveal" style="--delay: 0.1s">
            <div class="flex items-baseline justify-between gap-4 py-4 border-b border-line">
                <dt class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint">Waktu penerbitan</dt>
                <dd class="font-display text-step-0 text-on-surface">{{ $certification->issue_date->format('F Y') }}</dd>
            </div>

            @if($certification->credential_id)
            <div class="flex items-baseline justify-between gap-4 py-4 border-b border-line">
                <dt class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint">Credential ID</dt>
                <dd class="font-mono text-[12.5px] text-on-surface break-all">{{ $certification->credential_id }}</dd>
            </div>
            @endif
        </dl>

        <!-- Description -->
        @if($certification->description)
        <section class="mb-12 reveal" style="--delay: 0.15s">
            <h2 class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint pb-3 mb-5 border-b border-line">Tentang sertifikasi ini</h2>
            <div class="prose-content font-display text-step-0 leading-[1.6] text-on-surface-variant
                [&>p]:mb-4 [&>p:last-child]:mb-0
                [&>strong]:font-semibold [&>strong]:text-on-surface
                [&>ol]:list-decimal [&>ol]:ml-5 [&>ol]:mb-4 [&>ol]:space-y-1.5
                [&>ul]:list-disc [&>ul]:ml-5 [&>ul]:mb-4 [&>ul]:space-y-1.5">
                {!! str($certification->description)->markdown() !!}
            </div>
        </section>
        @endif

        <!-- Skills -->
        @if(!empty($certification->skills_covered))
        <section class="mb-12 reveal" style="--delay: 0.2s">
            <h2 class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint pb-3 mb-5 border-b border-line">Keahlian yang diuji &amp; dipelajari</h2>
            <div class="flex flex-wrap gap-1.5">
                @foreach ($certification->skills_covered as $skill)
                <span class="font-mono text-[11.5px] text-on-surface-variant border border-line px-2.5 py-1 rounded-[6px]">
                    {{ $skill }}
                </span>
                @endforeach
            </div>
        </section>
        @endif

        <!-- Actions -->
        <div class="flex flex-wrap items-center gap-3 pt-6 border-t border-line reveal" style="--delay: 0.25s">
            @if($certification->verification_url)
            <a href="{{ $certification->verification_url }}" target="_blank" rel="noopener noreferrer" class="btn btn--primary">
                <span>Verifikasi kredensial</span>
                <span class="material-symbols-outlined text-[16px]">open_in_new</span>
            </a>
            @endif

            @if($pdfUrl)
            <a href="{{ $pdfUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn--ghost">
                <span>Download dokumen (PDF)</span>
                <span class="material-symbols-outlined text-[16px]">download</span>
            </a>
            @endif
        </div>
    </div>
</main>
