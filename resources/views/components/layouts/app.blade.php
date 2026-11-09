<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f9f9f9">

    <title>{{ $title ?? 'Jen Seime — Full Stack Developer' }}</title>
    <meta name="description" content="{{ $description ?? 'Portofolio Profesional Jen Seime - Full Stack Web Developer & Software Engineer.' }}">
    <meta property="og:title" content="{{ $title ?? 'Jen Seime — Full Stack Developer' }}">
    <meta property="og:description" content="{{ $description ?? 'Portofolio Profesional Jen Seime - Full Stack Web Developer & Software Engineer.' }}">
    <meta property="og:image" content="{{ asset('profil.jpg') }}">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">

    {{-- Terapkan tema sebelum render agar tidak berkedip (default: terang) --}}
    <script>
        (function () {
            var apply = function () {
                var dark = localStorage.getItem('theme') === 'dark';
                document.documentElement.classList.toggle('dark', dark);
                var meta = document.querySelector('meta[name="theme-color"]');
                if (meta) meta.setAttribute('content', dark ? '#0b0d12' : '#f9f9f9');
            };
            apply();
            document.addEventListener('livewire:navigated', apply);
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="icon" type="image/png" href="{{ asset('profil.jpg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&family=JetBrains+Mono:wght@100..800&family=Space+Grotesk:wght@300..700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    <!-- Material Symbols -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <script src="https://unpkg.com/typeit@8.8.7/dist/index.umd.js"></script>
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

    <!-- Background decoration -->
    <div class="fixed inset-0 pointer-events-none -z-10" aria-hidden="true">
        <div class="absolute inset-x-0 top-0 h-[70vh] bg-grid"></div>
        <div class="absolute top-[-15%] left-[-10%] w-[55%] h-[55%] rounded-full bg-primary/10 dark:bg-primary/[0.07] blur-[120px]"></div>
        <div class="absolute bottom-[-15%] right-[-10%] w-[50%] h-[50%] rounded-full bg-secondary/10 dark:bg-tertiary/[0.06] blur-[120px]"></div>
    </div>

    <x-layouts.navigasi />

    {{ $slot }}

    @livewire('component.footer')

    <!-- Global Toast Notification -->
    <div x-show="toast.show"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-3 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-3 scale-95"
         class="fixed bottom-6 right-6 z-[100] max-w-sm flex items-center gap-3 px-4 py-3 rounded-2xl glass-card bg-surface/95 border border-outline-variant/30 shadow-2xl backdrop-blur-xl"
         x-cloak>
        <div class="w-8 h-8 rounded-xl bg-primary/15 text-primary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[18px]">check</span>
        </div>
        <div class="flex-1 min-w-0 pr-2">
            <p class="font-body-sm text-[13px] font-semibold text-on-surface leading-tight" x-text="toast.message"></p>
        </div>
        <button @click="toast.show = false" class="text-on-surface-variant hover:text-on-surface cursor-pointer">
            <span class="material-symbols-outlined text-[16px]">close</span>
        </button>
    </div>

    <script>
        function homeAnimations() {
            return {
                init() {
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                entry.target.querySelectorAll('.scroll-reveal-item').forEach(item => {
                                    item.classList.add('is-visible');
                                });
                            }
                        });
                    }, {
                        threshold: 0.15,
                        rootMargin: '0px 0px -50px 0px'
                    });

                    document.querySelectorAll('.scroll-reveal').forEach(section => {
                        observer.observe(section);
                    });
                }
            }
        }

        function counter(target) {
            return {
                display: 0,
                init() {
                    const duration = 2000;
                    const start = performance.now();

                    const step = (timestamp) => {
                        const progress = Math.min((timestamp - start) / duration, 1);
                        const eased = 1 - Math.pow(1 - progress, 3);
                        this.display = Math.floor(eased * target);
                        if (progress < 1) {
                            requestAnimationFrame(step);
                        }
                    };

                    const observer = new IntersectionObserver((entries) => {
                        if (entries[0].isIntersecting) {
                            requestAnimationFrame(step);
                            observer.disconnect();
                        }
                    }, {
                        threshold: 0.5
                    });

                    observer.observe(this.$el);
                }
            }
        }

        // Toggle tema terang/gelap, disimpan di localStorage
        window.toggleTheme = function () {
            const root = document.documentElement;
            root.classList.add('theme-transition');
            const dark = !root.classList.contains('dark');
            root.classList.toggle('dark', dark);
            localStorage.setItem('theme', dark ? 'dark' : 'light');
            const meta = document.querySelector('meta[name="theme-color"]');
            if (meta) meta.setAttribute('content', dark ? '#0b0d12' : '#f9f9f9');
            window.dispatchEvent(new CustomEvent('theme-changed', { detail: { dark } }));
            setTimeout(() => root.classList.remove('theme-transition'), 400);
        };

        // Helper Salin ke Clipboard dengan Toast Notifikasi
        window.copyToClipboard = function (text, label = 'Teks') {
            if (!text) return;
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(() => {
                    window.dispatchEvent(new CustomEvent('show-toast', {
                        detail: { message: `${label} berhasil disalin ke clipboard!` }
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
                    detail: { message: `${label} berhasil disalin ke clipboard!` }
                }));
            } catch (err) {
                console.error('Gagal menyalin', err);
            }
            document.body.removeChild(input);
        }
    </script>
</body>

</html>
