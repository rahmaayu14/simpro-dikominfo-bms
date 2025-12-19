<?php

namespace App\Livewire\Mahasiswa;

use App\Models\Announcement;
use App\Models\Project;
use App\Models\ProjectRegistration;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();

        $latestProjects = Project::where('status', 'open')
            ->where('category', '!=', 'magang')
            ->latest()
            ->take(3)
            ->get();

        $announcements = Announcement::where('is_active', true)
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.mahasiswa.dashboard', compact('user', 'latestProjects', 'announcements'));
    }
}
