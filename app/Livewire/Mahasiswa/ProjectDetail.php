<?php

namespace App\Livewire\Mahasiswa;

use App\Models\Project;
use App\Models\ProjectRegistration;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProjectDetail extends Component
{
    use WithFileUploads;

    public Project $project;
    public $cv_file;
    public $motivation_letter_file;
    public $hasRegistered = false;
    public ?string $existing_cv_path = null;

    public function mount($slug)
    {
        $this->project = Project::where('slug', $slug)->firstOrFail();

        $this->hasRegistered = ProjectRegistration::where('user_id', Auth::id())
            ->where('project_id', $this->project->id)
            ->exists();

        $this->existing_cv_path = Auth::user()->cv_path;
    }

    public function register()
    {
        $this->validate([
            'cv_file' => 'nullable|file|mimes:pdf|max:2048',
            'motivation_letter_file' => 'required|file|mimes:pdf|max:2048',
        ]);

        $user = Auth::user();
        $cvPath = null;

        if ($this->cv_file) {
            $cvPath = $this->cv_file->store('cvs', 'public');

            if ($user->cv_path && Storage::disk('public')->exists($user->cv_path)) {
                Storage::disk('public')->delete($user->cv_path);
            }
            $user->cv_path = $cvPath;
            $user->save();
        } else {
            $cvPath = $user->cv_path;
        }

        $motivationPath = null;
        if ($this->motivation_letter_file) {
            $motivationPath = $this->motivation_letter_file->store('motivation_letters', 'public');
        }

        $data = [
            'user_id' => $user->id,
            'project_id' => $this->project->id,
            'motivation_letter_file' => $motivationPath,
        ];

        if ($cvPath) {
            $data['cv_file'] = $cvPath;
        }

        ProjectRegistration::create($data);

        session()->flash('success', 'Pendaftaran berhasil dikirim!');

        return redirect()->route('mahasiswa.projects.my');
    }

    public function render()
    {
        return view('livewire.mahasiswa.project-detail');
    }
}
