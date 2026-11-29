<!-- Main Content Canvas -->
<main id="main" class="flex-grow pt-28 md:pt-36 pb-section-gap max-w-wrap mx-auto px-margin-mobile md:px-margin-desktop w-full">

    <x-Header.Header
        badge="Get in touch"
        title_first="Let's build something"
        title_least="together"
        description="Punya proyek baru, pertanyaan teknis, peluang kolaborasi, atau sekadar ingin berdiskusi mengenai arsitektur web dan ide-ide kreatif? Kotak masuk saya selalu terbuka."
    />

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

        <!-- Left: details -->
        <div class="lg:col-span-5 flex flex-col gap-10">

            <!-- Direct contact -->
            <div class="reveal">
                <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint mb-5">Direct communication</p>

                <dl class="border-t border-line">
                    @if($contact?->email)
                    <div class="py-5 border-b border-line">
                        <dt class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint">Email</dt>
                        <dd class="flex items-baseline justify-between gap-4 mt-2">
                            <a href="mailto:{{ $contact->email }}" class="font-display text-step-0 text-on-surface hover:text-blue transition-colors duration-200 break-all">{{ $contact->email }}</a>
                            <button type="button" @click="copyToClipboard('{{ $contact->email }}', 'Email')"
                                class="font-mono text-[12px] text-ink-faint hover:text-blue transition-colors duration-200 shrink-0 cursor-pointer">
                                Salin
                            </button>
                        </dd>
                    </div>
                    @endif

                    @if($contact?->address)
                    <div class="py-5 border-b border-line">
                        <dt class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint">Lokasi</dt>
                        <dd class="font-display text-step-0 text-on-surface mt-2">{{ $contact->address }}</dd>
                    </div>
                    @endif
                </dl>
            </div>

            <!-- Socials -->
            <div class="reveal" style="--delay: 0.06s">
                <p class="font-mono text-[11px] uppercase tracking-[0.14em] text-ink-faint mb-5">Social profiles</p>
                <p class="font-display text-step-0 text-on-surface-variant leading-[1.6] measure mb-5">
                    Ikuti aktivitas kode, kontribusi open source, dan kabar terbaru saya di jejaring sosial.
                </p>

                <div class="flex flex-wrap items-center gap-x-6 gap-y-3">
                    @if($contact?->github)
                    <a href="{{ $contact->github }}" target="_blank" rel="noopener noreferrer"
                        class="font-mono text-[12px] text-on-surface-variant hover:text-blue transition-colors duration-200">GitHub</a>
                    @endif
                    @if($contact?->linkedin)
                    <a href="{{ $contact->linkedin }}" target="_blank" rel="noopener noreferrer"
                        class="font-mono text-[12px] text-on-surface-variant hover:text-blue transition-colors duration-200">LinkedIn</a>
                    @endif
                    @if($contact?->instagram)
                    <a href="{{ $contact->instagram }}" target="_blank" rel="noopener noreferrer"
                        class="font-mono text-[12px] text-on-surface-variant hover:text-blue transition-colors duration-200">Instagram</a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right: form -->
        <div class="lg:col-span-7 relative reveal" style="--delay: 0.1s">
            @if(session()->has('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition.opacity.duration.500ms
                     class="fixed bottom-6 right-6 z-50 bg-surface-container-lowest border border-line rounded-2xl p-4 flex items-start gap-3 shadow-[0_18px_40px_-28px_rgba(20,22,26,0.5)] max-w-md">
                    <span class="status-dot mt-1.5 shrink-0"></span>
                    <div>
                        <h4 class="font-mono text-[12px] uppercase tracking-[0.12em] text-on-surface mb-1">Pesan terkirim</h4>
                        <p class="font-display text-step-0 text-on-surface-variant">{{ session()->get('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session()->has('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)" x-transition.opacity.duration.500ms
                     class="fixed bottom-6 right-6 z-50 bg-surface-container-lowest border border-error/40 rounded-2xl p-4 flex items-start gap-3 shadow-[0_18px_40px_-28px_rgba(20,22,26,0.5)] max-w-md">
                    <span class="material-symbols-outlined text-error mt-0.5 text-[18px]">error</span>
                    <div>
                        <h4 class="font-mono text-[12px] uppercase tracking-[0.12em] text-on-surface mb-1">Pengiriman gagal</h4>
                        <p class="font-display text-step-0 text-on-surface-variant">{{ session()->get('error') }}</p>
                    </div>
                </div>
            @endif

            <div class="border border-line rounded-[14px] p-6 md:p-10">
                <h3 class="font-display text-step-1 font-semibold tracking-[-0.03em] text-on-surface">Kirim pesan langsung</h3>
                <p class="font-display text-step-0 text-on-surface-variant mt-2 mb-8">Isi formulir di bawah ini dan saya akan merespons secepat mungkin.</p>

                <form wire:submit.prevent="kirimPesan" class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <x-Input.Input
                            wire:model="kontak.name"
                            title="Nama lengkap"
                            name="kontak.name"
                            placeholder="e.g. John Doe"
                            type="text"
                        />

                        <x-Input.Input
                            wire:model="kontak.email"
                            title="Alamat email"
                            name="kontak.email"
                            placeholder="e.g. john@example.com"
                            type="email"
                        />
                    </div>

                    <x-Input.Input
                        wire:model="kontak.subject"
                        title="Subjek"
                        name="kontak.subject"
                        placeholder="e.g. Kolaborasi project web app"
                        type="text"
                    />

                    <x-TextArea.TextArea
                        wire:model="kontak.message"
                        title="Pesan Anda"
                        name="kontak.message"
                        placeholder="Ceritakan detail proyek atau hal yang ingin didiskusikan..."
                    />

                    <div class="pt-2 flex justify-end">
                        <x-Button.Button title="Kirim pesan" icon="send" type="submit" />
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
