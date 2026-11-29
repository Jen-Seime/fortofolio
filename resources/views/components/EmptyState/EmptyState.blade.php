@props([
    'title' => '',
    'description' => '',
    'icon' => 'folder_open',
    'class' => ''
])

<!-- Empty State -->
<div class="{{ $class }} border border-line rounded-[14px] p-10 md:p-14 text-center w-full max-w-2xl mx-auto my-6">
    <div class="w-12 h-12 mx-auto mb-5 rounded-[10px] border border-line flex items-center justify-center text-on-surface-variant">
        <span class="material-symbols-outlined text-[22px]">{{ $icon }}</span>
    </div>
    <h3 class="font-display text-step-1 font-semibold tracking-[-0.02em] text-on-surface mb-2">{{ $title }}</h3>
    <p class="font-display text-step-0 text-on-surface-variant leading-[1.6] max-w-md mx-auto">{{ $description }}</p>
</div>
