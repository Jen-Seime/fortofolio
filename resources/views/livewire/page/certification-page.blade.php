<!-- Main Content -->
<main id="main" class="flex-grow pt-28 md:pt-36 pb-section-gap max-w-wrap mx-auto px-margin-mobile md:px-margin-desktop w-full">
    <!-- Header -->
    <x-Header.Header
        badge="Credentials &amp; honors"
        title_first="Licenses &amp;"
        title_least="certifications"
        description="Koleksi kredensial profesional dan sertifikasi terverifikasi yang merefleksikan dedikasi saya untuk terus memperdalam keahlian di industri rekayasa perangkat lunak."
    />

    <!-- Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8">
        @forelse ($certifications as $certification)
            <x-CardCertification.CardCertification wire:key="{{ $certification->id }}" :certification="$certification" />
        @empty
            <x-EmptyState.EmptyState class="col-span-full" title="Sertifikasi belum tersedia" description="Belum ada sertifikasi yang ditambahkan. Informasi kredensial akan segera diperbarui." />
        @endforelse
    </div>

    @if($certifications->hasPages())
        <div class="mt-16 flex justify-center">
            {{ $certifications->links('vendor.livewire.custom-pagination') }}
        </div>
    @endif
</main>
