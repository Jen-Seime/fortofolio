{{-- Tombol toggle tema terang / gelap (vanilla JS, tanpa Alpine) --}}
{{-- Ikon dikontrol CSS lewat .dark di <html>, tidak perlu JS untuk state --}}
<button type="button"
        onclick="toggleDarkMode()"
        aria-label="Ganti tema"
        {{ $attributes->merge(['class' => 'theme-toggle relative w-11 h-11 shrink-0 grid place-items-center rounded-full border border-line text-on-surface-variant hover:text-ink hover:border-ink active:scale-95 transition-all duration-200 cursor-pointer overflow-hidden']) }}>
    {{-- Moon: tampil saat light mode --}}
    <span class="material-symbols-outlined text-[18px] absolute toggle-icon toggle-moon transition-all duration-300"
          aria-hidden="true">dark_mode</span>
    {{-- Sun: tampil saat dark mode --}}
    <span class="material-symbols-outlined icon-fill text-[18px] absolute toggle-icon toggle-sun transition-all duration-300"
          aria-hidden="true">light_mode</span>
</button>
