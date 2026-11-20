<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#F4F5F2">

    <title>{{ $title ?? 'Jen Seime — Full Stack Developer' }}</title>
    <meta name="description" content="{{ $description ?? 'Portofolio Profesional Jen Seime - Full Stack Web Developer & Software Engineer.' }}">
    <meta property="og:title" content="{{ $title ?? 'Jen Seime — Full Stack Developer' }}">
    <meta property="og:description" content="{{ $description ?? 'Portofolio Profesional Jen Seime - Full Stack Web Developer & Software Engineer.' }}">
    <meta property="og:image" content="{{ asset('profil.jpg') }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">

    {{-- Terapkan tema sebelum CSS agar tidak ada kedipan (spec Dark Mode §3) --}}
    <script>
        (function () {
            // Dipakai ulang setelah wire:navigate, karena morf Livewire menimpa <html>
            // dengan markup server yang tidak punya data-theme (bikin balik ke terang).
            window.applyTheme = function () {
                var theme;
                try {
                    var saved = localStorage.getItem('theme');
                    theme = saved || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
                } catch (e) {
                    theme = 'light';
                }
                document.documentElement.dataset.theme = theme;

                var meta = document.querySelector('meta[name="theme-color"]');
                if (meta) meta.setAttribute('content', theme === 'dark' ? '#121418' : '#F4F5F2');

                // Sinkronkan ikon tombol toggle setelah navigasi
                window.dispatchEvent(new CustomEvent('theme-changed', { detail: { dark: theme === 'dark' } }));

                return theme;
            };

            window.applyTheme();
            document.addEventListener('livewire:navigated', window.applyTheme);
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="icon" type="image/png" href="{{ asset('profil.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Material Symbols -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
</head>

<body class="bg-background text-on-background min-h-screen flex flex-col relative overflow-x-hidden font-body-md text-body-md"
      x-data="{
          toast: { show: false, message: '', type: 'success' },
          showToast(msg, type = 'success') {
              this.toast.message = msg;
              this.toast.type = type;
              this.toast.show = true;
              setTimeout(() => this.toast.show = false, 3500);
          }
      }"
      @show-toast.window="showToast($event.detail.message, $event.detail.type || 'success')">

    <!-- Skip link (spec §7) -->
    <a href="#main"
       class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[200] focus:px-4 focus:py-2.5 focus:rounded-full focus:bg-ink focus:text-paper focus:font-label-mono focus:text-[13px]">
        Lewati ke konten utama
    </a>

    <!-- Background decoration -->
    <div class="fixed inset-0 pointer-events-none -z-10" aria-hidden="true">
        <div class="absolute inset-x-0 top-0 h-[70vh] bg-grid"></div>
    </div>

    <x-layouts.navigasi />

    {{ $slot }}

    @livewire('component.footer')

    <!-- Global Toast Notification -->
    <div x-show="toast.show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-3"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-3"
         class="fixed bottom-6 right-6 z-[100] max-w-sm flex items-center gap-3 px-4 py-3 rounded-2xl bg-surface-container-lowest border border-line shadow-[0_18px_40px_-28px_rgba(20,22,26,0.5)]"
         x-cloak>
        <span class="status-dot shrink-0"></span>
        <p class="flex-1 min-w-0 font-label-mono text-[12.5px] text-on-surface leading-snug" x-text="toast.message"></p>
        <button @click="toast.show = false" aria-label="Tutup notifikasi" class="text-on-surface-variant hover:text-on-surface cursor-pointer">
            <span class="material-symbols-outlined text-[16px]">close</span>
        </button>
    </div>

    <script>
        // Reveal on scroll (spec §6): threshold 0.12, rootMargin 0 0 -12% 0, unobserve setelah tampil
        function initReveal(root = document) {
            if (!root || typeof root.querySelectorAll !== 'function') return;

            const targets = root.querySelectorAll('.reveal:not(.is-in), .scroll-reveal .scroll-reveal-item:not(.is-visible)');
            if (!targets.length) return;

            if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                targets.forEach((el) => el.classList.add(el.classList.contains('reveal') ? 'is-in' : 'is-visible'));
                return;
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add(entry.target.classList.contains('reveal') ? 'is-in' : 'is-visible');
                    observer.unobserve(entry.target);
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -12% 0px' });

            targets.forEach((el) => observer.observe(el));
        }

        document.addEventListener('DOMContentLoaded', () => initReveal());
        document.addEventListener('livewire:navigated', () => initReveal());

        // Livewire mengganti markup saat wire:init / filter berjalan, jadi elemen .reveal
        // yang baru disisipkan harus di-observe ulang agar tidak tertinggal transparan.
        const onLivewireReady = (cb) => {
            if (window.Livewire) cb();
            else document.addEventListener('livewire:init', cb, { once: true });
        };

        onLivewireReady(() => {
            Livewire.hook('morph.updated', ({ el }) => initReveal(el));
            Livewire.hook('morphed', ({ el }) => initReveal(el));
        });

        // Toggle tema terang/gelap lewat data-theme, disimpan di localStorage (spec Dark Mode §3)
        window.toggleTheme = function () {
            const root = document.documentElement;
            const dark = root.dataset.theme !== 'dark';
            root.dataset.theme = dark ? 'dark' : 'light';
            try { localStorage.setItem('theme', root.dataset.theme); } catch (e) {}
            const meta = document.querySelector('meta[name="theme-color"]');
            if (meta) meta.setAttribute('content', dark ? '#121418' : '#F4F5F2');
            window.dispatchEvent(new CustomEvent('theme-changed', { detail: { dark } }));
        };

        // Tema juga harus bertahan saat Livewire menimpa markup (wire:init / filter)
        document.addEventListener('livewire:init', () => {
            Livewire.hook('morphed', () => {
                if (typeof window.applyTheme === 'function') window.applyTheme();
            });
        });

        // Helper Salin ke Clipboard dengan Toast Notifikasi
        window.copyToClipboard = function (text, label = 'Teks') {
            if (!text) return;
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(() => {
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { message: `${label} disalin ke clipboard` }
                    }));
                }).catch(() => fallbackCopy(text, label));
            } else {
                fallbackCopy(text, label);
            }
        };

        function fallbackCopy(text, label) {
            const input = document.createElement('textarea');
            input.value = text;
            input.style.position = 'fixed';
            input.style.opacity = '0';
            document.body.appendChild(input);
            input.select();
            try {
                document.execCommand('copy');
                window.dispatchEvent(new CustomEvent('show-toast', {
                    detail: { message: `${label} disalin ke clipboard` }
                }));
            } catch (err) {
                console.error('Gagal menyalin', err);
            }
            document.body.removeChild(input);
        }
    </script>
</body>

</html>
