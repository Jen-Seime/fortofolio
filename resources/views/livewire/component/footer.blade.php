<!-- Footer -->
<footer class="w-full mt-auto border-t border-outline-variant/20 bg-surface/50 backdrop-blur-xl relative z-10 transition-colors duration-300">
    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop py-8 md:py-12 flex flex-col md:flex-row justify-between items-center gap-6">

        <!-- Brand & Copyright -->
        <div class="flex flex-col sm:flex-row items-center gap-3 text-center sm:text-left order-2 md:order-1">
            <span class="font-headline-lg font-bold text-on-surface text-[17px] tracking-tight">
                Jen<span class="text-primary">Seime</span>
            </span>
            <span class="hidden sm:inline text-outline-variant/50">•</span>
            <p class="font-label-mono text-label-mono text-on-surface-variant/80">
                &copy; {{ date('Y') }} Nyoman Adi Putra. Crafted with precision &amp; passion.
            </p>
        </div>

        <!-- Social Links -->
        <div class="flex items-center gap-3 order-1 md:order-2">
            @if(!empty($github))
            <a href="{{ $github }}" target="_blank" rel="noopener noreferrer"
               aria-label="GitHub"
               class="w-10 h-10 rounded-xl bg-surface-container/60 hover:bg-primary/10 border border-outline-variant/20 hover:border-primary/30 flex items-center justify-center text-on-surface-variant hover:text-primary transition-all duration-300 hover:-translate-y-0.5">
                <i class="fa-brands fa-github text-[17px]"></i>
            </a>
            @endif

            @if(!empty($linkedin))
            <a href="{{ $linkedin }}" target="_blank" rel="noopener noreferrer"
               aria-label="LinkedIn"
               class="w-10 h-10 rounded-xl bg-surface-container/60 hover:bg-primary/10 border border-outline-variant/20 hover:border-primary/30 flex items-center justify-center text-on-surface-variant hover:text-primary transition-all duration-300 hover:-translate-y-0.5">
                <i class="fa-brands fa-linkedin-in text-[17px]"></i>
            </a>
            @endif

            @if(!empty($instagram))
            <a href="{{ $instagram }}" target="_blank" rel="noopener noreferrer"
               aria-label="Instagram"
               class="w-10 h-10 rounded-xl bg-surface-container/60 hover:bg-primary/10 border border-outline-variant/20 hover:border-primary/30 flex items-center justify-center text-on-surface-variant hover:text-primary transition-all duration-300 hover:-translate-y-0.5">
                <i class="fa-brands fa-instagram text-[17px]"></i>
            </a>
            @endif

            @if(!empty($email))
            <a href="mailto:{{ $email }}"
               aria-label="Email"
               class="w-10 h-10 rounded-xl bg-surface-container/60 hover:bg-primary/10 border border-outline-variant/20 hover:border-primary/30 flex items-center justify-center text-on-surface-variant hover:text-primary transition-all duration-300 hover:-translate-y-0.5">
                <span class="material-symbols-outlined text-[19px]">mail</span>
            </a>
            @endif
        </div>
    </div>
</footer>
