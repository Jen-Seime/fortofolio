@props([
    'title' => '',
    'description' => '',
    'icon' => 'folder_open',
    'class' => ''
])

<!-- Empty State -->
<div class="glass-card {{ $class }} border border-outline-variant/20 rounded-3xl p-10 md:p-14 text-center w-full max-w-2xl mx-auto my-6">
    <div class="w-16 h-16 mx-auto mb-5 rounded-2xl bg-primary/10 border border-primary/20 flex items-center justify-center text-primary shadow-inner">
        <span class="material-symbols-outlined text-3xl">{{ $icon }}</span>
    </div>
    <h3 class="text-on-surface font-bold text-[20px] mb-2 font-headline-lg-mobile">{{ $title }}</h3>
    <p class="text-on-surface-variant text-[14px] leading-relaxed max-w-md mx-auto">{{ $description }}</p>
</div>
