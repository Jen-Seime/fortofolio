@props(['project'])

@php
    $imageUrl = null;
    if ($project?->image?->url) {
        $imageUrl = asset(str_starts_with($project->image->url, 'uploads/') ? $project->image->url : 'uploads/' . $project->image->url);
    }
@endphp

<div class="glass-card rounded-2xl overflow-hidden group flex flex-col h-full border border-outline-variant/20 hover:border-primary/40 hover:-translate-y-1.5 transition-all duration-500 relative">
    <!-- Thumbnail container with link -->
    <a wire:navigate href="{{ route('project.detail', $project) }}" class="relative h-52 w-full overflow-hidden bg-surface-container-high block">
        @if($imageUrl)
            <img alt="{{ $project->title }}"
                 class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105"
                 src="{{ $imageUrl }}"
                 loading="lazy" />
        @else
            <div class="w-full h-full flex flex-col items-center justify-center bg-surface-container text-on-surface-variant/40 gap-2">
                <span class="material-symbols-outlined text-4xl">code_blocks</span>
                <span class="font-label-mono text-[11px] uppercase tracking-wider">No Preview</span>
            </div>
        @endif

        <div class="absolute inset-0 bg-gradient-to-t from-surface via-surface/20 to-transparent opacity-80 group-hover:opacity-60 transition-opacity duration-300"></div>

        @if($project->category_role)
            <div class="absolute top-3.5 left-3.5 z-10">
                <span class="inline-flex items-center gap-1.5 bg-surface/90 dark:bg-surface-container-high/90 text-on-surface text-[11px] font-semibold font-label-mono uppercase tracking-wider px-2.5 py-1 rounded-lg backdrop-blur-md border border-outline-variant/30 shadow-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                    {{ $project->category_role->name }}
                </span>
            </div>
        @endif
    </a>

    <!-- Card Content -->
    <div class="p-5 md:p-6 flex flex-col flex-grow">
        <!-- Title -->
        <a wire:navigate href="{{ route('project.detail', $project) }}" class="group/title">
            <h3 class="font-headline-lg-mobile text-[18px] font-bold text-on-surface group-hover/title:text-primary transition-colors duration-200 line-clamp-1 mb-2">
                {{ $project?->title }}
            </h3>
        </a>

        <!-- Description -->
        <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 leading-relaxed mb-4 flex-grow">
            {{ $project?->description }}
        </p>

        <!-- Tech Stack Tags -->
        @if(!empty($project->technology))
            <div class="flex flex-wrap gap-1.5 mb-5">
                @foreach (array_slice($project->technology, 0, 4) as $tech)
                    <x-Tag.Tag :tech="$tech" />
                @endforeach
                @if(count($project->technology) > 4)
                    <span class="text-[10px] font-semibold font-label-mono text-on-surface-variant bg-surface-container px-2 py-0.5 rounded-md">
                        +{{ count($project->technology) - 4 }}
                    </span>
                @endif
            </div>
        @endif

        <!-- Card Footer Actions -->
        <div class="flex items-center justify-between pt-4 mt-auto border-t border-outline-variant/20">
            <div class="flex items-center gap-2">
                @if($project->github_link)
                    <a href="{{ $project->github_link }}" target="_blank" rel="noopener noreferrer"
                       aria-label="View Source on GitHub"
                       class="inline-flex items-center gap-1.5 text-on-surface-variant hover:text-primary transition-colors font-body-sm text-[13px] px-2.5 py-1.5 rounded-lg hover:bg-surface-container">
                        <i class="fa-brands fa-github text-[15px]"></i>
                        <span>Code</span>
                    </a>
                @endif
                @if($project->demo_link)
                    <a href="{{ $project->demo_link }}" target="_blank" rel="noopener noreferrer"
                       aria-label="Live Demo"
                       class="inline-flex items-center gap-1 text-primary hover:text-primary-container transition-colors font-body-sm text-[13px] px-2.5 py-1.5 rounded-lg hover:bg-primary/8">
                        <span>Demo</span>
                        <span class="material-symbols-outlined text-[15px]">open_in_new</span>
                    </a>
                @endif
            </div>

            <a wire:navigate href="{{ route('project.detail', $project) }}"
               class="w-8 h-8 rounded-lg bg-surface-container hover:bg-primary hover:text-on-primary text-on-surface-variant flex items-center justify-center transition-all duration-300 group-hover:bg-primary/10 group-hover:text-primary">
                <span class="material-symbols-outlined text-[17px] transition-transform duration-300 group-hover:translate-x-0.5 group-hover:-translate-y-0.5">arrow_outward</span>
            </a>
        </div>
    </div>
</div>
