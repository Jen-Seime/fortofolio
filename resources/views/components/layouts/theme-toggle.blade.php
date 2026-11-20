{{-- Tombol toggle tema terang / gelap --}}
<button type="button"
        x-data="{ dark: document.documentElement.dataset.theme === 'dark' }"
        @theme-changed.window="dark = $event.detail.dark"
        @click="toggleTheme()"
        :aria-pressed="dark.toString()"
        :title="dark ? 'Ganti ke mode terang' : 'Ganti ke mode gelap'"
        aria-label="Ganti tema"
        {{ $attributes->merge(['class' => 'relative w-11 h-11 shrink-0 grid place-items-center rounded-full border border-line text-on-surface-variant hover:text-ink hover:border-ink active:scale-95 transition-all duration-200 overflow-hidden']) }}>
    <span class="material-symbols-outlined text-[18px] absolute transition-all duration-300"
          :class="dark ? 'opacity-0 rotate-90 scale-50' : 'opacity-100 rotate-0 scale-100'">dark_mode</span>
    <span class="material-symbols-outlined icon-fill text-[18px] absolute transition-all duration-300"
          :class="dark ? 'opacity-100 rotate-0 scale-100' : 'opacity-0 -rotate-90 scale-50'">light_mode</span>
</button>
