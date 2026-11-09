<!-- Main Content Canvas -->
<main class="relative z-10 pt-24 md:pt-28 pb-section-gap max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop w-full">
    <!-- Page Header -->
    <x-Header.Header
        badge="Get in Touch"
        title_first="Let's Build Something"
        title_least="Together"
        description="Punya proyek baru, pertanyaan teknis, peluang kolaborasi, atau sekadar ingin berdiskusi mengenai arsitektur web dan ide-ide kreatif? Kotak masuk saya selalu terbuka."
    />

    <!-- Bento Grid Layout for Contact Section -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Left Column: Context & Details (Col Span 5) -->
        <div class="lg:col-span-5 flex flex-col gap-6">

            <!-- Contact Info Card (Glass) -->
            <div class="glass-card border border-outline-variant/20 rounded-3xl p-6 md:p-8 relative overflow-hidden group shadow-sm">
                <div class="flex items-center gap-2 mb-6">
                    <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                    <h3 class="font-label-mono text-[12px] text-primary uppercase tracking-widest font-semibold">Direct Communication</h3>
                </div>

                <div class="space-y-3.5 relative z-10">
                    @if($contact?->email)
                    <div class="group/item relative flex items-start gap-4 rounded-2xl border border-outline-variant/20 bg-surface-container/50 p-4 transition-all duration-300 hover:border-primary/40">
                        <a href="mailto:{{ $contact->email }}" class="w-11 h-11 rounded-xl bg-primary/10 text-primary border border-primary/20 flex items-center justify-center shrink-0 transition-all duration-300 hover:bg-primary hover:text-on-primary">
                            <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">mail</span>
                        </a>
                        <div class="min-w-0 flex-1">
                            <p class="font-label-mono text-[11px] uppercase tracking-wider text-on-surface-variant font-medium mb-0.5">Email Address</p>
                            <a href="mailto:{{ $contact->email }}" class="font-body-md text-body-md text-on-surface font-semibold break-all hover:text-primary transition-colors block">{{ $contact->email }}</a>
                        </div>
                        <button type="button" @click="copyToClipboard('{{ $contact->email }}', 'Email')"
                            title="Salin alamat email"
                            class="w-9 h-9 rounded-lg bg-surface-container hover:bg-primary/10 hover:text-primary text-on-surface-variant flex items-center justify-center transition-colors shrink-0 cursor-pointer">
                            <span class="material-symbols-outlined text-[17px]">content_copy</span>
                        </button>
                    </div>
                    @endif

                    @if($contact?->address)
                    <div class="group/item relative flex items-start gap-4 rounded-2xl border border-outline-variant/20 bg-surface-container/50 p-4 transition-all duration-300 hover:border-secondary/40 hover:bg-secondary/5">
                        <div class="w-11 h-11 rounded-xl bg-secondary/10 text-secondary border border-secondary/20 flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">location_on</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-label-mono text-[11px] uppercase tracking-wider text-on-surface-variant font-medium mb-0.5">Location</p>
                            <p class="font-body-md text-body-md text-on-surface font-semibold">{{ $contact->address }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Socials Card -->
            <div class="glass-card border border-outline-variant/20 rounded-3xl p-6 md:p-8 shadow-sm">
                <div class="flex items-center gap-2 mb-4">
                    <span class="w-2 h-2 rounded-full bg-secondary"></span>
                    <h3 class="font-label-mono text-[12px] text-secondary uppercase tracking-widest font-semibold">Social Profiles</h3>
                </div>
                <p class="text-[14px] text-on-surface-variant leading-relaxed mb-6">
                    Ikuti aktivitas kode, kontribusi open source, dan kabar terbaru saya di jejaring sosial.
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    @if($contact?->github)
                    <a href="{{ $contact->github }}" target="_blank" rel="noopener noreferrer" aria-label="GitHub"
                        class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container/70 hover:bg-primary/10 border border-outline-variant/20 hover:border-primary/30 text-on-surface-variant hover:text-primary transition-all duration-300 hover:-translate-y-0.5 font-label-mono text-[12px] font-medium">
                        <i class="fa-brands fa-github text-[16px]"></i>
                        <span>GitHub</span>
                    </a>
                    @endif
                    @if($contact?->linkedin)
                    <a href="{{ $contact->linkedin }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"
                        class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container/70 hover:bg-primary/10 border border-outline-variant/20 hover:border-primary/30 text-on-surface-variant hover:text-primary transition-all duration-300 hover:-translate-y-0.5 font-label-mono text-[12px] font-medium">
                        <i class="fa-brands fa-linkedin-in text-[16px]"></i>
                        <span>LinkedIn</span>
                    </a>
                    @endif
                    @if($contact?->instagram)
                    <a href="{{ $contact->instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                        class="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-surface-container/70 hover:bg-primary/10 border border-outline-variant/20 hover:border-primary/30 text-on-surface-variant hover:text-primary transition-all duration-300 hover:-translate-y-0.5 font-label-mono text-[12px] font-medium">
                        <i class="fa-brands fa-instagram text-[16px]"></i>
                        <span>Instagram</span>
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column: The Form (Col Span 7) -->
        <div class="lg:col-span-7 relative">
            @if(session()->has('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition.opacity.duration.500ms
                     class="fixed bottom-6 right-6 z-50 glass-card bg-surface/95 border border-emerald-500/30 rounded-2xl p-4 flex items-start gap-3 shadow-xl max-w-md">
                    <span class="material-symbols-outlined text-emerald-500 mt-0.5">check_circle</span>
                    <div>
                        <h4 class="font-label-mono text-[13px] font-bold text-on-surface mb-0.5">Pesan Berhasil Terkirim</h4>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ session()->get('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session()->has('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition.opacity.duration.500ms
                     class="fixed bottom-6 right-6 z-50 glass-card bg-surface/95 border border-error/40 rounded-2xl p-4 flex items-start gap-3 shadow-xl max-w-md">
                    <span class="material-symbols-outlined text-error mt-0.5">error</span>
                    <div>
                        <h4 class="font-label-mono text-[13px] font-bold text-on-surface mb-0.5">Pengiriman Gagal</h4>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ session()->get('error') }}</p>
                    </div>
                </div>
            @endif

            <!-- Form Container (Glass) -->
            <div class="glass-card border border-outline-variant/20 rounded-3xl p-6 md:p-10 shadow-sm relative">
                <div class="mb-6">
                    <h3 class="font-headline-lg-mobile text-[20px] font-bold text-on-surface">Kirim Pesan Langsung</h3>
                    <p class="text-[14px] text-on-surface-variant mt-1">Isi formulir di bawah ini dan saya akan merespons secepat mungkin.</p>
                </div>

                <form wire:submit.prevent="kirimPesan" class="space-y-5 relative z-10">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Name Input -->
                        <x-Input.Input
                            wire:model="kontak.name"
                            title="Nama Lengkap"
                            name="kontak.name"
                            placeholder="e.g. John Doe"
                            type="text"
                        />

                        <!-- Email Input -->
                        <x-Input.Input
                            wire:model="kontak.email"
                            title="Alamat Email"
                            name="kontak.email"
                            placeholder="e.g. john@example.com"
                            type="email"
                        />
                    </div>

                    <!-- Subject Input -->
                    <x-Input.Input
                        wire:model="kontak.subject"
                        title="Subjek"
                        name="kontak.subject"
                        placeholder="e.g. Kolaborasi Project Web App"
                        type="text"
                    />

                    <!-- Message Input -->
                    <x-TextArea.TextArea
                        wire:model="kontak.message"
                        title="Pesan Anda"
                        name="kontak.message"
                        placeholder="Ceritakan detail proyek atau hal yang ingin didiskusikan..."
                    />

                    <!-- Submit Action -->
                    <div class="pt-2 flex justify-end">
                        <x-Button.Button title="Kirim Pesan" icon="send" type="submit" />
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
