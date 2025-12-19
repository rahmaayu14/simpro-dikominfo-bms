<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectProposal extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'status',
        'feedback',
        'supporting_file',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function accept(): void
    {
        $this->status = 'accepted';
        $this->save();
    }

    public function reject(?string $feedback = null): void
    {
        $this->status = 'rejected';
        if ($feedback) {
            $this->feedback = $feedback;
        }
        $this->save();
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }
}
