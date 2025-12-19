<?php

namespace App\Livewire\Mahasiswa;

use App\Models\ProjectProposal;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreateProposal extends Component
{
    use WithFileUploads;

    public $title = '';
    public $category = 'penelitian';
    public $description = '';
    public $supportingFile = null;

    protected $rules = [
        'title' => 'required|string|max:255',
        'category' => 'required|in:penelitian,kolaborasi',
        'description' => 'required|string|min:100',
        'supportingFile' => 'nullable|file|mimes:pdf|max:5120',
    ];

    protected $messages = [
        'title.required' => 'Judul project wajib diisi.',
        'title.max' => 'Judul project maksimal 255 karakter.',
        'category.required' => 'Kategori wajib dipilih.',
        'category.in' => 'Kategori tidak valid.',
        'description.required' => 'Deskripsi ide wajib diisi.',
        'description.min' => 'Deskripsi minimal 100 karakter.',
        'supportingFile.mimes' => 'File harus berformat PDF.',
        'supportingFile.max' => 'Ukuran file maksimal 5MB.',
    ];

    public function submit()
    {
        $this->validate();

        $filePath = null;
        if ($this->supportingFile) {
            $filePath = $this->supportingFile->store('proposal_files', 'public');
        }

        ProjectProposal::create([
            'user_id' => Auth::id(),
            'title' => $this->title,
            'category' => $this->category,
            'description' => $this->description,
            'status' => 'pending',
            'supporting_file' => $filePath,
        ]);

        session()->flash('success', 'Pengajuan project berhasil dikirim. Menunggu review Admin.');

        return redirect()->route('mahasiswa.projects.my')->with('activeTab', 'proposals');
    }

    public function render()
    {
        return view('livewire.mahasiswa.create-proposal');
    }
}

