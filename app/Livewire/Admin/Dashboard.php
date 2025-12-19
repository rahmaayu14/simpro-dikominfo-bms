<?php

namespace App\Livewire\Admin;

use App\Models\Project;
use App\Models\ProjectRegistration;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $stats = [
            'total_projects' => Project::count(),
            'open_projects' => Project::where('status', 'open')->count(),
            'total_students' => User::where('role', 'mahasiswa')->count(),
            'pending_registrations' => ProjectRegistration::where('current_stage', 'submitted')->count(),
            'ongoing_projects' => ProjectRegistration::where('current_stage', 'project_ongoing')->count(),
        ];

        $recentRegistrations = ProjectRegistration::with(['user', 'project'])
            ->latest()
            ->take(5)
            ->get();


        $studentsByInstitution = User::where('role', 'mahasiswa')
            ->whereNotNull('institution')
            ->where('institution', '!=', '')
            ->selectRaw('institution, COUNT(*) as count')
            ->groupBy('institution')
            ->orderByDesc('count')
            ->take(10)
            ->get();

        $registrationsByStatus = ProjectRegistration::selectRaw('current_stage, COUNT(*) as count')
            ->groupBy('current_stage')
            ->get()
            ->mapWithKeys(function ($item) {
                $labels = [
                    'submitted' => 'Menunggu',
                    'document_review' => 'Review Dokumen',
                    'interview' => 'Interview',
                    'project_ongoing' => 'Sedang Berjalan',
                    'completed' => 'Selesai',
                    'rejected' => 'Ditolak',
                ];
                return [$labels[$item->current_stage] ?? $item->current_stage => $item->count];
            });

        $monthlyTrend = ProjectRegistration::selectRaw('MONTH(created_at) as month, YEAR(created_at) as year, COUNT(*) as count')
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                $date = Carbon::createFromDate($item->year, $item->month, 1);
                return [
                    'label' => $date->translatedFormat('M Y'),
                    'count' => $item->count,
                ];
            });

        return view('livewire.admin.dashboard', compact(
            'stats', 
            'recentRegistrations', 
            'studentsByInstitution',
            'registrationsByStatus',
            'monthlyTrend'
        ));
    }
}
