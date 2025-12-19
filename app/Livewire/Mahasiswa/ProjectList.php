<?php

namespace App\Livewire\Mahasiswa;

use App\Models\Project;
use Livewire\Component;
use Livewire\WithPagination;

class ProjectList extends Component
{
    use WithPagination;

    public $search = '';
    public $categoryFilter = '';

    protected $queryString = ['search', 'categoryFilter' => ['as' => 'category']];

    public function mount()
    {
        $this->categoryFilter = request()->query('category', $this->categoryFilter);
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $projects = Project::where('status', 'open')
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->when($this->categoryFilter, function ($query) {
                $query->where('category', $this->categoryFilter);
            })
            ->latest()
            ->paginate(9);

        return view('livewire.mahasiswa.project-list', compact('projects'));
    }
}
