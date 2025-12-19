<?php

namespace App\Livewire\Admin;

use App\Models\ProjectRegistration;
use Livewire\Component;

class RegistrationDetail extends Component
{
    public $registration;

    public function mount($id)
    {
        $this->registration = ProjectRegistration::with(['user', 'project'])->findOrFail($id);
    }

    public function approve()
    {
        $nextStage = match ($this->registration->current_stage) {
            'submitted' => 'document_review',
            'document_review' => 'interview',
            'interview' => 'project_ongoing',
            default => $this->registration->current_stage,
        };

        $this->registration->update([
            'current_stage' => $nextStage,
        ]);

        session()->flash('success', 'Pendaftaran berhasil disetujui ke tahap berikutnya.');
        $this->mount($this->registration->id);
    }

    public function reject()
    {
        $this->registration->update([
            'current_stage' => 'rejected',
        ]);

        session()->flash('success', 'Pendaftaran telah ditolak.');
        $this->mount($this->registration->id);
    }

    public function generateCertificate()
    {
        $this->registration->update([
            'certificate_file' => 'generated',
            'current_stage' => 'completed',
            'completed_at' => now(),
        ]);

        session()->flash('success', 'Sertifikat berhasil diterbitkan! Mahasiswa sekarang dapat mengunduh sertifikat.');
        $this->mount($this->registration->id);
    }

    public function render()
    {
        return view('livewire.admin.registration-detail');
    }
}

