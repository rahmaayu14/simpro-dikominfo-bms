<?php

namespace App\Livewire\Mahasiswa;

use App\Models\ProjectRegistration;
use App\Models\ProjectProposal;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class MyProjects extends Component
{
    public $activeTab = 'registrations'; 
    public $showDetailModal = false;
    public $selectedProposal = null;

    public function mount()
    {
        if (session()->has('activeTab')) {
            $this->activeTab = session('activeTab');
        }
    }

    public function openDetailModal($proposalId)
    {
        $this->selectedProposal = ProjectProposal::find($proposalId);
        $this->showDetailModal = true;
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->selectedProposal = null;
    }

    public function render()
    {
        $registrations = ProjectRegistration::with('project')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $proposals = ProjectProposal::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('livewire.mahasiswa.my-projects', compact('registrations', 'proposals'));
    }

    public function getStageProgress($stage)
    {
        $stages = ['submitted', 'document_review', 'interview', 'project_ongoing', 'completed'];
        $currentIndex = array_search($stage, $stages);

        if ($stage === 'rejected') {
            return 0;
        }

        return ($currentIndex + 1) / count($stages) * 100;
    }
}

