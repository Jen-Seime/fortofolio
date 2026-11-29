<?php

namespace App\Livewire\Page;

use App\Models\CategoryRole;
use App\Models\Project;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Title('Projects')]
class ProjectPage extends Component
{
    use WithPagination;

    #[Url(as: 'category')]
    public $category = null;

    #[Url(as: 'q')]
    public $search = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function selectCategory($category)
    {
        $this->category = $category;
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->category = null;
        $this->search = '';
        $this->resetPage();
    }

    public function loadProjects()
    {
        $searchTerm = trim($this->search);

        return Project::with('image', 'category_role')
            ->when($this->category, function ($query) {
                $query->where('category_role_id', $this->category);
            })
            ->when(filled($searchTerm), function ($query) use ($searchTerm) {
                $query->where(function ($sub) use ($searchTerm) {
                    $sub->where('title', 'like', '%' . $searchTerm . '%')
                        ->orWhere('description', 'like', '%' . $searchTerm . '%')
                        ->orWhere('technology', 'like', '%' . $searchTerm . '%');
                });
            })
            ->latest('date')
            ->paginate(9);
    }

    public function render()
    {
        return view('livewire.page.project-page', [
            'categories' => CategoryRole::all()
        ]);
    }
}
