<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'project_id',
        'cv_file',
        'motivation_letter',
        'motivation_letter_file',
        'current_stage',
        'submitted_at',
        'doc_reviewed_at',
        'interviewed_at',
        'accepted_at',
        'completed_at',
        'certificate_file',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'doc_reviewed_at' => 'datetime',
        'interviewed_at' => 'datetime',
        'accepted_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public static function getStages(): array
    {
        return [
            'submitted' => 'Menunggu',
            'document_review' => 'Review Dokumen',
            'interview' => 'Wawancara',
            'project_ongoing' => 'Sedang Berjalan',
            'completed' => 'Selesai',
            'rejected' => 'Ditolak',
        ];
    }

    public function getStageLabelAttribute(): string
    {
        $stages = self::getStages();
        return $stages[$this->current_stage] ?? $this->current_stage;
    }

    public function getNextStage(): ?string
    {
        $stages = [
            'submitted' => 'document_review',
            'document_review' => 'interview',
            'interview' => 'project_ongoing',
            'project_ongoing' => 'completed',
        ];

        return $stages[$this->current_stage] ?? null;
    }

    public function advanceStage(): void
    {
        $nextStage = $this->getNextStage();

        if ($nextStage) {
            $this->current_stage = $nextStage;

            switch ($nextStage) {
                case 'document_review':
                    $this->doc_reviewed_at = now();
                    break;
                case 'interview':
                    $this->interviewed_at = now();
                    break;
                case 'project_ongoing':
                    $this->accepted_at = now();
                    break;
                case 'completed':
                    $this->completed_at = now();
                    break;
            }

            $this->save();
        }
    }

    public function reject(): void
    {
        $this->current_stage = 'rejected';
        $this->save();
    }

    public function isActive(): bool
    {
        return !in_array($this->current_stage, ['rejected', 'completed']);
    }
}
