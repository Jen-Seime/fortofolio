@props([
    'name' => '',
    'type' => 'text',
    'placeholder' => '',
    'title' => ''
])
<div class="space-y-2">
    @if($title)
        <label class="font-label-mono text-[12px] uppercase tracking-wider text-on-surface-variant font-medium block" for="{{ $name }}">
            {{ $title }}
        </label>
    @endif
    <input {{ $attributes->merge([
        'id' => $name,
        'name' => $name,
        'type' => $type,
        'placeholder' => $placeholder,
        'class' => 'w-full bg-surface-container/60 border border-outline-variant/30 rounded-xl px-4 py-3 font-body-md text-body-md text-on-surface placeholder:text-outline-variant/70 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all duration-200'
    ]) }} />

    @error($name)
        <span class="text-error font-label-mono text-xs flex items-center gap-1 mt-1">
            <span class="material-symbols-outlined text-[14px]">error</span>
            {{ $message }}
        </span>
    @enderror
</div>
