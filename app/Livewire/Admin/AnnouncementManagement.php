<?php

namespace App\Livewire\Admin;

use App\Models\Announcement;
use Livewire\Component;
use Livewire\WithPagination;

class AnnouncementManagement extends Component
{
    use WithPagination;

    public $title = '';
    public $message = '';
    public $is_active = true;
    public $editingId = null;
    public $showModal = false;

    protected $rules = [
        'title' => 'required|string|max:255',
        'message' => 'required|string',
        'is_active' => 'boolean',
    ];

    public function render()
    {
        $announcements = Announcement::with('creator')
            ->latest()
            ->paginate(10);

        return view('livewire.admin.announcement-management', compact('announcements'));
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $announcement = Announcement::findOrFail($id);
        $this->editingId = $id;
        $this->title = $announcement->title;
        $this->message = $announcement->message;
        $this->is_active = $announcement->is_active;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        if ($this->editingId) {
            $announcement = Announcement::findOrFail($this->editingId);
            $announcement->update([
                'title' => $this->title,
                'message' => $this->message,
                'is_active' => $this->is_active,
            ]);
            session()->flash('success', 'Pengumuman berhasil diperbarui!');
        } else {
            Announcement::create([
                'title' => $this->title,
                'message' => $this->message,
                'is_active' => $this->is_active,
                'created_by' => auth()->id(),
            ]);
            session()->flash('success', 'Pengumuman berhasil dibuat!');
        }

        $this->resetForm();
        $this->showModal = false;
    }

    public function delete($id)
    {
        Announcement::findOrFail($id)->delete();
        session()->flash('success', 'Pengumuman berhasil dihapus!');
    }

    public function toggleActive($id)
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->update(['is_active' => !$announcement->is_active]);
        session()->flash('success', 'Status pengumuman berhasil diubah!');
    }

    private function resetForm()
    {
        $this->editingId = null;
        $this->title = '';
        $this->message = '';
        $this->is_active = true;
        $this->resetValidation();
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }
}
