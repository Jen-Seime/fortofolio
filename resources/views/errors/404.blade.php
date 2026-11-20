<x-layouts.app :title="'404 — Halaman Tidak Ditemukan'">
    <main id="main" class="flex-grow min-h-[70vh] flex items-center justify-center px-margin-mobile md:px-margin-desktop py-24">
        <div class="border border-line rounded-[14px] p-8 md:p-14 text-center max-w-xl mx-auto w-full">

            <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint mb-6">
                Error 404 / Page not found
            </p>

            <h1 class="font-display text-step-4 font-semibold tracking-[-0.045em] leading-[0.96] text-on-surface">
                404
            </h1>

            <h2 class="font-display text-step-1 font-semibold tracking-[-0.03em] text-on-surface mt-6">
                Halaman tidak ditemukan
            </h2>

            <p class="font-display text-step-0 text-on-surface-variant leading-[1.6] max-w-md mx-auto mt-4 mb-8">
                Tautan yang Anda tuju mungkin sudah dipindahkan, dihapus, atau terjadi kesalahan pengetikan alamat URL.
            </p>

            <div class="flex flex-wrap items-center justify-center gap-3">
                <a wire:navigate href="{{ route('home') }}" class="btn btn--primary">
                    Kembali ke beranda
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>

                <a wire:navigate href="{{ route('project') }}" class="btn btn--ghost">
                    Lihat portofolio
                </a>
            </div>
        </div>
    </main>
</x-layouts.app>
