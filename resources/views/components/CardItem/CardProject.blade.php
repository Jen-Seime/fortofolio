@props(['project', 'index' => null])

@php
    $imageUrl = null;
    if ($project?->image?->url) {
        $imageUrl = asset(str_starts_with($project->image->url, 'uploads/') ? $project->image->url : 'uploads/' . $project->image->url);
    }

    // Aksen proyek (spec §2) — satu warna milik satu kategori, tidak dipakai dekoratif
    $accents = ['#F2C14E', '#D98E5A', '#8FB9A8'];
    $seed = $project?->category_role?->name ?? $project?->title ?? 'project';
    $accent = $accents[abs(crc32($seed)) % count($accents)];

    $host = $project?->demo_link ? parse_url($project->demo_link, PHP_URL_HOST) : null;
    $urlLabel = $host ?: 'localhost/' . \Illuminate\Support\Str::slug($project?->title ?? 'project');
@endphp

<article class="group relative flex flex-col h-full reveal" style="--proj: {{ $accent }}; --delay: {{ min(($index ?? 0) * 0.06, 0.3) }}s">

    <!-- Browser mock (spec §5) -->
    <div class="relative">
        <span class="proj-slab" aria-hidden="true"></span>

        <div class="browser">
            <div class="browser__bar" aria-hidden="true">
                <span class="browser__dot"></span>
                <span class="browser__dot"></span>
                <span class="browser__dot"></span>
                <span class="font-mono text-[10.5px] text-ink-faint ml-2 truncate">{{ $urlLabel }}</span>
            </div>

            <a wire:navigate href="{{ route('project.detail', $project) }}"
               class="block relative h-52 w-full overflow-hidden bg-surface-container"
               aria-label="{{ $project->title }}">
                @if($imageUrl)
                    <img alt="{{ $project->title }}"
                         class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.03]"
                         src="{{ $imageUrl }}"
                         loading="lazy" />
                @else
                    <span class="w-full h-full flex flex-col items-center justify-center text-ink-faint gap-2">
                        <span class="material-symbols-outlined text-3xl">code_blocks</span>
                        <span class="font-mono text-[11px] uppercase tracking-[0.14em]">No preview</span>
                    </span>
                @endif
            </a>
        </div>
    </div>

    <!-- Content -->
    <div class="flex flex-col flex-grow pt-5">
        <div class="flex items-center gap-3 font-mono text-[11px] uppercase tracking-[0.12em] text-ink-faint">
            @if($project->category_role)
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full" style="background: var(--proj)" aria-hidden="true"></span>
                    {{ $project->category_role->name }}
                </span>
            @endif
            @if($project->date)
                <span aria-hidden="true">/</span>
                <span>{{ $project->date->format('Y') }}</span>
            @endif
        </div>

        <a wire:navigate href="{{ route('project.detail', $project) }}" class="group/title mt-2">
            <h3 class="font-display text-step-1 font-semibold tracking-[-0.03em] leading-[1.1] text-on-surface group-hover/title:text-blue transition-colors duration-200">
                {{ $project?->title }}
            </h3>
        </a>

        <p class="font-display text-step-0 text-on-surface-variant line-clamp-2 leading-[1.6] mt-2 flex-grow">
            {{ $project?->description }}
        </p>

        @if(!empty($project->technology))
            <div class="flex flex-wrap gap-1.5 mt-4">
                @foreach (array_slice($project->technology, 0, 4) as $tech)
                    <x-Tag.Tag :tech="$tech" />
                @endforeach
                @if(count($project->technology) > 4)
                    <span class="font-mono text-[11px] text-ink-faint px-1 py-0.5">
                        +{{ count($project->technology) - 4 }}
                    </span>
                @endif
            </div>
        @endif

        <!-- Actions -->
        <div class="flex items-center justify-between gap-3 pt-4 mt-5 border-t border-line">
            <div class="flex items-center gap-4">
                @if($project->github_link)
                    <a href="{{ $project->github_link }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 font-mono text-[12px] text-on-surface-variant hover:text-blue transition-colors duration-200">
                        <i class="fa-brands fa-github text-[14px]"></i>
                        <span>Code</span>
                    </a>
                @endif
                @if($project->demo_link)
                    <a href="{{ $project->demo_link }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 font-mono text-[12px] text-on-surface-variant hover:text-blue transition-colors duration-200">
                        <span>Demo</span>
                        <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                    </a>
                @endif
            </div>

            <a wire:navigate href="{{ route('project.detail', $project) }}"
               aria-label="Detail {{ $project->title }}"
               class="inline-flex items-center gap-1 font-mono text-[12px] text-blue hover:text-blue-dark transition-colors duration-200">
                <span>Detail</span>
                <span class="material-symbols-outlined text-[15px] transition-transform duration-200 group-hover:translate-x-0.5">arrow_forward</span>
            </a>
        </div>
    </div>
</article>
