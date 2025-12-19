<?php

namespace Database\Seeders;

use App\Models\ProjectRegistration;
use App\Models\Project;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProjectRegistrationSeeder extends Seeder
{
    public function run(): void
    {
        $mahasiswa = User::where('role', 'mahasiswa')->get();
        $projects = Project::where('status', 'open')->get();

        if ($mahasiswa->isEmpty() || $projects->isEmpty()) {
            return;
        }

        ProjectRegistration::create([
            'user_id' => $mahasiswa[0]->id,
            'project_id' => $projects[0]->id,
            'cv_file' => null,
            'motivation_letter_file' => null,
            'current_stage' => 'project_ongoing',
            'submitted_at' => now()->subWeeks(3),
            'doc_reviewed_at' => now()->subWeeks(2),
            'interviewed_at' => now()->subWeeks(1),
            'accepted_at' => now()->subDays(3),
        ]);

        ProjectRegistration::create([
            'user_id' => $mahasiswa[1]->id,
            'project_id' => $projects[1]->id,
            'cv_file' => null,
            'motivation_letter_file' => null,
            'current_stage' => 'submitted',
            'submitted_at' => now()->subDays(2),
        ]);

        if (isset($projects[2])) {
            ProjectRegistration::create([
                'user_id' => $mahasiswa[2]->id,
                'project_id' => $projects[2]->id,
                'cv_file' => null,
                'motivation_letter_file' => null,
                'current_stage' => 'interview',
                'submitted_at' => now()->subWeeks(2),
                'doc_reviewed_at' => now()->subWeek(),
                'interviewed_at' => now()->subDays(2),
            ]);
        }
    }
}
