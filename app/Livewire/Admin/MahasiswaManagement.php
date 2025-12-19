<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class MahasiswaManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $filterInstitution = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterInstitution()
    {
        $this->resetPage();
    }

    public function render()
    {
        $mahasiswa = User::where('role', 'mahasiswa')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterInstitution, function ($query) {
                $query->where('institution', $this->filterInstitution);
            })
            ->withCount('projectRegistrations')
            ->latest()
            ->paginate(15);

        $institutions = User::where('role', 'mahasiswa')
            ->whereNotNull('institution')
            ->where('institution', '!=', '')
            ->distinct()
            ->pluck('institution');

        return view('livewire.admin.mahasiswa-management', compact('mahasiswa', 'institutions'));
    }
}
