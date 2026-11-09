<x-layouts.app :title="'404 — Halaman Tidak Ditemukan'">
    <main class="min-h-[75vh] flex items-center justify-center px-margin-mobile md:px-margin-desktop py-24">
        <div class="glass-card border border-outline-variant/20 rounded-3xl p-8 md:p-14 text-center max-w-xl mx-auto shadow-xl relative overflow-hidden">
            <!-- Decorative Glow -->
            <div class="absolute -top-12 -left-12 w-44 h-44 bg-primary/15 rounded-full blur-3xl pointer-events-none"></div>
            <div class="absolute -bottom-12 -right-12 w-44 h-44 bg-secondary/15 rounded-full blur-3xl pointer-events-none"></div>

            <!-- 404 Badge / Terminal -->
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-surface-container border border-outline-variant/30 font-label-mono text-[12px] text-primary mb-6">
                <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                <span>ERROR_CODE: 404_PAGE_NOT_FOUND</span>
            </div>

            <!-- Big 404 Text -->
            <h1 class="font-headline-xl text-[clamp(64px,12vw,96px)] font-bold tracking-tighter leading-none mb-3 text-transparent bg-clip-text bg-gradient-to-r from-primary via-primary-container to-secondary">
                404
            </h1>

            <h2 class="font-headline-lg-mobile text-[22px] font-bold text-on-surface mb-3">
                Oops! Halaman Tidak Ditemukan
            </h2>

            <p class="font-body-md text-[14.5px] text-on-surface-variant leading-relaxed max-w-md mx-auto mb-8">
                Tautan yang Anda tuju mungkin sudah dipindahkan, dihapus, atau terjadi kesalahan pengetikan alamat URL.
            </p>

            <!-- Action Buttons -->
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a wire:navigate href="{{ route('home') }}"
                   class="group bg-primary text-on-primary font-semibold text-[13.5px] px-6 py-3 rounded-xl shadow-lg shadow-primary/25 hover:shadow-xl hover:shadow-primary/35 transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">home</span>
                    <span>Kembali ke Beranda</span>
                </a>

                <a wire:navigate href="{{ route('project') }}"
                   class="glass-card border border-outline-variant/30 text-on-surface font-semibold text-[13.5px] px-6 py-3 rounded-xl hover:border-primary/40 hover:bg-primary/5 transition-all flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">work</span>
                    <span>Lihat Portofolio</span>
                </a>
            </div>
        </div>
    </main>
</x-layouts.app>
