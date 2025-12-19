<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatbotNode extends Model
{
    use HasFactory;

    protected $fillable = [
        'label',
        'response_text',
        'type',
        'is_active',
        'parent_id',
        'order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function parent()
    {
        return $this->belongsTo(ChatbotNode::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ChatbotNode::class, 'parent_id')->where('is_active', true)->orderBy('order');
    }
}
