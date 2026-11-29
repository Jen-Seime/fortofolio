<!-- Footer -->
<footer class="w-full mt-auto border-t border-line bg-background">
    <div class="max-w-wrap mx-auto px-margin-mobile md:px-margin-desktop py-10 md:py-12 flex flex-col md:flex-row justify-between items-center gap-6">

        <!-- Brand & Copyright -->
        <div class="flex flex-col sm:flex-row items-center gap-3 text-center sm:text-left order-2 md:order-1">
            <span class="font-display text-[15px] font-semibold tracking-[-0.03em] text-on-surface">
                Jen<span class="text-blue">Seime</span>
            </span>
            <span class="hidden sm:inline text-line">/</span>
            <p class="font-mono text-[12px] text-on-surface-variant">
                &copy; {{ date('Y') }} Nyoman Adi Putra. Built with precision.
            </p>
        </div>

        <!-- Social Links -->
        <div class="flex items-center gap-2 order-1 md:order-2">
            @if(!empty($github))
            <a href="{{ $github }}" target="_blank" rel="noopener noreferrer"
               aria-label="GitHub"
               class="w-11 h-11 grid place-items-center rounded-full border border-line text-on-surface-variant hover:text-ink hover:border-ink transition-colors duration-200">
                <i class="fa-brands fa-github text-[16px]"></i>
            </a>
            @endif

            @if(!empty($linkedin))
            <a href="{{ $linkedin }}" target="_blank" rel="noopener noreferrer"
               aria-label="LinkedIn"
               class="w-11 h-11 grid place-items-center rounded-full border border-line text-on-surface-variant hover:text-ink hover:border-ink transition-colors duration-200">
                <i class="fa-brands fa-linkedin-in text-[16px]"></i>
            </a>
            @endif

            @if(!empty($instagram))
            <a href="{{ $instagram }}" target="_blank" rel="noopener noreferrer"
               aria-label="Instagram"
               class="w-11 h-11 grid place-items-center rounded-full border border-line text-on-surface-variant hover:text-ink hover:border-ink transition-colors duration-200">
                <i class="fa-brands fa-instagram text-[16px]"></i>
            </a>
            @endif

            @if(!empty($email))
            <a href="mailto:{{ $email }}"
               aria-label="Email"
               class="w-11 h-11 grid place-items-center rounded-full border border-line text-on-surface-variant hover:text-ink hover:border-ink transition-colors duration-200">
                <span class="material-symbols-outlined text-[18px]">mail</span>
            </a>
            @endif
        </div>
    </div>
</footer>
