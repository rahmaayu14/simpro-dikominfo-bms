<?php

namespace App\Livewire\Admin;

use App\Models\ProjectRegistration;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class RegistrationList extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $stageFilter = '';
    public $certificate;
    public $uploadingForId;

    protected $queryString = ['search', 'stageFilter'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function approve($id)
    {
        $registration = ProjectRegistration::findOrFail($id);
        $registration->advanceStage();

        session()->flash('success', 'Registration advanced to next stage.');
    }

    public function reject($id)
    {
        $registration = ProjectRegistration::findOrFail($id);
        $registration->reject();

        session()->flash('success', 'Registration rejected.');
    }

    public function startUpload($id)
    {
        $this->uploadingForId = $id;
    }

    public function uploadCertificate()
    {
        $this->validate([
            'certificate' => 'required|file|mimes:pdf|max:2048',
        ]);

        $registration = ProjectRegistration::findOrFail($this->uploadingForId);

        $path = $this->certificate->store('certificates', 'public');
        $registration->certificate_file = $path;
        $registration->current_stage = 'completed';
        $registration->save();

        $this->certificate = null;
        $this->uploadingForId = null;

        session()->flash('success', 'Sertifikat berhasil diunggah dan project telah diselesaikan.');
    }

    public function render()
    {
        $registrations = ProjectRegistration::with(['user', 'project'])
            ->when($this->search, function ($query) {
                $query->whereHas('user', function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->stageFilter, function ($query) {
                $query->where('current_stage', $this->stageFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.registration-list', compact('registrations'));
    }
}
