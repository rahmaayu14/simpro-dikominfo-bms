<?php

namespace App\Livewire\Admin;

use App\Models\Project;
use Livewire\Component;
use Livewire\WithPagination;

class ProjectList extends Component
{
    use WithPagination;

    public $search = '';
    public $categoryFilter = '';
    public $statusFilter = '';
    public $showDetailModal = false;
    public $selectedProject = null;

    protected $queryString = ['search', 'categoryFilter', 'statusFilter'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openDetailModal($id)
    {
        $this->selectedProject = Project::with(['registrations.user'])->findOrFail($id);
        $this->showDetailModal = true;
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->selectedProject = null;
    }

    public function deleteProject($id)
    {
        $project = Project::findOrFail($id);
        
        if ($project->registrations()->count() > 0) {
            session()->flash('error', 'Cannot delete project with existing registrations.');
            return;
        }

        $project->delete();
        session()->flash('success', 'Project deleted successfully.');
    }

    public function render()
    {
        $projects = Project::with('creator')
            ->withCount('registrations')
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%');
            })
            ->when($this->categoryFilter, function ($query) {
                $query->where('category', $this->categoryFilter);
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.project-list', compact('projects'));
    }
}

