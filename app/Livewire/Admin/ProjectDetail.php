<?php

namespace App\Livewire\Admin;

use App\Models\Project;
use Livewire\Component;
use Illuminate\Support\Facades\Storage;

class ProjectDetail extends Component
{
    public Project $project;

    public function mount($id)
    {
        $this->project = Project::with(['registrations.user', 'creator'])->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.admin.project-detail');
    }
}
