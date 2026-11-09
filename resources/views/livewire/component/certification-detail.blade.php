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

<main class="flex-grow max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop w-full pt-24 md:pt-28 pb-section-gap relative"
    x-data="{
        progress: 0,
        updateProgress() {
            const total = document.documentElement.scrollHeight - window.innerHeight;
            this.progress = total > 0 ? (window.scrollY / total) * 100 : 0;
        }
    }"
    @scroll.window="updateProgress()"
    x-init="updateProgress()">

    <!-- Reading Progress Bar -->
    <div class="fixed top-0 inset-x-0 h-1 bg-transparent z-[60] pointer-events-none">
        <div class="h-full bg-gradient-to-r from-primary via-primary-container to-secondary transition-all duration-75"
             :style="'width: ' + progress + '%'"></div>
    </div>
    <div class="max-w-4xl mx-auto">

        <!-- Breadcrumb -->
        <div class="mb-8 flex items-center gap-2 font-body-sm text-body-sm skill-fade-in" style="--delay: 0.05s">
            <a class="group inline-flex items-center gap-2 text-on-surface-variant hover:text-primary transition-colors" href="{{ route('certification') }}" wire:navigate>
                <span class="w-8 h-8 rounded-xl bg-surface-container/70 group-hover:bg-primary/10 border border-outline-variant/20 group-hover:border-primary/30 flex items-center justify-center transition-all duration-300 group-hover:-translate-x-1">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                </span>
                <span>Kembali ke Sertifikasi</span>
            </a>
        </div>

        <!-- Credential Card -->
        <div class="glass-card border border-outline-variant/20 rounded-3xl shadow-sm overflow-hidden transition-all duration-300 hover:border-primary/30 relative skill-fade-in" style="--delay: 0.15s">
            <!-- Decorative Top Bar -->
            <div class="h-1.5 w-full bg-gradient-to-r from-primary via-primary-container to-secondary"></div>

            <div class="p-6 md:p-12">

                <!-- Header Section -->
                <div class="flex flex-col sm:flex-row gap-6 md:gap-8 items-start mb-8 md:mb-10 border-b border-outline-variant/20 pb-8 md:pb-10">
                    <!-- Icon / Logo -->
                    <div class="w-20 h-20 md:w-24 md:h-24 rounded-2xl bg-surface-container flex items-center justify-center shrink-0 border border-outline-variant/30 overflow-hidden shadow-sm">
                        @if($logoUrl)
                            <img alt="{{ $certification->issuer }} Logo" class="w-full h-full object-contain p-2" src="{{ $logoUrl }}" />
                        @else
                            <span class="material-symbols-outlined text-[44px] text-primary" style="font-variation-settings: 'FILL' 1;">workspace_premium</span>
                        @endif
                    </div>

                    <div class="flex-col flex gap-2 flex-grow">
                        <span class="font-label-mono text-[11px] uppercase tracking-wider text-primary font-semibold">Official Credential</span>
                        <h1 class="font-headline-xl text-[clamp(24px,4vw,34px)] leading-tight text-on-surface font-bold">
                            {{ $certification->title }}
                        </h1>
                        <p class="font-body-md text-body-md text-on-surface-variant flex items-center gap-1.5 font-medium mt-1">
                            <span class="material-symbols-outlined text-primary text-[18px]">verified</span>
                            <span>{{ $certification->issuer }}</span>
                        </p>
                    </div>
                </div>

                <!-- Details Section -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8 md:mb-10">
                    <div class="p-4 rounded-2xl bg-surface-container/50 border border-outline-variant/20 flex flex-col gap-1">
                        <span class="font-label-mono text-[11px] text-on-surface-variant uppercase tracking-wider font-semibold">Waktu Penerbitan</span>
                        <span class="font-headline-lg-mobile text-[16px] text-on-surface font-bold">{{ $certification->issue_date->format('F Y') }}</span>
                    </div>

                    @if($certification->credential_id)
                    <div class="p-4 rounded-2xl bg-surface-container/50 border border-outline-variant/20 flex flex-col gap-1">
                        <span class="font-label-mono text-[11px] text-on-surface-variant uppercase tracking-wider font-semibold">Credential ID</span>
                        <span class="font-label-mono text-[14px] text-primary font-bold break-all">{{ $certification->credential_id }}</span>
                    </div>
                    @endif
                </div>

                <!-- Description -->
                @if($certification->description)
                <div class="mb-10">
                    <h2 class="font-label-mono text-[12px] text-on-surface-variant uppercase tracking-widest mb-3 font-semibold pb-2 border-b border-outline-variant/20 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[17px] text-primary">description</span>
                        Tentang Sertifikasi Ini
                    </h2>
                    <div class="prose-content text-[15px] leading-relaxed text-on-surface-variant
                        [&>p]:mb-4 [&>p:last-child]:mb-0
                        [&>strong]:font-semibold [&>strong]:text-on-surface
                        [&>ol]:list-decimal [&>ol]:ml-5 [&>ol]:mb-4 [&>ol]:space-y-1.5
                        [&>ul]:list-disc [&>ul]:ml-5 [&>ul]:mb-4 [&>ul]:space-y-1.5">
                        {!! str($certification->description)->markdown() !!}
                    </div>
                </div>
                @endif

                <!-- Skills Covered -->
                @if(!empty($certification->skills_covered))
                <div class="mb-10">
                    <h2 class="font-label-mono text-[12px] text-on-surface-variant uppercase tracking-widest mb-3 font-semibold pb-2 border-b border-outline-variant/20 flex items-center gap-2">
                        <span class="material-symbols-outlined text-[17px] text-primary">psychology</span>
                        Keahlian yang Diuji &amp; Dipelajari
                    </h2>
                    <div class="flex flex-wrap gap-2 pt-1">
                        @foreach ($certification->skills_covered as $skill)
                        <span class="bg-surface-container text-on-surface font-label-mono text-[12px] font-medium px-3.5 py-1.5 rounded-xl border border-outline-variant/30">
                            {{ $skill }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Actions -->
                <div class="flex flex-wrap items-center gap-3.5 pt-6 border-t border-outline-variant/20">
                    @if($certification->verification_url)
                    <a href="{{ $certification->verification_url }}" target="_blank" rel="noopener noreferrer"
                       class="group bg-primary text-on-primary font-body-md text-[14px] font-semibold px-6 py-3.5 rounded-xl shadow-lg shadow-primary/20 hover:shadow-xl hover:shadow-primary/30 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2 flex-1 sm:flex-none">
                        <span class="material-symbols-outlined text-[19px]">verified_user</span>
                        <span>Verifikasi Kredensial</span>
                        <span class="material-symbols-outlined text-[16px] group-hover:translate-x-0.5 transition-transform">open_in_new</span>
                    </a>
                    @endif

                    @if($pdfUrl)
                    <a href="{{ $pdfUrl }}" target="_blank" rel="noopener noreferrer"
                       class="glass-card border border-outline-variant/30 text-on-surface hover:text-primary font-body-md text-[14px] font-semibold px-6 py-3.5 rounded-xl hover:border-primary/40 hover:bg-primary/5 hover:-translate-y-0.5 transition-all duration-300 flex items-center justify-center gap-2 flex-1 sm:flex-none">
                        <span class="material-symbols-outlined text-[19px]">download</span>
                        <span>Download Dokumen (PDF)</span>
                    </a>
                    @endif
                </div>

            </div>
        </div>
    </div>
</main>
