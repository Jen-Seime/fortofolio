{{-- Tombol toggle tema terang / gelap --}}
<button type="button"
        x-data="{ dark: document.documentElement.classList.contains('dark') }"
        @theme-changed.window="dark = $event.detail.dark"
        @click="toggleTheme()"
        :aria-pressed="dark.toString()"
        :title="dark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap'"
        aria-label="Ganti tema"
        {{ $attributes->merge(['class' => 'relative w-10 h-10 shrink-0 rounded-xl grid place-items-center text-on-surface-variant hover:text-primary bg-surface-container/70 hover:bg-surface-container-high border border-outline-variant/30 active:scale-90 transition-all duration-300 overflow-hidden']) }}>
    <span class="material-symbols-outlined text-[20px] absolute transition-all duration-500"
          :class="dark ? 'opacity-0 rotate-90 scale-50' : 'opacity-100 rotate-0 scale-100'">dark_mode</span>
    <span class="material-symbols-outlined icon-fill text-[20px] absolute transition-all duration-500"
          :class="dark ? 'opacity-100 rotate-0 scale-100' : 'opacity-0 -rotate-90 scale-50'">light_mode</span>
</button>
