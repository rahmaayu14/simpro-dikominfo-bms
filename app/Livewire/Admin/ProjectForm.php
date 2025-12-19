<?php

namespace App\Livewire\Admin;

use App\Models\Project;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProjectForm extends Component
{
    use WithFileUploads;

    public $projectId;
    public $title;
    public $description;
    public $quota = 0;
    public $start_date;
    public $end_date;
    public $category = 'penelitian';
    public $mentor_name;
    public $mentor_position;
    public $requirements;
    public $external_link;
    public $status = 'open';
    public $documentFile;
    public $existingDocumentFile;

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'quota' => 'required|integer|min:0',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'category' => 'required|in:penelitian,kolaborasi',
            'mentor_name' => 'nullable|string|max:255',
            'mentor_position' => 'nullable|string|max:255',
            'requirements' => 'nullable|string',
            'external_link' => 'nullable|url',
            'status' => 'required|in:open,closed,archived',
            'documentFile' => 'nullable|file|mimes:pdf|max:10240',
        ];
    }

    public function mount($id = null)
    {
        if ($id) {
            $project = Project::findOrFail($id);
            $this->projectId = $project->id;
            $this->title = $project->title;
            $this->description = $project->description;
            $this->quota = $project->quota;
            $this->start_date = $project->start_date?->format('Y-m-d');
            $this->end_date = $project->end_date?->format('Y-m-d');
            $this->category = $project->category;
            $this->mentor_name = $project->mentor_name;
            $this->mentor_position = $project->mentor_position;
            $this->requirements = $project->requirements;
            $this->external_link = $project->external_link;
            $this->status = $project->status;
            $this->existingDocumentFile = $project->document_file;
        }
    }

    public function save()
    {
        $this->validate();

        $data = [
            'title' => $this->title,
            'description' => $this->description,
            'quota' => $this->quota,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'category' => $this->category,
            'mentor_name' => $this->mentor_name,
            'mentor_position' => $this->mentor_position,
            'requirements' => $this->requirements,
            'external_link' => $this->external_link,
            'status' => $this->status,
        ];


        if ($this->documentFile) {
            if ($this->existingDocumentFile && Storage::disk('public')->exists($this->existingDocumentFile)) {
                Storage::disk('public')->delete($this->existingDocumentFile);
            }
            $data['document_file'] = $this->documentFile->store('project_documents', 'public');
        }

        if ($this->projectId) {
            $project = Project::findOrFail($this->projectId);
            $project->update($data);
            session()->flash('success', 'Project updated successfully.');
        } else {
            $data['created_by'] = Auth::id();
            Project::create($data);
            session()->flash('success', 'Project created successfully.');
        }

        return redirect()->route('admin.projects.index');
    }

    public function render()
    {
        return view('livewire.admin.project-form');
    }
}

