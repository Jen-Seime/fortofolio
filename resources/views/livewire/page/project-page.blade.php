<!-- Main Content -->
<main class="relative z-10 pt-24 md:pt-28 pb-section-gap px-margin-mobile md:px-margin-desktop max-w-container-max mx-auto w-full" wire:init="loadProjects">

    <!-- Header Section -->
    <header class="mb-10 md:mb-14 text-center md:text-left max-w-3xl">
        <div class="inline-flex items-center gap-2 bg-primary/10 border border-primary/20 text-primary font-label-mono text-label-mono px-4 py-1.5 rounded-full mb-4 skill-fade-in" style="--delay: 0.05s">
            <span class="material-symbols-outlined text-[15px]">work</span>
            Work &amp; Case Studies
        </div>
        <h1 class="font-headline-xl font-bold text-[clamp(28px,5vw,44px)] leading-[1.15] text-on-surface skill-fade-in mb-3 tracking-tight" style="--delay: 0.1s">
            Featured <span class="text-primary">Projects</span>
        </h1>
        <p class="font-body-md text-[15px] text-on-surface-variant skill-fade-in leading-relaxed" style="--delay: 0.2s">
            Kumpulan proyek pilihan yang menampilkan arsitektur kode yang bersih, implementasi modern, dan solusi digital yang teruji di berbagai studi kasus.
        </p>
    </header>

    <!-- Filters & Search Toolbar -->
    <div class="mb-10 flex flex-col lg:flex-row gap-4 items-stretch lg:items-center justify-between">

        <!-- Category Pills -->
        <div class="glass-card p-1.5 md:p-2 rounded-2xl border border-outline-variant/20 flex flex-wrap gap-1 shadow-sm items-center">
            <button wire:click="selectCategory(null)"
                type="button"
                class="px-4 py-2 rounded-xl font-label-mono text-[12.5px] font-medium transition-all duration-200 cursor-pointer {{ is_null($category) ? 'bg-primary text-on-primary shadow-md shadow-primary/25' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container' }}">
                Semua
            </button>
            @foreach ($categories as $cat)
            <button wire:click="selectCategory({{ $cat->id }})"
                type="button"
                class="px-4 py-2 rounded-xl font-label-mono text-[12.5px] font-medium transition-all duration-200 cursor-pointer {{ $category == $cat->id ? 'bg-primary text-on-primary shadow-md shadow-primary/25' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container' }}">
                {{ $cat->name }}
            </button>
            @endforeach
        </div>

        <!-- Live Search Input -->
        <div class="relative w-full lg:w-80">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-on-surface-variant/60">
                <span class="material-symbols-outlined text-[19px]">search</span>
            </div>
            <input
                wire:model.live.debounce.300ms="search"
                type="text"
                placeholder="Cari proyek atau teknologi..."
                class="w-full pl-10 pr-10 py-2.5 rounded-2xl glass-card border border-outline-variant/20 bg-surface-container/60 text-on-surface text-[13.5px] placeholder:text-on-surface-variant/50 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all"
            />
            @if(!empty($search))
                <button
                    wire:click="$set('search', '')"
                    type="button"
                    aria-label="Hapus pencarian"
                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-on-surface-variant hover:text-primary transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Active Filter Indicator -->
    @if(!empty($search) || !is_null($category))
        <div class="mb-6 flex items-center justify-between gap-3 px-1 text-[13px] text-on-surface-variant">
            <div class="flex items-center gap-2">
                <span>Filter aktif:</span>
                @if(!is_null($category))
                    <span class="inline-flex items-center gap-1 font-label-mono text-[11px] bg-primary/10 text-primary border border-primary/20 px-2.5 py-1 rounded-lg">
                        <span>{{ $categories->firstWhere('id', $category)?->name }}</span>
                        <button wire:click="selectCategory(null)" class="hover:opacity-75 cursor-pointer"><span class="material-symbols-outlined text-[13px]">close</span></button>
                    </span>
                @endif
                @if(!empty($search))
                    <span class="inline-flex items-center gap-1 font-label-mono text-[11px] bg-secondary/10 text-secondary border border-secondary/20 px-2.5 py-1 rounded-lg">
                        <span>"{{ $search }}"</span>
                        <button wire:click="$set('search', '')" class="hover:opacity-75 cursor-pointer"><span class="material-symbols-outlined text-[13px]">close</span></button>
                    </span>
                @endif
            </div>

            <button wire:click="resetFilters" type="button" class="text-primary hover:underline text-[12.5px] font-label-mono cursor-pointer">
                Reset Semua
            </button>
        </div>
    @endif

    <!-- Projects Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <!-- Loading Skeletons -->
        @for ($i = 0; $i < 6; $i++)
            <div wire:loading.delay wire:target="selectCategory, category, search, resetFilters, loadProjects">
                <x-CardItem.CardSkeleton />
            </div>
        @endfor

        <!-- Project Cards -->
        @php $projectsList = $this->loadProjects(); @endphp
        @forelse ($projectsList as $index => $project)
            <div wire:loading.remove wire:target="selectCategory, category, search, resetFilters, loadProjects" class="contents">
                <x-CardItem.CardProject wire:key="{{ $project->id }}" :project="$project" :index="$index" />
            </div>
        @empty
            <div wire:loading.remove wire:target="selectCategory, category, search, resetFilters, loadProjects" class="col-span-full">
                <div class="glass-card border border-outline-variant/20 rounded-3xl p-10 md:p-14 text-center w-full max-w-xl mx-auto my-6">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-primary/10 border border-primary/20 flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-3xl">search_off</span>
                    </div>
                    <h3 class="text-on-surface font-bold text-[19px] mb-2 font-headline-lg-mobile">Proyek Tidak Ditemukan</h3>
                    <p class="text-on-surface-variant text-[14px] leading-relaxed mb-6">
                        Tidak ada proyek yang sesuai dengan kriteria pencarian Anda. Coba kata kunci lain atau reset filter.
                    </p>
                    <button wire:click="resetFilters" type="button" class="inline-flex items-center gap-2 bg-primary text-on-primary font-semibold text-[13px] px-5 py-2.5 rounded-xl shadow-md shadow-primary/20 hover:shadow-lg hover:shadow-primary/30 transition-all cursor-pointer">
                        <span class="material-symbols-outlined text-[16px]">restart_alt</span>
                        Reset Filter
                    </button>
                </div>
            </div>
        @endforelse
    </div>

    @if($projectsList->hasPages())
        <div class="mt-14 flex justify-center">
            {{ $projectsList->links('vendor.livewire.custom-pagination') }}
        </div>
    @endif
</main>
