<!-- Main Content -->
<main id="main" class="flex-grow pt-28 md:pt-36 pb-section-gap px-margin-mobile md:px-margin-desktop max-w-wrap mx-auto w-full" wire:init="loadProjects">

    <!-- Header -->
    {{-- wire:ignore: header statis, jangan di-morph Livewire agar kelas .is-in tidak terhapus --}}
    <x-Header.Header
        wire:ignore
        badge="Work &amp; case studies"
        title_first="Featured"
        title_least="projects"
        description="Kumpulan proyek pilihan yang menampilkan arsitektur kode yang bersih, implementasi modern, dan solusi digital yang teruji di berbagai studi kasus."
    />

    <!-- Filters & Search -->
    <div class="mb-10 flex flex-col lg:flex-row gap-5 items-stretch lg:items-center justify-between pb-5 border-b border-line">

        <!-- Category pills -->
        <div class="flex flex-wrap items-center gap-x-5 gap-y-2" role="group" aria-label="Filter kategori">
            <button wire:click="selectCategory(null)"
                type="button"
                class="font-mono text-[12px] transition-colors duration-200 cursor-pointer {{ is_null($category) ? 'text-blue' : 'text-on-surface-variant hover:text-on-surface' }}">
                Semua
            </button>
            @foreach ($categories as $cat)
            <button wire:click="selectCategory({{ $cat->id }})"
                type="button"
                class="font-mono text-[12px] transition-colors duration-200 cursor-pointer {{ $category == $cat->id ? 'text-blue' : 'text-on-surface-variant hover:text-on-surface' }}">
                {{ $cat->name }}
            </button>
            @endforeach
        </div>

        <!-- Search -->
        <div class="relative w-full lg:w-72">
            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-ink-faint" aria-hidden="true">
                <span class="material-symbols-outlined text-[17px]">search</span>
            </span>
            <input
                wire:model.live.debounce.300ms="search"
                type="text"
                aria-label="Cari proyek"
                placeholder="Cari proyek atau teknologi..."
                class="w-full pl-10 pr-10 py-2.5 min-h-[44px] rounded-full border border-line bg-transparent text-on-surface font-display text-step-0 placeholder:text-ink-faint focus:outline-none focus:border-blue transition-colors duration-200"
            />
            @if(!empty($search))
                <button
                    wire:click="$set('search', '')"
                    type="button"
                    aria-label="Hapus pencarian"
                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-ink-faint hover:text-blue transition-colors duration-200 cursor-pointer">
                    <span class="material-symbols-outlined text-[17px]">close</span>
                </button>
            @endif
        </div>
    </div>

    <!-- Active filters -->
    @if(!empty($search) || !is_null($category))
        <div class="mb-8 flex flex-wrap items-center justify-between gap-3 font-mono text-[12px] text-on-surface-variant">
            <div class="flex flex-wrap items-center gap-3">
                <span>Filter aktif:</span>
                @if(!is_null($category))
                    <span class="inline-flex items-center gap-1.5 text-blue">
                        <span>{{ $categories->firstWhere('id', $category)?->name }}</span>
                        <button wire:click="selectCategory(null)" aria-label="Hapus filter kategori" class="hover:opacity-70 cursor-pointer"><span class="material-symbols-outlined text-[13px]">close</span></button>
                    </span>
                @endif
                @if(!empty($search))
                    <span class="inline-flex items-center gap-1.5 text-blue">
                        <span>"{{ $search }}"</span>
                        <button wire:click="$set('search', '')" aria-label="Hapus pencarian" class="hover:opacity-70 cursor-pointer"><span class="material-symbols-outlined text-[13px]">close</span></button>
                    </span>
                @endif
            </div>

            <button wire:click="resetFilters" type="button" class="text-blue hover:text-blue-dark transition-colors duration-200 cursor-pointer">
                Reset semua
            </button>
        </div>
    @endif

    <!-- Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 md:gap-10">

        @for ($i = 0; $i < 6; $i++)
            <div wire:loading.delay wire:target="selectCategory, category, search, resetFilters, loadProjects">
                <x-CardItem.CardSkeleton />
            </div>
        @endfor

        @php $projectsList = $this->loadProjects(); @endphp
        @forelse ($projectsList as $index => $project)
            <div wire:loading.remove wire:target="selectCategory, category, search, resetFilters, loadProjects" class="contents">
                <x-CardItem.CardProject wire:key="{{ $project->id }}" :project="$project" :index="$index" />
            </div>
        @empty
            <div wire:loading.remove wire:target="selectCategory, category, search, resetFilters, loadProjects" class="col-span-full">
                <div class="border border-line rounded-[14px] p-10 md:p-14 text-center w-full max-w-xl mx-auto my-6">
                    <div class="w-12 h-12 mx-auto mb-5 rounded-[10px] border border-line flex items-center justify-center text-on-surface-variant">
                        <span class="material-symbols-outlined text-[22px]">search_off</span>
                    </div>
                    <h3 class="font-display text-step-1 font-semibold tracking-[-0.03em] text-on-surface mb-2">Proyek tidak ditemukan</h3>
                    <p class="font-display text-step-0 text-on-surface-variant leading-[1.6] mb-6">
                        Tidak ada proyek yang sesuai dengan kriteria pencarian Anda. Coba kata kunci lain atau reset filter.
                    </p>
                    <button wire:click="resetFilters" type="button" class="btn btn--ghost cursor-pointer">
                        Reset filter
                    </button>
                </div>
            </div>
        @endforelse
    </div>

    @if($projectsList->hasPages())
        <div class="mt-16 flex justify-center">
            {{ $projectsList->links('vendor.livewire.custom-pagination') }}
        </div>
    @endif
</main>
