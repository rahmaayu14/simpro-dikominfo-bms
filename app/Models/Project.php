<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'quota',
        'start_date',
        'end_date',
        'category',
        'mentor_name',
        'mentor_position',
        'requirements',
        'external_link',
        'document_file',
        'status',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($project) {
            if (empty($project->slug)) {
                $project->slug = Str::slug($project->title);
            }
        });

        static::updating(function ($project) {
            if ($project->isDirty('title')) {
                $project->slug = Str::slug($project->title);
            }
        });
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations()
    {
        return $this->hasMany(ProjectRegistration::class);
    }

    public function acceptedCount()
    {
        return $this->registrations()
            ->whereIn('current_stage', ['project_ongoing', 'completed'])
            ->count();
    }

    public function isFull(): bool
    {
        return $this->quota > 0 && $this->acceptedCount() >= $this->quota;
    }

    public function isOpenForRegistration(): bool
    {
        return $this->status === 'open' && !$this->isFull();
    }
}
