@props([
    'name' => '',
    'placeholder' => '',
    'title' => ''
])
<div class="space-y-2">
    @if($title)
        <label class="font-mono text-[11px] uppercase tracking-[0.12em] text-on-surface-variant block" for="{{ $name }}">
            {{ $title }}
        </label>
    @endif
    <textarea {{ $attributes->merge([
        'id' => $name,
        'name' => $name,
        'placeholder' => $placeholder,
        'rows' => 5,
        'class' => 'w-full bg-transparent border border-line rounded-[10px] px-4 py-3 font-display text-step-0 text-on-surface placeholder:text-ink-faint focus:outline-none focus:border-blue transition-colors duration-200 resize-y'
    ]) }}></textarea>

    @error($name)
        <span class="text-error font-mono text-[11.5px] flex items-center gap-1 mt-1">
            <span class="material-symbols-outlined text-[13px]">error</span>
            {{ $message }}
        </span>
    @enderror
</div>
