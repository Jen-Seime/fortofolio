<!-- Main Content -->
<main class="pt-24 md:pt-28 pb-section-gap max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop w-full">
    <!-- Page Header -->
    <div class="mb-10 md:mb-14 text-center md:text-left max-w-3xl">
        <div class="inline-flex items-center gap-2 bg-primary/10 border border-primary/20 text-primary font-label-mono text-label-mono px-4 py-1.5 rounded-full mb-4 skill-fade-in" style="--delay: 0.05s">
            <span class="material-symbols-outlined text-[15px]">verified</span>
            Credentials &amp; Honors
        </div>
        <h1 class="font-headline-xl text-[clamp(28px,5vw,44px)] text-on-surface mb-3 skill-fade-in tracking-tight font-bold" style="--delay: 0.1s">
            Licenses &amp; <span class="text-primary">Certifications</span>
        </h1>
        <p class="font-body-md text-[15px] text-on-surface-variant max-w-2xl skill-fade-in leading-relaxed" style="--delay: 0.2s">
            Koleksi kredensial profesional dan sertifikasi terverifikasi yang merefleksikan dedikasi saya untuk terus memperdalam keahlian di industri rekayasa perangkat lunak.
        </p>
    </div>

    <!-- Certificates Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($certifications as $certification)
            <x-CardCertification.CardCertification :certification="$certification" />
        @empty
            <x-EmptyState.EmptyState class="col-span-full" title="Sertifikasi Belum Tersedia" description="Belum ada sertifikasi yang ditambahkan. Informasi kredensial akan segera diperbarui." />
        @endforelse
    </div>

    @if($certifications->hasPages())
        <div class="mt-14 flex justify-center">
            {{ $certifications->links('vendor.livewire.custom-pagination') }}
        </div>
    @endif
</main>
